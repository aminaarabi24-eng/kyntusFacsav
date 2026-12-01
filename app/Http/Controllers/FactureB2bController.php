<?php

namespace App\Http\Controllers;

use App\Services\FactureB2bProcessor;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as XlDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FactureB2bController extends Controller
{
    public function index()
    {
        return view('b2b-sav');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'intervention'  => ['required', 'file', 'extensions:xlsx,xls,csv'],
            'validation_cr' => ['required', 'file', 'extensions:xlsx,xls,csv'],
        ]);

        try {
            // Lecture des fichiers
            $interRows = $this->readRows($request->file('intervention')->getRealPath());
            $valRows   = $this->readRows($request->file('validation_cr')->getRealPath());

            // Traitement
            $res = FactureB2bProcessor::process($valRows, $interRows);

            // Création du fichier Excel
            $book = new Spreadsheet();
            $book->removeSheetByIndex(0);

            $this->addSheet($book, 'LIE', $res['lie']['header'], $res['lie']['rows']);
            $this->addSheet($book, 'WSF', $res['wsf']['header'], $res['wsf']['rows']);
            if (!empty($res['autres']['rows'])) {
                $this->addSheet($book, 'AUTRES', $res['autres']['header'], $res['autres']['rows']);
            }
            $book->setActiveSheetIndex(0);

            $name = 'B2B_SAV_' . now()->format('Ymd_His') . '.xlsx';

            // Téléchargement direct du fichier
            return response()->streamDownload(function () use ($book) {
                (new Xlsx($book))->save('php://output');
            }, $name, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);

        } catch (\Exception $e) {
            // En cas d'erreur, on redirige avec un message d'erreur
            return back()->withErrors(['error' => 'Erreur lors de la génération : ' . $e->getMessage()]);
        }
    }

    private function addSheet(Spreadsheet $book, string $title, array $header, array $rows): void
    {
        $ws = $book->createSheet();
        $ws->setTitle($title);
        $ws->fromArray(array_merge([$header], $rows), null, 'A1', true);

        $lastCol = $ws->getHighestColumn();
        $ws->getStyle("A1:{$lastCol}1")->getFont()->setBold(true);

        // colonne date -> vraie date Excel
        foreach (['DATE_RV', 'DATE_RDV'] as $dc) {
            $i = array_search($dc, $header, true);
            if ($i === false) {
                continue;
            }
            $letter = Coordinate::stringFromColumnIndex($i + 1);
            foreach ($rows as $n => $r) {
                if (!empty($r[$i])) {
                    $ws->setCellValue($letter . ($n + 2), XlDate::PHPToExcel(strtotime($r[$i])));
                }
            }
            $ws->getStyle("{$letter}2:{$letter}" . (count($rows) + 1))
               ->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_XLSX14);
        }

        // lignes RET1b (Reprise RACC) en jaune : à vérifier / compléter
        $codeIdx = array_search('CODE_CLOTURE', $header, true);
        if ($codeIdx === false) {
            $codeIdx = array_search('CODE_RESULTAT', $header, true);
        }
        if ($codeIdx !== false) {
            foreach ($rows as $n => $r) {
                if (strcasecmp((string) $r[$codeIdx], 'RET1b') === 0) {
                    $ws->getStyle('A' . ($n + 2) . ":{$lastCol}" . ($n + 2))
                       ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFF2CC');
                }
            }
        }

        foreach (range(1, count($header)) as $i) {
            $ws->getColumnDimensionByColumn($i)->setWidth(16);
        }
    }

    private function readRows(string $path): array
    {
        $sheet = IOFactory::load($path)->getSheet(0);
        return $sheet->toArray(null, false, false, false);
    }
}