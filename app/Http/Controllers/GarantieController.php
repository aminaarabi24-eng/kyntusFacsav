<?php

namespace App\Http\Controllers;

use App\Services\GarantieProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use App\Services\XlsxStream;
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
        set_time_limit(180);
        ini_set('memory_limit', '1024M');

        $request->validate([
            'classeur' => ['required', 'file', 'extensions:xlsx,xlsm,xls'],
        ], [
            'classeur.required' => 'Importez le classeur Excel (feuille 1 = catégories, feuille 2 = export des interventions).',
            'classeur.extensions' => 'Fichier Excel attendu (.xlsx, .xlsm ou .xls).',
        ]);

        $book = null;
        $tmpPath = null;

        try {
            // Un seul classeur : on repère la feuille « catégories » (Donnée 1) et la feuille « export » (Donnée 2)
            $d1 = [];
            $d2 = null;
            $lastErr = null;
            $seen = 0;

            foreach ($this->readSheets($request->file('classeur')->getRealPath(), strtolower($request->file('classeur')->getClientOriginalExtension())) as $rows) {
                $seen++;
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

            if (empty($d1)) {
                return back()->withErrors(['error' => "Feuille 1 introuvable : aucune catégorie reconnue (Garantie Racc, Garantie SAV, Nok Complexe, Suivi Par Reprise Racc, NOK POST RET, Problème d'accès PM-PBO, Répétition problème accès) avec les colonnes FYT / Id RDV dessous. Feuilles lues : {$seen}."]);
            }
            if ($d2 === null) {
                return back()->withErrors(['error' => 'Feuille 2 introuvable : ' . ($lastErr ? $lastErr->getMessage() : 'export des interventions illisible.')]);
            }

            $res = GarantieProcessor::process($d1, $d2);
            Log::info('Garanties', array_map(fn ($s) => $s['valide'] . '/' . $s['contestable'] . '/' . $s['introuvable'], $res['stats']));

            $book = new Spreadsheet();
            $this->writeRecap($book->getActiveSheet(), $res['stats']);

            foreach ($res['sheets'] as $s) {
                $sheet = $book->createSheet();
                $sheet->setTitle(mb_substr(preg_replace('#[\\\\/?*\[\]:]#', ' ', $s['title']), 0, 31));
                $this->writeSheet($sheet, $s);
            }
            $book->setActiveSheetIndex(0);

            // Fichier Excel conservé 24 h pour le bouton « Télécharger »
            $dir = storage_path('app/garantie');
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
            foreach (array_merge(glob($dir . '/*.xlsx') ?: [], glob($dir . '/*.json') ?: []) as $old) {
                if (filemtime($old) < time() - 86400) {
                    @unlink($old);
                }
            }
            $token = Str::random(24);
            $tmpPath = $dir . '/' . $token . '.xlsx';
            $writer = new Xlsx($book);
            $writer->setPreCalculateFormulas(false);
            $writer->save($tmpPath);
            $book->disconnectWorksheets();
            $book = null;

            // Fichiers prêts pour « Complétion Contestation » (GSAV/GRACC + Analyse)
            $counts = $this->writeContestationInputs($res['sheets'], $dir, $token);

            // Aperçu à l'écran : 200 lignes max par catégorie
            $tabs = [];
            foreach ($res['sheets'] as $key => $s) {
                $st = $res['stats'][$key];
                $tabs[] = [
                    'key' => $key,
                    'title' => $s['title'],
                    'total' => $st['total'],
                    'valide' => $st['valide'],
                    'contestable' => $st['contestable'],
                    'autre' => $st['total'] - $st['valide'] - $st['contestable'],
                    'header' => $s['header'],
                    'nBase' => $s['nBase'],
                    'nLink' => $s['nLink'],
                    'rows' => array_slice($s['rows'], 0, 200),
                    'kinds' => array_slice($s['kinds'], 0, 200),
                ];
            }

            return view('garanties.index', [
                'result' => [
                    'token' => $token,
                    'n_gsav' => $counts['n_gsav'],
                    'n_analyse' => $counts['n_analyse'],
                    'tabs' => $tabs,
                ],
            ]);
        } catch (Throwable $e) {
            if ($book instanceof Spreadsheet) {
                $book->disconnectWorksheets();
            }
            if ($tmpPath && is_file($tmpPath)) {
                @unlink($tmpPath);
            }
            report($e);

            return back()->withErrors(['error' => ($e->getCode() === 1001 ? '' : 'Erreur : ') . $e->getMessage()]);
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

    /**
     * Fichier GSAV/GRACC : idIntervention | nb | etat   (Garantie RACC + Garantie SAV)
     * Fichier Analyse    : idIntervention | analyse     (les 5 autres catégories : Etat)
     * Même format que les fichiers préparés à la main : « Complétion Contestation » les lit tels quels.
     */
    private function writeContestationInputs(array $sheets, string $dir, string $token): array
    {
        $gsav = [['idIntervention', 'nb', 'etat']];
        $analyse = [['idIntervention', 'analyse']];

        foreach ($sheets as $key => $s) {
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

        foreach (['gsav' => $gsav, 'analyse' => $analyse] as $name => $data) {
            $book = new Spreadsheet();
            $book->getActiveSheet()->setTitle($name === 'gsav' ? 'GSAV_GRACC' : 'Analyse');
            $book->getActiveSheet()->fromArray(self::protectFormulas($data), null, 'A1', true);
            $book->getActiveSheet()->getStyle('A1:C1')->getFont()->setBold(true);
            $w = new Xlsx($book);
            $w->setPreCalculateFormulas(false);
            $w->save($dir . '/' . $token . '_' . $name . '.xlsx');
            $book->disconnectWorksheets();
        }

        $counts = ['n_gsav' => count($gsav) - 1, 'n_analyse' => count($analyse) - 1];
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
        $sheet->getStyle('A1:E1')->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:E1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1F2F5C');
        foreach (['A' => 34, 'B' => 10, 'C' => 10, 'D' => 14, 'E' => 32] as $c => $w) {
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

        // « Validé » : mise en forme conditionnelle (1 seule règle, beaucoup plus rapide que cellule par cellule)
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
                    throw $e; // formules sans valeur : inutile (et très lent) de recalculer avec PhpSpreadsheet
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