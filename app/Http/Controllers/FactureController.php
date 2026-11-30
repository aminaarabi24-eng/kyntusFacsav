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
            break;
        }
 
        $reader->close();
 
        return $rows;
    }
 
    private function findCol(array $header, array $names): ?int
    {
        foreach ($header as $i => $h) {
            $clean = preg_replace('/^\xEF\xBB\xBF/', '', (string) $h);
            $clean = mb_strtolower(trim($clean));
            foreach ($names as $n) {
                if ($clean === mb_strtolower($n)) {
                    return $i;
                }
            }
        }
 
        return null;
    }
 
    private function readIdStatus($file, string $label): array
    {
        $rows = $this->readFirstSheet($file);
 
        if (empty($rows)) {
            throw new \RuntimeException("Le fichier $label est vide.");
        }
 
        $colId = $this->findCol($rows[0], ['Id RDV', 'Intervention', 'CODE_INTER', 'idIntervention']);
        $colStatus = $this->findCol($rows[0], ['Statut du RDV', 'ETAT']);
 
        if ($colId === null) {
            throw new \RuntimeException("Colonne « Id RDV » ou « Intervention » introuvable dans le fichier $label.");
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
 
        $request->validate([
            'excel_file'   => 'required|file|max:307200',
            'isc_file'     => 'nullable|file|max:307200',
            'gti_file'     => 'nullable|file|max:307200',
            'sav_mc_file'  => 'nullable|file|max:307200',
            'third_file'   => 'nullable|file|max:307200',
            'facture_mode' => 'nullable|in:kyntus,tisseo',
        ], [
            '*.uploaded' => "Un des fichiers n'a pas pu être envoyé. Vérifiez les limites PHP du serveur.",
        ]);
 
        $factureMode = $request->input('facture_mode', 'kyntus');
 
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
 
            $savMap = [];
 
            if ($request->hasFile('sav_mc_file')) {
                $savRows = $this->readFirstSheet($request->file('sav_mc_file'));
                $colSav = !empty($savRows) ? $this->findCol($savRows[0], ['Intervention', 'Id RDV', 'CODE_INTER']) : null;
 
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
 
            $thirdMap = [];
 
            if ($request->hasFile('third_file')) {
                $thirdRows = $this->readFirstSheet($request->file('third_file'));
                $colThird = !empty($thirdRows) ? $this->findCol($thirdRows[0], ['Intervention', 'Id RDV', 'CODE_INTER']) : null;
 
                if ($colThird !== null) {
                    $hasValueCol = count($thirdRows[0]) > ($colThird + 1);
 
                    foreach (array_slice($thirdRows, 1) as $r) {
                        $id = trim((string) ($r[$colThird] ?? ''));
 
                        if ($id === '') {
                            continue;
                        }
 
                        if (!$hasValueCol) {
                            $thirdMap[$id] = 'OUI';
                            continue;
                        }
 
                        $v = $r[$colThird + 1] ?? null;
                        $thirdMap[$id] = ($v === null || trim((string) $v) === '') ? '#N/A' : $v;
                    }
                }
 
                unset($thirdRows);
            }
 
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