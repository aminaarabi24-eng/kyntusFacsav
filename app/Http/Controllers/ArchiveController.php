<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Services\MonthlyInvoiceMerger;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ArchiveController extends Controller
{
    /**
     * Liste des factures archivées (recherche + filtre + pagination).
     */
    public function index(Request $request)
    {
        $mode = $request->query('mode');
        $q    = trim((string) $request->query('q', ''));

        $query = Facture::query()->latest();

        if (in_array($mode, ['kyntus', 'tisseo', 'both'], true)) {
            $query->where('mode', $mode);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('file_name', 'like', "%{$q}%")
                    ->orWhere('source_file', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%");
            });
        }

        $factures = $query->paginate(12)->withQueryString();

        $stats = [
            'total'      => Facture::count(),
            'this_month' => Facture::where('created_at', '>=', now()->startOfMonth())->count(),
            'size'       => (int) Facture::sum('file_size'),
            'last'       => Facture::latest()->value('created_at'),
        ];

        return view('archive', [
            'factures' => $factures,
            'stats'    => $stats,
            'mode'     => $mode,
            'q'        => $q,
        ]);
    }

    /**
     * Télécharger à nouveau une facture archivée.
     */
    public function download(Facture $facture)
    {
        if (!$facture->fileExists()) {
            return back()->with('error', 'Le fichier de cette facture est introuvable sur le serveur.');
        }

        $type = $facture->mode === 'both'
            ? 'application/zip'
            : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

        return Storage::disk('local')->download(
            $facture->file_path,
            $facture->file_name,
            ['Content-Type' => $type]
        );
    }

    /**
     * Supprimer une facture archivée (fichier + enregistrement).
     */
    public function destroy(Facture $facture)
    {
        $nom = $facture->file_name;

        Storage::disk('local')->delete($facture->file_path);
        $facture->delete();

        return back()->with('success', "La facture « {$nom} » a été supprimée de l'archive.");
    }

    /**
     * Page "Archive mensuelle" : un bloc par mois, avec Kyntus et Tisseo.
     */
    public function monthly()
    {
        $months = [];

        foreach (Facture::orderBy('created_at')->get(['id', 'mode', 'rows_count', 'created_at']) as $f) {
            $ym = $f->created_at->format('Y-m');

            if (!isset($months[$ym])) {
                $months[$ym] = [
                    'label'  => $f->created_at->copy()->locale('fr')->translatedFormat('F Y'),
                    'total'  => 0,
                    'kyntus' => ['n' => 0, 'rows' => 0],
                    'tisseo' => ['n' => 0, 'rows' => 0],
                ];
            }

            $months[$ym]['total']++;

            if (in_array($f->mode, ['kyntus', 'both'], true)) {
                $months[$ym]['kyntus']['n']++;
                $months[$ym]['kyntus']['rows'] += $f->rows_count;
            }

            if (in_array($f->mode, ['tisseo', 'both'], true)) {
                $months[$ym]['tisseo']['n']++;
                $months[$ym]['tisseo']['rows'] += $f->rows_count;
            }
        }

        krsort($months);

        return view('archive_mensuelle', ['months' => $months]);
    }

    /**
     * Génère et télécharge l'archive générale d'un mois pour un type de facture.
     */
    public function monthlyDownload(string $month, string $type)
    {
        abort_unless(
            preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) === 1
                && in_array($type, ['kyntus', 'tisseo'], true),
            404
        );

        set_time_limit(0);
        ini_set('memory_limit', '2048M');

        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end   = $start->copy()->endOfMonth();

        $factures = Facture::whereBetween('created_at', [$start, $end])
            ->whereIn('mode', [$type, 'both'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        if ($factures->isEmpty()) {
            return redirect()->route('archive.monthly')
                ->with('error', 'Aucune facture ' . ucfirst($type) . ' archivée pour ce mois.');
        }

        $dir = storage_path('app/temp_mensuel_' . uniqid('', true));

        if (!mkdir($dir, 0775, true) && !is_dir($dir)) {
            return redirect()->route('archive.monthly')
                ->with('error', 'Impossible de créer le dossier temporaire.');
        }

        $name = 'Archive_generale_' . ucfirst($type) . '_' . $month . '.xlsx';
        $out  = $dir . DIRECTORY_SEPARATOR . $name;

        try {
            (new MonthlyInvoiceMerger($type))->merge($factures, $out);
        } catch (\Throwable $e) {
            File::deleteDirectory($dir);
            report($e);

            return redirect()->route('archive.monthly')
                ->with('error', 'Erreur pendant la fusion : ' . $e->getMessage());
        }

        app()->terminating(function () use ($dir) {
            File::deleteDirectory($dir);
        });

        return response()->download($out, $name, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}