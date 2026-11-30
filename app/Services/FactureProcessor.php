<?php
 
namespace App\Services;
 
use RuntimeException;
 
class FactureProcessor
{
    public const COLUMNS = [
        'CODE_INTER', 'CODE_TECH', 'CODE_PARTENAIRE', 'REF_PARTENAIRE', 'CODE_POSTAL', 'DEPARTEMENT',
        'MODELE_INTER', 'DATE_RDV', 'ETAT', 'CODE_RESULTAT', 'CAT_RACC_LOGEMENT_REALISE',
        'INSTALLATION', 'MES', 'MATERIEL', 'SUPPORT', 'LOGISTIQUE', 'DEPLACEMENT', 'TOTAL',
        'Non Facturable', 'SAV MC', 'PBO_PHOTO_NACELLE', 'REGLE_APPLIQUEE',
    ];
 
    public const AMOUNTS = ['INSTALLATION', 'MES', 'MATERIEL', 'SUPPORT', 'LOGISTIQUE', 'DEPLACEMENT'];
 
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
 
    private const RET4A_CODE = 'RET4a';
    private const RET4A_SAV_ISC = 'SAV ISC';
    private const RET4A_DEPL_SAV_ISC = 30.0;
    private const RET4A_DEPL_AUTRE = 49.0;
 
    private const CATEGORY = 'Catégorie Racco Logement';
    private const TYPOLOGY = 'Typologie PBO-PTO déclarée par le technicien';
 
    public static function process(
        array $primaryRows,
        array $iscMap,
        array $gtiMap,
        array $savMap,
        array $thirdMap,
        array $cfg,
        string $mode = 'kyntus'
    ): array {
        $header = array_map(
            fn ($v) => trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $v)),
            $primaryRows[0] ?? []
        );
 
        $idx = [];
        foreach (array_merge(array_values(self::SOURCE), [self::CATEGORY, self::TYPOLOGY]) as $name) {
            $idx[$name] = self::findHeader($header, $name);
        }
 
        if ($idx['Intervention'] === null) {
            foreach (['Id RDV', 'CODE_INTER', 'idIntervention'] as $alias) {
                $found = self::findHeader($header, $alias);
                if ($found !== null) {
                    $idx['Intervention'] = $found;
                    break;
                }
            }
        }
 
        if ($idx['Intervention'] === null) {
            throw new RuntimeException("Colonne « Intervention » (ou « Id RDV ») introuvable dans l'export 1.");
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
                $srcIdx = $idx[$srcName];
                $row[$col[$target]] = $srcIdx !== null ? ($src[$srcIdx] ?? '') : '';
            }
            $row[$col['CODE_INTER']] = $id;
 
            $code = trim((string) $row[$col['CODE_RESULTAT']]);
            $codeUpper = strtoupper($code);
            $row[$col['CODE_RESULTAT']] = $code;
 
            $catRaw = $idx[self::CATEGORY] !== null ? (string) ($src[$idx[self::CATEGORY]] ?? '') : '';
            $label = self::categoryFromText($catRaw);
            $isRet1b = strcasecmp($code, (string) ($cfg['ret1b_code'] ?? 'RET1b')) === 0;
 
            if ($isRet1b && $idx[self::TYPOLOGY] !== null) {
                $typo = strtoupper(trim((string) ($src[$idx[self::TYPOLOGY]] ?? '')));
                if (isset($typoMap[$typo])) {
                    $label = $typoMap[$typo];
                }
            }
            $row[$col['CAT_RACC_LOGEMENT_REALISE']] = $label;
 
            foreach (self::AMOUNTS as $a) {
                $row[$col[$a]] = 0.0;
            }
            $row[$col['TOTAL']] = 0.0;
 
            $isNonFacturable = $codeUpper !== '' && in_array($codeUpper, $nonFact, true);
            $row[$col['Non Facturable']] = $isNonFacturable ? $code : '#N/A';
            $row[$col['SAV MC']] = array_key_exists($id, $savMap) ? $savMap[$id] : '#N/A';
 
            $pbo = $thirdMap[$id] ?? '#N/A';
            $row[$col['PBO_PHOTO_NACELLE']] = (trim((string) $pbo) === '') ? '#N/A' : $pbo;
 
            $notes = [];
            $hasPreviousRule = false;
 
            if ($codeUpper !== '' && in_array($codeUpper, $nokCodes, true)) {
                $d = (float) ($cfg['nok_depl'] ?? 49);
                $row[$col['INSTALLATION']] = 0.0;
                $row[$col['DEPLACEMENT']] = $d;
                $notes[] = "1. Code Clôture ($code) → INSTA 0, DEPL " . $n($d);
                $stats['nok_inr']++;
                $hasPreviousRule = true;
            }
 
            if ($isRet1b) {
                $row[$col['INSTALLATION']] = $priceByLabel[$label];
                $notes[] = "2. Ret1b ($label) → INSTA " . $n($priceByLabel[$label]);
                $stats['ret1b']++;
                $hasPreviousRule = true;
            }
 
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
 
            $ret4aCode = (string) ($cfg['ret4a_code'] ?? self::RET4A_CODE);
            if ($code !== '' && strcasecmp($code, $ret4aCode) === 0) {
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
 
            if (!$hasPreviousRule) {
                $defInst = (float) ($cfg['default_installation'] ?? 68);
                $row[$col['INSTALLATION']] = $defInst;
                $notes[] = "5. SAV STD (le reste) → INSTA " . $n($defInst);
                $stats['defaut']++;
            }
 
            if (isset($gtiMap[$id])) {
                $supp = (float) ($cfg['gti_support'] ?? 75);
                $row[$col['SUPPORT']] = $supp;
                $notes[] = "6. Export GTI → SUPPORT " . $n($supp);
                $stats['gti']++;
            }
 
            if ($isNonFacturable) {
                foreach (self::AMOUNTS as $a) {
                    $row[$col[$a]] = 0.0;
                }
                $notes[] = "7. Non Facturable ($code) → TOUT = 0";
                $stats['non_facturable']++;
            }
 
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