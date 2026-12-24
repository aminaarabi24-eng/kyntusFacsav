<?php

namespace App\Services;

use RuntimeException;

/**
 * Catégorie « SAV Groupé Bundle » : une intervention payée sans déplacement est Validée
 * si une AUTRE intervention du même Bundle ID a été payée avec déplacement, sinon Contestable.
 *
 * Les montants « payé avec déplacement », les regex, les options et les messages sont
 * lus depuis FactureSettings (page Paramétrage des factures -> onglet ID BUNDLE).
 * Les valeurs par défaut ci-dessous restent utilisées si rien n'est modifié en base.
 *
 * Les saisies manuelles rapides (page Garanties) sont enregistrées dans
 * storage/app/garantie_manual/paid.json (hors du dossier storage/app/garantie nettoyé toutes les 24 h).
 */
class GarantieBundle
{
    public const TITLE = 'SAV Groupé Bundle';

    private const RDV_ID = '/^(LOR|EPS)-\d{6,}[A-Z]?$/i';
    private const BUNDLE_ID = '/^08p[a-z0-9]{12,15}$/i';
    private const PERIODE_ID = '/^\d{4}-M\d{1,2}$/i';
    private const SAMPLE = 500; // lignes examinées pour reconnaître les colonnes

    private const MSG_NO_BUNDLE = "Contestable — Cette intervention n'est associée à aucun Bundle ID.";
    private const MSG_CONTESTABLE = 'Contestable - Aucune intervention avec le meme bundle id payé avec Déplacement';
    private const MSG_VALIDE = 'Validé - {link} avec le meme bundle id payé avec Déjà payé avec Déplacement';

    /** Montants « payé avec déplacement » par défaut (repris de la formule FILTER du classeur). */
    public const MONTANTS_DEPLACEMENT = [
        10.78, 13.6, 14.08, 16.5, 18.59, 19.8, 30, 49, 50, 53.9, 67, 68, 70, 70.4, 77.05, 80.5, 86, 89,
        92.93, 93.25, 98.9, 99, 102.3, 102.35, 108, 110, 110.4, 111, 113, 113.41, 124.2, 127.65, 139.7,
        143, 147.93, 178.73, 180, 187.61, 188, 188.1, 196.2, 199.21, 218, 220, 221, 225.5, 233.73, 250,
        250.7, 254.15, 264.53, 265.8, 273, 275.27, 276, 282, 285.01, 293, 297.48, 303, 306, 313.95, 317.4,
        319.53, 325, 328.22, 348.45, 351.6, 351.9, 352, 361.07, 383.28, 437.8, 446.87, 469.08, 477.61,
        523.6, 545.65, 580, 759, 844.8, 930.6, 1089, 1174.8, 1260.6,
    ];

    /** Configuration effective (valeurs par défaut + modifications de FactureSettings). */
    private static function cfg(): array
    {
        $s = [];
        try {
            $s = FactureSettings::all();
        } catch (\Throwable $e) {$s = [];
        }

        $montants = (!empty($s['bundle_montants_deplacement']) && is_array($s['bundle_montants_deplacement']))
            ? $s['bundle_montants_deplacement']
            : self::MONTANTS_DEPLACEMENT;

        $titre = trim((string) ($s['bundle_titre'] ?? ''));$msgNoBundle = trim((string) ($s['bundle_msg_no_bundle'] ?? ''));$msgContestable = trim((string) ($s['bundle_msg_contestable'] ?? ''));$msgValide = trim((string) ($s['bundle_msg_valide'] ?? ''));$sample = isset($s['bundle_sample_rows']) && is_numeric($s['bundle_sample_rows'])
            ? max(10, (int) round((float) $s['bundle_sample_rows']))
            : self::SAMPLE;

        return [
            'title' => $titre !== '' ?$titre : self::TITLE,
            'rdv_regex' => self::safeRegex($s['bundle_rdv_regex'] ?? null, self::RDV_ID),
            'bundle_regex' => self::safeRegex($s['bundle_id_regex'] ?? null, self::BUNDLE_ID),
            'periode_regex' => self::safeRegex($s['bundle_periode_regex'] ?? null, self::PERIODE_ID),
            'sample' => $sample,
            'montants' => $montants,
            'exclude_self' => array_key_exists('bundle_exclude_self', $s) ? (bool)$s['bundle_exclude_self'] : true,
            'manual_override' => array_key_exists('bundle_manual_override', $s) ? (bool)$s['bundle_manual_override'] : false,
            'msg_no_bundle' => $msgNoBundle !== '' ?$msgNoBundle : self::MSG_NO_BUNDLE,
            'msg_contestable' => $msgContestable !== '' ?$msgContestable : self::MSG_CONTESTABLE,
            'msg_valide' => $msgValide !== '' ?$msgValide : self::MSG_VALIDE,
            'paiements' => is_array($s['bundle_paiements'] ?? null) ? $s['bundle_paiements'] : [],
        ];
    }

    private static function safeRegex(mixed $pattern, string$fallback): string
    {
        $p = is_string($pattern) ? trim($pattern) : '';

        return ($p !== '' && @preg_match($p, '') !== false) ? $p :$fallback;
    }

    private static function manualDir(): string
    {
        return storage_path('app/garantie_manual');
    }

    private static function manualPath(): string
    {
        return self::manualDir() . '/paid.json';
    }

    /** Charge les paiements saisis manuellement (conservés entre les imports). */
    public static function loadManual(): array
    {
        $path = self::manualPath();
        if (!is_file($path)) {
            return [];
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        if (!is_array($decoded)) {
            return [];
        }

        $rdvRegex = self::cfg()['rdv_regex'];$out = [];
        foreach ($decoded as $id =>$entry) {
            $normId = mb_strtoupper(trim((string)$id));
            if (
                preg_match($rdvRegex, $normId) === 1 && is_array($entry)
                && isset($entry['mt'])
                && is_numeric($entry['mt'])
            ) {
                $out[$normId] = [
                    'mt' => (float) $entry['mt'],
                    'periode' => trim((string) ($entry['periode'] ?? '')),
                ];
            }
        }

        return $out;
    }

    /**
     * Enregistre uniquement les lignes où un MT est saisi.
     * Les lignes laissées vides ne sont pas modifiées et restent « Introuvable ».
     *
     * @return array{saved: int, invalid: array<int, string>}
     */
    public static function saveManual(array $entries): array
    {
        $dir = self::manualDir();
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $lockFp = @fopen($dir . '/paid.lock', 'c');
        if ($lockFp) {
            flock($lockFp, LOCK_EX);
        }

        try {
            $rdvRegex = self::cfg()['rdv_regex'];
            $current = self::loadManual();$saved = 0;
            $invalid = [];

            foreach ($entries as $rawId =>$row) {
                $id = mb_strtoupper(trim((string)$rawId));
                if (preg_match($rdvRegex, $id) !== 1 || !is_array($row)) {
                    continue;
                }

                $rawMt = is_scalar($row['mt'] ?? null) ? trim((string) $row['mt']) : '';
                if ($rawMt === '') {
                    continue; // laissé vide -> reste Introuvable
                }

                $mt = self::amount($rawMt);
                if (!is_numeric($mt) || (float)$mt < 0) {
                    $invalid[] =$id;
                    continue;
                }

                $periode = is_scalar($row['periode'] ?? null) ? trim((string) $row['periode']) : '';
                $current[$id] = [
                    'mt' => (float) $mt,
                    'periode' => $periode,
                ];
                $saved++;
            }

            if ($saved > 0) {
                ksort($current);
                file_put_contents(
                    self::manualPath(),
                    json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
                    LOCK_EX
                );
            }

            return ['saved' => $saved, 'invalid' =>$invalid];
        } finally {
            if ($lockFp) {
                flock($lockFp, LOCK_UN);
                fclose($lockFp);
            }
        }
    }

    /** @return array{sheet: array, stat: array, raw: array, introuvables: array}|null null si le classeur ne contient pas de données bundle. */
    public static function process(string $path): ?array
    {
        $cfg = self::cfg();$data = self::read($path,$cfg);
        if ($data === null) {
            return null;
        }
        [$check,$all, $paid] =$data;

        return self::evaluate($check, $all,$paid);
    }

    /**
     * Calcule les verdicts SAV Groupé Bundle à partir des données Excel brutes
     * complétées par paid.json et par les paramètres FactureSettings.
     *
     * @return array{sheet: array, stat: array, raw: array, introuvables: array}
     */
    public static function evaluate(array $check, array $all, array $paid): array
    {
        $cfg = self::cfg();
        $override = $cfg['manual_override'];
        $excludeSelf = $cfg['exclude_self'];

        $excelPaidKeys = array_fill_keys(array_keys($paid), true);
        $effectivePaid = $paid;

        // 1) Saisies rapides depuis la page Garanties (paid.json)
        foreach (self::loadManual() as $mId => $entry) {
            if ($override || !isset($excelPaidKeys[$mId])) {
                $effectivePaid[$mId] = [
                    'mt' => (float) $entry['mt'],
                    'periode' => $entry['periode'] !== '' ? $entry['periode'] : 'Manuel',
                ];
            }
        }

        // 2) Paiements & exceptions paramétrés dans l'admin (onglet ID BUNDLE)
        $manualBundles = [];
        foreach ($cfg['paiements'] as $row) {
            if (!is_array($row) || !isset($row['mt']) || !is_numeric($row['mt'])) {
                continue;
            }
            $mMt = (float) $row['mt'];
            if ($mMt < 0) {
                continue;
            }
            $mPer = trim((string) ($row['periode'] ?? ''));
            $mEps = mb_strtoupper(trim((string) ($row['eps'] ?? '')));
            $mBundle = mb_strtoupper(trim((string) ($row['bundle'] ?? '')));

            if ($mEps !== '' && ($override || !isset($excelPaidKeys[$mEps]))) {
                $effectivePaid[$mEps] = [
                    'mt' => $mMt,
                    'periode' => $mPer !== '' ? $mPer : 'Paramétrage',
                ];
            }

            if ($mBundle !== '') {
                $manualBundles[$mBundle][] = [
                    'eps' => $mEps,
                    'mt' => $mMt,
                    'periode' => $mPer,
                ];
            }
        }

        $deplacement = [];
        foreach ($cfg['montants'] as $m) {
            if (is_numeric($m)) {
                $deplacement[self::money($m)] = true;
            }
        }

        // Toutes les interventions de chaque bundle (ordre du fichier), et détails par Id RDV.
        $byBundle = [];
        $infos = [];
        foreach ($all as [$bundle, $id, $type, $st, $debut]) {
            $infos[$id] ??= [$st, $debut];
            if ($bundle !== '') {
                $byBundle[$bundle][$id] ??= [$id, $type];
            }
        }

        usort($check, fn ($a, $b) => strcasecmp($a[0], $b[0])); // « ID BUNDLE A-Z »

        // Titre selon la typologie dominante des interventions à vérifier : RACC > SAV => « RACC Groupé »
        $nRacc = 0;
        $nSav = 0;
        foreach ($check as $line) {
            $t = (string) ($line[2] ?? '');
            if (stripos($t, 'racc') !== false) {
                $nRacc++;
            } elseif (stripos($t, 'sav') !== false) {
                $nSav++;
            }
        }
        if ($nRacc > $nSav) {
            $cfg['title'] = preg_replace('/\bSAV\b/u', 'RACC', $cfg['title']);
        }

        // Un groupe par bundle ; le 2e, 3e… intervention vérifiée d'un même bundle
        // répète le groupe à la suite, comme dans le classeur de référence.
        $passes = [];
        $rang = [];
        foreach ($check as $line) {
            $key = $line[0] !== '' ? $line[0] : '#' . $line[1];
            $n = $rang[$key] ?? 0;
            $rang[$key] = $n + 1;
            $passes[$n][] = $line;
        }

        $verifiees = [];
        foreach ($check as [$bundle, $id]) {
            $verifiees[$bundle][$id] = true;
        }

        $rows = [];
        $kinds = [];
        $etats = [];
        $introuvables = [];
        $stat = ['title' => $cfg['title'], 'total' => 0, 'valide' => 0, 'contestable' => 0, 'sans_lien' => 0, 'introuvable' => 0];

        foreach ($passes as $pass) {
            foreach ($pass as [$bundle, $id, $type]) {
                $groupe = $byBundle[$bundle] ?? [];
                $groupe[$id] ??= [$id, $type];

                // Une intervention du bundle (autre que $id si exclude_self = Oui) payée avec déplacement ?
                $link = null;
                foreach ($byBundle[$bundle] ?? [] as [$other]) {
                    if ($excludeSelf && $other === $id) {
                        continue;
                    }
                    $mt = $effectivePaid[$other]['mt'] ?? null;
                    if ($mt !== null && isset($deplacement[self::money($mt)])) {
                        $link = $other;
                        break;
                    }
                }

                // Exception directe par ID BUNDLE (si définie dans le Paramétrage admin)
                $normBundle = mb_strtoupper(trim($bundle));
                if ($normBundle !== '' && $link === null && isset($manualBundles[$normBundle])) {
                    foreach ($manualBundles[$normBundle] as $mb) {
                        if ($excludeSelf && $mb['eps'] !== '' && $mb['eps'] === $id) {
                            continue;
                        }
                        if (isset($deplacement[self::money($mb['mt'])])) {
                            $link = $mb['eps'] !== ''
                                ? $mb['eps']
                                : 'Paramétrage (' . self::money($mb['mt']) . '€' . ($mb['periode'] !== '' ? ' · ' . $mb['periode'] : '') . ')';
                            break;
                        }
                    }
                }

                if ($bundle === '') {
                    $comment = $cfg['msg_no_bundle'];
                } elseif ($link === null) {
                    $comment = $cfg['msg_contestable'];
                } else {
                    $comment = str_replace('{link}', (string) $link, $cfg['msg_valide']);
                }

                $kind = $link === null ? 'c' : 'v';
                $stat['total']++;
                $stat[$kind === 'v' ? 'valide' : 'contestable']++;
                $stat['sans_lien'] += $link === null ? 1 : 0;
                $stat['introuvable'] += isset($effectivePaid[$id]) ? 0 : 1;
                $etats[$id] = $comment;

                // Les interventions à vérifier en dernier (l'intervention payée apparaît en premier).
                $lignes = array_values($groupe);
                usort($lignes, fn ($a, $b) => isset($verifiees[$bundle][$a[0]]) <=> isset($verifiees[$bundle][$b[0]]));

                foreach ($lignes as $k => [$rdv, $typo]) {
                    if (!isset($effectivePaid[$rdv])) {
                        if (!isset($introuvables[$rdv])) {
                            $introuvables[$rdv] = [
                                'id' => $rdv,
                                'bundle' => $bundle,
                                'typologie' => $typo,
                            ];
                        } elseif ($bundle !== '' && !str_contains($introuvables[$rdv]['bundle'], $bundle)) {
                            $introuvables[$rdv]['bundle'] .= ', ' . $bundle;
                        }
                    }

                    $premiere = $k === 0;
                    $rows[] = [
                        // Intervention vérifiée
                        $premiere ? ($effectivePaid[$id]['periode'] ?? 'Introuvable') : null,
                        $premiere ? $id : null,
                        $premiere ? $type : null,
                        $premiere ? ($effectivePaid[$id]['mt'] ?? 'Introuvable') : null,
                        $premiere ? $bundle : null,
                        $premiere ? $comment : null,
                        $effectivePaid[$rdv]['periode'] ?? 'Introuvable',
                        $rdv,
                        $typo,
                        $effectivePaid[$rdv]['mt'] ?? 'Introuvable',
                        $premiere ? ($infos[$id][0] ?? '0') : null,
                        $premiere ? ($infos[$id][1] ?? null) : null,
                        $infos[$rdv][0] ?? '0',
                        $infos[$rdv][1] ?? null,
                    ];
                    $kinds[] = $kind;
                }
            }
        }

        return [
            'sheet' => [
                'title'  => $cfg['title'],
                'header' => ['Période', 'Id RDV', 'Typologie RDV', 'MT', 'ID BUNDLE', 'Commentaire', 'Période', 'Id RDV', 'Typologie RDV', 'MT', 'Sous traitant', 'Début INTER', 'Sous traitant', 'Début INTER'],
                'nBase'  => 6,
                'nLink'  => 4,
                'rows'   => $rows,
                'kinds'  => $kinds,
                'bundle' => true,
                'etats'  => $etats,
            ],
            'stat' => $stat,
            'raw' => ['check' => $check, 'all' => $all, 'paid' => $paid],
            'introuvables' => array_values($introuvables),
        ];
    }

    /**
     * Position de la première colonne des données bundle, pour les écarter avant la
     * lecture des 7 catégories. null si la feuille n'en contient pas.
     */
    public static function firstColumn(array $rows): ?int
    {
        $cfg = self::cfg();
        $found = self::detect(array_slice($rows, 0, $cfg['sample']), $cfg);
        if ($found !== null) {
            return min($found['check'], $found['all'], $found['base']);
        }

        // Blocs préparés mais encore vides : on se fie aux titres.
        foreach (array_slice($rows, 0, 5) as $row) {
            $h = array_map(fn ($x) => is_scalar($x) ? mb_strtolower(trim((string) $x)) : '', $row);
            foreach ($h as $i => $x) {
                if (str_starts_with($x, 'id bundle') && str_starts_with($h[$i + 1] ?? '', 'id rdv')) {
                    return $i;
                }
            }
        }

        return null;
    }

    /** @return array{check: int, all: int, base: int}|null colonnes de départ, d'après le contenu. */
    private static function detect(array $rows, array $cfg): ?array
    {
        $pairs = [];
        $dated = [];
        $bases = [];
        $cands = [];
        foreach ($rows as $v) {
            foreach ($v as $c => $x) {
                if (!is_string($x) || $x === '') {
                    continue;
                }
                $x = trim($x);
                if (preg_match($cfg['bundle_regex'], $x) && self::isRdv($v[$c + 1] ?? null, $cfg['rdv_regex'])) {
                    $pairs[$c] = true;
                    if (self::isDate($v[$c + 4] ?? null)) {
                        $dated[$c] = true;
                    }
                } elseif (
                    self::isRdv($x, $cfg['rdv_regex'])
                    && is_numeric(self::amount($v[$c + 1] ?? null))
                    && preg_match($cfg['periode_regex'], self::text($v[$c + 2] ?? null))
                ) {
                    $bases[$c] = true;
                } elseif (self::isRdv($x, $cfg['rdv_regex']) && self::isName($v[$c + 1] ?? null, $cfg['periode_regex'])) {
                    $cands[$c] = ($cands[$c] ?? 0) + 1; // candidat : « EPS | Sous traitant »
                }
            }
        }

        ksort($pairs);
        ksort($bases);
        $check = array_key_first(array_diff_key($pairs, $dated));
        $all = array_key_first($dated);
        if ($all === null && count($pairs) > 1) { // aucune date : bloc de gauche puis bloc de droite
            [$check, $all] = array_keys($pairs);
        }
        if ($check === null || $all === null || !$bases) {
            return null;
        }

        // Tableau d'appoint « EPS | Sous traitant » : toute colonne EPS suivie d'un nom, hors blocs déjà connus
        foreach (array_keys($pairs) as $p) {
            unset($cands[$p + 1]);
        }
        foreach (array_keys($bases) as $b) {
            unset($cands[$b]);
        }
        arsort($cands);

        return ['check' => $check, 'all' => $all, 'base' => array_key_first($bases), 'st' => array_key_first($cands)];
    }

    /** Texte non vide qui n'est ni un nombre, ni une date, ni une période. */
    private static function isName($v, string $periodeRegex): bool
    {
        if (!is_string($v)) {
            return false;
        }
        $v = trim($v);

        return $v !== '' && !is_numeric(self::amount($v)) && !self::isDate($v) && preg_match($periodeRegex, $v) !== 1;
    }

    private static function isRdv($v, string $rdvRegex): bool
    {
        return is_string($v) && preg_match($rdvRegex, trim($v)) === 1;
    }

    private static function isDate($v): bool
    {
        if ($v instanceof \DateTimeInterface) {
            return true;
        }
        if (is_numeric($v)) {
            return $v > 30000 && $v < 80000; // date Excel
        }

        return is_string($v) && preg_match('#^(\d{4}-\d{2}-\d{2}|\d{2}/\d{2}/\d{4})#', trim($v)) === 1;
    }

    private static function amount($v): string
    {
        return str_replace([',', ' ', '€', "\u{00A0}"], ['.', '', '', ''], self::text($v));
    }

    /** @return array{0: array, 1: array, 2: array}|null à vérifier, interventions des bundles, base de paiement */
    private static function read(string $path, array $cfg): ?array
    {
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('SAV Groupé : fichier Excel illisible.', 1001);
        }
        $names = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            if (preg_match('#^xl/worksheets/[^/]+\.xml$#', (string) $zip->getNameIndex($i))) {
                $names[] = $zip->getNameIndex($i);
            }
        }
        natsort($names);
        $strings = self::sharedStrings($zip);
        $zip->close();

        foreach ($names as $name) {
            $cols = null;
            $buffer = [];
            $check = $all = $paid = [];

            $stMap = [];

            $add = function (array $v) use (&$cols, &$check, &$all, &$paid, &$stMap, $cfg) {
                foreach (['check', 'all'] as $bloc) {
                    $c = $cols[$bloc];
                    if (!self::isRdv($v[$c + 1] ?? null, $cfg['rdv_regex'])) {
                        continue;
                    }
                    $id = mb_strtoupper(trim($v[$c + 1]));
                    $bundle = self::text($v[$c] ?? null);
                    $line = [$bundle === '0' ? '' : $bundle, $id, self::text($v[$c + 2] ?? null)];
                    if ($bloc === 'check') {
                        $check[] = $line;
                    } else {
                        $st = self::text($v[$c + 3] ?? null);
                        $line[] = $st === '' ? '0' : $st;
                        $line[] = self::date($v[$c + 4] ?? null);
                        $all[] = $line;
                    }
                }

                $s = $cols['st'] ?? null;
                if ($s !== null && self::isRdv($v[$s] ?? null, $cfg['rdv_regex'])) {
                    $name = self::text($v[$s + 1] ?? null);
                    $key = mb_strtoupper(trim($v[$s]));
                    if ($name !== '' && !isset($stMap[$key])) {
                        $stMap[$key] = $name;
                    }
                }

                $b = $cols['base'];
                if (!self::isRdv($v[$b] ?? null, $cfg['rdv_regex'])) {
                    return;
                }
                $eps = mb_strtoupper(trim($v[$b]));
                $mt = self::amount($v[$b + 1] ?? null);
                if (!isset($paid[$eps]) && is_numeric($mt)) { // 1re occurrence, comme VLOOKUP
                    $paid[$eps] = ['mt' => (float) $mt, 'periode' => self::text($v[$b + 2] ?? null)];
                }
            };

            foreach (self::sheetRows($path, $name, $strings) as $v) {
                if ($cols !== null) {
                    $add($v);
                    continue;
                }
                $buffer[] = $v;
                if (count($buffer) < $cfg['sample']) {
                    continue;
                }
                $cols = self::detect($buffer, $cfg);
                if ($cols === null) {
                    continue 2; // pas la bonne feuille
                }
                array_map($add, $buffer);
                $buffer = [];
            }

            if ($cols === null) { // feuille plus courte que l'échantillon
                $cols = self::detect($buffer, $cfg);
                if ($cols === null) {
                    continue;
                }
                array_map($add, $buffer);
            }

            if ($check) {
                if (!$paid) {
                    throw new RuntimeException('SAV Groupé : la base de paiement (EPS / MT / Periode) est vide.', 1001);
                }

                // « Sous traitant » vide dans le bloc de toutes les interventions : repris du tableau d'appoint
                foreach ($all as &$line) {
                    if (($line[3] === '0' || $line[3] === '') && isset($stMap[$line[1]])) {
                        $line[3] = $stMap[$line[1]];
                    }
                }
                unset($line);

                return [$check, $all, $paid];
            }
        }

        return null;
    }

    /** Textes partagés du classeur, gardés en mémoire (bien plus rapide qu'un cache disque). */
    private static function sharedStrings(\ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');
        if ($xml === false) {
            return [];
        }
        $reader = new \XMLReader();
        $reader->XML($xml, null, LIBXML_NONET | LIBXML_COMPACT);
        $out = [];
        $current = null;
        $phonetic = false;
        while ($reader->read()) {
            $type = $reader->nodeType;
            $tag = $reader->localName;
            if ($type === \XMLReader::ELEMENT) {
                if ($tag === 'si') {
                    $current = '';
                    if ($reader->isEmptyElement) {
                        $out[] = '';
                    }
                } elseif ($tag === 'rPh') {
                    $phonetic = !$reader->isEmptyElement;
                } elseif ($tag === 't' && !$phonetic) {
                    $current .= $reader->readString();
                }
            } elseif ($type === \XMLReader::END_ELEMENT) {
                if ($tag === 'si') {
                    $out[] = $current;
                } elseif ($tag === 'rPh') {
                    $phonetic = false;
                }
            }
        }
        $reader->close();

        return $out;
    }

    /** Lignes non vides d'une feuille : [index de colonne => valeur]. */
    private static function sheetRows(string $path, string $name, array $strings): \Generator
    {
        $reader = new \XMLReader();
        if (!$reader->open('zip://' . $path . '#' . $name, null, LIBXML_NONET | LIBXML_COMPACT)) {
            return;
        }
        $row = [];
        $col = -1;
        $type = '';
        $columns = [];

        try {
            while ($reader->read()) {
                $node = $reader->nodeType;
                $tag = $reader->localName;

                if ($node === \XMLReader::ELEMENT) {
                    if ($tag === 'row') {
                        $row = [];
                        $col = -1;
                    } elseif ($tag === 'c') {
                        $ref = (string) $reader->getAttribute('r');
                        if ($ref === '') {
                            $col++;
                        } else {
                            $letters = rtrim($ref, '0123456789');
                            if (!isset($columns[$letters])) {
                                $n = 0;
                                foreach (str_split($letters) as $ch) {
                                    $n = $n * 26 + ord($ch) - 64;
                                }
                                $columns[$letters] = $n - 1;
                            }
                            $col = $columns[$letters];
                        }
                        $type = (string) $reader->getAttribute('t');
                    } elseif ($tag === 'v') {
                        $value = $reader->readString();
                        if ($type === 's') {
                            $row[$col] = $strings[(int) $value] ?? '';
                        } elseif ($type === 'str' || $type === 'd') {
                            $row[$col] = $value;
                        } elseif ($type !== 'e' && $value !== '') {
                            $row[$col] = is_numeric($value) ? $value + 0 : $value;
                        }
                    } elseif ($tag === 't' && $type === 'inlineStr') {
                        $row[$col] = ($row[$col] ?? '') . $reader->readString();
                    }
                } elseif ($node === \XMLReader::END_ELEMENT && $tag === 'row' && $row) {
                    // Colonnes vides comblées pour que les positions restent fiables
                    $full = array_fill(0, max(array_keys($row)) + 1, null);
                    yield array_replace($full, $row);
                }
            }
        } finally {
            $reader->close();
        }
    }

    /** Date Excel, objet ou texte -> « Y-m-d H:i:s ». */
    private static function date($v): ?string
    {
        if ($v instanceof \DateTimeInterface) {
            return $v->format('Y-m-d H:i:s');
        }
        if (is_int($v) || is_float($v)) {
            return gmdate('Y-m-d H:i:s', (int) round(($v - 25569) * 86400));
        }
        $s = trim((string) $v);

        return $s === '' ? null : $s;
    }

    private static function money($v): string
    {
        return number_format((float) $v, 2, '.', '');
    }

    private static function text($v): string
    {
        if ($v === null || $v instanceof \DateTimeInterface) {
            return $v === null ? '' : $v->format('d/m/Y');
        }

        return trim((string) $v);
    }
}