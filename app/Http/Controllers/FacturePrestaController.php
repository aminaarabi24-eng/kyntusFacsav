<?php

namespace App\Http\Controllers;

use App\Services\FacturePrestaProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Throwable;

class FacturePrestaController extends Controller
{
    public function index()
    {
        return view('presta');
    }

    public function generate(Request $request)
    {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $request->validate([
            'presta_file'    => ['required', 'file', 'extensions:xlsx,xlsm,xls,csv,txt'],
            'download_token' => ['nullable', 'regex:/^[A-Za-z0-9]{8,40}$/'],
        ], [
            'presta_file.required'   => 'Importez le fichier PRESTA.',
            'presta_file.extensions' => 'Le fichier doit être au format Excel (.xlsx, .xls) ou .csv.',
        ]);

        $book = null;
        $tmpPath = null;

        try {
            $rows = $this->readRows($request->file('presta_file')->getRealPath());
            $res = FacturePrestaProcessor::process($rows);

            Log::info('Facture PRESTA', $res['stats']);

            $book = new Spreadsheet();
            $sheet = $book->getActiveSheet();
            $sheet->setTitle('PRESTA');

            $header = $res['header'];
            $data = $res['rows'];
            $nCols = count($header);
            $lastCol = Coordinate::stringFromColumnIndex($nCols);
            $lastRow = count($data) + 1;

            $sheet->fromArray(self::protectFormulas(array_merge([$header], $data)), null, 'A1', true);

            // En-tête
            $sheet->getStyle("A1:{$lastCol}1")->getFont()->setBold(true);
            $sheet->getStyle("A1:{$lastCol}1")->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getRowDimension(1)->setRowHeight(32);

            // Colonnes largeur
            for ($c = 1; $c <= $nCols; $c++) {
                $sheet->getColumnDimensionByColumn($c)->setWidth(15);
            }
            $detailIdx = $res['hasFile'] ? $nCols : null;      // dernière colonne = détail
            $sheet->getColumnDimensionByColumn($detailIdx ?? $nCols)->setWidth(70);

            // Colonnes calculées : en-tête bleu foncé, cellules vert clair
            $c1 = Coordinate::stringFromColumnIndex($res['calcStart'] + 1);
            $c2 = Coordinate::stringFromColumnIndex($res['calcStart'] + $res['calcCount']);
            $sheet->getStyle("{$c1}1:{$c2}1")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1F4E79');
            $sheet->getStyle("{$c1}1:{$c2}1")->getFont()->getColor()->setRGB('FFFFFF');
            if ($lastRow >= 2) {
                $sheet->getStyle("{$c1}2:{$c2}{$lastRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E2EFDA');
                $sheet->getStyle("{$c1}2:{$c2}{$lastRow}")->getNumberFormat()->setFormatCode('#,##0.00');
            }

            // Écart / statut
            $statusIdx = $res['hasFile'] ? $nCols - 1 : $nCols;
            $statusLetter = Coordinate::stringFromColumnIndex($statusIdx);
            $ecartLetter = $res['hasFile'] ? Coordinate::stringFromColumnIndex($nCols - 2) : null;

            if ($ecartLetter && $lastRow >= 2) {
                $sheet->getStyle("{$ecartLetter}2:{$ecartLetter}{$lastRow}")->getNumberFormat()->setFormatCode('#,##0.00;[Red]-#,##0.00');
            }

            foreach ($data as $i => $row) {
                $excelRow = $i + 2;
                $status = (string) ($row[$statusIdx - 1] ?? '');

                if ($status === 'DIFF') {
                    $sheet->getStyle("{$c1}{$excelRow}:{$lastCol}{$excelRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8CBAD');
                    $sheet->getStyle("{$statusLetter}{$excelRow}")->getFont()->setBold(true)->getColor()->setRGB('C00000');
                } elseif (str_starts_with($status, 'À VÉRIFIER')) {
                    $sheet->getStyle("{$c1}{$excelRow}:{$lastCol}{$excelRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFE699');
                    $sheet->getStyle("{$statusLetter}{$excelRow}")->getFont()->setBold(true)->getColor()->setRGB('9C5700');
                } elseif ($status === 'OK' || $status === 'CALCULÉ') {
                    $sheet->getStyle("{$statusLetter}{$excelRow}")->getFont()->setBold(true)->getColor()->setRGB('00703C');
                }
            }

            $sheet->freezePane('B2');
            $sheet->setAutoFilter("A1:{$lastCol}{$lastRow}");

            $tmpPath = tempnam(sys_get_temp_dir(), 'presta_');
            $writer = new Xlsx($book);
            $writer->setPreCalculateFormulas(false);
            $writer->save($tmpPath);

            $book->disconnectWorksheets();
            $book = null;

            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            $response = response()
                ->download($tmpPath, 'PRESTA_' . now()->format('Ymd_His') . '.xlsx', [
                    'Content-Type'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
                    'Pragma'        => 'public',
                ])
                ->deleteFileAfterSend(true);

            if ($token = $request->input('download_token')) {
                $response->headers->setCookie(cookie('presta_dl_' . $token, '1', 2, '/', null, false, false));
            }

            $response->headers->set('X-Presta-Stats', json_encode($res['stats']));

            return $response;
        } catch (Throwable $e) {
            if ($book instanceof Spreadsheet) {
                $book->disconnectWorksheets();
            }
            if ($tmpPath && is_file($tmpPath)) {
                @unlink($tmpPath);
            }
            report($e);

            return back()->withErrors(['error' => 'Erreur : ' . $e->getMessage()]);
        }
    }

    /** Première feuille du fichier -> tableau de lignes (ligne 0 = en-têtes). */
    private function readRows(string $path): array
    {
        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        $book = $reader->load($path);
        $sheet = $book->getSheet(0);

        try {
            $rows = $sheet->toArray(null, true, false, false);
        } catch (Throwable $e) {
            $rows = $sheet->toArray(null, false, false, false);
        }

        $book->disconnectWorksheets();

        return $rows;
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