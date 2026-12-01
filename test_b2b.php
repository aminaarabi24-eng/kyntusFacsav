<?php

/**
 * Test de la facture B2B SAV en ligne de commande.
 *
 * Usage (depuis le dossier du projet) :
 *   php test_b2b.php "chemin\export_ID_RDV.xlsx" "chemin\export_SAV_B2B.xlsx"
 */

require __DIR__ . '/vendor/autoload.php';

use App\Services\FactureB2bProcessor;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

set_time_limit(0);
ini_set('memory_limit', '2048M');

if ($argc < 3) {
    exit("Usage : php test_b2b.php fichier_ID_RDV fichier_SAV_B2B\n");
}

$start = microtime(true);

function step(string $msg, float $start): void
{
    printf(
        "[%6.1f s | %5d Mo] %s\n",
        microtime(true) - $start,
        memory_get_usage(true) / 1048576,
        $msg
    );
}

function readRows(string $path, float $start): array
{
    if (!is_file($path)) {
        throw new RuntimeException("Fichier introuvable : $path");
    }

    $type = IOFactory::identify($path);
    step("Lecture de " . basename($path) . " (type $type, " . round(filesize($path) / 1048576, 1) . " Mo)...", $start);

    $reader = IOFactory::createReader($type);
    $reader->setReadDataOnly(true);
    $reader->setReadEmptyCells(false);

    $book = $reader->load($path);
    $sheet = $book->getSheet(0);

    $lastRow = $sheet->getHighestDataRow();
    $lastCol = $sheet->getHighestDataColumn();
    step("  -> chargé : feuille « {$sheet->getTitle()} », données jusqu'à {$lastCol}{$lastRow} (dimension totale : {$sheet->getHighestColumn()}{$sheet->getHighestRow()})", $start);

    $rows = $sheet->rangeToArray("A1:{$lastCol}{$lastRow}", null, false, false, false);
    $book->disconnectWorksheets();

    step("  -> " . count($rows) . " lignes lues", $start);
    step("  -> en-têtes : " . implode(' | ', array_map('strval', $rows[0] ?? [])), $start);

    return $rows;
}

try {
    step('Début du test', $start);

    $intervention = readRows($argv[1], $start);
    $validation = readRows($argv[2], $start);

    step('Calcul (FactureB2bProcessor)...', $start);
    $result = FactureB2bProcessor::process($validation, $intervention);
    step('  -> stats : ' . json_encode($result['stats'], JSON_UNESCAPED_UNICODE), $start);

    step('Écriture du fichier Excel...', $start);
    $book = new Spreadsheet();
    $book->removeSheetByIndex(0);

    foreach (['lie' => 'LIE', 'wsf' => 'WSF', 'autres' => 'AUTRES'] as $key => $title) {
        if ($key === 'autres' && empty($result[$key]['rows'])) {
            continue;
        }
        $sheet = $book->createSheet();
        $sheet->setTitle($title);
        $sheet->fromArray(array_merge([$result[$key]['header']], $result[$key]['rows']), null, 'A1', true);
    }

    $out = __DIR__ . '/test_b2b_resultat.xlsx';
    (new Xlsx($book))->save($out);
    $book->disconnectWorksheets();

    step("OK : fichier créé -> $out", $start);

} catch (Throwable $e) {
    step('ERREUR : ' . get_class($e) . ' : ' . $e->getMessage(), $start);
    step('Fichier : ' . $e->getFile() . ' ligne ' . $e->getLine(), $start);
    exit(1);
}
