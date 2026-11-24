<?php

namespace App\Services;

/**
 * Facture B2B — calcul des prix (INSTALLATION, MATERIEL, Support, POSE_EQPT,
 * INSTALL_UNIQUE, RACC_KO, PREVISITE, TOTAL).
 *
 * Logique pure (tableaux PHP) : aucune lecture / écriture de fichier ici.
 */
class B2bPricingService
{
    public const SEUIL_TIR = 350;

    /** PTO_INSTALLED = E1 (prise existante) : prix fixes. */
    public const E1 = ['installation' => 90.0, 'materiel' => 3.1];

    /** Catégorie => [inst ≤350, mat ≤350, inst >350, mat >350] */
    public const GRILLE = [
        'IMMEUBLE'   => [190.0, 31.0, 190.0, 31.0],
        'AERIEN'     => [380.0, 70.0, 470.0, 129.26],
        'FACADE'     => [350.0, 55.0, 440.0, 83.1],
        'SOUTERRAIN' => [290.0, 70.0, 380.0, 123.9],
    ];

    public const INSTALL_UNIQUE = 40.0;   // RACC_AVEC_MER (OK seulement)
    public const POSE_EQPT      = 15.0;   // T13 « En Cours » (OK et NOK)
    public const SUPPORT        = 35.0;   // Ordre de travail: Projet = TRUE
    public const PREVISITE      = 150.0;  // TERMINEE_NOK + Visite Technique = TRUE + total = 0
    public const RACC_KO        = 120.0;  // doublon : dernier NOK

    public const REDUC_190   = 30.0;  // OK à 190 (IMMEUBLE)
    public const REDUC_AUTRE = 50.0;  // OK à autre prix (hors 90)

    /**
     * @param array<int, array<string, mixed>> $lines  lignes fusionnées + vt / projet / t13
     * @return array{lines: array<int, array<string, mixed>>, stats: array<string, int>}
     */
    public function compute(array $lines): array
    {
        $stats = [
            'total'         => count($lines),
            'doublons'      => 0,   // groupes REF_PARTENAIRE en double
            'racc_ko'       => 0,
            'reductions'    => 0,
            'previsite'     => 0,
            'support'       => 0,
            'pose_eqpt'     => 0,
            'sans_prix'     => 0,   // OK hors E1 sans catégorie / métrage
        ];

        $priced = [];

        foreach ($lines as $k => $l) {
            $priced[$k] = $this->base($l, $stats);
        }

        // --- Doublons : même REF_PARTENAIRE, du plus ancien au plus récent ---
        $groups = [];
        foreach ($lines as $k => $l) {
            $ref = trim((string) ($l['ref_partenaire'] ?? ''));
            if ($ref !== '') {
                $groups[$ref][] = $k;
            }
        }

        foreach ($groups as $keys) {
            if (count($keys) < 2) {
                continue;
            }

            usort($keys, function ($a, $b) use ($lines) {
                return [(string) ($lines[$a]['date_rv'] ?? ''), $a] <=> [(string) ($lines[$b]['date_rv'] ?? ''), $b];
            });

            $noks = array_values(array_filter($keys, fn ($k) => ($lines[$k]['etat'] ?? '') === 'TERMINEE_NOK'));
            $oks  = array_values(array_filter($keys, fn ($k) => ($lines[$k]['etat'] ?? '') === 'TERMINEE_OK'));

            if (!$noks) {
                continue;   // que des OK : rien à faire
            }

            $stats['doublons']++;

            // Le NOK le plus récent reçoit RACC_KO
            $lastNok = end($noks);
            $priced[$lastNok]['racc_ko'] = self::RACC_KO;
            $stats['racc_ko']++;

            // Le OK le plus récent perd 30 / 50 sur INSTALLATION (rien si 90)
            if ($oks) {
                $lastOk = end($oks);
                $inst   = $priced[$lastOk]['installation'];

                if ($inst > 0 && abs($inst - self::E1['installation']) > 0.001) {
                    $reduc = abs($inst - 190.0) < 0.001 ? self::REDUC_190 : self::REDUC_AUTRE;
                    $priced[$lastOk]['installation'] = $inst - $reduc;
                    $stats['reductions']++;
                }
            }
        }

        // --- PREVISITE puis Support puis TOTAL ---
        foreach ($lines as $k => $l) {
            $p = &$priced[$k];

            if (($l['etat'] ?? '') === 'TERMINEE_NOK'
                && ($l['vt'] ?? null) === true
                && ($p['installation'] + $p['materiel'] + $p['racc_ko']) == 0.0
            ) {
                $p['previsite'] = self::PREVISITE;
                $stats['previsite']++;
            }

            if (($l['projet'] ?? null) === true) {
                $p['support'] = self::SUPPORT;
                $stats['support']++;
            }

            $p['total'] = round(
                $p['installation'] + $p['devis'] + $p['materiel'] + $p['support']
                + $p['pose_eqpt'] + $p['install_unique'] + $p['racc_ko'] + $p['previsite'],
                2
            );

            unset($p);
        }

        foreach ($lines as $k => $l) {
            $lines[$k] = $l + [];
            foreach ($priced[$k] as $f => $v) {
                $lines[$k][$f] = $v;
            }
        }

        return ['lines' => $lines, 'stats' => $stats];
    }

    /** Prix de base d'une ligne (avant doublons, PREVISITE et Support). */
    private function base(array $l, array &$stats): array
    {
        $p = [
            'installation'   => 0.0,
            'devis'          => 0.0,
            'materiel'       => 0.0,
            'support'        => 0.0,
            'pose_eqpt'      => 0.0,
            'install_unique' => 0.0,
            'racc_ko'        => 0.0,
            'previsite'      => 0.0,
            'total'          => 0.0,
        ];

        // INSTALL_UNIQUE : RACC_AVEC_MER et TERMINEE_OK seulement
        if (($l['etat'] ?? '') === 'TERMINEE_OK'
            && strtoupper(trim((string) ($l['typologie_rdv'] ?? ''))) === 'RACC_AVEC_MER'
        ) {
            $p['install_unique'] = self::INSTALL_UNIQUE;
        }

        // POSE_EQPT : filtre sur T13 = « En Cours » seulement (OK et NOK, toutes typologies)
        if (trim((string) ($l['t13'] ?? '')) === 'En Cours') {
            $p['pose_eqpt'] = self::POSE_EQPT;
            $stats['pose_eqpt']++;
        }

        // Prix de base : TERMINEE_OK seulement
        if (($l['etat'] ?? '') !== 'TERMINEE_OK') {
            return $p;
        }

        $pto = strtoupper(trim((string) ($l['pto_installed'] ?? '')));
        $cat = strtoupper(trim((string) ($l['cat_racc'] ?? '')));

        if ($pto === 'E1') {
            $p['installation'] = self::E1['installation'];
            $p['materiel']     = self::E1['materiel'];
        } elseif (isset(self::GRILLE[$cat]) && ($cat === 'IMMEUBLE' || ($l['long_tir'] ?? null) !== null)) {
            $big = $cat !== 'IMMEUBLE' && (float) $l['long_tir'] > self::SEUIL_TIR;
            $g   = self::GRILLE[$cat];

            $p['installation'] = $big ? $g[2] : $g[0];
            $p['materiel']     = $big ? $g[3] : $g[1];
        } else {
            $stats['sans_prix']++;
        }

        return $p;
    }
}