<?php

namespace App\Services;

/**
 * Facture B2B — calcul des prix.
 *
 * TERMINEE_OK : anciennes règles conservées.
 * TERMINEE_NOK : RACC_KO = 120 € sauf codes exclus.
 */
class B2bPricingService
{
    public const SEUIL_TIR = 350;

    /**
     * PTO_INSTALLED = E1 : prix fixes.
     */
    public const E1 = [
        'installation' => 90.0,
        'materiel' => 3.1,
    ];

    /**
     * Catégorie => [inst <=350, mat <=350, inst >350, mat >350].
     */
    public const GRILLE = [
        'IMMEUBLE'   => [190.0, 31.0, 190.0, 31.0],
        'AERIEN'     => [380.0, 70.0, 470.0, 129.26],
        'FACADE'     => [350.0, 55.0, 440.0, 83.1],
        'SOUTERRAIN' => [290.0, 70.0, 380.0, 123.9],
    ];

    public const INSTALL_UNIQUE = 40.0;
    public const POSE_EQPT = 15.0;
    public const SUPPORT = 35.0;
    public const PREVISITE = 150.0;
    public const RACC_KO = 120.0;

    public const REDUC_190 = 30.0;
    public const REDUC_AUTRE = 50.0;

    /**
     * Codes de clôture exclus du RACC_KO pour les NOK.
     */
    private const NOK_EXCLUS_RACC_KO = [
        'CLIENT : REFUS TRAVAUX CLIENT (APRES RDV)',
        'ORGANISATION INSTALLATEUR',
        'CLIENT : CLIENT N HABITE PAS A L ADRESSE INDIQUEE',
        'CLIENT ABSENT',
    ];

    /** Paramètres (modifiables dans Paramétrage) ; les constantes ci-dessus servent de repli. */
    private ?array $settings;

    public function __construct(?array $settings = null)
    {
        $this->settings = $settings;
    }

    private function s(string $key, float $fallback): float
    {
        if ($this->settings === null) {
            try {
                $this->settings = FactureSettings::all();
            } catch (\Throwable $e) {
                $this->settings = [];
            }
        }

        $v = $this->settings[$key] ?? null;

        return is_numeric($v) ? (float) $v : $fallback;
    }

    /** Grille [inst <= seuil, mat <= seuil, inst > seuil, mat > seuil] par catégorie. */
    private function grille(): array
    {
        $imm = [$this->s('b2b_imm_inst', 190.0), $this->s('b2b_imm_mat', 31.0)];

        return [
            'IMMEUBLE' => [$imm[0], $imm[1], $imm[0], $imm[1]],
            'AERIEN' => [
                $this->s('b2b_aer_inst_p', 380.0), $this->s('b2b_aer_mat_p', 70.0),
                $this->s('b2b_aer_inst_g', 470.0), $this->s('b2b_aer_mat_g', 129.26),
            ],
            'FACADE' => [
                $this->s('b2b_fac_inst_p', 350.0), $this->s('b2b_fac_mat_p', 55.0),
                $this->s('b2b_fac_inst_g', 440.0), $this->s('b2b_fac_mat_g', 83.1),
            ],
            'SOUTERRAIN' => [
                $this->s('b2b_sou_inst_p', 290.0), $this->s('b2b_sou_mat_p', 70.0),
                $this->s('b2b_sou_inst_g', 380.0), $this->s('b2b_sou_mat_g', 123.9),
            ],
        ];
    }

    /**
     * Normalisation du code de clôture.
     */
    private function normalizeCodeCloture($value): string
    {
        $value = strtoupper(trim((string) $value));

        // Normaliser les espaces.
        $value = preg_replace('/\s+/', ' ', $value);

        return $value;
    }

    /**
     * Vérifier si le code de clôture est exclu.
     */
    private function isExcludedNok(array $line): bool
    {
        $code = $this->normalizeCodeCloture(
            $line['code_cloture'] ?? ''
        );

        return in_array(
            $code,
            self::NOK_EXCLUS_RACC_KO,
            true
        );
    }

    /**
     * Calcul des prix.
     *
     * @param array<int, array<string, mixed>> $lines
     * @return array{lines: array, stats: array}
     */
    public function compute(array $lines): array
    {
        $stats = [
            'total' => count($lines),
            'doublons' => 0,
            'racc_ko' => 0,
            'reductions' => 0,
            'previsite' => 0,
            'support' => 0,
            'pose_eqpt' => 0,
            'sans_prix' => 0,
        ];

        $priced = [];

        foreach ($lines as $k => $l) {
            $priced[$k] = $this->base($l, $stats);
        }

        // Doublons : même REF_PARTENAIRE, du plus ancien au plus récent.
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
                return [
                    (string) ($lines[$a]['date_rv'] ?? ''),
                    $a,
                ] <=> [
                    (string) ($lines[$b]['date_rv'] ?? ''),
                    $b,
                ];
            });

            $noks = array_values(array_filter(
                $keys,
                fn ($k) => ($lines[$k]['etat'] ?? '') === 'TERMINEE_NOK'
            ));

            $oks = array_values(array_filter(
                $keys,
                fn ($k) => ($lines[$k]['etat'] ?? '') === 'TERMINEE_OK'
            ));

            if (!$noks) {
                continue;
            }

            $stats['doublons']++;

            // Réduction sur le OK le plus récent.
            // Règle originale conservée.
            if ($oks) {
                $lastOk = end($oks);
                $inst = $priced[$lastOk]['installation'];

                if (
                    $inst > 0 &&
                    abs($inst - $this->s('b2b_e1_installation', self::E1['installation'])) > 0.001
                ) {
                    $reduc = abs($inst - $this->s('b2b_imm_inst', 190.0)) < 0.001
                        ? $this->s('b2b_reduc_190', self::REDUC_190)
                        : $this->s('b2b_reduc_autre', self::REDUC_AUTRE);

                    $priced[$lastOk]['installation'] = $inst - $reduc;

                    $stats['reductions']++;
                }
            }
        }

        // PREVISITE puis Support puis TOTAL.
        foreach ($lines as $k => $l) {
            $p = &$priced[$k];

            if (
                ($l['etat'] ?? '') === 'TERMINEE_NOK' &&
                ($l['vt'] ?? null) === true &&
                (
                    $p['installation'] +
                    $p['materiel'] +
                    $p['racc_ko']
                ) == 0.0
            ) {
                $p['previsite'] = $this->s('b2b_previsite', self::PREVISITE);
                $stats['previsite']++;
            }

            if (($l['projet'] ?? null) === true) {
                $p['support'] = $this->s('b2b_support', self::SUPPORT);
                $stats['support']++;
            }

            $p['total'] = round(
                $p['installation'] +
                $p['devis'] +
                $p['materiel'] +
                $p['support'] +
                $p['pose_eqpt'] +
                $p['install_unique'] +
                $p['racc_ko'] +
                $p['previsite'],
                2
            );

            unset($p);
        }

        // Ajouter les prix aux lignes originales.
        foreach ($lines as $k => $l) {
            foreach ($priced[$k] as $f => $v) {
                $lines[$k][$f] = $v;
            }
        }

        return [
            'lines' => $lines,
            'stats' => $stats,
        ];
    }

    /**
     * Prix de base d'une ligne.
     */
    private function base(array $l, array &$stats): array
    {
        $p = [
            'installation' => 0.0,
            'devis' => 0.0,
            'materiel' => 0.0,
            'support' => 0.0,
            'pose_eqpt' => 0.0,
            'install_unique' => 0.0,
            'racc_ko' => 0.0,
            'previsite' => 0.0,
            'total' => 0.0,
        ];

        $etat = strtoupper(trim((string) ($l['etat'] ?? '')));

        // INSTALL_UNIQUE : TERMINEE_OK seulement.
        if (
            $etat === 'TERMINEE_OK' &&
            strtoupper(trim((string) ($l['typologie_rdv'] ?? ''))) === 'RACC_AVEC_MER'
        ) {
            $p['install_unique'] = $this->s('b2b_install_unique', self::INSTALL_UNIQUE);
        }

        // POSE_EQPT : T13 = En Cours (OK et NOK).
        if (trim((string) ($l['t13'] ?? '')) === 'En Cours') {
            $p['pose_eqpt'] = $this->s('b2b_pose_eqpt', self::POSE_EQPT);
            $stats['pose_eqpt']++;
        }

        /*
         * NOUVELLE REGLE :
         * RACC_KO uniquement pour TERMINEE_NOK,
         * sauf les 4 codes de clôture exclus.
         */
        if ($etat === 'TERMINEE_NOK') {
            if (!$this->isExcludedNok($l)) {
                $p['racc_ko'] = $this->s('b2b_racc_ko', self::RACC_KO);
                $stats['racc_ko']++;
            }

            return $p;
        }

        /*
         * TERMINEE_OK :
         * Anciennes règles de prix conservées.
         */
        if ($etat !== 'TERMINEE_OK') {
            return $p;
        }

        $pto = strtoupper(trim((string) ($l['pto_installed'] ?? '')));
        $cat = strtoupper(trim((string) ($l['cat_racc'] ?? '')));
        $grille = $this->grille();

        if ($pto === 'E1') {
            $p['installation'] = $this->s('b2b_e1_installation', self::E1['installation']);
            $p['materiel'] = $this->s('b2b_e1_materiel', self::E1['materiel']);

        } elseif (
            isset($grille[$cat]) &&
            (
                $cat === 'IMMEUBLE' ||
                ($l['long_tir'] ?? null) !== null
            )
        ) {
            $big = $cat !== 'IMMEUBLE' &&
                (float) $l['long_tir'] > $this->s('b2b_seuil_tir', (float) self::SEUIL_TIR);

            $g = $grille[$cat];

            $p['installation'] = $big ? $g[2] : $g[0];
            $p['materiel'] = $big ? $g[3] : $g[1];

        } else {
            $stats['sans_prix']++;
        }

        return $p;
    }
}