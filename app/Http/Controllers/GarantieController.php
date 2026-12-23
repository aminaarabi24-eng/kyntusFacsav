<?php

namespace App\Http\Controllers;

use App\Services\GarantieBundle;
use App\Services\GarantieProcessor;
use App\Services\XlsxStream;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Throwable;

class GarantieController extends Controller
{
    public function index()
    {
        return view('garanties.index', ['result' => null]);
    }

    public function process(Request $request)
    {
        set_time_limit(600);
        ini_set('memory_limit', '1024M');

        $request->validate([
            'classeur' => ['required', 'file', 'extensions:xlsx,xlsm,xls'],
        ], [
            'classeur.required' => 'Importez le classeur Excel (feuille 1 = catégories, feuille 2 = export des interventions).',
            'classeur.extensions' => 'Fichier Excel attendu (.xlsx, .xlsm ou .xls).',
        ]);

        $tmpPath = null;

        try {
            $res = ['sheets' => [], 'stats' => []];

            // Un seul classeur : on repère la feuille « catégories » (Donnée 1) et la feuille « export » (Donnée 2)
            $d1 = [];
            $d2 = null;
            $lastErr = null;
            $seen = 0;

            $ext = strtolower($request->file('classeur')->getClientOriginalExtension());
            $realPath = $request->file('classeur')->getRealPath();

            foreach ($this->readSheets($realPath, $ext) as $rows) {
                $seen++;
                $rows = $this->withoutBundleColumns($rows);
                if (empty($d1)) {
                    $d1 = GarantieProcessor::parseDonnee1($rows);
                    if (!empty($d1)) {
                        continue;
                    }
                }
                if ($d2 === null) {
                    try {
                        $d2 = GarantieProcessor::parseDonnee2($rows);
                    } catch (Throwable $e) {
                        $lastErr = $e;
                    }
                }
                if (!empty($d1) && $d2 !== null) {
                    break;
                }
            }

            // Catégorie 8 : lue dans le même classeur, seulement si les colonnes bundle sont remplies
            $bundle = in_array($ext, ['xlsx', 'xlsm'], true)
                ? GarantieBundle::process($realPath)
                : null;

            // Un classeur qui ne contient que les données bundle est accepté
            if (!empty($d1) || $bundle === null) {
                if (empty($d1)) {
                    return back()->withErrors(['error' => "Feuille 1 introuvable : aucune catégorie reconnue (Garantie Racc, Garantie SAV, Nok Complexe, Suivi Par Reprise Racc, NOK POST RET, Problème d'accès PM-PBO, Répétition problème accès) avec les colonnes FYT / Id RDV dessous. Feuilles lues : {$seen}."]);
                }
                if ($d2 === null) {
                    return back()->withErrors(['error' => 'Feuille 2 introuvable : ' . ($lastErr ? $lastErr->getMessage() : 'export des interventions illisible.')]);
                }

                $res = GarantieProcessor::process($d1, $d2);
            }

            if ($bundle !== null) {
                $res['sheets']['sav_bundle'] = $bundle['sheet'];
                $res['stats']['sav_bundle'] = $bundle['stat'];
            }

            Log::info('Garanties', array_map(fn ($s) => $s['valide'] . '/' . $s['contestable'] . '/' . $s['introuvable'], $res['stats']));

            // Fichiers temporaires conservés 24 h (les saisies manuelles sont hors de ce dossier)
            $dir = storage_path('app/garantie');
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
            foreach (array_merge(
                glob($dir . '/*.xlsx') ?: [],
                glob($dir . '/*.json') ?: [],
                glob($dir . '/*.gz') ?: []
            ) as $old) {
                if (filemtime($old) < time() - 86400) {
                    @unlink($old);
                }
            }

            $token = Str::random(24);
            $tmpPath = $dir . '/' . $token . '.xlsx';
            $this->writeWorkbook($tmpPath, $res['sheets'], $res['stats']);

            // Fichiers prêts pour « Complétion Contestation » (GSAV/GRACC + Analyse)
            $counts = $this->writeContestationInputs($res['sheets'], $dir, $token);

            // Snapshot compressé pour recalculer immédiatement après saisie manuelle
            if ($bundle !== null) {
                $nonBundleSheets = $res['sheets'];
                unset($nonBundleSheets['sav_bundle']);
                $nonBundleStats = $res['stats'];
                unset($nonBundleStats['sav_bundle']);

                $encoded = json_encode([
                    'sheets' => $nonBundleSheets,
                    'stats' => $nonBundleStats,
                    'bundle_raw' => $bundle['raw'],
                    'n_gsav' => $counts['n_gsav'],
                ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

                if ($encoded !== false) {
                    @file_put_contents($dir . '/' . $token . '_ctx.json.gz', gzencode($encoded, 3));
                }
            }

            $tabs = [];
            foreach ($res['sheets'] as $key => $s) {
                $tabs[] = $this->buildTab($key, $s, $res['stats'][$key]);
            }

            return view('garanties.index', [
                'result' => [
                    'token' => $token,
                    'n_gsav' => $counts['n_gsav'],
                    'n_analyse' => $counts['n_analyse'],
                    'introuvables' => $bundle['introuvables'] ?? [],
                    'tabs' => $tabs,
                ],
            ]);
        } catch (Throwable $e) {
            if ($tmpPath && is_file($tmpPath)) {
                @unlink($tmpPath);
            }
            report($e);

            return back()->withErrors(['error' => ($e->getCode() === 1001 ? '' : 'Erreur : ') . $e->getMessage()]);
        }
    }

    /** Enregistre les MT/Période saisis manuellement et recalcule immédiatement les verdicts + Excel. */
    public function saveManual(Request $request)
    {
        set_time_limit(180);
        ini_set('memory_limit', '1024M');

        $validated = $request->validate([
            'token' => ['required', 'regex:/^[A-Za-z0-9]{24}$/'],
            'entries' => ['nullable', 'array'],
        ]);

        $token = $validated['token'];
        $dir = storage_path('app/garantie');
        $ctxPath = $dir . '/' . $token . '_ctx.json.gz';

        if (!is_file($ctxPath)) {
            return redirect()->route('garanties.index')
                ->withErrors(['error' => 'Session expirée (24 h dépassées). Relancez le traitement du classeur.']);
        }

        try {
            $rawJson = gzdecode((string) file_get_contents($ctxPath));
            $ctx = $rawJson === false ? null : json_decode($rawJson, true);
            if (!is_array($ctx) || empty($ctx['bundle_raw'])) {
                return redirect()->route('garanties.index')
                    ->withErrors(['error' => 'Données bundle introuvables. Relancez le traitement du classeur.']);
            }

            $info = GarantieBundle::saveManual($validated['entries'] ?? []);

            $bundle = GarantieBundle::evaluate(
                $ctx['bundle_raw']['check'],
                $ctx['bundle_raw']['all'],
                $ctx['bundle_raw']['paid']
            );

            $sheets = $ctx['sheets'] ?? [];
            $stats = $ctx['stats'] ?? [];
            $sheets['sav_bundle'] = $bundle['sheet'];
            $stats['sav_bundle'] = $bundle['stat'];

            if ($info['saved'] > 0) {
                $this->writeWorkbook($dir . '/' . $token . '.xlsx', $sheets, $stats);
                $counts = $this->writeContestationInputs(
                    $sheets,
                    $dir,
                    $token,
                    true,
                    (int) ($ctx['n_gsav'] ?? 0)
                );
            } else {
                $meta = json_decode((string) @file_get_contents($dir . '/' . $token . '_meta.json'), true) ?: [];
                $counts = [
                    'n_gsav' => (int) ($ctx['n_gsav'] ?? $meta['n_gsav'] ?? 0),
                    'n_analyse' => (int) ($meta['n_analyse'] ?? 0),
                ];
            }

            $tabs = [];
            foreach ($sheets as $key => $s) {
                $tabs[] = $this->buildTab($key, $s, $stats[$key]);
            }

            return view('garanties.index', [
                'result' => [
                    'token' => $token,
                    'n_gsav' => $counts['n_gsav'],
                    'n_analyse' => $counts['n_analyse'],
                    'introuvables' => $bundle['introuvables'],
                    'tabs' => $tabs,
                    'manual_msg' => $info['saved'] > 0
                        ? $info['saved'] . ' paiement(s) enregistré(s) — verdicts et fichiers Excel mis à jour.'
                        : 'Aucun montant MT saisi : les lignes vides restent « Introuvable ».',
                    'manual_err' => !empty($info['invalid'])
                        ? 'Montant invalide ignoré pour : ' . implode(', ', $info['invalid'])
                        : null,
                ],
            ]);
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('garanties.index')
                ->withErrors(['error' => 'Erreur lors de la sauvegarde : ' . $e->getMessage()]);
        }
    }

    public function download(string $token)
    {
        abort_unless(preg_match('/^[A-Za-z0-9]{24}$/', $token) === 1, 404);
        $path = storage_path('app/garantie/' . $token . '.xlsx');
        abort_unless(is_file($path), 404, 'Fichier expiré : relancez le traitement.');

        return response()->download($path, 'GARANTIES_' . now()->format('Ymd_His') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /** Télécharge l'un des 2 fichiers destinés à « Complétion Contestation » : gsav ou analyse. */
    public function downloadPart(string $token, string $kind)
    {
        abort_unless(preg_match('/^[A-Za-z0-9]{24}$/', $token) === 1 && in_array($kind, ['gsav', 'analyse'], true), 404);
        $path = storage_path('app/garantie/' . $token . '_' . $kind . '.xlsx');
        abort_unless(is_file($path), 404, 'Fichier expiré : relancez le traitement.');

        $name = ($kind === 'gsav' ? 'GSAV_GRACC_' : 'Analyse_') . now()->format('Ymd_His') . '.xlsx';

        return response()->download($path, $name, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function buildTab(string $key, array $s, array $st): array
    {
        $limit = empty($s['bundle']) ? 200 : 600;

        return [
            'key' => $key,
            'title' => $s['title'],
            'total' => $st['total'],
            'valide' => $st['valide'],
            'contestable' => $st['contestable'],
            'autre' => $st['total'] - $st['valide'] - $st['contestable'],
            'header' => $s['header'],
            'nBase' => $s['nBase'],
            'nLink' => $s['nLink'],
            'bundle' => !empty($s['bundle']),
            'rows' => array_slice($s['rows'], 0, $limit),
            'kinds' => array_slice($s['kinds'], 0, $limit),
        ];
    }

    private function writeWorkbook(string $path, array $sheets, array $stats): void
    {
        $book = new Spreadsheet();
        try {
            $this->writeRecap($book->getActiveSheet(), $stats);

            foreach ($sheets as $s) {
                $sheet = $book->createSheet();
                $sheet->setTitle(mb_substr(preg_replace('#[\\\\/?*\[\]:]#', ' ', $s['title']), 0, 31));
                empty($s['bundle']) ? $this->writeSheet($sheet, $s) : $this->writeBundleSheet($sheet, $s);
            }
            $book->setActiveSheetIndex(0);

            $writer = new Xlsx($book);
            $writer->setPreCalculateFormulas(false);
            $writer->save($path);
        } finally {
            $book->disconnectWorksheets();
        }
    }

    /**
     * Fichier GSAV/GRACC : idIntervention | nb | etat   (Garantie RACC + Garantie SAV)
     * Fichier Analyse    : idIntervention | analyse     (les autres catégories, dont SAV Groupé : Etat)
     */
    private function writeContestationInputs(array $sheets, string $dir, string $token, bool $onlyAnalyse = false, int $keepGsav = 0): array
    {
        $gsav = [['idIntervention', 'nb', 'etat']];
        $analyse = [['idIntervention', 'analyse']];

        foreach ($sheets as $key => $s) {
            if (!empty($s['bundle'])) {
                foreach ($s['etats'] as $id => $etat) {
                    $analyse[] = [(string) $id, $etat];
                }
                continue;
            }
            if ($onlyAnalyse && in_array($key, ['garantie_racc', 'garantie_sav'], true)) {
                continue;
            }

            $n = count($s['header']);
            foreach ($s['rows'] as $r) {
                $id = trim((string) ($r[1] ?? ''));
                $etat = trim((string) ($r[$n - 1] ?? ''));
                if ($id === '' || $etat === '' || str_starts_with($etat, 'À VÉRIFIER')) {
                    continue;
                }
                if (in_array($key, ['garantie_racc', 'garantie_sav'], true)) {
                    $days = $r[$n - 2] ?? '';
                    $gsav[] = [$id, $days === '' ? null : $days, $etat];
                } else {
                    $analyse[] = [$id, $etat];
                }
            }
        }

        $targets = $onlyAnalyse ? ['analyse' => $analyse] : ['gsav' => $gsav, 'analyse' => $analyse];

        foreach ($targets as $name => $data) {
            $book = new Spreadsheet();
            $book->getActiveSheet()->setTitle($name === 'gsav' ? 'GSAV_GRACC' : 'Analyse');
            $book->getActiveSheet()->fromArray(self::protectFormulas($data), null, 'A1', true);
            $book->getActiveSheet()->getStyle('A1:C1')->getFont()->setBold(true);
            $w = new Xlsx($book);
            $w->setPreCalculateFormulas(false);
            $w->save($dir . '/' . $token . '_' . $name . '.xlsx');
            $book->disconnectWorksheets();
        }

        $counts = [
            'n_gsav' => $onlyAnalyse ? $keepGsav : count($gsav) - 1,
            'n_analyse' => count($analyse) - 1,
        ];
        @file_put_contents($dir . '/' . $token . '_meta.json', json_encode($counts));

        return $counts;
    }

    private function writeRecap($sheet, array $stats): void
    {
        $sheet->setTitle('Récap');
        $rows = [['Catégorie', 'Total', 'Validé', 'Contestable', 'Sans intervention liée', 'Id RDV introuvable (Donnée 2)']];
        foreach ($stats as $s) {
            $rows[] = [$s['title'], $s['total'], $s['valide'], $s['contestable'], $s['sans_lien'], $s['introuvable']];
        }
        $sheet->fromArray($rows, null, 'A1', true);
        $sheet->getStyle('A1:F1')->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:F1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1F2F5C');
        foreach (['A' => 34, 'B' => 10, 'C' => 10, 'D' => 14, 'E' => 24, 'F' => 32] as $c => $w) {
            $sheet->getColumnDimension($c)->setWidth($w);
        }
    }

    private function writeSheet($sheet, array $s): void
    {
        $data = $s['rows'];
        $kinds = $s['kinds'];
        $header = $s['header'];
        $nCols = count($header);
        $lastCol = Coordinate::stringFromColumnIndex($nCols);
        $baseEnd = Coordinate::stringFromColumnIndex($s['nBase']);
        $linkStart = Coordinate::stringFromColumnIndex($s['nBase'] + 1);
        $linkEnd = Coordinate::stringFromColumnIndex($s['nBase'] + $s['nLink']);
        $resStart = Coordinate::stringFromColumnIndex($s['nBase'] + $s['nLink'] + 1);
        $joursCol = Coordinate::stringFromColumnIndex($nCols - 1);
        $lastRow = count($data) + 1;

        $sheet->fromArray(self::protectFormulas(array_merge([$header], $data)), null, 'A1', true);

        // En-têtes : bleu foncé (base) / vert (intervention liée) / orange (résultat)
        $sheet->getStyle("A1:{$lastCol}1")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle("A1:{$lastCol}1")->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_CENTER)->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension(1)->setRowHeight(34);
        $sheet->getStyle("A1:{$baseEnd}1")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1F2F5C');
        $sheet->getStyle("{$linkStart}1:{$linkEnd}1")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('2E7D32');
        $sheet->getStyle("{$resStart}1:{$lastCol}1")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('C55A11');

        for ($c = 1; $c <= $nCols; $c++) {
            $sheet->getColumnDimensionByColumn($c)->setWidth(17);
        }
        $sheet->getColumnDimension($lastCol)->setWidth(60);
        $sheet->getColumnDimension($joursCol)->setWidth(11);

        // « Validé » : mise en forme conditionnelle
        if ($lastRow >= 2) {
            $cond = new \PhpOffice\PhpSpreadsheet\Style\Conditional();
            $cond->setConditionType(\PhpOffice\PhpSpreadsheet\Style\Conditional::CONDITION_EXPRESSION)
                ->addCondition('LEFT($' . $lastCol . '2,6)="Validé"');
            $cond->getStyle()->getFont()->setBold(true)->getColor()->setRGB('00703C');
            $cond->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getEndColor()->setRGB('E2EFDA');
            $sheet->getStyle("{$lastCol}2:{$lastCol}{$lastRow}")->setConditionalStyles([$cond]);
        }

        // « Contestable » : lignes consécutives regroupées en une seule plage
        $start = null;
        foreach (array_merge($kinds, ['end']) as $i => $k) {
            if ($k === 'c' && $start === null) {
                $start = $i + 2;
            } elseif ($k !== 'c' && $start !== null) {
                $end = $i + 1;
                $sheet->getStyle("A{$start}:{$lastCol}{$end}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FCE4D6');
                $start = null;
            }
        }
        foreach ($kinds as $i => $k) {
            if ($k === 'c') {
                $r = $i + 2;
                $sheet->getStyle("{$lastCol}{$r}")->getFont()->setBold(true)->getColor()->setRGB('C00000');
            }
        }

        $sheet->freezePane('C2');
        if ($lastRow >= 2) {
            $sheet->setAutoFilter("A1:{$lastCol}{$lastRow}");
        }
    }

    /** Feuille « SAV Groupé Bundle » : mêmes colonnes et couleurs que le classeur de référence. */
    private function writeBundleSheet($sheet, array $s): void
    {
        $rows = $s['rows'];
        foreach ($rows as &$r) {
            foreach ([11, 13] as $c) { // « Début INTER » : vraie date Excel
                $ts = $r[$c] === null ? false : strtotime($r[$c] . ' UTC');
                if ($ts !== false) {
                    $r[$c] = 25569 + $ts / 86400;
                }
            }
        }
        unset($r);

        $lastRow = count($rows) + 1;
        $sheet->fromArray(self::protectFormulas(array_merge([$s['header']], $rows)), null, 'A1', true);

        $all = $sheet->getStyle("A1:N{$lastRow}");
        $all->getFont()->setName('Calibri')->setSize(11);
        $all->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $all->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle('A1:N1')->getFont()->setBold(true);

        foreach (['A1:F1' => ['002060', 'FFFFFF'], 'G1:J1' => ['FFC000', '000000'], 'K1:L1' => ['002060', 'FFFFFF'], 'M1:N1' => ['FFC000', '000000']] as $range => [$bg, $fg]) {
            $sheet->getStyle($range)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($bg);
            $sheet->getStyle($range)->getFont()->getColor()->setRGB($fg);
        }

        foreach (['A' => 10.7, 'B' => 16.5, 'C' => 15.5, 'D' => 8, 'E' => 21, 'F' => 77.2, 'G' => 11.5, 'H' => 16.5, 'I' => 15.5, 'J' => 11.5, 'K' => 13, 'L' => 19, 'M' => 13, 'N' => 19] as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }
        // Trait épais entre les groupes (une ligne avec un Id RDV vérifié ouvre un groupe)
        foreach ($rows as $i => $r) {
            if ($r[1] !== null) {
                $n = $i + 2;
                $sheet->getStyle("A{$n}:N{$n}")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM);
            }
        }
        $sheet->setAutoFilter("A1:N{$lastRow}");

        if ($lastRow >= 2) {
            foreach (['L', 'N'] as $col) {
                $sheet->getStyle("{$col}2:{$col}{$lastRow}")->getNumberFormat()->setFormatCode('yyyy-mm-dd hh:mm:ss');
            }
        }
    }

    /** Coupe la feuille avant les colonnes « ID BUNDLE » (elles contiennent aussi un « Id RDV »). */
    private function withoutBundleColumns(array $rows): array
    {
        $cut = GarantieBundle::firstColumn($rows);
        if ($cut === null) {
            return $rows;
        }

        return array_map(fn ($r) => array_filter($r, fn ($i) => $i < $cut, ARRAY_FILTER_USE_KEY), $rows);
    }

    /** Toutes les feuilles du fichier -> tableaux de lignes (xlsx : lecture streaming rapide). */
    private function readSheets(string $path, string $ext = 'xlsx'): \Generator
    {
        if (in_array($ext, ['xlsx', 'xlsm'], true)) {
            try {
                foreach (XlsxStream::sheets($path) as $sheet) {
                    yield $sheet['rows'];
                }

                return;
            } catch (Throwable $e) {
                if ($e->getCode() === 1001) {
                    throw $e; // formules sans valeur : inutile de recalculer avec PhpSpreadsheet
                }
                Log::warning('Garanties: lecture rapide impossible, repli PhpSpreadsheet : ' . $e->getMessage());
            }
        }

        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        $book = $reader->load($path);

        foreach ($book->getWorksheetIterator() as $sheet) {
            try {
                $rows = $sheet->toArray(null, true, false, false);
            } catch (Throwable $e) {
                $rows = $sheet->toArray(null, false, false, false);
            }
            yield $rows;
        }

        $book->disconnectWorksheets();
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