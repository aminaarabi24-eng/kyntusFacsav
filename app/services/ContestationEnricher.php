<?php

namespace App\Services;

/**
 * Complète les colonnes « À compléter » d'un fichier Contestation à partir de
 * deux fichiers d'analyse, en croisant sur idIntervention (EP).
 *
 * Logique pure (tableaux PHP) : aucune lecture / écriture de fichier ici.
 */
class ContestationEnricher
{
    /** Anomalie (colonne « Anomalie ») -> colonne à compléter, valeur = « analyse ». */
    public const ANOMALY_TARGETS = [
        'NOK_COMPLEXE'       => 'NOK COMPLEXE',
        'NOK_AVANT_REPRISE'  => 'Suivi RPRS RACC',
        'NOK_RET_NON_FINAL'  => 'NOK POST RET',
        'NOK_RESOL_HORS_PBO' => 'Pblm acces',
        'NOK_ACCES'          => 'Pblm acces',
        'NOK_RESOL_HORS_PM'  => 'Pblm acces',
    ];

    /** Anomalies traitées avec le fichier GSAV/GRACC : NB JO <- nb, Analyse GRT RACC & SAV <- etat. */
    public const GSAV_ANOMALIES = ['NOK_GSAV', 'NOK_GRACC'];

    /** Colonne de contrôle non vide -> colonne à compléter, valeur = « analyse ». */
    public const CHECK_TARGETS = [
        'sousCategorieControlePhoto' => 'Analyse photo',
        'KX'                         => 'KX',
    ];

    /** Colonnes « À compléter » examinées pour décider de l'Action. */
    public const DECISION_COLUMNS = [
        'NB JO', 'Analyse photo', 'Analyse GRT RACC & SAV', 'Suivi RPRS RACC',
        'NOK COMPLEXE', 'NOK POST RET', 'Pblm acces', 'KX',
    ];

    public const ACTION_VALIDER   = 'Valider';
    public const ACTION_CONTESTER = 'Contester';

    public const EP_HEADERS = ['IDINTERVENTION', 'INTERVENTION', 'CODEINTER', 'EP'];

    /** Clé de comparaison d'un en-tête : majuscules, lettres et chiffres seulement. */
    public static function norm(string $s): string
    {
        return strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', $s));
    }

    /** Clé d'un EP (même valeur dans les 3 fichiers). */
    public static function epKey($v): string
    {
        if (is_float($v) && floor($v) === $v) {
            $v = (int) $v;
        }

        return strtoupper(trim((string) $v));
    }

    /** Parmi plusieurs analyses d'un EP : celle qui contient « validé » (sinon la première). */
    public static function pickAnalyse(array $items): ?string
    {
        $list = [];

        foreach ($items as $t) {
            $t = trim((string) $t);
            if ($t !== '') {
                $list[] = $t;
            }
        }

        if (!$list) {
            return null;
        }

        foreach ($list as $t) {
            $n = strtr(mb_strtolower($t), ['é' => 'e', 'è' => 'e', 'ê' => 'e', 'É' => 'e']);

            // « validé / valide / validée », mais pas « non validé », « invalide », « pas validé »
            if (preg_match('/(?<!non )(?<!non-)(?<!in)(?<!pas )valid/u', $n)) {
                return $t;
            }
        }

        return $list[0];
    }

    /** Texte contenant « validé » (mais pas « non validé », « invalide », « pas validé »). */
    public static function isValide(string $t): bool
    {
        $n = strtr(mb_strtolower($t), ['é' => 'e', 'è' => 'e', 'ê' => 'e']);

        return (bool) preg_match('/(?<!non )(?<!non-)(?<!in)(?<!pas )valid/u', $n);
    }

    /** Texte contenant « contestable » / « contester » / « contesté ». */
    public static function isContester(string $t): bool
    {
        return (bool) preg_match('/contest/u', mb_strtolower($t));
    }

    private static function isEmpty($v): bool
    {
        return $v === null || trim((string) $v) === '';
    }

    /**
     * @param string[]                                        $header   en-têtes du fichier Contestation
     * @param array<int, array<int, mixed>>                   $rows     lignes de données
     * @param array<string, array{nb:mixed, etat:mixed}>      $gsav     EP => nb / etat
     * @param array<string, string[]>                         $analyse  EP => liste d'analyses
     * @return array{rows: array, stats: array}
     */
    public function enrich(array $header, array $rows, array $gsav, array $analyse): array
    {
        $idx = [];
        foreach ($header as $i => $h) {
            $idx[self::norm((string) $h)][] = $i;
        }

        $first = fn (string $name) => $idx[self::norm($name)][0] ?? null;

        $iEp = null;
        foreach (self::EP_HEADERS as $name) {
            if (isset($idx[$name])) {
                $iEp = $idx[$name][0];
                break;
            }
        }

        $iAno = $first('Anomalie');

        if ($iEp === null || $iAno === null) {
            throw new \RuntimeException(
                "Colonnes « idIntervention » et « Anomalie » introuvables dans le fichier Contestation."
            );
        }

        // Colonnes à compléter (cibles)
        $target = [];
        foreach (['NB JO', 'Analyse GRT RACC & SAV', 'NOK COMPLEXE', 'Suivi RPRS RACC', 'NOK POST RET', 'Pblm acces', 'Analyse photo', 'KX', 'Action', 'Commentaire KYNTUS'] as $name) {
            $target[$name] = $first($name);
        }

        // Colonnes de contrôle (sources). KX existe 2 fois : 1re = à compléter, dernière = contrôle.
        $source = [];
        foreach (array_keys(self::CHECK_TARGETS) as $name) {
            $all = $idx[self::norm($name)] ?? [];
            $source[$name] = count($all) > 1 ? end($all) : ($name === 'KX' ? null : ($all[0] ?? null));
        }

        $width  = count($header);
        $stats  = [
            'nb_rows'         => 0,
            'filled'          => [],
            'missing_gsav'    => [],
            'missing_analyse' => [],
            'missing_columns' => [],
            'no_decision'     => [],
        ];

        foreach ($target as $name => $i) {
            if ($i === null) {
                $stats['missing_columns'][] = $name;
            }
        }

        $fill = function (array &$row, string $col, $value) use ($target, &$stats): void {
            $i = $target[$col] ?? null;

            if ($i === null || self::isEmpty($value) || !self::isEmpty($row[$i] ?? null)) {
                return;
            }

            $row[$i] = $value;
            $stats['filled'][$col] = ($stats['filled'][$col] ?? 0) + 1;
        };

        foreach ($rows as $k => $row) {
            $row = array_pad(array_values($row), $width, null);
            $ep  = self::epKey($row[$iEp] ?? '');

            if ($ep === '') {
                $rows[$k] = $row;
                continue;
            }

            $stats['nb_rows']++;

            $anomalies = array_filter(array_map(
                fn ($a) => strtoupper(trim($a)),
                preg_split('/[|;,\n]+/', (string) ($row[$iAno] ?? '')) ?: []
            ));

            $needGsav = false;
            $cols     = [];

            foreach ($anomalies as $a) {
                if (in_array($a, self::GSAV_ANOMALIES, true)) {
                    $needGsav = true;
                } elseif (isset(self::ANOMALY_TARGETS[$a])) {
                    $cols[self::ANOMALY_TARGETS[$a]] = true;
                }
            }

            foreach (self::CHECK_TARGETS as $src => $tgt) {
                $si = $source[$src] ?? null;

                if ($si !== null && !self::isEmpty($row[$si] ?? null)) {
                    $cols[$tgt] = true;
                }
            }

            // 1) Fichier GSAV / GRACC : NB JO <- nb, Analyse GRT RACC & SAV <- etat
            if ($needGsav) {
                if (isset($gsav[$ep])) {
                    $fill($row, 'NB JO', $gsav[$ep]['nb'] ?? null);
                    $fill($row, 'Analyse GRT RACC & SAV', $gsav[$ep]['etat'] ?? null);
                } else {
                    $stats['missing_gsav'][] = $ep;
                }
            }

            // 2) Fichier analyse : une seule analyse par EP (celle « validé »)
            if ($cols) {
                $text = self::pickAnalyse($analyse[$ep] ?? []);

                if ($text === null) {
                    $stats['missing_analyse'][] = $ep;
                } else {
                    foreach (array_keys($cols) as $col) {
                        $fill($row, $col, $text);
                    }
                }
            }

            // 3) Décision : Action + Commentaire KYNTUS
            if (in_array('NOK_CCR', $anomalies, true)) {
                // NOK_CCR : validé directement
                $fill($row, 'Action', self::ACTION_VALIDER);
                $fill($row, 'Commentaire KYNTUS', 'Validé - NOK_CCR');
            } elseif (in_array('RAS', $anomalies, true)) {
                // RAS : valider
                $fill($row, 'Action', self::ACTION_VALIDER);
            } else {
                // Autres : on lit les colonnes à compléter
                $valides = [];
                $contests = [];

                foreach (self::DECISION_COLUMNS as $col) {
                    $i = $target[$col] ?? null;
                    $t = $i === null ? '' : trim((string) ($row[$i] ?? ''));

                    if ($t === '') {
                        continue;
                    }

                    if (self::isValide($t)) {
                        $valides[] = $t;
                    } elseif (self::isContester($t)) {
                        $contests[] = $t;
                    }
                }

                // « validé » l'emporte sur « contester » ; sinon on prend le 1er texte trouvé
                if ($valides) {
                    $fill($row, 'Action', self::ACTION_VALIDER);
                    $fill($row, 'Commentaire KYNTUS', $valides[0]);
                } elseif ($contests) {
                    $fill($row, 'Action', self::ACTION_CONTESTER);
                    $fill($row, 'Commentaire KYNTUS', $contests[0]);
                } else {
                    $stats['no_decision'][] = $ep;
                }
            }

            $rows[$k] = $row;
        }

        $stats['no_decision']   = array_values(array_unique($stats['no_decision']));
        $stats['missing_gsav']    = array_values(array_unique($stats['missing_gsav']));
        $stats['missing_analyse'] = array_values(array_unique($stats['missing_analyse']));

        return ['rows' => $rows, 'stats' => $stats];
    }
}