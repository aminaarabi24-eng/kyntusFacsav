<?php

namespace App\Services;

use RuntimeException;

/**
 * Calcul de la facture (Kyntus / Tisseo) à partir de 5 exports.
 * Classe sans dépendance Laravel : testable seule.
 */
class FactureProcessor
{
    public const COLUMNS = [
        'CODE_INTER', 'CODE_TECH', 'CODE_PARTENAIRE', 'REF_PARTENAIRE', 'CODE_POSTAL', 'DEPARTEMENT',
        'MODELE_INTER', 'DATE_RDV', 'ETAT', 'CODE_RESULTAT', 'CAT_RACC_LOGEMENT_REALISE',
        'INSTALLATION', 'MES', 'MATERIEL', 'SUPPORT', 'LOGISTIQUE', 'DEPLACEMENT', 'TOTAL',
        'Non Facturable', 'SAV MC', 'PBO_PHOTO_NACELLE', 'REGLE_APPLIQUEE',
    ];

    public const AMOUNTS = ['INSTALLATION', 'MES', 'MATERIEL', 'SUPPORT', 'LOGISTIQUE', 'DEPLACEMENT'];

    /** Colonne de la facture => en-tête dans l'export 1 */
    private const SOURCE = [
        'CODE_INTER' => 'Intervention',
        'CODE_TECH' => 'User ID',
        'CODE_PARTENAIRE' => 'Prestataire',
        'REF_PARTENAIRE' => 'N° Ticket',
        'CODE_POSTAL' => 'Code postal',
        'DEPARTEMENT' => 'Département',
        'MODELE_INTER' => 'Prestation',
        'DATE_RDV' => 'Date de validation',
        'ETAT' => 'Statut du RDV',
        'CODE_RESULTAT' => 'Code Cloture',
    ];

    /** Règle RET4a */
    private const RET4A_CODE = 'RET4a';
    private const RET4A_SAV_ISC = 'SAV ISC';
    private const RET4A_DEPL_SAV_ISC = 30.0;
    private const RET4A_DEPL_AUTRE = 49.0;

    private const CATEGORY = 'Catégorie Racco Logement';
    private const TYPOLOGY = 'Typologie PBO-PTO déclarée par le technicien';

    /**
     * @param array  $primaryRows export 1 : ligne 0 = en-têtes
     * @param array  $iscMap      EPS => statut (export 2)
     * @param array  $gtiMap      EPS => true   (export 3)
     * @param array  $savMap      EPS => nombre (export 4, SAV MC)
     * @param array  $thirdMap    EPS => valeur (export 5, PBO nacelle)
     * @return array{header: array, rows: array, stats: array}
     */
    public static function process(
        array $primaryRows,
        array $iscMap,
        array $gtiMap,
        array $savMap,
        array $thirdMap,
        array $cfg,
        string $mode = 'kyntus'
    ): array {
        $header = array_map(fn ($v) => trim((string) $v), $primaryRows[0] ?? []);

        // ---------- Index des colonnes sources ----------
        $idx = [];
        foreach (array_merge(array_values(self::SOURCE), [self::CATEGORY, self::TYPOLOGY]) as $name) {
            $i = self::findHeader($header, $name);
            if ($i === null) {
                throw new RuntimeException("Colonne « $name » introuvable dans l'export 1.");
            }
            $idx[$name] = $i;
        }

        $col = array_flip(self::COLUMNS);
        $stats = [
            'lignes' => 0, 'nok_inr' => 0, 'ret1b' => 0, 'isc_ok' => 0, 'isc_nok' => 0,
            'ret4a' => 0, 'defaut' => 0, 'gti' => 0, 'non_facturable' => 0, 'imc' => 0, 'pbo' => 0,
        ];

        $nonFact = array_map(fn ($c) => strtoupper(trim((string) $c)), (array) ($cfg['non_facturable_codes'] ?? []));
        $nokCodes = array_map(fn ($c) => strtoupper(trim((string) $c)), (array) ($cfg['nok_codes'] ?? ['INR1e', 'INR1f', 'INR2d']));

        $typoMap = [];
        foreach ([
            'typo_aerien' => 'PBO aérien',
            'typo_facade' => 'PBO en façade',
            'typo_chambre' => 'PBO en chambre',
            'typo_interieure' => 'PBO intérieure',
        ] as $key => $label) {
            foreach ($cfg[$key] as $typo) {
                $typoMap[strtoupper(trim((string) $typo))] = $label;
            }
        }

        $priceByLabel = [
            'PBO aérien' => (float) ($cfg['price_aerien'] ?? 250),
            'PBO en façade' => (float) ($cfg['price_facade'] ?? 218),
            'PBO en chambre' => (float) ($cfg['price_chambre'] ?? 180),
            'PBO intérieure' => (float) ($cfg['price_interieure'] ?? 99),
        ];

        $imcCol = $col[$cfg['imc_column']] ?? $col['REF_PARTENAIRE'];
        $imcKey = strtoupper((string) $cfg['imc_keyword']);

        $rows = [];
        $allNotes = [];
        $n = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');

        foreach (array_slice($primaryRows, 1) as $src) {
            $id = trim((string) ($src[$idx['Intervention']] ?? ''));
            if ($id === '') {
                continue;
            }

            $row = array_fill(0, count(self::COLUMNS), '');
            foreach (self::SOURCE as $target => $srcName) {
                $row[$col[$target]] = $src[$idx[$srcName]] ?? '';
            }
            $row[$col['CODE_INTER']] = $id;

            $code = trim((string) $row[$col['CODE_RESULTAT']]);
            $codeUpper = strtoupper($code);
            $row[$col['CODE_RESULTAT']] = $code;

            // Catégorie Racco Logement
            $label = self::categoryFromText((string) ($src[$idx[self::CATEGORY]] ?? ''));
            $isRet1b = strcasecmp($code, (string) ($cfg['ret1b_code'] ?? 'RET1b')) === 0;

            if ($isRet1b) {
                $typo = strtoupper(trim((string) ($src[$idx[self::TYPOLOGY]] ?? '')));
                if (isset($typoMap[$typo])) {
                    $label = $typoMap[$typo];
                }
            }
            $row[$col['CAT_RACC_LOGEMENT_REALISE']] = $label;

            // Initialisation des montants et colonnes annexes
            foreach (self::AMOUNTS as $a) {
                $row[$col[$a]] = 0.0;
            }
            $row[$col['TOTAL']] = 0.0;

            $isNonFacturable = in_array($codeUpper, $nonFact, true);
            $row[$col['Non Facturable']] = $isNonFacturable ? $code : '#N/A';
            $row[$col['SAV MC']] = array_key_exists($id, $savMap) ? $savMap[$id] : '#N/A';

            $pbo = $thirdMap[$id] ?? '#N/A';
            $row[$col['PBO_PHOTO_NACELLE']] = (trim((string) $pbo) === '') ? '#N/A' : $pbo;

            $notes = [];
            $hasPreviousRule = false; // Permet d'identifier "le reste" pour SAV STD

            // =========================================================================
            // 1. CODE CLOTURE : INR1e, INR1f, INR2d => INSTA = 0, DEPLACEMENT = 49
            // =========================================================================
            if (in_array($codeUpper, $nokCodes, true)) {
                $d = (float) ($cfg['nok_depl'] ?? 49);
                $row[$col['INSTALLATION']] = 0.0;
                $row[$col['DEPLACEMENT']] = $d;
                $notes[] = "1. Code Clôture ($code) → INSTA 0, DEPL " . $n($d);
                $stats['nok_inr']++;
                $hasPreviousRule = true;
            }

            // =========================================================================
            // 2. Ret1b : Aérien 250 / Façade 218 / Chambre 180 / Immeuble 99
            // =========================================================================
            if ($isRet1b) {
                $row[$col['INSTALLATION']] = $priceByLabel[$label];
                $notes[] = "2. Ret1b ($label) → INSTA " . $n($priceByLabel[$label]);
                $stats['ret1b']++;
                $hasPreviousRule = true;
            }

            // =========================================================================
            // 3. EXPORT ISC : NOK => DEPL 30 | OK => INSTA 20, DEPL 30
            // =========================================================================
            if (isset($iscMap[$id])) {
                $iscStatus = strtoupper(trim((string) $iscMap[$id]));
                $okStatus = strtoupper(trim((string) ($cfg['isc_ok_status'] ?? 'OK')));

                if ($iscStatus === $okStatus) {
                    $row[$col['INSTALLATION']] = (float) ($cfg['isc_ok_installation'] ?? 20);
                    $row[$col['DEPLACEMENT']] = (float) ($cfg['isc_ok_deplacement'] ?? 30);
                    $notes[] = "3. Export ISC (OK) → INSTA " . $n($row[$col['INSTALLATION']]) . ", DEPL " . $n($row[$col['DEPLACEMENT']]);
                    $stats['isc_ok']++;
                } else {
                    $row[$col['DEPLACEMENT']] = (float) ($cfg['isc_nok_deplacement'] ?? 30);
                    $notes[] = "3. Export ISC (NOK) → DEPL " . $n($row[$col['DEPLACEMENT']]);
                    $stats['isc_nok']++;
                }
                $hasPreviousRule = true;
            }

            // =========================================================================
            // 4. Ret4a : SAV ISC (DEPL 30, INSTA 0) / Différent (DEPL 49, INSTA 0)
            // =========================================================================
            $ret4aCode = (string) ($cfg['ret4a_code'] ?? self::RET4A_CODE);
            if (strcasecmp($code, $ret4aCode) === 0) {
                $special = (string) ($cfg['ret4a_modele'] ?? self::RET4A_SAV_ISC);
                $modele = trim((string) $row[$col['MODELE_INTER']]);

                $row[$col['INSTALLATION']] = 0.0;

                if ($special !== '' && mb_stripos($modele, $special) !== false) {
                    $depl = (float) ($cfg['ret4a_depl_sav_isc'] ?? self::RET4A_DEPL_SAV_ISC);
                    $notes[] = "4. Ret4a ($special) → INSTA 0, DEPL " . $n($depl);
                } else {
                    $depl = (float) ($cfg['ret4a_depl_autre'] ?? self::RET4A_DEPL_AUTRE);
                    $notes[] = "4. Ret4a (hors $special) → INSTA 0, DEPL " . $n($depl);
                }

                $row[$col['DEPLACEMENT']] = $depl;
                $stats['ret4a']++;
                $hasPreviousRule = true;
            }

            // =========================================================================
            // 5. SAV STD ("le reste") => INSTA = 68
            // =========================================================================
            if (!$hasPreviousRule) {
                $defInst = (float) ($cfg['default_installation'] ?? 68);
                $row[$col['INSTALLATION']] = $defInst;
                $notes[] = "5. SAV STD (le reste) → INSTA " . $n($defInst);
                $stats['defaut']++;
            }

            // =========================================================================
            // 6. EXPORT GTI => SUPPORT = 75
            // =========================================================================
            if (isset($gtiMap[$id])) {
                $supp = (float) ($cfg['gti_support'] ?? 75);
                $row[$col['SUPPORT']] = $supp;
                $notes[] = "6. Export GTI → SUPPORT " . $n($supp);
                $stats['gti']++;
            }

            // =========================================================================
            // 7. Non FACTURABLE => TOUT = 0
            // =========================================================================
            if ($isNonFacturable) {
                foreach (self::AMOUNTS as $a) {
                    $row[$col[$a]] = 0.0;
                }
                $notes[] = "7. Non Facturable ($code) → TOUT = 0";
                $stats['non_facturable']++;
            }

            // =========================================================================
            // 8. MC (Barème IMC)
            // =========================================================================
            if ($imcKey !== '' && str_contains(strtoupper((string) $row[$imcCol]), $imcKey)) {
                $row[$col['DEPLACEMENT']] = (float) $cfg['imc_deplacement'];

                if ($row[$col['SAV MC']] === '#N/A') {
                    $row[$col['SAV MC']] = 0;
                }

                $sav = (float) $row[$col['SAV MC']];
                $note = "8. MC (SAV MC = " . $n($sav) . ") → DEPL " . $n($cfg['imc_deplacement']);
                foreach ($cfg['imc_tiers'] as $tier) {
                    if ($sav >= $tier['min'] && $sav <= $tier['max']) {
                        $row[$col['INSTALLATION']] = (float) $tier['value'];
                        $note .= ", INSTA " . $n($tier['value']);
                        break;
                    }
                }
                $notes[] = $note;
                $stats['imc']++;
            }

            // =========================================================================
            // 9. NACELLE : 68 => 113
            // =========================================================================
            $pboVal = trim((string) $row[$col['PBO_PHOTO_NACELLE']]);
            if (
                $pboVal !== '' && strtoupper($pboVal) !== '#N/A'
                && (float) $row[$col['INSTALLATION']] == (float) ($cfg['pbo_from'] ?? 68)
            ) {
                $row[$col['INSTALLATION']] = (float) ($cfg['pbo_to'] ?? 113);
                $notes[] = "9. Nacelle → INSTA " . $n($cfg['pbo_from'] ?? 68) . " devient " . $n($cfg['pbo_to'] ?? 113);
                $stats['pbo']++;
            }

            $rows[] = $row;
            $allNotes[] = $notes;
        }

        // ---------- Tisseo : conversion par la grille tarifaire ----------
        if ($mode === 'tisseo') {
            $norm = function (array $map) {
                $out = [];
                foreach ($map as $k => $v) {
                    $out[(string) (float) $k] = (float) $v;
                }
                return $out;
            };
            $gInst = $norm($cfg['tisseo_installation']);
            $gSupp = $norm($cfg['tisseo_support']);
            $gDepl = $norm($cfg['tisseo_deplacement']);
            $conv = fn ($v, $g) => array_key_exists((string) (float) $v, $g) ? $g[(string) (float) $v] : (float) $v;

            foreach ($rows as $ri => &$row) {
                $before = (float) $row[$col['INSTALLATION']];
                $beforeAll = [$before, (float) $row[$col['DEPLACEMENT']], (float) $row[$col['SUPPORT']]];
                $row[$col['INSTALLATION']] = $conv($before, $gInst);

                if (
                    $before == (float) $cfg['tisseo_exc_installation']
                    && strcasecmp((string) $row[$col['CODE_RESULTAT']], (string) $cfg['tisseo_exc_code']) === 0
                ) {
                    $row[$col['INSTALLATION']] = (float) $cfg['tisseo_exc_value'];
                }

                $row[$col['DEPLACEMENT']] = $conv($row[$col['DEPLACEMENT']], $gDepl);
                $row[$col['SUPPORT']] = $conv($row[$col['SUPPORT']], $gSupp);

                if ($before == (float) $cfg['tisseo_exc_installation'] && (float) $row[$col['INSTALLATION']] == (float) $cfg['tisseo_exc_value']) {
                    $allNotes[$ri][] = 'Tisseo : exception ' . $n($before) . ' + ' . $cfg['tisseo_exc_code'] . ' → ' . $n($cfg['tisseo_exc_value']);
                } elseif ($beforeAll !== [(float) $row[$col['INSTALLATION']], (float) $row[$col['DEPLACEMENT']], (float) $row[$col['SUPPORT']]]) {
                    $allNotes[$ri][] = 'Tisseo : grille tarifaire appliquée';
                }
            }
            unset($row);
        }

        // ---------- Calcul final du TOTAL et écriture des règles appliquées ----------
        foreach ($rows as $ri => &$row) {
            $row[$col['REGLE_APPLIQUEE']] = implode(' | ', $allNotes[$ri]);

            $t = 0.0;
            foreach (self::AMOUNTS as $a) {
                $t += (float) $row[$col[$a]];
            }
            $row[$col['TOTAL']] = round($t, 2);
        }
        unset($row);

        $stats['lignes'] = count($rows);

        return ['header' => self::COLUMNS, 'rows' => $rows, 'stats' => $stats];
    }

    /** Formule Excel : SI(OU(CHERCHE(...))) sur « Catégorie Racco Logement ». */
    public static function categoryFromText(string $s): string
    {
        $has = fn (string $needle) => mb_stripos($s, $needle) !== false;

        if ($has('Aérien') || $has('AERIEN') || $has('AERO')) {
            return 'PBO aérien';
        }
        if ($has('Facade') || $has('façade')) {
            return 'PBO en façade';
        }
        if ($has('CHAMBRE') || $has('SOUTERRAIN')) {
            return 'PBO en chambre';
        }

        return 'PBO intérieure';
    }

    private static function findHeader(array $header, string $name): ?int
    {
        foreach ($header as $i => $h) {
            if (mb_strtolower(trim((string) $h)) === mb_strtolower($name)) {
                return $i;
            }
        }
        return null;
    }
}