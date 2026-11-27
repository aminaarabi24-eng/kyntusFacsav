<?php
 
namespace App\Http\Controllers;
 
use App\Models\ExportBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;
use RuntimeException;
use SplFileObject;
use Generator;
 
class ExportController extends Controller
{
    private const TYPES = ['RACC', 'SAV', 'PRESTA'];
 
    private const INSERT_CHUNK_SIZE = 100;
 
    /**
     * Réservé à l'administrateur.
     */
    private function requireAdmin(): void
    {
        $isAdmin = session('role') === 'admin'
            || (auth()->check() && (auth()->user()->role ?? null) === 'admin');
 
        abort_unless($isAdmin, 403, 'Accès réservé à l\'administrateur.');
    }
 
    public function index()
    {
        $allBatches = ExportBatch::query()
            ->orderByDesc('created_at')
            ->get([
                'id',
                'type',
                'original_filename',
                'row_count',
                'total',
                'total_brut',
                'materiel',
                'cq',
                'mt_facture',
                'created_at',
            ]);
 
        $latest = $allBatches
            ->unique('type')
            ->keyBy('type');
 
        // Anciens imports : calcul unique du total MATERIEL
        foreach ($latest as $batch) {
            if ($batch->type === 'RACC' && $batch->materiel === null) {
                $batch->materiel = $this->backfillMateriel((int) $batch->id);
            }
        }
 
        $history = ExportBatch::query()
            ->latest()
            ->paginate(15);
 
        return view('exports.index', compact('latest', 'history', 'allBatches'));
    }
 
    public function store(Request $request)
    {
        $this->requireAdmin();
 
        $validated = $request->validate([
            'type' => ['required', 'in:RACC,SAV,PRESTA'],
            'file' => [
                'required',
                'file',
                'max:51200',
                'mimes:csv,txt,xlsx,xls'
            ],
        ], [
            'file.max' => 'Le fichier ne doit pas dépasser 50 Mo.',
            'file.mimes' => 'Formats acceptés : CSV, XLSX ou XLS.',
        ]);
 
        $file = $request->file('file');
 
        $extension = strtolower(
            $file->getClientOriginalExtension()
        );
 
        $path = $file->store('exports/originals', 'local');
 
        if (!$path) {
            return back()->withErrors([
                'file' => 'Impossible de sauvegarder le fichier original.'
            ]);
        }
 
        $absolutePath = Storage::disk('local')->path($path);
 
        $batch = null;
 
        try {
            /*
             * Lecture progressive du fichier.
             */
            [$headers, $rows] = $this->readFile(
                $absolutePath,
                $extension
            );
 
            if (empty($headers)) {
                throw new RuntimeException(
                    'Le fichier est vide ou ne contient pas de ligne d’en-tête.'
                );
            }
 
            /*
             * Vérification des colonnes obligatoires.
             */
            $totalIndex = $this->findHeaderIndex($headers, 'TOTAL');
 
            $brutIndex = $this->findHeaderIndex($headers, 'TOTAL_BRUT');
 
            if ($totalIndex === null || $brutIndex === null) {
                throw new RuntimeException(
                    'Les colonnes TOTAL et TOTAL_BRUT sont obligatoires.'
                );
            }
 
            // Colonne MATERIEL (facultative) pour le calcul CQ / Delta
            $materielIndex = $this->findHeaderIndex($headers, 'MATERIEL');
            $materiel = 0.0;
 
            $periodIndex = $this->findPeriodIndex($headers);
            $periods = [];
 
            /*
             * Création du lot.
             * Chaque import possède son propre lot.
             */
            $batch = ExportBatch::create([
                'type' => $validated['type'],
                'original_filename' => $file->getClientOriginalName(),
                'stored_path' => $path,
                'imported_by' => auth()->id() ?? session('user_id'),
                'row_count' => 0,
                'total' => 0,
                'total_brut' => 0,
            ]);
 
            $total = 0.0;
            $totalBrut = 0.0;
            $rowCount = 0;
            $buffer = [];
 
            /*
             * Traitement progressif des lignes.
             */
            foreach ($rows as $values) {
 
                $values = array_values($values);
 
                if ($this->isEmptyRow($values)) {
                    continue;
                }
 
                $data = [];
 
                foreach ($headers as $index => $header) {
                    $data[$header] = $values[$index] ?? null;
                }
 
                /*
                 * Calcul des totaux.
                 */
                $total += $this->number(
                    $values[$totalIndex] ?? 0
                );
 
                $totalBrut += $this->number(
                    $values[$brutIndex] ?? 0
                );
 
                if ($materielIndex !== null) {
                    $materiel += $this->number($values[$materielIndex] ?? 0);
                }
 
                if ($periodIndex !== null) {
                    $p = trim((string) ($values[$periodIndex] ?? ''));
                    if ($p !== '') {
                        $periods[$p]['total'] = ($periods[$p]['total'] ?? 0)
                            + $this->number($values[$totalIndex] ?? 0);
                        $periods[$p]['total_brut'] = ($periods[$p]['total_brut'] ?? 0)
                            + $this->number($values[$brutIndex] ?? 0);
                    }
                }
 
                $rowCount++;
 
                $buffer[] = [
                    'export_batch_id' => $batch->id,
                    'row_number' => $rowCount,
                    'data' => json_encode(
                        $data,
                        JSON_UNESCAPED_UNICODE |
                        JSON_INVALID_UTF8_SUBSTITUTE |
                        JSON_PARTIAL_OUTPUT_ON_ERROR
                    ),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
 
                /*
                 * Insertion par petits lots.
                 * Pas de transaction globale sur tout le fichier.
                 */
                if (count($buffer) >= self::INSERT_CHUNK_SIZE) {
 
                    DB::table('export_rows')->insert($buffer);
 
                    $buffer = [];
 
                }
            }
 
            /*
             * Insertion des dernières lignes.
             */
            if (!empty($buffer)) {
                DB::table('export_rows')->insert($buffer);
            }
 
            /*
             * Mise à jour du résumé du lot.
             */
            $batch->update([
                'row_count' => $rowCount,
                'total' => round($total, 2),
                'total_brut' => round($totalBrut, 2),
            ]);
 
            ksort($periods);
            foreach ($periods as $k => $v) {
                $periods[$k] = [
                    'total' => round($v['total'], 2),
                    'total_brut' => round($v['total_brut'], 2),
                ];
            }
            DB::table('export_batches')
                ->where('id', $batch->id)
                ->update([
                    'period_totals' => json_encode($periods),
                    'materiel' => round($materiel, 2),
                ]);
 
            return redirect()
                ->route('exports.index')
                ->with(
                    'success',
                    "Import {$validated['type']} terminé : {$rowCount} lignes archivées."
                );
 
        } catch (Throwable $e) {
 
            /*
             * Suppression des données partielles
             * si l'import échoue.
             */
            try {
                if ($batch) {
                    DB::table('export_rows')
                        ->where('export_batch_id', $batch->id)
                        ->delete();
 
                    $batch->delete();
                }
            } catch (Throwable $cleanupError) {
                report($cleanupError);
            }
 
            /*
             * Suppression du fichier original en cas d'échec.
             */
            try {
                Storage::disk('local')->delete($path);
            } catch (Throwable $storageError) {
                report($storageError);
            }
 
            report($e);
 
            return back()
                ->withInput()
                ->withErrors([
                    'file' => 'Import impossible : ' . $e->getMessage()
                ]);
        }
    }
 
    /**
     * Saisie manuelle : CQ (%) et MT facturé. Admin et manager uniquement.
     */
    public function saveCalc(Request $request, ExportBatch $batch)
    {
        $role = session('role') ?? (auth()->check() ? auth()->user()->role : null);
 
        abort_unless(in_array($role, ['admin', 'manager'], true), 403, 'Accès non autorisé.');
 
        $clean = fn ($v) => str_replace([' ', "\xc2\xa0", "\xe2\x80\xaf"], '', (string) $v);
 
        $request->merge([
            'cq' => $clean($request->input('cq')),
            'mt_facture' => $clean($request->input('mt_facture')),
        ]);
 
        $data = $request->validate([
            'cq' => [$batch->type === 'PRESTA' ? 'nullable' : 'required', 'regex:/^\d{1,3}([.,]\d{1,2})?$/'],
            'mt_facture' => ['nullable', 'regex:/^\d{1,13}([.,]\d{1,2})?$/'],
        ], [
            'cq.required' => 'Le CQ est obligatoire (ex. 105).',
            'cq.regex' => 'Le CQ doit être un pourcentage valide (ex. 105 ou 102,5).',
            'mt_facture.regex' => 'Le montant facturé doit être un nombre positif (ex. 650000 ou 650000,50).',
        ]);
 
        $update = [
            'mt_facture' => ($data['mt_facture'] ?? '') === ''
                ? null
                : (float) str_replace(',', '.', $data['mt_facture']),
        ];

        // PRESTA n'a pas de CQ
        if ($batch->type !== 'PRESTA') {
            $update['cq'] = (float) str_replace(',', '.', $data['cq']);
        }

        DB::table('export_batches')->where('id', $batch->id)->update($update);
 
        return redirect()
            ->route('exports.index')
            ->with('success', "Calcul {$batch->type} enregistré.");
    }
 
    /**
     * Total de la colonne MATERIEL pour un import ancien.
     */
    private function backfillMateriel(int $batchId): float
    {
        $sum = 0.0;
 
        DB::table('export_rows')
            ->where('export_batch_id', $batchId)
            ->orderBy('id')
            ->chunk(1000, function ($rows) use (&$sum) {
                foreach ($rows as $row) {
                    $data = json_decode($row->data, true);
                    if (!is_array($data)) {
                        continue;
                    }
                    foreach ($data as $k => $v) {
                        if (strtoupper(trim((string) $k)) === 'MATERIEL') {
                            $sum += $this->number($v);
                            break;
                        }
                    }
                }
            });
 
        $sum = round($sum, 2);
 
        DB::table('export_batches')->where('id', $batchId)->update(['materiel' => $sum]);
 
        return $sum;
    }
 
    public function show(ExportBatch $batch)
    {
        $this->requireAdmin();
 
        $rows = $batch->rows()
            ->orderBy('row_number')
            ->paginate(50);
 
        $firstRow = $rows->first();
 
        $columns = $firstRow && is_array($firstRow->data)
            ? array_keys($firstRow->data)
            : [];
 
        return view(
            'exports.show',
            compact('batch', 'rows', 'columns')
        );
    }
 
    public function downloadOriginal(ExportBatch $batch)
    {
        $this->requireAdmin();
 
        abort_unless(
            $batch->stored_path &&
            Storage::disk('local')->exists($batch->stored_path),
            404
        );
 
        return Storage::disk('local')->download(
            $batch->stored_path,
            $batch->original_filename
        );
    }
 
    /**
     * Lecture progressive CSV / Excel.
     */
    private function readFile(
        string $path,
        string $extension
    ): array {
 
        /*
         * CSV / TXT
         */
        if (in_array($extension, ['csv', 'txt'], true)) {
 
            $handle = new SplFileObject($path, 'r');
 
            $handle->setFlags(
                SplFileObject::READ_CSV |
                SplFileObject::SKIP_EMPTY
            );
 
            $handle->setCsvControl(';', '"', '\\');
 
            $first = $handle->fgetcsv();
 
            if (!$first || count($first) <= 1) {
 
                $handle->rewind();
 
                $handle->setCsvControl(',', '"', '\\');
 
                $first = $handle->fgetcsv();
            }
 
            $headers = $this->uniqueHeaders($first ?: []);
 
            $generator = (function () use ($handle) {
 
                while (!$handle->eof()) {
 
                    $line = $handle->fgetcsv();
 
                    if (
                        $line !== false &&
                        $line !== [null] &&
                        $line !== null
                    ) {
                        yield $line;
                    }
                }
 
            })();
 
            return [$headers, $generator];
        }
 
        /*
         * Excel XLSX / XLS
         */
        $reader = IOFactory::createReaderForFile($path);
 
        /*
         * Lecture des valeurs calculées si disponibles.
         */
        $reader->setReadDataOnly(true);
 
        $spreadsheet = $reader->load($path);
 
        $sheet = $spreadsheet->getActiveSheet();
 
        $highestColumn = $sheet->getHighestDataColumn();
 
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString(
            $highestColumn
        );
 
        /*
         * Lecture de l'en-tête uniquement.
         */
        $headerValues = [];
 
        for ($column = 1; $column <= $highestColumnIndex; $column++) {
 
            $headerValues[] = $sheet->getCell([$column, 1])->getValue();
        }
 
        $headers = $this->uniqueHeaders($headerValues);
 
        /*
         * Générateur : les lignes sont lues une par une.
         * Le classeur reste ouvert jusqu'à la fin du traitement.
         */
        $generator = (function () use (
            $sheet,
            $highestColumnIndex,
            $spreadsheet
        ) {
 
            try {
 
                $highestRow = $sheet->getHighestDataRow();
 
                for ($rowNumber = 2; $rowNumber <= $highestRow; $rowNumber++) {
 
                    $values = [];
 
                    for (
                        $column = 1;
                        $column <= $highestColumnIndex;
                        $column++
                    ) {
 
                        $values[] = $sheet
                            ->getCell([$column, $rowNumber])
                            ->getFormattedValue();
                    }
 
                    yield $values;
                }
 
            } finally {
 
                $spreadsheet->disconnectWorksheets();
 
            }
 
        })();
 
        return [$headers, $generator];
    }
 
    /**
     * Index de la colonne période (periode / période / period).
     */
    private function findPeriodIndex(array $headers): ?int
    {
        foreach ($headers as $index => $header) {
            $h = strtolower(trim((string) $header));
            $h = str_replace(['é', 'è'], 'e', $h);
            if (in_array($h, ['periode', 'period'], true)) {
                return $index;
            }
        }
        return null;
    }
 
    /**
     * Gestion des en-têtes dupliqués.
     */
    private function uniqueHeaders(array $headers): array
    {
        $seen = [];
 
        $result = [];
 
        foreach ($headers as $index => $header) {
 
            $name = trim((string) $header);
 
            if ($index === 0) {
                $name = preg_replace('/^\xEF\xBB\xBF/', '', $name);
            }
 
            if ($name === '') {
                $name = 'COLONNE_' . ($index + 1);
            }
 
            $seen[$name] = ($seen[$name] ?? 0) + 1;
 
            $result[] = $seen[$name] === 1
                ? $name
                : $name . '__' . $seen[$name];
        }
 
        return $result;
    }
 
    /**
     * Recherche d'une colonne obligatoire.
     */
    private function findHeaderIndex(
        array $headers,
        string $name
    ): ?int {
 
        foreach ($headers as $index => $header) {
 
            if (strtoupper(trim($header)) === $name) {
                return $index;
            }
        }
 
        return null;
    }
 
    /**
     * Conversion des nombres.
     */
    private function number(mixed $value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }
 
        if (is_numeric($value)) {
            return (float) $value;
        }
 
        $value = trim((string) $value);
 
        $value = str_replace(
            [' ', "\xc2\xa0", "\xe2\x80\xaf"],
            '',
            $value
        );
 
        if (
            str_contains($value, ',') &&
            str_contains($value, '.')
        ) {
 
            $value = strrpos($value, ',') > strrpos($value, '.')
                ? str_replace(',', '.', str_replace('.', '', $value))
                : str_replace(',', '', $value);
 
        } else {
 
            $value = str_replace(',', '.', $value);
 
        }
 
        return is_numeric($value) ? (float) $value : 0.0;
    }
 
    /**
     * Détection des lignes vides.
     */
    private function isEmptyRow(array $values): bool
    {
        foreach ($values as $value) {
 
            if (
                $value !== null &&
                trim((string) $value) !== ''
            ) {
                return false;
            }
        }
 
        return true;
    }
}