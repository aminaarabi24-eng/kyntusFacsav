<?php

namespace App\Services;

use DateTimeInterface;
use RuntimeException;

/**
 * Facture B2B SAV : mêmes principes que FactureProcessor (SAV), à partir de 2 exports :
 *   1) "intervention"  : Id RDV | Département | FYT | Intitulé du Code de cloture | ...
 *   2) "validation_cr" : Intervention | FYT | Code Cloture | Nombre fibres | N° Commande | ... | Prestation | type dessete | ...
 *
 * Règles (dans l'ordre, la première qui matche gagne) :
 *   1. CODE_RESULTAT dans la liste "Non facturable"                  -> tout à 0, colonne "Non facturable" = 1
 *   2. Intitulé CC = "Problème d'accès PBO" ou "Problème d'accès PM" -> INSTALLATION 20 + DEPLACEMENT 30
 *   3. CODE_RESULTAT = RET1b ("Reprise RACC")                        -> type dessete : CHAMBRE 180 / AERIEN 250 / FACADE 218 / INTERIEUR 99
 *   4. CODE_RESULTAT = RET4a                                         -> INSTALLATION 20 + DEPLACEMENT 30
 *   5. Le reste ("facturable")                                       -> INSTALLATION 68 + SUPPORT 20
 */
class FactureB2bProcessor
{
    public const COLUMNS = [
        'CODE_INTER', 'NB_FIBRE', 'CODE_TECH', 'NOM_TECH', 'PRENOM_TECH', 'CODE_PARTENAIRE', 'REF_PARTENAIRE',
        'VILLE', 'CODE_POSTAL', 'DEPARTEMENT', 'MODELE_INTER', 'NOTES_DIAGNOSTICS', 'DATE_RDV', 'ETAT',
        'CODE_RESULTAT', 'CODE_RESULTAT_TIC', 'INTERNET_STATUS', 'PHONE_STATUS', 'TV_STATUS', 'PTO_INSTALLED',
        'CAT_RACC_LOGEMENT_REALISE', 'CAT_RACC_LOGEMENT_REALISE_TIC', 'TYPE_EMPLCT_PM_REALISE', 'NBR_CHAMBRE',
        'CHAMBRE_SC', 'SERVICE_SUPPLEMENTAIRE', 'LIBELLE', 'OI', 'ZTD_ZMD', 'GOULOTTES_EN_METRE',
        'PRIX_HT_GOULOTTE', 'ETH_EN_METRE', 'PRIX_HT_ETH',
        'INSTALLATION', 'MES', 'MATERIEL', 'SUPPORT', 'LOGISTIQUE', 'DEPLACEMENT', 'TOTAL',
        'Règles facturation ', 'Intitulé CC', 'Non facturable', 'type dessete',
    ];

    public const LIE_COLUMNS = [
        'CODE_INTER', 'CODE_PARTENAIRE', 'REF_PARTENAIRE', 'CODE_POSTAL', 'DEPARTEMENT', 'DATE_RV', 'ETAT',
        'CODE_CLOTURE', 'TYPE_INTER', 'CAT_RACC_LOGEMENT_REALISE', 'SERVICE_SUPPLEMENTAIRE',
        'INSTALLATION', 'SUPPORT', 'DEPLACEMENT', 'TOTAL', 'Règles facturation', 'Non facturable',
    ];

    public const AMOUNTS = ['INSTALLATION', 'MES', 'MATERIEL', 'SUPPORT', 'LOGISTIQUE', 'DEPLACEMENT'];

    /** colonne de sortie => colonne de l'export validation_cr */
    private const SOURCE = [
        'CODE_INTER'                => 'Intervention',
        'NB_FIBRE'                  => 'Nombre fibres',
        'CODE_TECH'                 => 'User ID',
        'CODE_PARTENAIRE'           => 'FYT',
        'REF_PARTENAIRE'            => 'N° Commande',
        'VILLE'                     => 'Ville',
        'CODE_POSTAL'               => 'Code postal',
        'DEPARTEMENT'               => 'Département',
        'MODELE_INTER'              => 'Prestation',
        'NOTES_DIAGNOSTICS'         => 'Commentaires CR',
        'DATE_RDV'                  => 'Date de validation',
        'ETAT'                      => 'Statut du RDV',
        'CODE_RESULTAT'             => 'Code Cloture',
        'CAT_RACC_LOGEMENT_REALISE' => 'Catégorie Racco Logement',
        'type dessete'              => 'type dessete',
    ];

    public const DEFAULT_CFG = [
        'non_facturable_codes' => ['SNR4h', 'SNR4e', 'SNR4f', 'INR1c', 'INR1b', 'INR1a', 'INR2c', 'SNR4i', 'INR2b', 'SNR4g', 'SNR5c'],
        'acces_intitules'      => ["Problème d'accès PBO", "Problème d'accès PM"],
        'ret1b_code'           => 'RET1b',
        'ret1b_prices'         => [],      // surcharge manuelle : ['EPS-0021529880' => 250.0]
        'price_aerien'         => 250.0,
        'price_facade'         => 218.0,
        'price_chambre'        => 180.0,
        'price_interieure'     => 99.0,
        'ret4a_code'           => 'RET4a',
        'ret4a_installation'   => 20.0,
        'ret4a_deplacement'    => 30.0,
        'acces_installation'   => 20.0,
        'acces_deplacement'    => 30.0,
        'default_installation' => 68.0,
        'default_support'      => 20.0,
    ];

    /**
     * @param array<int,array<int,mixed>> $validationRows   export validation_cr (ligne 0 = en-têtes)
     * @param array<int,array<int,mixed>> $interventionRows export intervention (ligne 0 = en-têtes)
     */
    public static function process(
        array $validationRows,
        array $interventionRows,
        array $unused = [],
        array $cfg = []
    ): array {
        $cfg = array_replace(self::DEFAULT_CFG, $cfg);

        // ---- en-têtes validation_cr
        $header = self::cleanHeader($validationRows[0] ?? []);
        $idx = [];
        foreach (self::SOURCE as $target => $srcName) {
            $idx[$target] = self::findHeader($header, $srcName);
        }
        if ($idx['CODE_INTER'] === null) {
            throw new RuntimeException("Colonne « Intervention » introuvable dans l'export validation_cr.");
        }
        if ($idx['CODE_RESULTAT'] === null) {
            throw new RuntimeException("Colonne « Code Cloture » introuvable dans l'export validation_cr.");
        }

        // ---- export intervention : Id RDV => Intitulé du Code de cloture
        $iHeader = self::cleanHeader($interventionRows[0] ?? []);
        $iId = self::findHeader($iHeader, 'Id RDV') ?? self::findHeader($iHeader, 'Intervention');
        $iCc = self::findHeader($iHeader, 'Intitulé du Code de cloture');
        if ($iId === null) {
            throw new RuntimeException("Colonne « Id RDV » introuvable dans l'export intervention.");
        }
        $ccMap = [];
        foreach (array_slice($interventionRows, 1) as $r) {
            $id = trim((string) ($r[$iId] ?? ''));
            if ($id !== '') {
                $ccMap[$id] = $iCc !== null ? trim((string) ($r[$iCc] ?? '')) : '';
            }
        }

        $accesIntitules = array_map(fn ($c) => mb_strtolower(trim((string) $c)), (array) $cfg['acces_intitules']);
        $nonFact = array_map(fn ($c) => strtoupper(trim((string) $c)), (array) $cfg['non_facturable_codes']);
        $col = array_flip(self::COLUMNS);
        $stats = [
            'lignes' => 0, 'non_facturable' => 0, 'reprise_racc' => 0, 'acces' => 0,
            'ret4a' => 0, 'facturable' => 0, 'sans_intitule' => 0, 'reprise_sans_type' => 0, 'total' => 0.0,
        ];

        $rows = [];
        $seen = [];

        foreach (array_slice($validationRows, 1) as $src) {
            $id = trim((string) ($src[$idx['CODE_INTER']] ?? ''));
            if ($id === '' || isset($seen[$id])) {
                continue; // ligne vide ou doublon
            }
            $seen[$id] = true;

            $row = array_fill(0, count(self::COLUMNS), '');
            foreach (self::SOURCE as $target => $_) {
                $i = $idx[$target];
                $row[$col[$target]] = $i !== null ? ($src[$i] ?? '') : '';
            }
            $row[$col['CODE_INTER']]        = $id;
            $row[$col['DATE_RDV']]          = self::formatDate($row[$col['DATE_RDV']]);
            $row[$col['NOTES_DIAGNOSTICS']] = self::cleanNote($row[$col['NOTES_DIAGNOSTICS']]);
            $row[$col['NB_FIBRE']]          = (string) $row[$col['NB_FIBRE']];

            $row[$col['INTERNET_STATUS']] = 'NOK';
            $row[$col['PHONE_STATUS']]    = 'NOK';
            $row[$col['TV_STATUS']]       = 'NOK';

            $code      = trim((string) $row[$col['CODE_RESULTAT']]);
            $codeUpper = strtoupper($code);
            $row[$col['CODE_RESULTAT']] = $code;

            $cc = $ccMap[$id] ?? '';
            if ($cc === '') {
                $stats['sans_intitule']++;
            }
            $row[$col['Intitulé CC']] = $cc;

            foreach (self::AMOUNTS as $a) {
                $row[$col[$a]] = 0.0;
            }

            $nonFacturable = 0;

            if ($codeUpper !== '' && in_array($codeUpper, $nonFact, true)) {
                $rule = 'Non facturable';
                $nonFacturable = 1;
                $stats['non_facturable']++;
            } elseif (in_array(mb_strtolower($cc), $accesIntitules, true)) {
                $rule = "Problème d'accès";
                $row[$col['INSTALLATION']] = (float) $cfg['acces_installation'];
                $row[$col['DEPLACEMENT']]  = (float) $cfg['acces_deplacement'];
                $stats['acces']++;
            } elseif ($code !== '' && strcasecmp($code, (string) $cfg['ret1b_code']) === 0) {
                $rule = 'Reprise RACC';
                // prix selon "type dessete" (CHAMBRE / AERIEN / FACADE / INTERIEUR) ; vide ou inconnu => 0 (à compléter)
                $price = self::reprisePrice((string) $row[$col['type dessete']], $cfg);
                $row[$col['INSTALLATION']] = (float) ($cfg['ret1b_prices'][$id] ?? ($price ?? 0.0));
                if ($price === null && !isset($cfg['ret1b_prices'][$id])) {
                    $stats['reprise_sans_type']++;
                }
                $stats['reprise_racc']++;
            } elseif ($code !== '' && strcasecmp($code, (string) $cfg['ret4a_code']) === 0) {
                $rule = 'RET4a';
                $row[$col['INSTALLATION']] = (float) $cfg['ret4a_installation'];
                $row[$col['DEPLACEMENT']]  = (float) $cfg['ret4a_deplacement'];
                $stats['ret4a']++;
            } else {
                $rule = 'facturable';
                $row[$col['INSTALLATION']] = (float) $cfg['default_installation'];
                $row[$col['SUPPORT']]      = (float) $cfg['default_support'];
                $stats['facturable']++;
            }

            $row[$col['Règles facturation ']] = $rule;
            $row[$col['Non facturable']]      = $nonFacturable;

            $t = 0.0;
            foreach (self::AMOUNTS as $a) {
                $t += (float) $row[$col[$a]];
            }
            $row[$col['TOTAL']] = round($t, 2);
            $stats['total'] += $t;

            $rows[] = $row;
        }

        $stats['lignes'] = count($rows);
        $stats['total']  = round($stats['total'], 2);

        // tri par CODE_PARTENAIRE, puis séparation LIE / WSF
        usort($rows, fn ($a, $b) => [$a[$col['CODE_PARTENAIRE']], $a[0]] <=> [$b[$col['CODE_PARTENAIRE']], $b[0]]);

        $lie = [];
        $wsf = [];
        $autres = [];
        foreach ($rows as $r) {
            $p = strtoupper((string) $r[$col['CODE_PARTENAIRE']]);
            if (str_starts_with($p, 'LIE')) {
                $lie[] = self::toLieRow($r, $col);
            } elseif (str_starts_with($p, 'WSF')) {
                $wsf[] = self::toWsfRow($r, $col);
            } else {
                $autres[] = self::toWsfRow($r, $col);
            }
        }
        $stats['lie'] = count($lie);
        $stats['wsf'] = count($wsf);
        $stats['autres'] = count($autres);

        $wsfHeader = array_merge(array_slice(self::COLUMNS, 0, 40), ['Règles facturation', 'Non facturable']);

        return [
            'lie'    => ['header' => self::LIE_COLUMNS, 'rows' => $lie],
            'wsf'    => ['header' => $wsfHeader, 'rows' => $wsf],
            'autres' => ['header' => $wsfHeader, 'rows' => $autres],
            'stats'  => $stats,
        ];
    }

    /** Onglet LIE : INSTALLATION / SUPPORT / DEPLACEMENT séparés (68 + 20, ou 20 + 30). */
    private static function toLieRow(array $r, array $col): array
    {
        $reprise = $r[$col['Règles facturation ']] === 'Reprise RACC';
        // pour une reprise RACC : type de desserte saisi dans l'export (CHAMBRE / AERIEN / FACADE / INTERIEUR)
        $cat = $reprise && trim((string) $r[$col['type dessete']]) !== '' ? strtoupper(trim((string) $r[$col['type dessete']])) : null;

        return [
            $r[$col['CODE_INTER']], $r[$col['CODE_PARTENAIRE']], $r[$col['REF_PARTENAIRE']],
            self::intOrRaw($r[$col['CODE_POSTAL']]), self::intOrRaw($r[$col['DEPARTEMENT']]),
            $r[$col['DATE_RDV']], $r[$col['ETAT']], $r[$col['CODE_RESULTAT']],
            $reprise ? 'SAV REPRISE RACC' : 'SAV STD', $cat, null,
            $r[$col['INSTALLATION']], $r[$col['SUPPORT']], $r[$col['DEPLACEMENT']], $r[$col['TOTAL']],
            $r[$col['Règles facturation ']],
            (int) $r[$col['Non facturable']],
        ];
    }

    /** Onglet WSF : 40 colonnes ; facturable = INSTALLATION 88 (68 + 20 regroupés) ; accès / RET4a = DEPLACEMENT 50. */
    private static function toWsfRow(array $r, array $col): array
    {
        $rule  = $r[$col['Règles facturation ']];
        $total = (float) $r[$col['TOTAL']];
        $out   = array_slice($r, 0, 40);

        foreach (self::AMOUNTS as $a) {
            $out[$col[$a]] = 0;
        }
        if ($rule === 'RET4a' || $rule === "Problème d'accès") {
            $out[$col['DEPLACEMENT']] = $total;
        } else {
            $out[$col['INSTALLATION']] = $total;
        }
        foreach (['GOULOTTES_EN_METRE', 'PRIX_HT_GOULOTTE', 'ETH_EN_METRE', 'PRIX_HT_ETH'] as $z) {
            $out[$col[$z]] = 0;
        }
        foreach (['NOM_TECH', 'PRENOM_TECH', 'CODE_RESULTAT_TIC', 'PTO_INSTALLED', 'CAT_RACC_LOGEMENT_REALISE_TIC',
                  'TYPE_EMPLCT_PM_REALISE', 'NBR_CHAMBRE', 'CHAMBRE_SC', 'SERVICE_SUPPLEMENTAIRE', 'LIBELLE', 'OI', 'ZTD_ZMD'] as $e) {
            $out[$col[$e]] = null;
        }
        $out[$col['NB_FIBRE']]    = self::intOrRaw($out[$col['NB_FIBRE']]);
        $out[$col['CODE_POSTAL']] = self::intOrRaw($out[$col['CODE_POSTAL']]);
        $out[$col['DEPARTEMENT']] = self::intOrRaw($out[$col['DEPARTEMENT']]);
        $out[$col['TOTAL']]       = $total;
        if (trim((string) $out[$col['NOTES_DIAGNOSTICS']]) === '') {
            $out[$col['NOTES_DIAGNOSTICS']] = null;
        }
        $out[40] = $rule;                            // Règles facturation
        $out[41] = (int) $r[$col['Non facturable']]; // Non facturable : 1 = non facturable, 0 = le reste

        return $out;
    }

    private static function intOrRaw(mixed $v): mixed
    {
        return ctype_digit((string) $v) && (string) $v !== '' ? (int) $v : $v;
    }

    /** Prix "Reprise RACC" d'après la colonne "type dessete" ; null si vide ou inconnu. */
    private static function reprisePrice(string $type, array $cfg): ?float
    {
        $t = strtoupper(trim(strtr($type, ['é' => 'e', 'É' => 'E', 'è' => 'e', 'ç' => 'c', 'Ç' => 'C'])));

        return match (true) {
            str_contains($t, 'CHAMBRE')   => (float) $cfg['price_chambre'],
            str_contains($t, 'AERIEN')    => (float) $cfg['price_aerien'],
            str_contains($t, 'FACADE')    => (float) $cfg['price_facade'],
            str_contains($t, 'INTERIEUR') => (float) $cfg['price_interieure'],
            default                       => null,
        };
    }

    private static function cleanHeader(array $row): array
    {
        return array_map(
            fn ($v) => trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $v)),
            $row
        );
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

    /** Date -> 'Y-m-d' (DateTime, n° de série Excel, 'Y-m-d H:i:s' ou 'd/m/Y H:i') */
    private static function formatDate(mixed $v): string
    {
        if ($v instanceof DateTimeInterface) {
            return $v->format('Y-m-d');
        }
        if (is_int($v) || is_float($v) || (is_string($v) && is_numeric($v))) {
            $days = (int) floor((float) $v);
            return gmdate('Y-m-d', ($days - 25569) * 86400);
        }
        $s = trim((string) $v);
        if ($s === '') {
            return '';
        }
        foreach (['d/m/Y H:i:s', 'd/m/Y H:i', 'd/m/Y', 'Y-m-d H:i:s', 'Y-m-d'] as $fmt) {
            $d = \DateTime::createFromFormat($fmt, $s);
            if ($d !== false) {
                return $d->format('Y-m-d');
            }
        }
        $ts = strtotime($s);
        return $ts ? date('Y-m-d', $ts) : $s;
    }

    /** ' - / ( ) remplacés par des espaces */
    private static function cleanNote(mixed $v): string
    {
        $s = (string) $v;
        if (trim($s) === '') {
            return '';
        }
        return preg_replace('/[\'\-\/()]/u', ' ', $s);
    }
}