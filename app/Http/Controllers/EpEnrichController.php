<?php

namespace App\Http\Controllers;

use App\Services\ContestationEnricher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;

/**
 * Page « Complétion Contestation » :
 * Contestation + fichier GSAV/GRACC + fichier analyse  ->  Contestation complétée.
 */
class EpEnrichController extends Controller
{
    private const DIR = 'enrichissements';

    public function index()
    {
        return view('eps-enrich', [
            'result' => session('result'),
            'rules'  => $this->rules(),
            'garantie' => $this->garantieInfo((string) request('garantie', '')),
        ]);
    }

    /** Dernier résultat « Gestion des Garanties » (ou celui du token donné) : fichiers GSAV/GRACC + Analyse. */
    private function garantieInfo(string $token = ''): ?array
    {
        $dir = storage_path('app/garantie');

        if (!preg_match('/^[A-Za-z0-9]{24}$/', $token) || !is_file($dir . '/' . $token . '_gsav.xlsx') || !is_file($dir . '/' . $token . '_analyse.xlsx')) {
            $token  = '';
            $latest = 0;

            foreach (glob($dir . '/*_gsav.xlsx') ?: [] as $f) {
                if (filemtime($f) > $latest && is_file(str_replace('_gsav.xlsx', '_analyse.xlsx', $f))) {
                    $latest = filemtime($f);
                    $token  = basename($f, '_gsav.xlsx');
                }
            }

            if ($token === '') {
                return null;
            }
        }

        $meta = json_decode((string) @file_get_contents($dir . '/' . $token . '_meta.json'), true) ?: [];

        return [
            'token'     => $token,
            'date'      => date('d/m/Y H:i', filemtime($dir . '/' . $token . '_gsav.xlsx')),
            'n_gsav'    => $meta['n_gsav'] ?? null,
            'n_analyse' => $meta['n_analyse'] ?? null,
        ];
    }

    public function run(Request $request, ContestationEnricher $enricher)
    {
        $request->validate([
            'contestation_file' => 'required|file|mimes:xlsx|max:51200',
            'gsav_file'         => 'nullable|file|mimes:xlsx|max:51200',
            'analyse_file'      => 'nullable|file|mimes:xlsx|max:51200',
            'garantie_token'    => ['nullable', 'regex:/^[A-Za-z0-9]{24}$/'],
        ], [
            'contestation_file.required' => 'Importez le fichier Contestation.',
            '*.mimes'                    => 'Les fichiers doivent être au format Excel (.xlsx).',
            '*.max'                      => 'Fichier trop volumineux (50 Mo maximum).',
        ]);

        // Résultat « Gestion des Garanties » : sert de fichier GSAV/GRACC et Analyse s'ils ne sont pas importés
        $gsavPath    = $request->hasFile('gsav_file') ? $request->file('gsav_file')->getRealPath() : null;
        $analysePath = $request->hasFile('analyse_file') ? $request->file('analyse_file')->getRealPath() : null;

        if ($request->boolean('use_garantie') && $request->filled('garantie_token')) {
            $t = $request->input('garantie_token');
            $g = storage_path('app/garantie/' . $t . '_gsav.xlsx');
            $a = storage_path('app/garantie/' . $t . '_analyse.xlsx');
            $gsavPath    = $gsavPath ?? (is_file($g) ? $g : null);
            $analysePath = $analysePath ?? (is_file($a) ? $a : null);
        }

        if ($gsavPath === null && $analysePath === null) {
            return back()->withInput()->with('error', "Importez au moins un fichier d'analyse (GSAV/GRACC ou Analyse), ou utilisez le résultat Gestion des Garanties.");
        }

        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        try {
            // 1. Contestation
            [$header, $rows] = $this->readTable(
                $request->file('contestation_file')->getRealPath(),
                ContestationEnricher::EP_HEADERS,
                'Contestation'
            );

            // 2. Fichier GSAV / GRACC : idIntervention, nb, etat
            $gsav = [];
            if ($gsavPath !== null) {
                [$h, $r] = $this->readTable($gsavPath, ContestationEnricher::EP_HEADERS, 'GSAV/GRACC');
                $gsav = $this->indexGsav($h, $r);
            }

            // 3. Fichier analyse : idIntervention, analyse
            $analyse = [];
            if ($analysePath !== null) {
                [$h, $r] = $this->readTable($analysePath, ContestationEnricher::EP_HEADERS, 'Analyse');
                $analyse = $this->indexAnalyse($h, $r);
            }

            // 4. Croisement
            $out = $enricher->enrich($header, $rows, $gsav, $analyse);

            // 5. Écriture
            $token = bin2hex(random_bytes(12));
            $this->purgeOldFiles();
            $this->writeContestation($header, $out['rows'], Storage::disk('local')->path(self::DIR . '/' . $token . '.xlsx'));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', $e->getMessage());
        }

        $s = $out['stats'];

        return redirect()->route('eps.enrich')->with('result', [
            'token'           => $token,
            'name'            => 'Contestation_completee_' . now()->format('Y-m-d_His') . '.xlsx',
            'nb_rows'         => $s['nb_rows'],
            'filled'          => $s['filled'],
            'total_filled'    => array_sum($s['filled']),
            'missing_gsav'    => array_slice($s['missing_gsav'], 0, 500),
            'missing_analyse' => array_slice($s['missing_analyse'], 0, 500),
            'n_missing_gsav'    => count($s['missing_gsav']),
            'n_missing_analyse' => count($s['missing_analyse']),
            'missing_columns' => $s['missing_columns'],
            'no_decision'     => array_slice($s['no_decision'], 0, 500),
            'n_no_decision'   => count($s['no_decision']),
            'used_gsav'       => $gsavPath !== null,
            'used_analyse'    => $analysePath !== null,
        ]);
    }

    public function download(Request $request)
    {
        $request->validate(['token' => ['required', 'regex:/^[a-f0-9]{24}$/'], 'name' => 'nullable|string|max:120']);

        $relative = self::DIR . '/' . $request->input('token') . '.xlsx';

        if (!Storage::disk('local')->exists($relative)) {
            return redirect()->route('eps.enrich')->with('error', 'Fichier expiré : relancez la complétion.');
        }

        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $request->input('name', 'Contestation_completee.xlsx'));

        return response()->download(Storage::disk('local')->path($relative), $name);
    }

    /* ------------------------------------------------------------------ */

    /** Lit la 1re feuille qui contient un en-tête reconnu (dans les 15 premières lignes). */
    private function readTable(string $path, array $anyHeader, string $label): array
    {
        $reader = new XlsxReader();
        $reader->open($path);

        $header = null;
        $rows   = [];

        foreach ($reader->getSheetIterator() as $sheet) {
            $scanned = 0;

            foreach ($sheet->getRowIterator() as $row) {
                $cells = array_map(
                    fn ($c) => $c instanceof \DateTimeInterface ? $c->format('Y-m-d H:i:s') : $c,
                    $row->toArray()
                );

                if ($header === null) {
                    $norm = array_map(fn ($v) => ContestationEnricher::norm((string) $v), $cells);

                    if (array_intersect($anyHeader, $norm)) {
                        $header = $cells;
                    } elseif (++$scanned >= 15) {
                        break;
                    }

                    continue;
                }

                if (count(array_filter($cells, fn ($v) => $v !== null && trim((string) $v) !== '')) === 0) {
                    continue;
                }

                $rows[] = $cells;
            }

            if ($header !== null) {
                break;
            }
        }

        $reader->close();

        if ($header === null) {
            throw new \RuntimeException("Fichier {$label} : colonne « idIntervention » introuvable.");
        }

        return [$header, $rows];
    }

    private function col(array $header, array $names): ?int
    {
        foreach ($header as $i => $h) {
            if (in_array(ContestationEnricher::norm((string) $h), $names, true)) {
                return $i;
            }
        }

        return null;
    }

    private function indexGsav(array $header, array $rows): array
    {
        $iEp   = $this->col($header, ContestationEnricher::EP_HEADERS);
        $iNb   = $this->col($header, ['NB', 'NBJO']);
        $iEtat = $this->col($header, ['ETAT']);

        if ($iNb === null || $iEtat === null) {
            throw new \RuntimeException(
                "Fichier GSAV/GRACC : colonnes « nb » et « etat » introuvables. Colonnes trouvées : " . implode(', ', array_filter(array_map('strval', $header)))
            );
        }

        $map = [];

        foreach ($rows as $r) {
            $ep = ContestationEnricher::epKey($r[$iEp] ?? '');

            if ($ep === '') {
                continue;
            }

            $nb   = $r[$iNb] ?? null;
            $etat = $r[$iEtat] ?? null;

            // on garde la 1re valeur non vide rencontrée pour chaque champ
            $map[$ep]['nb']   = $this->firstFilled($map[$ep]['nb'] ?? null, $nb);
            $map[$ep]['etat'] = $this->firstFilled($map[$ep]['etat'] ?? null, $etat);
        }

        return $map;
    }

    private function indexAnalyse(array $header, array $rows): array
    {
        $iEp  = $this->col($header, ContestationEnricher::EP_HEADERS);
        $iAna = $this->col($header, ['ANALYSE']);

        if ($iAna === null) {
            throw new \RuntimeException(
                "Fichier analyse : colonne « analyse » introuvable. Colonnes trouvées : " . implode(', ', array_filter(array_map('strval', $header)))
            );
        }

        $map = [];

        foreach ($rows as $r) {
            $ep = ContestationEnricher::epKey($r[$iEp] ?? '');

            if ($ep !== '') {
                $map[$ep][] = (string) ($r[$iAna] ?? '');
            }
        }

        return $map;
    }

    private function firstFilled($current, $new)
    {
        return ($current === null || trim((string) $current) === '') ? $new : $current;
    }

    private function purgeOldFiles(): void
    {
        $disk = Storage::disk('local');

        foreach ($disk->files(self::DIR) as $f) {
            if ($disk->lastModified($f) < now()->subDays(2)->getTimestamp()) {
                $disk->delete($f);
            }
        }
    }

    /** Même mise en forme que le fichier Contestation généré par la page Vérification EP. */
    private function writeContestation(array $header, array $rows, string $path): void
    {
        $dir = dirname($path);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new \RuntimeException('Impossible de créer le dossier de stockage.');
        }

        $plain  = (new Style())->setFontBold();
        $orange = (new Style())->setFontBold()->setBackgroundColor('E97132');
        $blue   = (new Style())->setFontBold()->setBackgroundColor('156082')->setFontColor(Color::WHITE);
        $yellow = (new Style())->setFontBold()->setBackgroundColor('FFFF00');
        $pink   = (new Style())->setFontBold()->setBackgroundColor('F2CEEF');

        // Styles par position (structure standard du fichier Contestation : 24 colonnes + 14 contrôles)
        $standard = count($header) === 38;
        $styleFor = function (int $i) use ($standard, $plain, $orange, $blue, $yellow, $pink): Style {
            if (!$standard) {
                return $plain;
            }

            return match (true) {
                $i >= 24             => $pink,
                $i >= 4 && $i <= 7   => $orange,
                $i >= 8 && $i <= 11  => $blue,
                $i === 12            => $yellow,
                $i === 13            => $blue,
                $i === 14, $i === 15 => $yellow,
                default              => $plain,
            };
        };

        $writer = new XlsxWriter();
        $writer->openToFile($path);

        $sheet = $writer->getCurrentSheet();
        $sheet->setName('Analyse');

        if (class_exists(\OpenSpout\Writer\AutoFilter::class) && method_exists($sheet, 'setAutoFilter')) {
            $sheet->setAutoFilter(new \OpenSpout\Writer\AutoFilter(0, 1, count($header) - 1, count($rows) + 1));
        }

        $cells = [];
        foreach ($header as $i => $h) {
            $cells[] = Cell::fromValue((string) $h, $styleFor($i));
        }
        $writer->addRow(new Row($cells));

        foreach ($rows as $r) {
            $writer->addRow(Row::fromValues($r));
        }

        $writer->close();
    }

    private function rules(): array
    {
        return [
            ['Fichier GSAV / GRACC', 'NOK_GSAV, NOK_GRACC', 'NB JO ← nb  ·  Analyse GRT RACC & SAV ← etat'],
            ['Fichier analyse', 'NOK_COMPLEXE', 'NOK COMPLEXE ← analyse'],
            ['Fichier analyse', 'NOK_AVANT_REPRISE', 'Suivi RPRS RACC ← analyse'],
            ['Fichier analyse', 'NOK_RET_NON_FINAL', 'NOK POST RET ← analyse'],
            ['Fichier analyse', 'NOK_RESOL_HORS_PBO, NOK_ACCES, NOK_RESOL_HORS_PM', 'Pblm acces ← analyse'],
            ['Fichier analyse', 'sousCategorieControlePhoto renseignée', 'Analyse photo ← analyse'],
            ['Fichier analyse', 'KX (contrôle) renseignée', 'KX ← analyse'],
            ['Décision', 'Anomalie = RAS', 'Action ← Valider'],
            ['Décision', 'Anomalie = NOK_CCR', 'Action ← Valider  ·  Commentaire KYNTUS ← « Validé - NOK_CCR »'],
            ['Décision', 'Autres EP : texte « validé » dans NB JO, Analyse photo, Analyse GRT RACC & SAV, Suivi RPRS RACC, NOK COMPLEXE, NOK POST RET, Pblm acces ou KX', 'Action ← Valider  ·  Commentaire KYNTUS ← ce texte (« validé » prioritaire)'],
            ['Décision', 'Autres EP : texte « contestable / contester » (et aucun « validé »)', 'Action ← Contester  ·  Commentaire KYNTUS ← ce texte'],
        ];
    }
}