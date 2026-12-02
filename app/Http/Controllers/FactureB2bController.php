<?php

namespace App\Http\Controllers;

use App\Services\FactureB2bProcessor;
use App\Services\FactureSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Shared\Date as XlDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Throwable;

class FactureB2bController extends Controller
{
    public function index()
    {
        return view('b2b-sav');
    }

    public function generate(Request $request)
    {
        // Gros fichiers : pas de limite de temps, plus de mémoire
        set_time_limit(0);
        ini_set('memory_limit', '2048M');

        $request->validate([
            'intervention'   => ['required', 'file'],
            'validation_cr'  => ['required', 'file'],
            'download_token' => ['nullable', 'regex:/^[A-Za-z0-9]{8,40}$/'],
        ]);

        $book = null;
        $tmpPath = null;

        try {

            // Lecture des deux fichiers importés
            Log::info('B2B SAV : début de la génération');

            $interventionRows = $this->readRows(
                $request->file('intervention')->getRealPath()
            );

            $validationRows = $this->readRows(
                $request->file('validation_cr')->getRealPath()
            );

            $t0 = microtime(true);
            Log::info('B2B SAV : lecture terminée', [
                'lignes_intervention' => count($interventionRows),
                'lignes_validation'   => count($validationRows),
            ]);

            // Calcul de la facture (règles inchangées)
            // Prix modifiables depuis Paramétrage > Facture B2B SAV
            $st = FactureSettings::all();
            $cfg = [
                'default_installation' => (float) $st['b2b_sav_default_installation'],
                'default_support'      => (float) $st['b2b_sav_default_support'],
                'acces_installation'   => (float) $st['b2b_sav_acces_installation'],
                'acces_deplacement'    => (float) $st['b2b_sav_acces_deplacement'],
                'ret4a_installation'   => (float) $st['b2b_sav_ret4a_installation'],
                'ret4a_deplacement'    => (float) $st['b2b_sav_ret4a_deplacement'],
                'price_chambre'        => (float) $st['b2b_sav_price_chambre'],
                'price_aerien'         => (float) $st['b2b_sav_price_aerien'],
                'price_facade'         => (float) $st['b2b_sav_price_facade'],
                'price_interieure'     => (float) $st['b2b_sav_price_interieure'],
            ];

            $result = FactureB2bProcessor::process(
                $validationRows,
                $interventionRows,
                [],
                $cfg
            );

            Log::info('B2B SAV : calcul terminé', ['secondes' => round(microtime(true) - $t0, 1)]);

            unset($interventionRows, $validationRows);

            // Préparation du classeur Excel
            $book = new Spreadsheet();
            $book->removeSheetByIndex(0);

            $this->addSheet($book, 'LIE', $result['lie']['header'], $result['lie']['rows']);
            $this->addSheet($book, 'WSF', $result['wsf']['header'], $result['wsf']['rows']);

            if (!empty($result['autres']['rows'])) {
                $this->addSheet($book, 'AUTRES', $result['autres']['header'], $result['autres']['rows']);
            }

            $book->setActiveSheetIndex(0);

            // ✅ Le fichier est d'abord écrit sur le disque :
            // si une erreur arrive pendant l'écriture, elle est attrapée ici
            // (avec streamDownload, l'erreur arrivait après l'envoi des en-têtes
            //  et le téléchargement restait bloqué / cassé).
            $tmpPath = tempnam(sys_get_temp_dir(), 'b2b_sav_');

            // ✅ Pas de calcul des formules à l'écriture (la facture n'en contient pas)
            $writer = new Xlsx($book);
            $writer->setPreCalculateFormulas(false);
            $writer->save($tmpPath);

            Log::info('B2B SAV : fichier Excel écrit', ['secondes' => round(microtime(true) - $t0, 1)]);

            $book->disconnectWorksheets();
            $book = null;

            // Vide les buffers de sortie (espaces / BOM parasites qui cassent le XLSX)
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            $fileName = 'B2B_SAV_' . now()->format('Ymd_His') . '.xlsx';

            $response = response()
                ->download($tmpPath, $fileName, [
                    'Content-Type'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
                    'Pragma'        => 'public',
                ])
                ->deleteFileAfterSend(true);

            // ✅ Cookie lu par la page pour savoir que le téléchargement a démarré
            // (le nom contient le jeton : il reste lisible même si Laravel chiffre la valeur)
            $token = $request->input('download_token');

            if ($token) {
                $response->headers->setCookie(cookie(
                    'b2b_dl_' . $token, '1', 2, '/', null, false, false
                ));
            }

            return $response;

        } catch (Throwable $e) {

            if ($book instanceof Spreadsheet) {
                $book->disconnectWorksheets();
            }

            if ($tmpPath && is_file($tmpPath)) {
                @unlink($tmpPath);
            }

            report($e);

            return back()->withErrors([
                'error' => 'Erreur lors de la génération : ' . $e->getMessage(),
            ]);
        }
    }

    private function addSheet(
        Spreadsheet $book,
        string $title,
        array $header,
        array $rows
    ): void {

        $sheet = $book->createSheet();
        $sheet->setTitle($title);

        $sheet->fromArray(
            self::protectFormulas(array_merge([$header], $rows)),
            null,
            'A1',
            true
        );

        $lastColumn = $sheet->getHighestColumn();
        $lastRow = max(1, count($rows) + 1);

        // En-tête en gras
        $sheet->getStyle("A1:{$lastColumn}1")->getFont()->setBold(true);

        // Colonnes de dates
        foreach (['DATE_RV', 'DATE_RDV'] as $dateColumn) {

            $index = array_search($dateColumn, $header, true);

            if ($index === false) {
                continue;
            }

            $letter = Coordinate::stringFromColumnIndex($index + 1);

            foreach ($rows as $rowNumber => $row) {

                $value = $row[$index] ?? null;

                if (!empty($value)) {

                    $timestamp = strtotime((string) $value);

                    if ($timestamp !== false) {
                        $sheet->setCellValue(
                            $letter . ($rowNumber + 2),
                            XlDate::PHPToExcel($timestamp)
                        );
                    }
                }
            }

            if ($lastRow >= 2) {
                $sheet->getStyle("{$letter}2:{$letter}{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_DATE_XLSX14);
            }
        }

        // Lignes RET1b en jaune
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
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setRGB('FFF2CC');
                }
            }
        }

        // Largeur des colonnes
        foreach (range(1, count($header)) as $columnNumber) {
            $sheet->getColumnDimensionByColumn($columnNumber)->setWidth(16);
        }
    }

    /**
     * ✅ Un texte qui commence par « = » (ex. commentaire « ==== RDV ») est pris
     * pour une formule par PhpSpreadsheet, qui essaie de la calculer à l'écriture
     * et reste bloqué. On le transforme en vrai texte (RichText = jamais une formule).
     */
    public static function protectFormulas(array $rows): array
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

    private function readRows(string $path): array
    {
        $reader = IOFactory::createReader(IOFactory::identify($path));
        $reader->setReadDataOnly(true);

        // ✅ Ne crée pas les cellules vides : les exports ont souvent une mise en
        // forme jusqu'à la ligne 1 048 576, et toArray() les parcourait toutes
        // (c'est ce qui dépassait les 600 secondes).
        $reader->setReadEmptyCells(false);

        $spreadsheet = $reader->load($path);

        try {
            $sheet = $spreadsheet->getSheet(0);

            // ✅ Uniquement la zone qui contient vraiment des données
            $lastRow = $sheet->getHighestDataRow();
            $lastCol = $sheet->getHighestDataColumn();

            return $sheet->rangeToArray(
                "A1:{$lastCol}{$lastRow}",
                null,
                false,
                false,
                false
            );
        } finally {
            $spreadsheet->disconnectWorksheets();
        }
    }
}