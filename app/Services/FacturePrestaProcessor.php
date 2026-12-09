<?php

namespace App\Services;

/**
 * Facture PRESTA : calcule JARRETIERES / INSTALLATION / MES / MATERIEL / SUPPORT /
 * LOGISTIQUE / DEPLACEMENT / TOTAL pour chaque intervention, puis les compare
 * (colonne par colonne) aux montants déjà présents dans le fichier importé.
 *
 * Aucune entrée/sortie ici : on reçoit un tableau de lignes (ligne 0 = en-têtes)
 * et on renvoie les en-têtes + lignes à écrire dans le fichier Excel.
 */
class FacturePrestaProcessor
{
    // ===================== GRILLE TARIFAIRE (€ HT) =====================
    // Les prix sont modifiables dans « Paramétrage factures » (onglet Facture PRESTA).
    // Les valeurs ci-dessous servent de valeurs par défaut si la base n'est pas disponible.

    public const DEFAULTS = [
        'depl'         => 49,
        'jarretiere'   => 5,
        'expertise'    => 92,
        'audit_global' => 15,
        'audit_port'   => 13,
        'audit_coupleur' => [4 => 12, 8 => 20, 12 => 20, 16 => 30, 32 => 45, 64 => 60, 128 => 100],
        're_install'   => 25,
        're_materiel'  => [2 => 22, 4 => 28, 8 => 28, 16 => 40, 32 => 96, 64 => 140, 128 => 285],
        // Les tranches commencent à 1 : un complément de 0 donne INSTALLATION = 0.
        'tranches'     => [['min' => 1, 'max' => 32, 'value' => 89], ['min' => 33, 'max' => 64, 'value' => 189], ['min' => 65, 'max' => 9999, 'value' => 329]],
    ];

    /** Prix en vigueur (paramétrage + défauts), mis en cache le temps de la requête. */
    private static ?array $cfg = null;

    public static function settings(): array
    {
        if (self::$cfg !== null) {
            return self::$cfg;
        }

        $d = self::DEFAULTS;
        $all = [];
        try {
            if (class_exists(\App\Services\FactureSettings::class)) {
                $all = \App\Services\FactureSettings::all();
            }
        } catch (\Throwable $e) {
            $all = [];
        }

        $num = fn ($k, $def) => isset($all[$k]) && is_numeric($all[$k]) ? (float) $all[$k] : $def;
        $map = function ($k, $def) use ($all) {
            if (!isset($all[$k]) || !is_array($all[$k]) || !$all[$k]) {
                return $def;
            }
            $o = [];
            foreach ($all[$k] as $size => $price) {
                $o[(int) $size] = (float) $price;
            }

            return $o;
        };

        $tr = $all['presta_tranches'] ?? null;
        if (!is_array($tr) || !$tr) {
            $tr = $d['tranches'];
        }
        usort($tr, fn ($a, $b) => $a['max'] <=> $b['max']);

        return self::$cfg = [
            'depl'           => $num('presta_deplacement', $d['depl']),
            'jarretiere'     => $num('presta_jarretiere', $d['jarretiere']),
            'expertise'      => $num('presta_expertise', $d['expertise']),
            'audit_global'   => $num('presta_audit_global', $d['audit_global']),
            'audit_port'     => $num('presta_audit_port', $d['audit_port']),
            'audit_coupleur' => $map('presta_audit_coupleur', $d['audit_coupleur']),
            're_install'     => $num('presta_re_install', $d['re_install']),
            're_materiel'    => $map('presta_re_materiel', $d['re_materiel']),
            'tranches'       => $tr,
        ];
    }

    /** Pour les tests : oublie les prix mis en cache. */
    public static function resetSettings(): void
    {
        self::$cfg = null;
    }

    /** Colonnes calculées, dans l'ordre. */
    public const COLS = ['JARRETIERES', 'INSTALLATION', 'MES', 'MATERIEL', 'SUPPORT', 'LOGISTIQUE', 'DEPLACEMENT', 'TOTAL'];

    // ===================== OUTILS =====================

    private static function norm($v): string
    {
        $s = mb_strtolower(trim((string) $v));
        $s = strtr($s, [
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'à' => 'a', 'â' => 'a', 'ä' => 'a',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ö' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ç' => 'c',
        ]);

        return trim(preg_replace('/\s+/', ' ', $s));
    }

    private static function isBlank($v): bool
    {
        return $v === null || trim((string) $v) === '';
    }

    private static function toNumber($v): ?float
    {
        if (self::isBlank($v)) {
            return null;
        }
        if (is_int($v) || is_float($v)) {
            return (float) $v;
        }
        $s = str_replace([' ', "\xc2\xa0", "\xe2\x80\xaf", '€'], '', (string) $v);
        $s = str_replace(',', '.', $s);

        return is_numeric($s) ? (float) $s : null;
    }

    /**
     * Tarif d'installation selon le nombre (REC PM / Audit PM).
     * 0 (ou moins) = aucune installation facturée.
     */
    private static function tranche(float $n): float
    {
        if ($n <= 0) {
            return 0.0;
        }

        $tr = self::settings()['tranches'];
        foreach ($tr as $t) {
            if ($n <= $t['max']) {
                return (float) $t['value'];
            }
        }

        return (float) $tr[count($tr) - 1]['value'];
    }

    // ===================== CALCUL D'UNE LIGNE =====================

    /**
     * @return array{vals: ?array<string,float>, reason: ?string}
     *   vals = montants par colonne (null si la ligne ne peut pas être calculée), reason = motif.
     */
    public static function calcLine($categorie, $etat, $complement): array
    {
        $cat = self::norm($categorie);
        $etat = strtoupper(trim((string) $etat));
        $v = array_fill_keys(self::COLS, 0.0);
        $cfg = self::settings();

        if ($cat === '' && $etat === '') {
            return ['vals' => null, 'reason' => null]; // ligne vide : rien à calculer
        }
        if ($cat === '') {
            return ['vals' => null, 'reason' => 'Catégorie vide'];
        }
        if ($etat === '') {
            return ['vals' => null, 'reason' => 'État vide'];
        }

        $known = ['desaturation', 'audit adduction', 'expertise', 'remise en etat pm', 'rec pm', 'audit pm'];
        if (!in_array($cat, $known, true)) {
            return ['vals' => null, 'reason' => 'Catégorie inconnue : ' . trim((string) $categorie)];
        }

        // Intervention non terminée correctement : seul le déplacement est facturé.
        if ($etat === 'TERMINEE_NOK') {
            $v['DEPLACEMENT'] = (float) $cfg['depl'];

            return self::done($v);
        }
        if ($etat !== 'TERMINEE_OK') {
            return ['vals' => null, 'reason' => 'État non géré : ' . $etat];
        }

        $comp = trim((string) $complement);

        switch ($cat) {
            case 'desaturation':
                $n = self::toNumber($complement);
                if ($n === null) {
                    return ['vals' => null, 'reason' => 'Complément (nb de jarretières) invalide : ' . ($comp === '' ? 'vide' : $comp)];
                }
                $v['JARRETIERES'] = $n * $cfg['jarretiere'];
                $v['DEPLACEMENT'] = (float) $cfg['depl'];
                break;

            case 'expertise':
                $v['INSTALLATION'] = (float) $cfg['expertise'];
                break;

            case 'audit adduction':
                $g = preg_match_all('/(\d+)\s*\*\s*global_?pm/i', $comp, $mg) ? array_sum($mg[1]) : 0;
                $p = preg_match_all('/(\d+)\s*\*\s*port_?coll/i', $comp, $mp) ? array_sum($mp[1]) : 0;
                $inst = $g * $cfg['audit_global'] + $p * $cfg['audit_port'];
                $found = $g > 0 || $p > 0;
                if (preg_match_all('/(?:(\d+)\s*)?\*\s*1v(\d+)/i', $comp, $mc, PREG_SET_ORDER)) {
                    foreach ($mc as $m) {
                        $qty = $m[1] === '' ? 1 : (int) $m[1];
                        $size = (int) $m[2];
                        if (!isset($cfg['audit_coupleur'][$size])) {
                            return ['vals' => null, 'reason' => 'Coupleur 1v' . $size . ' absent de la grille Audit'];
                        }
                        $inst += $qty * $cfg['audit_coupleur'][$size];
                        $found = true;
                    }
                }
                if (!$found) {
                    return ['vals' => null, 'reason' => 'Complément illisible : ' . ($comp === '' ? 'vide' : $comp)];
                }
                $v['INSTALLATION'] = (float) $inst;
                $v['DEPLACEMENT'] = (float) $cfg['depl'];
                break;

            case 'remise en etat pm':
                if (!preg_match_all('/(\d+)\s*\*\s*1v(\d+)/i', $comp, $mc, PREG_SET_ORDER)) {
                    return ['vals' => null, 'reason' => 'Complément illisible : ' . ($comp === '' ? 'vide' : $comp)];
                }
                foreach ($mc as $m) {
                    $qty = (int) $m[1];
                    $size = (int) $m[2];
                    if (!isset($cfg['re_materiel'][$size])) {
                        return ['vals' => null, 'reason' => 'Coupleur 1v' . $size . ' absent de la grille Remise en état'];
                    }
                    $v['INSTALLATION'] += $qty * $cfg['re_install'];
                    $v['MATERIEL'] += $qty * $cfg['re_materiel'][$size];
                }
                $v['DEPLACEMENT'] = (float) $cfg['depl'];
                break;

            case 'rec pm':
            case 'audit pm':
                $n = self::toNumber($complement);
                if ($n === null) {
                    return ['vals' => null, 'reason' => 'Complément (nombre) invalide : ' . ($comp === '' ? 'vide' : $comp)];
                }
                // 0 => INSTALLATION = 0 (voir tranche()).
                $v['INSTALLATION'] = self::tranche($n);
                // REC PM : déplacement facturé en plus ; Audit PM : tarif tout compris.
                $v['DEPLACEMENT'] = $cat === 'rec pm' ? (float) $cfg['depl'] : 0.0;
                break;
        }

        return self::done($v);
    }

    private static function done(array $v): array
    {
        $v['TOTAL'] = $v['JARRETIERES'] + $v['INSTALLATION'] + $v['MES'] + $v['MATERIEL']
            + $v['SUPPORT'] + $v['LOGISTIQUE'] + $v['DEPLACEMENT'];

        return ['vals' => $v, 'reason' => null];
    }

    // ===================== TRAITEMENT DU FICHIER =====================

    private static function findCol(array $header, callable $match): ?int
    {
        foreach ($header as $i => $h) {
            if ($match(self::norm($h))) {
                return $i;
            }
        }

        return null;
    }

    /**
     * @param array<int,array<int,mixed>> $rows ligne 0 = en-têtes
     * @return array{header: array, rows: array, calcStart: int, calcCount: int, hasFile: bool, stats: array}
     */
    public static function process(array $rows): array
    {
        $rows = array_values($rows);
        if (count($rows) < 2) {
            throw new \RuntimeException('Le fichier ne contient aucune ligne de données.');
        }

        $header = array_map(fn ($h) => is_string($h) ? trim($h) : $h, $rows[0]);

        $iEtat = self::findCol($header, fn ($h) => $h === 'etat');
        $iComp = self::findCol($header, fn ($h) => str_starts_with($h, 'complement'));
        $iCat = self::findCol($header, fn ($h) => str_contains($h, 'categorie') && str_contains($h, 'tecnow'))
            ?? self::findCol($header, fn ($h) => str_starts_with($h, 'categorie'));

        $missing = [];
        if ($iEtat === null) { $missing[] = 'ETAT'; }
        if ($iComp === null) { $missing[] = 'COMPLEMENT D INFO'; }
        if ($iCat === null) { $missing[] = 'CATEGORIE ( tecnow )'; }
        if ($missing) {
            throw new \RuntimeException('Colonne(s) introuvable(s) dans le fichier : ' . implode(', ', $missing) . '.');
        }

        // Colonnes déjà présentes dans le fichier (montants calculés manuellement)
        $fileCols = [];
        foreach (self::COLS as $c) {
            $fileCols[$c] = self::findCol($header, fn ($h) => $h === mb_strtolower($c));
        }
        $hasFile = $fileCols['TOTAL'] !== null;

        // Dernière colonne d'en-tête non vide : on ignore les colonnes vides à droite
        $last = count($header) - 1;
        while ($last >= 0 && self::isBlank($header[$last])) {
            $last--;
        }
        $width = $last + 1;

        $outHeader = array_slice($header, 0, $width);
        $calcStart = count($outHeader);
        foreach (self::COLS as $c) {
            $outHeader[] = 'CALC · ' . $c;
        }
        if ($hasFile) {
            $outHeader[] = 'DIFF';
            $outHeader[] = 'STATUT';
            $outHeader[] = 'DÉTAIL DIFF';
        } else {
            $outHeader[] = 'STATUT';
        }

        $stats = ['lignes' => 0, 'calculees' => 0, 'ok' => 0, 'ecarts' => 0, 'a_verifier' => 0, 'total_calc' => 0.0, 'total_fichier' => 0.0];
        $out = [];

        for ($r = 1; $r < count($rows); $r++) {
            $row = array_pad(array_slice($rows[$r], 0, $width), $width, null);

            // ligne totalement vide
            if (count(array_filter($row, fn ($x) => !self::isBlank($x))) === 0) {
                continue;
            }
            $stats['lignes']++;

            $calc = self::calcLine($row[$iCat] ?? null, $row[$iEtat] ?? null, $row[$iComp] ?? null);
            $vals = $calc['vals'];
            $statut = '';
            $detail = '';
            $ecart = null;

            // Valeurs du fichier (si présentes)
            $f = [];
            if ($hasFile) {
                foreach (self::COLS as $c) {
                    $f[$c] = $fileCols[$c] !== null ? self::toNumber($row[$fileCols[$c]] ?? null) : null;
                }
                $stats['total_fichier'] += $f['TOTAL'] ?? 0;
            }

            if ($vals === null) {
                if ($calc['reason'] !== null) {
                    $stats['a_verifier']++;
                    $statut = 'À VÉRIFIER';
                    $detail = $calc['reason'];
                    if ($hasFile && $f['TOTAL'] !== null) {
                        $detail .= ' (le fichier indique ' . self::fmt($f['TOTAL']) . ')';
                    }
                }
                foreach (self::COLS as $c) {
                    $row[] = null;
                }
            } else {
                $stats['calculees']++;
                $stats['total_calc'] += $vals['TOTAL'];
                foreach (self::COLS as $c) {
                    $row[] = $vals[$c];
                }

                if ($hasFile) {
                    $diffs = [];
                    foreach (self::COLS as $c) {
                        $a = $vals[$c];
                        $b = $f[$c];
                        // une case vide du fichier = 0 si TOTAL est rempli, sinon « vide »
                        if ($b === null && $f['TOTAL'] !== null) {
                            $b = 0.0;
                        }
                        if ($b === null) {
                            if (abs($a) > 0.004) {
                                $diffs[] = $c . ' : calcul ' . self::fmt($a) . ' / fichier vide';
                            }
                        } elseif (abs($a - $b) > 0.004) {
                            $diffs[] = $c . ' : calcul ' . self::fmt($a) . ' / fichier ' . self::fmt($b);
                        }
                    }
                    if ($diffs) {
                        $stats['ecarts']++;
                        $statut = 'DIFF';
                        $detail = implode(' | ', $diffs);
                        $ecart = round($vals['TOTAL'] - ($f['TOTAL'] ?? 0), 2);
                    } else {
                        $stats['ok']++;
                        $statut = 'OK';
                        $ecart = 0.0;
                    }
                } else {
                    $statut = 'CALCULÉ';
                }
            }

            if ($hasFile) {
                $row[] = $ecart;
                $row[] = $statut;
                $row[] = $detail;
            } else {
                $row[] = $statut . ($detail !== '' ? ' — ' . $detail : '');
            }

            $out[] = $row;
        }

        return [
            'header'    => $outHeader,
            'rows'      => $out,
            'calcStart' => $calcStart,
            'calcCount' => count(self::COLS),
            'hasFile'   => $hasFile,
            'stats'     => $stats,
        ];
    }

    private static function fmt(float $n): string
    {
        return rtrim(rtrim(number_format($n, 2, ',', ''), '0'), ',');
    }
}