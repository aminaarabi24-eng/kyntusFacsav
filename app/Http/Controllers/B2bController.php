<?php

namespace App\Http\Controllers;

use App\Models\B2bBatch;
use App\Models\B2bLine;
use App\Services\B2bEpExportService;
use App\Services\B2bFactureExport;
use App\Services\B2bImportService;
use App\Services\B2bPricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class B2bController extends Controller
{
    private function societeFrom($value): string
    {
        return strtolower((string) $value) === 'tesseo' ? 'tesseo' : 'kyntus';
    }

    public function index(Request $request)
    {
        $societe = $this->societeFrom($request->query('societe'));

        return view('b2b', [
            'batch'   => null,
            'societe' => $societe,
            'batches' => B2bBatch::where('societe', $societe)->latest()->limit(10)->get(),
            'stats'   => null,
            'missing' => collect(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tecno'   => 'required|file|extensions:xlsx,xls,csv,txt|max:307200',
            'cloture' => 'required|file|extensions:xlsx,xls,csv,txt|max:307200',
            'metrage' => 'required|file|extensions:xlsx,xls,csv,txt|max:307200',
            'societe' => 'nullable|in:kyntus,tesseo',
        ], [
            'required'   => 'Les 3 exports sont obligatoires (Tecno, Code clôture, Métrage).',
            'extensions' => 'Formats acceptés : Excel (.xlsx, .xls) ou CSV (.csv, .txt).',
            'max'        => 'Un des fichiers est trop volumineux.',
            'uploaded'   => "Un fichier n'a pas pu être envoyé. Vérifiez les limites PHP.",
        ]);

        $societe = $this->societeFrom($request->input('societe'));

        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        try {
            $result = (new B2bImportService())->build(
                $request->file('tecno')->getRealPath(),
                $request->file('cloture')->getRealPath(),
                $request->file('metrage')->getRealPath(),
                strtolower($request->file('tecno')->getClientOriginalExtension()),
                strtolower($request->file('cloture')->getClientOriginalExtension()),
                strtolower($request->file('metrage')->getClientOriginalExtension())
            );

            if (empty($result['lines'])) {
                return back()->withInput()->with(
                    'error',
                    "Aucun EP trouvé dans l'export Tecno."
                );
            }

            $batch = DB::transaction(function () use ($request, $result, $societe) {
                $batch = B2bBatch::create([
                    'tecno_name'   => $request->file('tecno')->getClientOriginalName(),
                    'cloture_name' => $request->file('cloture')->getClientOriginalName(),
                    'metrage_name' => $request->file('metrage')->getClientOriginalName(),
                    'nb_lines'     => count($result['lines']),
                    'status'       => 'metrage',
                    'societe'      => $societe,
                ]);

                $now = now();

                foreach (array_chunk($result['lines'], 200) as $chunk) {
                    DB::table('b2b_lines')->insert(
                        array_map(
                            fn ($l) => $l + [
                                'b2b_batch_id' => $batch->id,
                                'created_at'   => $now,
                                'updated_at'   => $now,
                            ],
                            $chunk
                        )
                    );
                }

                return $batch;
            });

        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with(
                'error',
                'Erreur import B2B : ' . $e->getMessage()
            );
        }

        return redirect()->route('b2b.show', $batch)->with(
            'success',
            count($result['lines']) . ' EP importés et fusionnés.'
        );
    }

    public function show(B2bBatch $batch)
    {
        $needs = $batch->lines()->where('needs_metrage', true);

        $nbNeeds = (clone $needs)->count();
        $nbMissing = (clone $needs)->whereNull('long_tir')->count();

        $missing = (clone $needs)
            ->orderByRaw('long_tir IS NULL DESC')
            ->orderBy('ref_partenaire')
            ->get();

        $societe = $this->societeFrom($batch->societe);

        return view('b2b', [
            'batch'   => $batch,
            'societe' => $societe,
            'batches' => B2bBatch::where('societe', $societe)->latest()->limit(10)->get(),

            'stats' => [
                'total'   => $batch->nb_lines,
                'needs'   => $nbNeeds,
                'missing' => $nbMissing,
                'filled'  => $nbNeeds - $nbMissing,
                'ok'      => $batch->lines()->where('etat', 'TERMINEE_OK')->count(),
                'nok'     => $batch->lines()->where('etat', 'TERMINEE_NOK')->count(),
            ],

            'missing' => $missing,

            'facture' => $batch->hasFacture()
                ? $this->factureStats($batch)
                : null,

            'lines' => $batch->hasFacture()
                ? $batch->lines()
                    ->orderBy('ref_partenaire')
                    ->orderBy('date_rv')
                    ->get()
                : collect(),
        ]);
    }

    public function generate(Request $request, B2bBatch $batch)
    {
        // Un seul export (ID Externe, Projet, Visite Technique, T14, T13).
        $reuse = $batch->projet_name
            && !$request->hasFile('export_ep');

        if (!$reuse) {
            $request->validate([
                'export_ep' => 'required|file|extensions:xlsx,xls,csv,txt|max:307200',
            ], [
                'required'   => "L'export Projet / VTT / T13 est obligatoire.",
                'extensions' => 'Formats acceptés : Excel (.xlsx, .xls) ou CSV (.csv, .txt).',
                'max'        => 'Le fichier est trop volumineux.',
                'uploaded'   => "Le fichier n'a pas pu être envoyé. Vérifiez les limites PHP.",
            ]);
        }

        $missing = $batch->lines()
            ->where('needs_metrage', true)
            ->whereNull('long_tir')
            ->count();

        if ($missing > 0) {
            return back()->with(
                'error',
                "Il reste $missing métrage(s) à saisir avant de générer la facture."
            );
        }

        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        try {
            $extras = $reuse
                ? null
                : (new B2bEpExportService())->read(
                    $request->file('export_ep')->getRealPath(),
                    strtolower($request->file('export_ep')->getClientOriginalExtension())
                );

            $rows = DB::table('b2b_lines')
                ->where('b2b_batch_id', $batch->id)
                ->get()
                ->map(fn ($r) => (array) $r)
                ->all();

            $lines = [];

            foreach ($rows as $r) {
                $eps = strtoupper(trim((string) $r['eps']));

                if ($extras !== null) {
                    $r['vt'] = $extras[$eps]['vt'] ?? null;
                    $r['projet'] = $extras[$eps]['projet'] ?? null;
                    $r['t13'] = $extras[$eps]['t13'] ?? null;
                } else {
                    $r['vt'] = $r['vt'] === null ? null : (bool) $r['vt'];
                    $r['projet'] = $r['projet'] === null ? null : (bool) $r['projet'];
                }

                $r['long_tir'] = $r['long_tir'] === null
                    ? null
                    : (float) $r['long_tir'];

                $lines[] = $r;
            }

            $result = (new B2bPricingService(null, $this->societeFrom($batch->societe)))->compute($lines);

            DB::transaction(function () use ($batch, $result, $request, $reuse) {
                $total = 0;

                foreach ($result['lines'] as $l) {
                    $total += $l['total'];

                    DB::table('b2b_lines')
                        ->where('id', $l['id'])
                        ->update([
                            'vt'             => $l['vt'],
                            'projet'         => $l['projet'],
                            't13'            => $l['t13'],
                            'installation'   => $l['installation'],
                            'devis'          => $l['devis'],
                            'materiel'       => $l['materiel'],
                            'support'        => $l['support'],
                            'pose_eqpt'      => $l['pose_eqpt'],
                            'install_unique' => $l['install_unique'],
                            'racc_ko'        => $l['racc_ko'],
                            'previsite'      => $l['previsite'],
                            'total'          => $l['total'],
                            'updated_at'     => now(),
                        ]);
                }

                $batch->update([
                    'status'        => 'facture',
                    'total_facture' => round($total, 2),

                    'projet_name' => $reuse
                        ? $batch->projet_name
                        : $request->file('export_ep')->getClientOriginalName(),

                    't13_name' => $reuse
                        ? $batch->t13_name
                        : $request->file('export_ep')->getClientOriginalName(),
                ]);
            });

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Erreur calcul facture B2B : ' . $e->getMessage()
            );
        }

        $msg = 'Facture calculée : ' . $result['stats']['total'] . ' ligne(s).';

        if ($result['stats']['sans_prix'] > 0) {
            $msg .= ' Attention : ' . $result['stats']['sans_prix']
                . ' EP TERMINEE_OK sans catégorie (prix à 0).';
        }

        return redirect()->route('b2b.show', $batch)->with('success', $msg);
    }

    public function download(B2bBatch $batch)
    {
        if (!$batch->hasFacture()) {
            return redirect()->route('b2b.show', $batch)
                ->with('error', "La facture n'a pas encore été calculée.");
        }

        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $lines = DB::table('b2b_lines')
            ->where('b2b_batch_id', $batch->id)
            ->get()
            ->map(fn ($r) => (array) $r)
            ->all();

        $directory = storage_path('app/b2b');

        if (!is_dir($directory) &&
            !mkdir($directory, 0775, true) &&
            !is_dir($directory)) {
            return back()->with(
                'error',
                "Impossible de créer le dossier de stockage B2B."
            );
        }

        $name = 'Facture_B2B_' . ucfirst($this->societeFrom($batch->societe)) . '_' .
            $batch->created_at->format('Y-m-d_His') . '.xlsx';

        $path = $directory . '/' . bin2hex(random_bytes(8)) . '.xlsx';

        try {
            (new B2bFactureExport())->write($lines, $path);

            clearstatcache(true, $path);

            if (!is_file($path) || filesize($path) === 0) {
                throw new \RuntimeException("Fichier Excel vide ou introuvable.");
            }

            $zip = new \ZipArchive();
            $result = $zip->open($path);

            if ($result !== true) {
                throw new \RuntimeException("Fichier XLSX invalide.");
            }

            $valid = (
                $zip->locateName('[Content_Types].xml') !== false &&
                $zip->locateName('xl/workbook.xml') !== false
            );

            $zip->close();

            if (!$valid) {
                throw new \RuntimeException("Structure interne Excel invalide.");
            }

            $handle = fopen($path, 'rb');

            if ($handle === false) {
                throw new \RuntimeException("Impossible de lire le fichier.");
            }

            $signature = fread($handle, 4);
            fclose($handle);

            if ($signature !== "PK\x03\x04" &&
                $signature !== "PK\x05\x06" &&
                $signature !== "PK\x07\x08") {
                throw new \RuntimeException(
                    "Signature ZIP incorrecte au début du fichier."
                );
            }

            while (ob_get_level() > 0) {
                if (!@ob_end_clean()) {
                    break;
                }
            }

            return response()->download($path, $name, [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
                'Pragma' => 'no-cache',
                'X-Content-Type-Options' => 'nosniff',
            ])->deleteFileAfterSend(true);

        } catch (\Throwable $e) {
            report($e);

            if (is_file($path)) {
                @unlink($path);
            }

            return back()->with(
                'error',
                'Erreur génération Excel : ' . $e->getMessage()
            );
        }
    }

    private function factureStats(B2bBatch $batch): array
    {
        $q = fn () => DB::table('b2b_lines')
            ->where('b2b_batch_id', $batch->id);

        return [
            'total'     => (float) $q()->sum('total'),
            'nb_total'  => $q()->where('total', '>', 0)->count(),
            'racc_ko'   => $q()->where('racc_ko', '>', 0)->count(),
            'previsite' => $q()->where('previsite', '>', 0)->count(),
            'support'   => $q()->where('support', '>', 0)->count(),
            'pose'      => $q()->where('pose_eqpt', '>', 0)->count(),
        ];
    }

    public function saveMetrage(Request $request, B2bBatch $batch)
    {
        $data = $request->validate([
            'lengths'   => 'required|array',
            'lengths.*' => [
                'nullable',
                'regex:/^\s*\d+([.,]\d{1,2})?\s*$/'
            ],
        ], [
            'lengths.*.regex' =>
                'Le métrage doit être un nombre positif (ex. 120 ou 85,5).',
        ]);

        $saved = 0;

        DB::transaction(function () use ($data, $batch, &$saved) {
            foreach ($data['lengths'] as $id => $value) {
                $value = trim((string) $value);

                if ($value === '') {
                    continue;
                }

                $saved += B2bLine::where('b2b_batch_id', $batch->id)
                    ->where('id', (int) $id)
                    ->where('needs_metrage', true)
                    ->update([
                        'long_tir' => (float) str_replace(',', '.', $value),
                    ]);
            }
        });

        $note = '';

        if ($saved > 0 && $batch->hasFacture()) {
            $batch->update(['status' => 'metrage']);
            $note = ' Recalculez la facture pour mettre à jour les prix.';
        }

        return redirect()->route('b2b.show', $batch)->with(
            'success',
            $saved . ' métrage(s) enregistré(s).' . $note
        );
    }

    public function destroy(B2bBatch $batch)
    {
        $societe = $this->societeFrom($batch->societe);

        $batch->delete();

        return redirect()->route('b2b.racc', ['societe' => $societe])->with(
            'success',
            'Traitement supprimé.'
        );
    }
}