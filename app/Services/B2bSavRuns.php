<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Shared\Date as XlDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Suivi des factures B2B SAV générées jour par jour, cumul du mois et
 * export consolidé de fin de mois.
 */
class B2bSavRuns
{
    private const SHEETS = ['lie' => 'LIE', 'wsf' => 'WSF', 'autres' => 'AUTRES'];

    public function normalizeMonth(?string $month): string
    {
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $month) ? (string) $month : now()->format('Y-m');
    }

    /** Enregistre un passage (résultat de FactureB2bProcessor::process). */
    public function record(array $result, ?string $interventionName, ?string $validationName, ?string $month, ?int $userId): int
    {
        $month = $this->normalizeMonth($month);

        $lines = [];
        $agg = [];

        foreach (self::SHEETS as $key => $label) {
            $header = $result[$key]['header'] ?? [];
            $rows = $result[$key]['rows'] ?? [];
            $ti = array_search('TOTAL', $header, true);
            $iRef = $this->idx($header, ['REF_PARTENAIRE']);
            $iEtat = $this->idx($header, ['ETAT']);
            $iCode = $this->idx($header, ['CODE_CLOTURE', 'CODE_RESULTAT']);
            $iRegle = $this->idx($header, ['Règles facturation', 'Règles facturation ']);
            $iDate = $this->idx($header, ['DATE_RV', 'DATE_RDV']);
            $cut = fn ($row, $i, $n) => $i === null || ($row[$i] ?? null) === null || trim((string) $row[$i]) === ''
                ? null : mb_substr(trim((string) $row[$i]), 0, $n);
            $agg[$key] = ['n' => count($rows), 't' => 0.0];

            foreach ($rows as $row) {
                $code = trim((string) ($row[0] ?? ''));
                $tot = $ti === false ? 0.0 : (float) ($row[$ti] ?? 0);
                $agg[$key]['t'] += $tot;

                $lines[] = [
                    'sheet'      => $key,
                    'code_inter' => $code === '' ? null : mb_substr($code, 0, 100),
                    'total'      => round($tot, 2),
                    'counted'    => true, // recalculé par recount() : le total le plus grand gagne
                    'ref'        => $cut($row, $iRef, 100),
                    'etat'       => $cut($row, $iEtat, 60),
                    'code'       => $cut($row, $iCode, 60),
                    'regle'      => $cut($row, $iRegle, 150),
                    'date_rv'    => $cut($row, $iDate, 30),
                ];
            }
        }

        $dir = storage_path('app/b2b_sav');
        if (! is_dir($dir) && ! mkdir($dir, 0775, true) && ! is_dir($dir)) {
            throw new \RuntimeException('Impossible de créer le dossier de stockage B2B SAV.');
        }

        return DB::transaction(function () use ($result, $interventionName, $validationName, $month, $userId, $lines, $agg, $dir) {
            $runId = DB::table('b2b_sav_runs')->insertGetId([
                'month'             => $month,
                'user_id'           => $userId,
                'intervention_name' => $interventionName ? mb_substr($interventionName, 0, 255) : null,
                'validation_name'   => $validationName ? mb_substr($validationName, 0, 255) : null,
                'nb_lie'            => $agg['lie']['n'],
                'nb_wsf'            => $agg['wsf']['n'],
                'nb_autres'         => $agg['autres']['n'],
                'total_lie'         => round($agg['lie']['t'], 2),
                'total_wsf'         => round($agg['wsf']['t'], 2),
                'total_autres'      => round($agg['autres']['t'], 2),
                'total'             => round($agg['lie']['t'] + $agg['wsf']['t'] + $agg['autres']['t'], 2),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            foreach (array_chunk($lines, 500) as $chunk) {
                DB::table('b2b_sav_run_lines')->insert(array_map(fn ($l) => $l + ['run_id' => $runId], $chunk));
            }

            $payload = [];
            foreach (array_keys(self::SHEETS) as $key) {
                $payload[$key] = [
                    'header' => $result[$key]['header'] ?? [],
                    'rows'   => array_values($result[$key]['rows'] ?? []),
                ];
            }

            $file = $dir . '/run_' . $runId . '.json.gz';
            file_put_contents($file, gzencode(json_encode(
                $payload,
                JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR
            ), 6));

            DB::table('b2b_sav_runs')->where('id', $runId)->update(['data_path' => $file]);

            // En cas de doublon dans le mois, la version avec le total le plus grand gagne.
            $this->recount($month);

            return $runId;
        });
    }

    private function idx(array $header, array $names): ?int
    {
        foreach ($names as $n) {
            $i = array_search($n, $header, true);
            if ($i !== false) {
                return (int) $i;
            }
        }

        return null;
    }

    /** Écarts uniquement : même intervention dans 2 passages avec un TOTAL différent. */
    public function conflicts(string $month): array
    {
        return array_values(array_filter($this->repeats($month), fn ($e) => ! $e['same']));
    }

    /**
     * Toutes les interventions répétées dans plusieurs passages du mois (doublons),
     * avec « same » = même total, sinon l'écart et la raison probable
     * (état, code de clôture, règle ou feuille qui ont changé).
     */
    public function repeats(string $month): array
    {
        $codes = DB::table('b2b_sav_run_lines as l')
            ->join('b2b_sav_runs as r', 'r.id', '=', 'l.run_id')
            ->where('r.month', $month)->where('l.counted', 0)->whereNotNull('l.code_inter')
            ->distinct()->pluck('l.code_inter')->all();

        if (! $codes) {
            return [];
        }

        $occ = [];
        foreach (array_chunk($codes, 500) as $chunk) {
            $rows = DB::table('b2b_sav_run_lines as l')
                ->join('b2b_sav_runs as r', 'r.id', '=', 'l.run_id')
                ->where('r.month', $month)->whereIn('l.code_inter', $chunk)
                ->orderBy('l.run_id')->orderBy('l.id')
                ->get(['l.run_id', 'l.sheet', 'l.code_inter', 'l.total', 'l.counted', 'l.ref', 'l.etat', 'l.code', 'l.regle', 'l.date_rv', 'r.created_at']);

            foreach ($rows as $x) {
                $k = (string) $x->code_inter;
                $rid = (int) $x->run_id;
                if (! isset($occ[$k][$rid])) {
                    $occ[$k][$rid] = [
                        'run_id'  => $rid,
                        'date'    => \Illuminate\Support\Carbon::parse($x->created_at)->format('d/m/Y H:i'),
                        'sheet'   => strtoupper((string) $x->sheet),
                        'total'   => 0.0,
                        'counted' => false,
                        'ref'     => $x->ref,
                        'etat'    => $x->etat,
                        'code'    => $x->code,
                        'regle'   => $x->regle,
                    ];
                }
                $occ[$k][$rid]['total'] += (float) $x->total;
                $occ[$k][$rid]['counted'] = $occ[$k][$rid]['counted'] || (bool) $x->counted;
            }
        }

        $out = [];
        foreach ($occ as $code => $byRun) {
            $list = array_values($byRun);
            if (count($list) < 2) {
                continue;
            }

            $keptTotal = null;
            foreach ($list as $item) {
                if ($item['counted']) {
                    $keptTotal = round($item['total'], 2);
                    break;
                }
            }

            for ($i = 1; $i < count($list); $i++) {
                $first = $list[$i - 1];
                $n = $list[$i];
                $diff = round($n['total'] - $first['total'], 2);
                $same = abs($diff) < 0.005;

                $why = [];
                $show = fn ($v) => ($v === null || $v === '') ? '—' : $v;
                if ($first['etat'] !== $n['etat']) {
                    $why[] = 'État : ' . $show($first['etat']) . ' → ' . $show($n['etat']);
                }
                if ($first['code'] !== $n['code']) {
                    $why[] = 'Code clôture : ' . $show($first['code']) . ' → ' . $show($n['code']);
                }
                if ($first['regle'] !== $n['regle']) {
                    $why[] = 'Règle : ' . $show($first['regle']) . ' → ' . $show($n['regle']);
                }
                if ($first['sheet'] !== $n['sheet']) {
                    $why[] = 'Feuille : ' . $first['sheet'] . ' → ' . $n['sheet'];
                }
                if (! $same && ! $why) {
                    $noDetail = $first['etat'] === null && $first['code'] === null && $first['regle'] === null;
                    $why[] = $noDetail
                        ? 'Détail indisponible (passage enregistré avant la mise à jour)'
                        : 'Même état, même code et même règle : montant différent (prix ou paramètres modifiés)';
                }

                $out[] = [
                    'code'       => (string) $code,
                    'ref'        => $first['ref'] ?: $n['ref'],
                    'first'      => $first,
                    'next'       => $n,
                    'kept_total' => $keptTotal ?? round(max($first['total'], $n['total']), 2),
                    'diff'       => $diff,
                    'same'       => $same,
                    'reasons'    => $same ? [] : $why,
                ];
            }
        }

        usort($out, fn ($a, $b) => [$a['same'], -abs($a['diff']), $a['code']] <=> [$b['same'], -abs($b['diff']), $b['code']]);

        return $out;
    }

    /** Recalcule nouveau / doublons d'un passage à partir de ses lignes. */
    public function refreshRun(int $runId): void
    {
        $new = DB::table('b2b_sav_run_lines')->where('run_id', $runId)->where('counted', 1)
            ->selectRaw('count(*) as n, coalesce(sum(total), 0) as t')->first();
        $dup = DB::table('b2b_sav_run_lines')->where('run_id', $runId)->where('counted', 0)
            ->selectRaw('count(*) as n, coalesce(sum(total), 0) as t')->first();

        DB::table('b2b_sav_runs')->where('id', $runId)->update([
            'nb_new'    => (int) $new->n,
            'total_new' => round((float) $new->t, 2),
            'nb_dup'    => (int) $dup->n,
            'total_dup' => round((float) $dup->t, 2),
        ]);
    }

    /**
     * Recalcule, pour tout le mois, quelles lignes comptent :
     * le total le plus grand gagne ; à total égal, le passage le plus récent gagne.
     */
    public function recount(string $month): void
    {
        $totals = DB::table('b2b_sav_run_lines as l')
            ->join('b2b_sav_runs as r', 'r.id', '=', 'l.run_id')
            ->where('r.month', $month)
            ->whereNotNull('l.code_inter')
            ->where('l.code_inter', '!=', '')
            ->groupBy('l.code_inter', 'l.run_id')
            ->selectRaw('l.code_inter, l.run_id, SUM(l.total) as run_total')
            ->get();

        $best = []; // code_inter => ['run_id' => int, 'total' => float]
        foreach ($totals as $row) {
            $code = (string) $row->code_inter;
            $rid = (int) $row->run_id;
            $tot = round((float) $row->run_total, 2);

            if (
                ! isset($best[$code])
                || $tot > $best[$code]['total']
                || ($tot === $best[$code]['total'] && $rid > $best[$code]['run_id'])
            ) {
                $best[$code] = ['run_id' => $rid, 'total' => $tot];
            }
        }

        $runIds = DB::table('b2b_sav_runs')->where('month', $month)->orderBy('id')->pluck('id');

        foreach ($runIds as $runId) {
            $runId = (int) $runId;
            $lines = DB::table('b2b_sav_run_lines')->where('run_id', $runId)->get(['id', 'code_inter', 'counted']);
            $toOn = [];
            $toOff = [];

            foreach ($lines as $l) {
                $code = (string) $l->code_inter;
                $counted = $code === '' || ($best[$code]['run_id'] ?? null) === $runId;

                if ($counted && ! $l->counted) {
                    $toOn[] = $l->id;
                } elseif (! $counted && $l->counted) {
                    $toOff[] = $l->id;
                }
            }

            foreach (array_chunk($toOn, 500) as $c) {
                DB::table('b2b_sav_run_lines')->whereIn('id', $c)->update(['counted' => 1]);
            }
            foreach (array_chunk($toOff, 500) as $c) {
                DB::table('b2b_sav_run_lines')->whereIn('id', $c)->update(['counted' => 0]);
            }

            $this->refreshRun($runId);
        }
    }

    public function deleteRun(int $runId): ?string
    {
        $run = DB::table('b2b_sav_runs')->where('id', $runId)->first();
        if (! $run) {
            return null;
        }

        DB::transaction(function () use ($runId, $run) {
            DB::table('b2b_sav_run_lines')->where('run_id', $runId)->delete();
            DB::table('b2b_sav_runs')->where('id', $runId)->delete();
            $this->recount($run->month);
        });

        if ($run->data_path && is_file($run->data_path)) {
            @unlink($run->data_path);
        }

        return $run->month;
    }

    /** Données de la page : cumul du mois + liste des passages. */
    public function summary(string $month): array
    {
        $runs = DB::table('b2b_sav_runs')->where('month', $month)->orderBy('id')->get();

        $by = DB::table('b2b_sav_run_lines as l')
            ->join('b2b_sav_runs as r', 'r.id', '=', 'l.run_id')
            ->where('r.month', $month)->where('l.counted', 1)
            ->selectRaw('l.sheet as sheet, count(*) as n, coalesce(sum(l.total), 0) as t')
            ->groupBy('l.sheet')->get()->keyBy('sheet');

        $cell = fn (string $k) => [
            'nb'    => (int) ($by[$k]->n ?? 0),
            'total' => round((float) ($by[$k]->t ?? 0), 2),
        ];

        $repeats = $this->repeats($month);
        $ecarts = array_values(array_filter($repeats, fn ($e) => ! $e['same']));
        $ecartsByRun = [];
        foreach ($ecarts as $e) {
            $ignoredRunId = ! $e['next']['counted'] ? $e['next']['run_id'] : $e['first']['run_id'];
            $ecartsByRun[$ignoredRunId] = ($ecartsByRun[$ignoredRunId] ?? 0) + 1;
        }

        $cum = 0.0;
        $list = [];
        foreach ($runs as $r) {
            $cum += (float) $r->total_new;
            $list[] = [
                'id'        => (int) $r->id,
                'date'      => \Illuminate\Support\Carbon::parse($r->created_at)->format('d/m/Y H:i'),
                'files'     => trim(($r->intervention_name ?? '') . ' · ' . ($r->validation_name ?? ''), ' ·'),
                'nb_lie'    => (int) $r->nb_lie,
                'nb_wsf'    => (int) $r->nb_wsf,
                'nb_autres' => (int) $r->nb_autres,
                'total'     => (float) $r->total,
                'nb_new'    => (int) $r->nb_new,
                'total_new' => (float) $r->total_new,
                'nb_dup'    => (int) $r->nb_dup,
                'total_dup' => (float) $r->total_dup,
                'nb_ecarts' => (int) ($ecartsByRun[(int) $r->id] ?? 0),
                'cumul'     => round($cum, 2),
            ];
        }

        $lie = $cell('lie');
        $wsf = $cell('wsf');
        $autres = $cell('autres');

        $months = DB::table('b2b_sav_runs')
            ->selectRaw('month, count(*) as runs, coalesce(sum(total_new), 0) as total')
            ->groupBy('month')->orderByDesc('month')->limit(12)->get()
            ->map(fn ($m) => ['month' => $m->month, 'runs' => (int) $m->runs, 'total' => round((float) $m->total, 2)])
            ->all();

        return [
            'month'     => $month,
            'total'     => round($lie['total'] + $wsf['total'] + $autres['total'], 2),
            'lie'       => $lie,
            'wsf'       => $wsf,
            'autres'    => $autres,
            'nb_runs'   => count($list),
            'nb_dup'    => array_sum(array_column($list, 'nb_dup')),
            'nb_ecarts' => count($ecarts),
            'ecarts'    => $ecarts,
            'doublons'  => $repeats,
            'last'      => $list ? end($list)['date'] : null,
            'runs'      => array_reverse($list),
            'months'    => $months,
        ];
    }

    /** Charge les lignes complètes d'un passage. */
    private function load(object $run): ?array
    {
        if (! $run->data_path || ! is_file($run->data_path)) {
            return null;
        }
        $json = @gzdecode((string) file_get_contents($run->data_path));

        return $json === false ? null : json_decode($json, true);
    }

    /** Excel d'un seul passage (toutes les lignes du fichier du jour). */
    public function writeRun(int $runId, string $path): bool
    {
        $run = DB::table('b2b_sav_runs')->where('id', $runId)->first();
        $data = $run ? $this->load($run) : null;
        if (! $data) {
            return false;
        }

        $sheets = [];
        foreach (self::SHEETS as $key => $label) {
            if ($key === 'autres' && empty($data[$key]['rows'])) {
                continue;
            }
            $sheets[$label] = [$data[$key]['header'], $data[$key]['rows']];
        }
        $this->writeWorkbook($sheets, $path);

        return true;
    }

    /** Excel consolidé du mois : feuilles LIE / WSF / AUTRES, doublons ignorés (total le plus grand conservé). */
    public function writeMonth(string $month, string $path): bool
    {
        $runs = DB::table('b2b_sav_runs')->where('month', $month)->orderBy('id')->get();
        if ($runs->isEmpty()) {
            return false;
        }

        $acc = [];
        foreach (self::SHEETS as $key => $label) {
            $acc[$key] = ['header' => null, 'rows' => []];
        }

        foreach ($runs as $run) {
            $data = $this->load($run);
            if (! $data) {
                continue;
            }

            $skip = array_flip(
                DB::table('b2b_sav_run_lines')->where('run_id', $run->id)->where('counted', 0)
                    ->whereNotNull('code_inter')->distinct()->pluck('code_inter')->all()
            );

            foreach (array_keys(self::SHEETS) as $key) {
                $acc[$key]['header'] ??= $data[$key]['header'];
                foreach ($data[$key]['rows'] as $row) {
                    $code = trim((string) ($row[0] ?? ''));
                    if ($code !== '' && isset($skip[$code])) {
                        continue;
                    }
                    $acc[$key]['rows'][] = $row;
                }
            }
        }

        $sheets = [];
        foreach (self::SHEETS as $key => $label) {
            if ($acc[$key]['header'] === null) {
                continue;
            }
            if ($key === 'autres' && empty($acc[$key]['rows'])) {
                continue;
            }
            $sheets[$label] = [$acc[$key]['header'], $acc[$key]['rows']];
        }
        if (! $sheets) {
            return false;
        }

        $this->writeWorkbook($sheets, $path);

        return true;
    }

    private function writeWorkbook(array $sheets, string $path): void
    {
        $book = new Spreadsheet();
        $book->removeSheetByIndex(0);

        foreach ($sheets as $title => [$header, $rows]) {
            $this->addSheet($book, (string) $title, $header, array_values($rows));
        }

        $book->setActiveSheetIndex(0);
        $writer = new Xlsx($book);
        $writer->setPreCalculateFormulas(false);
        $writer->save($path);
        $book->disconnectWorksheets();
    }

    private function addSheet(Spreadsheet $book, string $title, array $header, array $rows): void
    {
        $sheet = $book->createSheet();
        $sheet->setTitle($title);

        $sheet->fromArray(self::protectFormulas(array_merge([$header], $rows)), null, 'A1', true);

        $lastColumn = $sheet->getHighestColumn();
        $lastRow = max(1, count($rows) + 1);

        $sheet->getStyle("A1:{$lastColumn}1")->getFont()->setBold(true);

        foreach (['DATE_RV', 'DATE_RDV'] as $dateColumn) {
            $index = array_search($dateColumn, $header, true);
            if ($index === false) {
                continue;
            }
            $letter = Coordinate::stringFromColumnIndex($index + 1);
            foreach ($rows as $rowNumber => $row) {
                $value = $row[$index] ?? null;
                if (! empty($value)) {
                    $timestamp = strtotime((string) $value);
                    if ($timestamp !== false) {
                        $sheet->setCellValue($letter . ($rowNumber + 2), XlDate::PHPToExcel($timestamp));
                    }
                }
            }
            if ($lastRow >= 2) {
                $sheet->getStyle("{$letter}2:{$letter}{$lastRow}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_XLSX14);
            }
        }

        $codeIndex = array_search('CODE_CLOTURE', $header, true);
        if ($codeIndex === false) {
            $codeIndex = array_search('CODE_RESULTAT', $header, true);
        }
        if ($codeIndex !== false) {
            foreach ($rows as $rowNumber => $row) {
                $code = $row[$codeIndex] ?? null;
                if ($code !== null && strcasecmp(trim((string) $code), 'RET1b') === 0) {
                    $excelRow = $rowNumber + 2;
                    $sheet->getStyle("A{$excelRow}:{$lastColumn}{$excelRow}")
                        ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFF2CC');
                }
            }
        }

        foreach (range(1, max(1, count($header))) as $columnNumber) {
            $sheet->getColumnDimensionByColumn($columnNumber)->setWidth(16);
        }
    }

    private static function protectFormulas(array $rows): array
    {
        foreach ($rows as &$row) {
            foreach ($row as &$value) {
                if (is_string($value) && str_starts_with(ltrim($value), '=')) {
                    $text = new RichText();
                    $text->createText($value);
                    $value = $text;
                }
            }
            unset($value);
        }
        unset($row);

        return $rows;
    }
}