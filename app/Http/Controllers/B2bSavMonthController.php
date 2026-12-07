<?php

namespace App\Http\Controllers;

use App\Services\B2bSavRuns;
use Illuminate\Http\Request;

class B2bSavMonthController extends Controller
{
    public function __construct(private B2bSavRuns $runs)
    {
    }

    /** JSON : cumul du mois + passages (utilisé par le panneau « Suivi du mois »). */
    public function month(Request $request)
    {
        $month = $this->runs->normalizeMonth($request->query('month'));

        // Une seule fois par mois : applique la règle « le total le plus grand gagne » aux anciens passages.
        $flag = 'b2b_sav_highest_wins_' .$month;
        if (! \Illuminate\Support\Facades\Cache::has($flag)) {$this->runs->recount($month); \Illuminate\Support\Facades\Cache::forever($flag, 1);
        }

        return response()->json(['ok' => true] + $this->runs->summary($month));
    }

    /** Excel consolidé de fin de mois (tous les passages, doublons ignorés). */
    public function downloadMonth(Request $request)
    {
        set_time_limit(0);
        ini_set('memory_limit', '2048M');

        $month =$this->runs->normalizeMonth($request->query('month'));$path = tempnam(sys_get_temp_dir(), 'b2b_sav_m_');

        try {
            if (! $this->runs->writeMonth($month,$path)) {
                @unlink($path);

                return back()->withErrors(['error' => 'Aucune facture enregistrée pour ' . $month . '.']);
            }
        } catch (\Throwable $e) {
            @unlink($path);
            report($e);

            return back()->withErrors(['error' => 'Erreur export du mois : ' . $e->getMessage()]);
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->download($path, 'B2B_SAV_' .$month . '_cumul.xlsx', [
            'Content-Type'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ])->deleteFileAfterSend(true);
    }

    /** Excel d'un seul passage. */
    public function downloadRun(int $run)
    {
        set_time_limit(0);
        ini_set('memory_limit', '2048M');

        $path = tempnam(sys_get_temp_dir(), 'b2b_sav_r_');

        try {
            if (! $this->runs->writeRun($run,$path)) {
                @unlink($path);

                return back()->withErrors(['error' => 'Fichier du passage introuvable.']);
            }
        } catch (\Throwable $e) {
            @unlink($path);
            report($e);

            return back()->withErrors(['error' => 'Erreur export du passage : ' . $e->getMessage()]);
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->download($path, 'B2B_SAV_passage_' .$run . '.xlsx', [
            'Content-Type'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ])->deleteFileAfterSend(true);
    }

    /** Supprime un passage (ex. mauvais fichier) et recalcule les doublons du mois. */
    public function destroy(int $run)
    {
        $month = $this->runs->deleteRun($run);

        return response()->json(['ok' => $month !== null, 'month' =>$month]);
    }
}