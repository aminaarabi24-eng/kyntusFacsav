<?php

namespace App\Services;

use App\Models\Facture;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer;

/**
 * Fusionne plusieurs factures archivées (d'un même mois et d'un même type)
 * en une seule "archive générale".
 *
 * Règle de dédoublonnage :
 *   - une ligne est identifiée par CODE_INTER ;
 *   - si la même CODE_INTER apparaît dans plusieurs factures, on garde la ligne
 *     de la facture générée en DERNIER (date et heure de génération la plus récente) ;
 *   - la DATE_RDV n'est plus utilisée.
 */
class MonthlyInvoiceMerger
{
    /** @param string $type 'kyntus' ou 'tisseo' */
    public function __construct(private string $type)
    {
    }

    /**
     * @param  Collection<int, Facture>  $factures  triées de la plus ancienne à la plus récente (created_at, id)
     * @return array{invoices_used:int, invoices_missing:array, lines_read:int, lines_unique:int, duplicates:int}
     */
    public function merge(Collection $factures, string $outPath): array
    {
        $tmpDir = storage_path('app/temp_merge_' . uniqid('', true));
        mkdir($tmpDir, 0775, true);

        $masterHeader = null;
        $colId        = false;

        $rows      = [];   // CODE_INTER => ligne alignée sur l'en-tête commun
        $meta      = [];   // CODE_INTER => ['date' => string, 'facture' => string]
        $doublons  = [];   // lignes de la feuille "Doublons"
        $used      = 0;
        $missing   = [];
        $linesRead = 0;

        try {
            // Sécurité : on garantit l'ordre du plus ancien au plus récent (par génération)
            $factures = $factures->sortBy([['created_at', 'asc'], ['id', 'asc']])->values();

            foreach ($factures as $facture) {
                $path = $this->resolveSource($facture, $tmpDir);

                if ($path === null) {
                    $missing[] = $facture->file_name;
                    continue;
                }

                $used++;

                $dateGeneration = $facture->created_at
                    ? $facture->created_at->format('d/m/Y H:i')
                    : '';

                $reader = new XlsxReader();
                $reader->open($path);

                $header = null;
                $map    = [];

                foreach ($reader->getSheetIterator() as $sheet) {
                    foreach ($sheet->getRowIterator() as $row) {
                        $cells = array_map(
                            fn ($v) => $v instanceof \DateTimeInterface ? $v->format('d/m/Y') : $v,
                            $row->toArray()
                        );

                        // En-tête
                        if ($header === null) {
                            $header = array_map(fn ($v) => trim((string) $v), $cells);

                            if ($masterHeader === null) {
                                $masterHeader = $header;
                                $colId        = array_search('CODE_INTER', $masterHeader, true);

                                if ($colId === false) {
                                    throw new \RuntimeException(
                                        'Colonne CODE_INTER introuvable dans ' . $facture->file_name
                                    );
                                }
                            }

                            // Alignement par nom de colonne
                            $map = [];
                            foreach ($masterHeader as $mi => $name) {
                                $fi       = array_search($name, $header, true);
                                $map[$mi] = $fi === false ? null : $fi;
                            }

                            continue;
                        }

                        $aligned = [];
                        foreach ($map as $mi => $fi) {
                            $aligned[$mi] = $fi === null ? '' : ($cells[$fi] ?? '');
                        }

                        $id = trim((string) ($aligned[$colId] ?? ''));

                        if ($id === '') {
                            continue;
                        }

                        $linesRead++;

                        // HNA MAKAYNCH L'FILTRAGE. KAYAKHOD KOLCHI (GAA3 LES EPS).
                        
                        $nouveau = ['date' => $dateGeneration, 'facture' => $facture->file_name];

                        if (isset($rows[$id])) {
                            $ancien = $meta[$id];

                            // Les factures sont traitées de la plus ancienne à la plus récente :
                            // la nouvelle ligne remplace toujours l'ancienne.
                            $doublons[] = [
                                $id,
                                $nouveau['facture'],
                                $nouveau['date'],
                                $ancien['facture'],
                                $ancien['date'],
                            ];
                        }

                        $rows[$id] = $aligned;
                        $meta[$id] = $nouveau;
                    }

                    break; // première feuille uniquement
                }

                $reader->close();
            }
        } finally {
            File::deleteDirectory($tmpDir);
        }

        if ($masterHeader === null) {
            throw new \RuntimeException('Aucune facture exploitable pour ce mois.');
        }

        $this->write($outPath, $masterHeader, $rows, $doublons);

        return [
            'invoices_used'    => $used,
            'invoices_missing' => $missing,
            'lines_read'       => $linesRead,
            'lines_unique'     => count($rows),
            'duplicates'       => count($doublons),
        ];
    }

    /**
     * Écrit le fichier final : feuille "Facture" + feuille "Doublons".
     */
    private function write(string $outPath, array $header, array $rows, array $doublons): void
    {
        $formatCols = [];

        $names = ['INSTALLATION', 'DEPLACEMENT', 'TOTAL'];
        if ($this->type === 'tisseo') {
            $names[] = 'SUPPORT';
        }

        foreach ($names as $name) {
            $idx = array_search($name, $header, true);
            if ($idx !== false) {
                $formatCols[] = $idx;
            }
        }

        $writer = new Writer();
        $writer->openToFile($outPath);
        $numStyle = (new Style())->setFormat('0.00');

        $writer->getCurrentSheet()->setName('Facture');
        $writer->addRow(Row::fromValues($header));

        foreach ($rows as $r) {
            $cells = [];

            foreach ($r as $k => $value) {
                $cells[] = in_array($k, $formatCols, true)
                    ? Cell::fromValue($value, $numStyle)
                    : Cell::fromValue($value);
            }

            $writer->addRow(new Row($cells));
        }

        $writer->addNewSheetAndMakeItCurrent()->setName('Doublons');
        $writer->addRow(Row::fromValues([
            'CODE_INTER',
            'Facture conservée',
            'Date génération conservée',
            'Facture écartée',
            'Date génération écartée',
        ]));

        if (empty($doublons)) {
            $writer->addRow(Row::fromValues(['Aucun doublon trouvé', '', '', '', '']));
        } else {
            foreach ($doublons as $d) {
                $writer->addRow(Row::fromValues(array_map(fn ($v) => $v ?? '', $d)));
            }
        }

        $writer->close();
    }

    /**
     * Chemin du fichier XLSX du type demandé pour une facture archivée.
     * Pour un ZIP (Kyntus + Tisseo), le bon fichier est extrait dans $tmpDir.
     */
    private function resolveSource(Facture $facture, string $tmpDir): ?string
    {
        if (!$facture->fileExists()) {
            return null;
        }

        $abs = Storage::disk('local')->path($facture->file_path);

        if ($facture->mode === $this->type) {
            return $abs;
        }

        if ($facture->mode !== 'both' || !class_exists(\ZipArchive::class)) {
            return null;
        }

        $zip = new \ZipArchive();

        if ($zip->open($abs) !== true) {
            return null;
        }

        $entry = null;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = (string) $zip->getNameIndex($i);

            if (
                stripos($name, $this->type) !== false &&
                str_ends_with(strtolower($name), '.xlsx')
            ) {
                $entry = $name;
                break;
            }
        }

        if ($entry === null) {
            $zip->close();
            return null;
        }

        $dest   = $tmpDir . DIRECTORY_SEPARATOR . $facture->id . '_' . $this->type . '.xlsx';
        $stream = $zip->getStream($entry);

        if ($stream === false) {
            $zip->close();
            return null;
        }

        $out = fopen($dest, 'wb');
        stream_copy_to_stream($stream, $out);
        fclose($out);
        fclose($stream);
        $zip->close();

        return $dest;
    }
}