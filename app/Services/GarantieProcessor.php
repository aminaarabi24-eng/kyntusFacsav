<?php

namespace App\Services;

use DateTimeInterface;

/**
 * Garanties / reprises : pour chaque intervention de base (Donnée 1, par catégorie),
 * cherche dans l'historique (Donnée 2) l'intervention liée la plus proche
 * (avant = « Id RDV -1 », après = « Id RDV +1 ») qui respecte les conditions de la catégorie.
 *
 * Aucune entrée/sortie fichier ici : on reçoit des tableaux de lignes (ligne 0 = en-têtes éventuels)
 * et on renvoie les lignes à écrire.
 */
class GarantieProcessor
{
    public const OK = 'TERMINEE_OK';
    public const NOK = 'TERMINEE_NOK';

    /**
     * Règles par catégorie.
     * dir     : -1 = intervention précédente la plus proche, +1 = suivante la plus proche
     * statut  : liste des statuts acceptés (null = peu importe)
     * typo    : préfixes de typologie acceptés (null = peu importe)
     * ticket  : 'same' = même ticket, 'diff' = ticket différent, null = peu importe
     * codes   : codes clôture acceptés ; "RET*" = commence par RET (null = peu importe)
     */
    public const CATEGORIES = [
        'garantie_racc' => [
            'sheet' => 'Garantie RACC', 'match' => ['garantie racc'],
            'dir' => -1, 'statut' => [self::OK], 'typo' => ['RACC'], 'ticket' => null, 'codes' => null,
        ],
        'garantie_sav' => [
            'sheet' => 'Garantie SAV', 'match' => ['garantie sav'],
            'dir' => -1, 'statut' => [self::OK, self::NOK], 'typo' => ['PRESTA', 'SAV'], 'ticket' => 'diff', 'codes' => null,
        ],
        'reprise_racc' => [
            'sheet' => 'Suivi Par Reprise Racc', 'match' => ['reprise racc', 'suivi par reprise'],
            'dir' => 1, 'statut' => [self::OK, self::NOK], 'typo' => ['PRESTA', 'SAV'], 'ticket' => 'same', 'codes' => ['RET1B'],
        ],
        'nok_complexe' => [
            'sheet' => 'NOK COMPLEXE', 'match' => ['nok complexe'],
            'dir' => -1, 'statut' => [self::OK, self::NOK], 'typo' => ['PRESTA', 'SAV'], 'ticket' => 'same', 'codes' => ['SNR3H', 'INR2F', 'INR4B'],
        ],
        'nok_post_ret' => [
            'sheet' => 'NOK POST RET', 'match' => ['nok post', 'nok poste'],
            'dir' => 1, 'statut' => [self::OK, self::NOK], 'typo' => ['PRESTA', 'SAV'], 'ticket' => 'same', 'codes' => null,
        ],
        'probleme_acces' => [
            'sheet' => "Problème d'accès PM-PBO", 'match' => ["probleme d'acc", 'probleme d acc', 'problème d'],
            'dir' => 1, 'statut' => [self::OK], 'typo' => ['PRESTA', 'SAV'], 'ticket' => 'same', 'codes' => ['RET*'],
        ],
        'repetition_acces' => [
            'sheet' => "Répétition d'accès", 'match' => ['repetition', 'répétition', 'repition'],
            'dir' => -1, 'statut' => null, 'typo' => ['PRESTA', 'SAV'], 'ticket' => 'same', 'codes' => ['INR*'],
        ],
    ];

    /** Garantie : l'intervention liée doit être à moins de N jours ouvrés (NB.JOURS.OUVRES, fériés FR) de l'ouverture du ticket. */
    public const GARANTIE_JOURS = 6;

    public const ETAT_OK_SAME = 'Validé - Interventions dans le même ticket';
    public const ETAT_KO_SAME = 'Contestable – Aucune intervention avec le même ticket (check)';
    public const ETAT_OK_OTHER = 'Validé - Intervention liée trouvée';
    public const ETAT_KO_OTHER = 'Contestable – Aucune intervention liée trouvée (check)';
    public const ETAT_BASE_MISSING = 'À VÉRIFIER – Id RDV introuvable dans Donnée 2';

    public const HEADER = [
        'FYT', 'Id RDV', 'N° Ticket', 'Code clôture', 'Début INTER', 'Date de validation', 'Typologie RDV',
        'Statut du RDV', 'Intitulé de Code Cloture', 'KYN', 'Sous traitant', 'Tech',
        'Id RDV (lié)', 'N° Ticket (lié)', 'Code clôture (lié)', 'Début INTER (lié)', 'Date de validation (lié)',
        'Typologie RDV (lié)', 'Statut du RDV (lié)', 'Intitulé de Code Cloture (lié)', 'KYN (lié)',
        'Sous traitant (lié)', 'Tech (lié)', 'Date clôture ticket', 'nb des Jours', 'Etat',
    ];

    // =====================================================================
    //  DONNÉE 1 : blocs « catégorie » (FYT | Id RDV) côte à côte
    // =====================================================================

    /** @return array<string, array<int, array{0:string,1:string}>> clé catégorie => [[fyt, idRdv], ...] */
    public static function parseDonnee1(array $rows): array
    {
        $out = [];
        $rows = array_values($rows);

        // Ligne des titres de catégories : celle qui contient le plus de titres reconnus (dans les 6 premières lignes)
        $titleRow = null;
        $best = 0;
        foreach (array_slice($rows, 0, 6, true) as $r => $row) {
            $n = 0;
            foreach ($row as $cell) {
                if (self::categoryKey((string) $cell) !== null) {
                    $n++;
                }
            }
            if ($n > $best) {
                $best = $n;
                $titleRow = $r;
            }
        }
        if ($titleRow === null) {
            return [];
        }

        // Ligne d'en-têtes (FYT / Id RDV) : première ligne après les titres qui contient « FYT »
        $dataStart = $titleRow + 1;
        for ($r = $titleRow + 1; $r < min(count($rows), $titleRow + 4); $r++) {
            foreach ($rows[$r] as $cell) {
                if (self::norm((string) $cell) === 'fyt') {
                    $dataStart = $r + 1;
                    break 2;
                }
            }
        }

        foreach ($rows[$titleRow] as $c => $cell) {
            $key = self::categoryKey((string) $cell);
            if ($key === null) {
                continue;
            }
            $list = [];
            for ($r = $dataStart; $r < count($rows); $r++) {
                $fyt = trim((string) ($rows[$r][$c] ?? ''));
                $id = trim((string) ($rows[$r][$c + 1] ?? ''));
                if ($id === '' && $fyt === '') {
                    continue;
                }
                $list[] = [$fyt, $id];
            }
            $out[$key] = array_merge($out[$key] ?? [], $list);
        }

        return $out;
    }

    public static function categoryKey(string $title): ?string
    {
        $t = self::norm($title);
        if ($t === '') {
            return null;
        }
        foreach (self::CATEGORIES as $key => $def) {
            foreach ($def['match'] as $m) {
                if (str_contains($t, self::norm($m))) {
                    return $key;
                }
            }
        }

        return null;
    }

    // =====================================================================
    //  DONNÉE 2 : historique des interventions (+ tables KYN / tickets facultatives)
    // =====================================================================

    /**
     * @return array{history: array, tech: array, tickets: array}
     */
    public static function parseDonnee2(array $rows): array
    {
        $rows = array_values($rows);

        // Ligne d'en-têtes = celle qui contient « Typologie RDV » et « Statut du RDV »
        $hr = null;
        foreach (array_slice($rows, 0, 15, true) as $r => $row) {
            $h = array_map(fn ($x) => self::norm((string) $x), $row);
            if (self::findCol($h, ['typologie rdv', 'typologie']) !== null && self::findCol($h, ['statut du rdv', 'statut']) !== null) {
                $hr = $r;
                break;
            }
        }
        if ($hr === null) {
            throw new \RuntimeException("Donnée 2 : en-têtes introuvables (il faut au moins « Typologie RDV » et « Statut du RDV »).");
        }

        $head = array_map(fn ($x) => self::norm((string) $x), $rows[$hr]);
        $typoC = self::findCol($head, ['typologie rdv', 'typologie']);
        $statC = self::findCol($head, ['statut du rdv', 'statut']);

        // Id RDV du bloc historique = « id rdv » le plus proche à gauche de la typologie
        $idC = null;
        for ($c = $typoC; $c >= 0; $c--) {
            if (in_array($head[$c] ?? '', ['id rdv', 'idrdv'], true)) {
                $idC = $c;
                break;
            }
        }
        if ($idC === null) {
            throw new \RuntimeException("Donnée 2 : colonne « Id RDV » introuvable avant « Typologie RDV ».");
        }
        $fytC = null;
        for ($c = $idC; $c >= 0; $c--) {
            if (($head[$c] ?? '') === 'fyt') {
                $fytC = $c;
                break;
            }
        }
        $near = function (array $names) use ($head, $idC) {
            for ($c = $idC; $c <= $idC + 14; $c++) {
                if (isset($head[$c]) && in_array($head[$c], $names, true)) {
                    return $c;
                }
            }

            return null;
        };
        $col = [
            'fyt' => $fytC,
            'id' => $idC,
            'ticket' => $near(['n° ticket', 'n ticket', 'no ticket', 'numero ticket', 'ticket']),
            'code' => $near(['code cloture']),
            'debut' => $near(['debut inter', 'debut intervention', 'debut']),
            'valid' => $near(['date de validation', 'date validation']),
            'typo' => $typoC,
            'statut' => $statC,
            'intitule' => $near(['intitule de code cloture', 'intitule code cloture', 'intitule']),
            'kyn' => $near(['kyn']),
            'st' => $near(['sous traitant']),
            'tech' => $near(['tech', 'technicien']),
        ];

        // Correspondance Id RDV -> FYT (colonnes adjacentes) pour reconstruire les FYT
        // dont la formule Excel de la feuille catégories n'a pas de valeur mise en cache.
        $fytById = [];
        for ($c = 0; $c < count($head) - 1; $c++) {
            if (in_array($head[$c] ?? '', ['id rdv', 'idrdv'], true)
                && ($head[$c + 1] ?? '') === 'fyt') {
                for ($r = $hr + 1; $r < count($rows); $r++) {
                    $lookupId = self::norm(self::clean($rows[$r][$c] ?? ''));
                    $lookupFyt = self::clean($rows[$r][$c + 1] ?? '');
                    if ($lookupId !== '' && preg_match('/^FYT\\d+$/i', $lookupFyt)) {
                        $fytById[$lookupId] = $lookupFyt;
                    }
                }
            }
        }

        // Tables annexes : « Id RDV | KYN | Sous traitant | Tech » (valeurs réelles) et « Number | Opened at | fermé »
        $tech = [];
        $tickets = [];
        $activ = [];
        foreach ($head as $c => $name) {
            if (str_contains((string) $name, 'activation') && $c > 0) {
                for ($r = $hr + 1; $r < count($rows); $r++) {
                    $id = trim((string) ($rows[$r][$c - 1] ?? ''));
                    if ($id !== '') {
                        $activ[$id] = self::toTs($rows[$r][$c] ?? null);
                    }
                }
            }
            if (in_array($name, ['id rdv', 'idrdv'], true) && $c !== $idC
                && ($head[$c + 1] ?? '') === 'kyn' && ($head[$c + 2] ?? '') === 'sous traitant') {
                for ($r = $hr + 1; $r < count($rows); $r++) {
                    $id = trim((string) ($rows[$r][$c] ?? ''));
                    if ($id !== '') {
                        $tech[$id] = [
                            self::clean($rows[$r][$c + 1] ?? ''),
                            self::clean($rows[$r][$c + 2] ?? ''),
                            self::clean($rows[$r][$c + 3] ?? ''),
                        ];
                    }
                }
            }
            if ($name === 'number' && in_array($head[$c + 1] ?? '', ['opened at', 'ouvert le'], true)) {
                for ($r = $hr + 1; $r < count($rows); $r++) {
                    $t = trim((string) ($rows[$r][$c] ?? ''));
                    if ($t !== '') {
                        $tickets[$t] = [self::toTs($rows[$r][$c + 1] ?? null), self::toTs($rows[$r][$c + 2] ?? null)];
                    }
                }
            }
        }

        $history = [];
        for ($r = $hr + 1; $r < count($rows); $r++) {
            $row = $rows[$r];
            $id = trim((string) ($row[$col['id']] ?? ''));
            if ($id === '') {
                continue;
            }
            $g = fn (?int $c) => $c === null ? '' : self::clean($row[$c] ?? '');
            $kyn = $g($col['kyn']);
            $st = $g($col['st']);
            $tc = $g($col['tech']);
            if (isset($tech[$id])) {
                [$kyn, $st, $tc] = [$tech[$id][0] ?: $kyn, $tech[$id][1] ?: $st, $tech[$id][2] ?: $tc];
            }
            $debut = self::toTs($col['debut'] === null ? null : ($row[$col['debut']] ?? null));
            $valid = self::toTs($col['valid'] === null ? null : ($row[$col['valid']] ?? null));
            $history[] = [
                'fyt' => $g($col['fyt']),
                'id' => $id,
                'ticket' => $g($col['ticket']),
                'code' => $g($col['code']),
                'debut' => $debut,
                'valid' => $valid,
                'typo' => $g($col['typo']),
                'statut' => $g($col['statut']),
                'intitule' => $g($col['intitule']),
                'kyn' => $kyn,
                'st' => $st,
                'tech' => $tc,
                'key' => [$debut ?? $valid ?? 0, self::idNum($id)],
            ];
        }

        return ['history' => $history, 'tech' => $tech, 'tickets' => $tickets, 'activ' => $activ, 'fytById' => $fytById];
    }

    // =====================================================================
    //  TRAITEMENT
    // =====================================================================

    /**
     * @param array $donnee1 résultat de parseDonnee1
     * @param array $donnee2 résultat de parseDonnee2
     * @return array{sheets: array<string, array{title:string, rows: array}>, stats: array}
     */
    public static function process(array $donnee1, array $donnee2): array
    {
        // Restaurer les FYT absents/non calculés dans les cellules à formule de la feuille 1.
        $fytById = $donnee2['fytById'] ?? [];
        foreach ($donnee1 as &$categoryRows) {
            foreach ($categoryRows as &$categoryRow) {
                $currentFyt = trim((string) ($categoryRow[0] ?? ''));
                $id = self::norm(trim((string) ($categoryRow[1] ?? '')));
                if (!preg_match('/^FYT\\d+$/i', $currentFyt) && $id !== '' && isset($fytById[$id])) {
                    $categoryRow[0] = $fytById[$id];
                }
            }
            unset($categoryRow);
        }
        unset($categoryRows);

        // Intitulé manquant -> intitulé le plus fréquent pour le même code clôture (ex. INR1f = Problème d'accès PM)
        $freq = [];
        foreach ($donnee2['history'] as $h) {
            if ($h['code'] !== '' && $h['intitule'] !== '') {
                $freq[strtoupper($h['code'])][$h['intitule']] = ($freq[strtoupper($h['code'])][$h['intitule']] ?? 0) + 1;
            }
        }
        foreach ($donnee2['history'] as &$h) {
            if ($h['intitule'] === '' && $h['code'] !== '' && isset($freq[strtoupper($h['code'])])) {
                $f = $freq[strtoupper($h['code'])];
                arsort($f);
                $h['intitule'] = (string) array_key_first($f);
            }
        }
        unset($h);

        $byId = [];
        $byFyt = [];
        $lastByTicket = []; // proxy de la clôture du ticket si la colonne « Fermé » est vide
        foreach ($donnee2['history'] as $h) {
            $byId[$h['id']] = $h;
            $byFyt[$h['fyt']][] = $h;
            $e = $h['valid'] ?? $h['debut'];
            if ($h['ticket'] !== '' && $e !== null && $e > ($lastByTicket[$h['ticket']] ?? 0)) {
                $lastByTicket[$h['ticket']] = $e;
            }
        }
        foreach ($byFyt as &$list) {
            usort($list, fn ($a, $b) => $a['key'] <=> $b['key']);
        }
        unset($list);

        $sheets = [];
        $stats = [];

        foreach (self::CATEGORIES as $key => $def) {
            $rows = [];
            $kinds = [];
            $ok = $ko = $miss = $nol = 0;
            $racc = $key === 'garantie_racc';
            $layout = self::layout($key);

            foreach ($donnee1[$key] ?? [] as [$fyt, $id]) {
                $base = $byId[$id] ?? null;
                if ($base === null) {
                    $rows[] = array_merge([$fyt, $id], array_fill(0, count($layout['header']) - 3, ''), [self::ETAT_BASE_MISSING]);
                    $kinds[] = 'o';
                    $miss++;
                    continue;
                }
                $fytKey = $base['fyt'] !== '' ? $base['fyt'] : $fyt;
                $link = self::findLinked($base, $byFyt[$fytKey] ?? [], $def);
                $baseTicket = $donnee2['tickets'][$base['ticket']] ?? [null, null];

                $line = self::flat($base, $fyt);
                if ($link) {
                    $linkTicket = $donnee2['tickets'][$link['ticket']] ?? [null, null];
                    $closed = $linkTicket[1] ?? $baseTicket[1];
                    $closeEst = $closed ?? ($lastByTicket[$link['ticket']] ?? null) ?? ($link['valid'] ?? $link['debut']);
                    $days = self::computeDays($key, $base, $link, $baseTicket[0], $linkTicket[1] ?? null);
                    $etat = self::etatFor($key, $base, $link, $days);
                    $line = array_merge($line, self::flat($link, null, true), [self::fmtDate($closeEst), $days, $etat]);
                } else {
                    $etat = self::etatFor($key, $base, null, '');
                    $line = array_merge($line, array_fill(0, 11, 'Vide'), [self::fmtDate($baseTicket[1]), '', $etat]);
                }

                // Mise en forme identique au classeur « solution » : sans Typologie/Statut, avec « Ouvert le »
                $out = [$line[0], $line[1], $line[2], $line[3], $line[4], $line[5], self::fmtDate($baseTicket[0])];
                if ($racc) {
                    $out[] = self::fmtDate($donnee2['activ'][$base['id']] ?? null);
                }
                array_push($out, $line[8], $line[9], $line[10], $line[11]);
                array_push($out, $line[12], $line[13], $line[14], $line[15], $line[16]);
                if (!$racc) {
                    $out[] = $link ? $line[23] : 'Vide';
                }
                array_push($out, $line[19], $line[20], $line[21], $line[22], $line[24], $line[25]);

                if (!$link) {
                    $kinds[] = 'o'; // pas d'intervention liée : ni vert ni rouge
                    $nol++;
                } elseif (str_starts_with($etat, 'Validé')) {
                    $kinds[] = 'v';
                    $ok++;
                } elseif (str_starts_with($etat, 'Contestable')) {
                    $kinds[] = 'c';
                    $ko++;
                } else {
                    $kinds[] = 'o';
                }
                $rows[] = $out;
            }

            $sheets[$key] = ['title' => $def['sheet'], 'rows' => $rows, 'kinds' => $kinds, 'header' => $layout['header'], 'nBase' => $layout['nBase'], 'nLink' => $layout['nLink']];
            $stats[$key] = ['title' => $def['sheet'], 'total' => count($rows), 'valide' => $ok, 'contestable' => $ko, 'introuvable' => $miss, 'sans_lien' => $nol];
        }

        return ['sheets' => $sheets, 'stats' => $stats];
    }

    /** En-têtes par catégorie, identiques au classeur de référence. */
    public static function layout(string $key): array
    {
        $racc = $key === 'garantie_racc';
        $intit = $racc ? 'Intitulé de code Cloture' : ($key === 'garantie_sav' ? 'Intitulé du Code de cloture' : 'Intitulé de Code Cloture');

        $base = ['FYT', 'Id RDV', 'N° Ticket', 'Code clôture', 'Début INTER', 'Date de validation', 'Ouvert le'];
        if ($racc) {
            $base[] = "Date D'activation";
        }
        array_push($base, $intit, 'KYN', 'Sous traitant', 'Tech');

        $link = ['Id RDV', 'N° Ticket', 'Code clôture', 'Début INTER', 'Date de validation'];
        if (!$racc) {
            $link[] = 'date de clôture de ticket';
        }
        array_push($link, $intit, 'KYN', 'Sous traitant', 'Tech');

        return [
            'header' => array_merge($base, $link, ['nb des Jours', 'Etat']),
            'nBase' => count($base),
            'nLink' => count($link),
        ];
    }

    private static function findLinked(array $base, array $candidates, array $def): ?array
    {
        $best = null;
        foreach ($candidates as $c) {
            if ($c['id'] === $base['id']) {
                continue;
            }
            $cmp = $c['key'] <=> $base['key'];
            if ($def['dir'] < 0 ? $cmp >= 0 : $cmp <= 0) {
                continue;
            }
            if (!self::matches($base, $c, $def)) {
                continue;
            }
            // le plus proche : -1 => la plus grande clé parmi les précédentes ; +1 => la plus petite parmi les suivantes
            if ($best === null || ($def['dir'] < 0 ? $c['key'] > $best['key'] : $c['key'] < $best['key'])) {
                $best = $c;
            }
        }

        return $best;
    }

    private static function matches(array $base, array $c, array $def): bool
    {
        if ($def['statut'] !== null) {
            $s = strtoupper(preg_replace('/\s+/', '', self::ascii($c['statut'])));
            if (!in_array($s, $def['statut'], true)) {
                return false;
            }
        }
        if ($def['typo'] !== null) {
            $t = strtoupper(trim(self::ascii($c['typo'])));
            $hit = false;
            foreach ($def['typo'] as $p) {
                if (str_starts_with($t, $p)) {
                    $hit = true;
                    break;
                }
            }
            if (!$hit) {
                return false;
            }
        }
        if ($def['ticket'] === 'same') {
            if ($base['ticket'] === '' || strcasecmp(trim($base['ticket']), trim($c['ticket'])) !== 0) {
                return false;
            }
        } elseif ($def['ticket'] === 'diff') {
            if (strcasecmp(trim($base['ticket']), trim($c['ticket'])) === 0 && $base['ticket'] !== '') {
                return false;
            }
        }
        if ($def['codes'] !== null) {
            $code = strtoupper(trim(self::ascii($c['code'])));
            $hit = false;
            foreach ($def['codes'] as $p) {
                if (str_ends_with($p, '*') ? str_starts_with($code, substr($p, 0, -1)) : $code === $p) {
                    $hit = true;
                    break;
                }
            }
            if (!$hit) {
                return false;
            }
        }

        return true;
    }

    /** Texte « Etat » propre à chaque catégorie. */
    private static function etatFor(string $key, array $base, ?array $link, int|string $days): string
    {
        $same = fn (string $a, string $b) => self::norm($a) === self::norm($b);

        switch ($key) {
            case 'garantie_racc':
            case 'garantie_sav':
                $label = $key === 'garantie_racc' ? 'Racc' : 'Sav';
                if (!$link) {
                    return "Contestable : hors garantie SAV. Aucune intervention ni aucun ticket précédent n'existent";
                }
                if ($days !== '' && abs((int) $days) <= self::GARANTIE_JOURS) {
                    return "Validé - Garantie {$label}";
                }

                return $key === 'garantie_racc' ? 'Contestable - hors garantie SAV' : 'Contestable - Hors Garantie Sav';

            case 'reprise_racc':
                return $link
                    ? self::ETAT_OK_SAME
                    : 'Contestable – pas d’intervention Reprise RACC ni avant ni après le SAV sur le même ticket';

            case 'nok_post_ret':
                return $link ? self::ETAT_OK_SAME : 'Contestable – Aucune intervention avec le même ticket';

            case 'nok_complexe':
                if (!$link) {
                    return '';
                }
                $code = strtoupper(trim($link['code']));
                if ($code === 'INR4B') {
                    return 'Validé – Intervention KO suite à un échec d’intervention, nécessitant une nacelle pour la prochaine intervention.';
                }
                if ($code === 'INR2F') {
                    return 'Validé – Intervention KO suite à une intervention échouée, due à la nécessité de deux techniciens pour la prochaine intervention';
                }

                return 'Validé – Intervention KO suite à un échec d’intervention (' . $link['intitule'] . ')';

            case 'probleme_acces':
                if (!$link) {
                    return 'Contestable – Aucune intervention avec le même intitulé du code de clôture (check)';
                }
                if ($same($base['intitule'], $link['intitule'])) {
                    return 'Contestable - L’intitulé du code de clôture de l’intervention mentionnée (' . $base['intitule']
                        . ') est le même que celui de l’intervention la plus proche (+1) (' . $link['id'] . ')';
                }

                return 'Validé - L’intitulé du code de clôture de l’intervention mentionnée (' . $base['intitule']
                    . ') diffère de celui de l’intervention la plus proche (+1) (' . $link['id'] . ')';

            case 'repetition_acces':
                if (!$link) {
                    return 'Contestable – Aucune intervention avec le même intitulé du code de clôture (check)';
                }
                if ($same($base['intitule'], $link['intitule'])) {
                    return 'Validé - L’intitulé du code de clôture des interventions est le même.';
                }
                $bi = self::norm($base['intitule']);
                $li = self::norm($link['intitule']);
                $pmPbo = (str_contains($bi, 'acces pm') && str_contains($li, 'acces pbo'))
                    || (str_contains($bi, 'acces pbo') && str_contains($li, 'acces pm'));
                if ($pmPbo) {
                    return "Validé - l'intervention problème accès PM n'est pas facturable (résolution PM après problème accès PBO)";
                }

                return 'Contestable - L’intitulé du code de clôture de l’intervention (' . $base['intitule']
                    . ') est différent de celui de l’intervention précédente (' . $link['intitule'] . ')';
        }

        return $link ? self::ETAT_OK_OTHER : self::ETAT_KO_OTHER;
    }

    /** « nb des Jours » selon la catégorie (jours ouvrés inclusifs, fériés français exclus). */
    /**
     * Formules du classeur de référence (NB.JOURS.OUVRES signé, fériés exclus) :
     *  - Garantie RACC        : (Date d'activation ; Ouvert le)
     *  - Garantie SAV         : (clôture du ticket lié ; Ouvert le)
     *  - NOK POST RET / NOK COMPLEXE : (clôture du ticket lié ; Date de validation)
     *  - Reprise RACC / Problème d'accès / Répétition : (Date de validation ; clôture du ticket lié)
     */
    private static function computeDays(string $key, array $base, array $link, ?int $baseTicketOpened, ?int $linkTicketClosed): int|string
    {
        $bd = $base['debut'] ?? $base['valid'];
        $ld = $link['debut'] ?? $link['valid'];

        switch ($key) {
            case 'garantie_racc':
            case 'garantie_sav':
                $from = $baseTicketOpened ?? $bd;

                return ($from && $ld) ? self::networkDays($from, $ld) : '';

            case 'repetition_acces':
                $to = $linkTicketClosed ?? $ld;

                return ($bd && $to) ? self::networkDays($bd, $to) : '';

            case 'nok_post_ret':
            case 'nok_complexe':
                return ($bd && $ld) ? -self::networkDays($bd, $ld) : '';

            default: // reprise_racc, probleme_acces
                return ($bd && $ld) ? self::networkDays($bd, $ld) : '';
        }
    }

    /** NB.JOURS.OUVRES(début ; fin) : négatif si début > fin. */
    private static function ndSigned(?int $a, ?int $b): int|string
    {
        if (!$a || !$b) {
            return '';
        }

        return ($a > $b ? -1 : 1) * self::networkDays($a, $b);
    }

    /** NB.JOURS.OUVRES inclusif (début et fin comptés), fériés français exclus. */
    public static function networkDays(int $a, int $b): int
    {
        if ($a > $b) {
            [$a, $b] = [$b, $a];
        }
        $d1 = (int) floor($a / 86400);
        $d2 = (int) floor($b / 86400);
        if ($d2 - $d1 > 20000) {
            return (int) round(($d2 - $d1) * 5 / 7);
        }

        $hol = [];
        for ($y = (int) gmdate('Y', $a); $y <= (int) gmdate('Y', $b); $y++) {
            foreach (self::frHolidays($y) as $h) {
                $hol[$h] = true;
            }
        }

        $n = 0;
        for ($d = $d1; $d <= $d2; $d++) {
            $dow = (int) gmdate('N', $d * 86400); // 1..7
            if ($dow >= 6) {
                continue;
            }
            if (isset($hol[gmdate('Y-m-d', $d * 86400)])) {
                continue;
            }
            $n++;
        }

        return $n;
    }

    /**
     * Calcule le dimanche de Pâques (calendrier grégorien), sans extension calendar.
     * Retourne le numéro du jour Unix pour rester compatible avec le calcul des fériés.
     */
    private static function easterSundayDayNumber(int $year): int
    {
        $a = $year % 19;
        $b = intdiv($year, 100);
        $c = $year % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $f = intdiv($b + 8, 25);
        $g = intdiv($b - $f + 1, 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $month = intdiv($h + $l - 7 * $m + 114, 31);
        $day = (($h + $l - 7 * $m + 114) % 31) + 1;

        return (int) floor(gmmktime(0, 0, 0, $month, $day, $year) / 86400);
    }

    private static function frHolidays(int $y): array
    {
        static $cache = [];
        if (isset($cache[$y])) {
            return $cache[$y];
        }
        $easter = self::easterSundayDayNumber($y);
        $fmt = fn (int $d) => gmdate('Y-m-d', $d * 86400);

        return $cache[$y] = [
            "$y-01-01", "$y-05-01", "$y-05-08", "$y-07-14", "$y-08-15", "$y-11-01", "$y-11-11", "$y-12-25",
            $fmt($easter + 1), $fmt($easter + 39), $fmt($easter + 50),
        ];
    }

    private static function flat(array $h, ?string $fytFallback, bool $linked = false): array
    {
        $cells = [
            $h['id'], $h['ticket'], $h['code'], self::fmtDate($h['debut']), self::fmtDate($h['valid']),
            $h['typo'], $h['statut'], $h['intitule'], $h['kyn'], $h['st'], $h['tech'],
        ];
        if ($linked) {
            return $cells;
        }

        return array_merge([$h['fyt'] !== '' ? $h['fyt'] : (string) $fytFallback], $cells);
    }

    private static function daysBetween(array $pair): int|string
    {
        [$a, $b] = $pair; // $a = intervention la plus ancienne, $b = la plus récente
        $ta = $a['valid'] ?? $a['debut'];
        $tb = $b['debut'] ?? $b['valid'];
        if ($ta === null || $tb === null) {
            return '';
        }

        return (int) floor(abs($tb - $ta) / 86400);
    }

    // =====================================================================
    //  OUTILS
    // =====================================================================

    public static function fmtDate(?int $ts): string
    {
        return $ts ? gmdate('d/m/Y H:i', $ts) : '';
    }

    /** Valeur Excel / texte / DateTime -> timestamp UTC (ou null). Une heure seule (0) = vide. */
    public static function toTs(mixed $v): ?int
    {
        if ($v === null || $v === '' || $v === 'Vide' || (is_string($v) && str_starts_with($v, '#'))) {
            return null;
        }
        if ($v instanceof DateTimeInterface) {
            $ts = (int) $v->format('U') + (int) $v->getOffset();

            return $ts > 86400 ? $ts : null;
        }
        if (is_numeric($v)) {
            $n = (float) $v;
            if ($n < 20000) {
                return null; // 0, heure seule, ...
            }

            return (int) round(($n - 25569) * 86400);
        }
        if (is_string($v)) {
            $s = trim($v);
            if (preg_match('#^(\d{1,2})/(\d{1,2})/(\d{4})(?:\s+(\d{1,2}):(\d{2})(?::(\d{2}))?)?$#', $s, $m)) {
                return gmmktime((int) ($m[4] ?? 0), (int) ($m[5] ?? 0), (int) ($m[6] ?? 0), (int) $m[2], (int) $m[1], (int) $m[3]);
            }
            $t = strtotime($s . ' UTC');

            return $t === false ? null : $t;
        }

        return null;
    }

    private static function clean(mixed $v): string
    {
        if ($v === null || is_array($v)) {
            return '';
        }
        $s = trim(preg_replace('/\s+/', ' ', (string) $v));

        return $s === '#N/A' ? '' : $s;
    }

    private static function idNum(string $id): int
    {
        return preg_match('/(\d+)\s*$/', $id, $m) ? (int) $m[1] : 0;
    }

    private static function findCol(array $head, array $names): ?int
    {
        foreach ($names as $n) {
            $i = array_search($n, $head, true);
            if ($i !== false) {
                return (int) $i;
            }
        }

        return null;
    }

    /** Retire les accents (table fixe : fonctionne aussi sous Windows, où iconv//TRANSLIT est peu fiable). */
    private static function ascii(string $s): string
    {
        return strtr($s, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a', 'å' => 'a',
            'ç' => 'c',
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
            'ñ' => 'n',
            'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o',
            'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
            'ý' => 'y', 'ÿ' => 'y', 'œ' => 'oe', 'æ' => 'ae',
            'À' => 'A', 'Â' => 'A', 'Ä' => 'A', 'Á' => 'A', 'Ã' => 'A', 'Å' => 'A',
            'Ç' => 'C',
            'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E',
            'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I',
            'Ñ' => 'N',
            'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Ö' => 'O', 'Õ' => 'O',
            'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U',
            'Ý' => 'Y', 'Œ' => 'OE', 'Æ' => 'AE',
            "\u{00A0}" => ' ', "\u{2019}" => "'",
        ]);
    }

    /** minuscule, sans accents, espaces/ponctuation normalisés */
    public static function norm(string $s): string
    {
        $s = strtolower(self::ascii(str_replace(['°', 'º', '˚'], 'o', trim($s))));
        $s = str_replace(['’', '`', '´'], "'", $s);

        return trim(preg_replace('/\s+/', ' ', $s));
    }
}
