<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Services\FactureProcessor;
use App\Services\FactureSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer;

class FactureController extends Controller
{
    /**
     * Lecture rapide (streaming) de la première feuille d'un fichier.
     */
    private function readFirstSheet($file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $reader = $ext === 'csv' ? new CsvReader() : new XlsxReader();
        $reader->open($file->getRealPath());

        $rows = [];

        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $rows[] = array_map(
                    fn ($v) => $v instanceof \DateTimeInterface ? $v->format('d/m/Y') : $v,
                    $row->toArray()
                );
            }
            break; // première feuille uniquement
        }

        $reader->close();

        return $rows;
    }

    /** Index d'une colonne parmi plusieurs noms possibles (insensible à la casse / espaces). */
    private function findCol(array $header, array $names): ?int
    {
        foreach ($header as $i => $h) {
            $h = mb_strtolower(trim((string) $h));
            foreach ($names as $n) {
                if ($h === mb_strtolower($n)) {
                    return $i;
                }
            }
        }

        return null;
    }

    /**
     * Exports 2 et 3 (ISC / GTI) : EPS => statut.
     * Colonnes utilisées : « Id RDV » et « Statut du RDV ».
     */
    private function readIdStatus($file, string $label): array
    {
        $rows = $this->readFirstSheet($file);

        if (empty($rows)) {
            throw new \RuntimeException("Le fichier $label est vide.");
        }

        $colId = $this->findCol($rows[0], ['Id RDV', 'Intervention']);
        $colStatus = $this->findCol($rows[0], ['Statut du RDV']);

        if ($colId === null) {
            throw new \RuntimeException("Colonne « Id RDV » introuvable dans le fichier $label.");
        }

        $map = [];

        foreach (array_slice($rows, 1) as $r) {
            $id = trim((string) ($r[$colId] ?? ''));

            if ($id === '') {
                continue;
            }

            $map[$id] = $colStatus !== null ? trim((string) ($r[$colStatus] ?? '')) : '';
        }

        return $map;
    }

    public function processExcel(Request $request)
    {
        set_time_limit(0);
        ini_set('memory_limit', '2048M');

        // =========================================================
        // 1. VALIDATION DES FICHIERS
        // =========================================================

        $request->validate([
            'excel_file'   => 'required|file|max:102400',   // Export 1 (fichier de base)
            'isc_file'     => 'nullable|file|max:102400',   // Export 2 : ISC SAV
            'gti_file'     => 'nullable|file|max:102400',   // Export 3 : GTI
            'sav_mc_file'  => 'nullable|file|max:102400',   // Export 4 : SAV MC
            'third_file'   => 'nullable|file|max:102400',   // Export 5 : PBO nacelle
            'facture_mode' => 'nullable|in:kyntus,tisseo',
        ]);

        $factureMode = $request->input('facture_mode', 'kyntus');

        // Règles modifiables par l'admin (page Paramétrage)
        $cfg = FactureSettings::all();

        $fields = ['excel_file', 'isc_file', 'gti_file', 'sav_mc_file', 'third_file'];

        foreach ($fields as $field) {
            if (
                $request->hasFile($field) &&
                !in_array(strtolower($request->file($field)->getClientOriginalExtension()), ['xlsx', 'csv'], true)
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    $field => 'Le fichier doit être au format .xlsx ou .csv.',
                ]);
            }
        }

        try {
            // =====================================================
            // 2. LECTURE DES EXPORTS
            // =====================================================

            $primaryRows = $this->readFirstSheet($request->file('excel_file'));

            if (empty($primaryRows)) {
                return back()->with('error', 'Le fichier principal est vide.');
            }

            $iscMap = $request->hasFile('isc_file')
                ? $this->readIdStatus($request->file('isc_file'), 'ISC')
                : [];

            $gtiMap = $request->hasFile('gti_file')
                ? $this->readIdStatus($request->file('gti_file'), 'GTI')
                : [];

            // Export 4 : SAV MC = nombre d'occurrences de l'intervention
            $savMap = [];

            if ($request->hasFile('sav_mc_file')) {
                $savRows = $this->readFirstSheet($request->file('sav_mc_file'));
                $colSav = !empty($savRows) ? $this->findCol($savRows[0], ['Intervention', 'Id RDV']) : null;

                if ($colSav !== null) {
                    foreach (array_slice($savRows, 1) as $r) {
                        $id = trim((string) ($r[$colSav] ?? ''));

                        if ($id !== '') {
                            $savMap[$id] = ($savMap[$id] ?? 0) + 1;
                        }
                    }
                }

                unset($savRows);
            }

            // Export 5 : PBO nacelle = valeur de la colonne qui suit « Intervention »
            $thirdMap = [];

            if ($request->hasFile('third_file')) {
                $thirdRows = $this->readFirstSheet($request->file('third_file'));
                $colThird = !empty($thirdRows) ? $this->findCol($thirdRows[0], ['Intervention', 'Id RDV']) : null;

                if ($colThird !== null) {
                    foreach (array_slice($thirdRows, 1) as $r) {
                        $id = trim((string) ($r[$colThird] ?? ''));

                        if ($id === '') {
                            continue;
                        }

                        $v = $r[$colThird + 1] ?? null;
                        $thirdMap[$id] = ($v === null || trim((string) $v) === '') ? '#N/A' : $v;
                    }
                }

                unset($thirdRows);
            }

            // =====================================================
            // 3. CALCUL
            // =====================================================

            $result = FactureProcessor::process(
                $primaryRows,
                $iscMap,
                $gtiMap,
                $savMap,
                $thirdMap,
                $cfg,
                $factureMode
            );
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', $e->getMessage());
        }

        unset($primaryRows);

        $header = $result['header'];
        $rows = $result['rows'];

        $colTotal = array_search('TOTAL', $header, true);
        $numericCols = [];

        foreach (FactureProcessor::AMOUNTS as $a) {
            $numericCols[] = array_search($a, $header, true);
        }
        $numericCols[] = $colTotal;

        // =========================================================
        // 4. EXPORT EXCEL + ARCHIVE
        // =========================================================

        $timestamp = date('Y-m-d_H-i-s');
        $fileName = 'facture_' . ($factureMode === 'tisseo' ? 'Tisseo' : 'Kyntus') . '_' . $timestamp . '.xlsx';

        $archiveRel = 'archives/' . date('Y-m');
        Storage::disk('local')->makeDirectory($archiveRel);

        $storedName = $timestamp . '_' . bin2hex(random_bytes(3)) . '_' . ucfirst($factureMode) . '.xlsx';
        $fullPath = Storage::disk('local')->path($archiveRel . '/' . $storedName);

        $writer = new Writer();
        $writer->openToFile($fullPath);
        $numStyle = (new Style())->setFormat('0.00');

        $writer->addRow(Row::fromValues($header));

        $totalFacture = 0.0;

        foreach ($rows as $row) {
            $totalFacture += (float) $row[$colTotal];

            $cells = [];

            foreach ($row as $k => $value) {
                $cells[] = in_array($k, $numericCols, true)
                    ? Cell::fromValue($value, $numStyle)
                    : Cell::fromValue($value);
            }

            $writer->addRow(new Row($cells));
        }

        $writer->close();

        $archived = false;

        try {
            $names = fn (string $f) => $request->hasFile($f) ? $request->file($f)->getClientOriginalName() : null;

            Facture::create([
                'mode'         => $factureMode,
                'file_name'    => $fileName,
                'file_path'    => $archiveRel . '/' . $storedName,
                'file_size'    => (int) @filesize($fullPath),
                'rows_count'   => count($rows),
                'total_kyntus' => $factureMode === 'kyntus' ? round($totalFacture, 2) : null,
                'total_tisseo' => $factureMode === 'tisseo' ? round($totalFacture, 2) : null,
                'source_file'  => $names('excel_file'),
                'sav_file'     => mb_substr(implode(' | ', array_filter([$names('isc_file'), $names('sav_mc_file')])), 0, 250) ?: null,
                'third_file'   => mb_substr(implode(' | ', array_filter([$names('gti_file'), $names('third_file')])), 0, 250) ?: null,
                'username'     => session('username'),
            ]);

            $archived = true;
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->download($fullPath, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'X-Archived'   => $archived ? '1' : '0',
        ]);
    }
}
