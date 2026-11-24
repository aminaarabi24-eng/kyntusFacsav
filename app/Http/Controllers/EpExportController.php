<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Services\EpExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;

class EpExportController extends Controller
{
    private const EPSILON = 0.01;

    private const PREVIEW_LIMIT = 2000;

    private const CHECK_COLS = [
        'C04_CCR',
        'C09_KO_PRECEDENT_REPRISE',
        'C01_TICKET',
        'C02_ENCHAINEMENT',
        'C03_TYPE_PBO',
        'C05_DOUBLON',
        'C06_TYPE_INTER',
        'C07_FRAIS',
        'C08_GARANTIE',
        'C10_TIRAGES',
        'C11_SUPPORT',
        'commentairePhotos',
        'sousCategorieControlePhoto',
        'KX',
    ];

    private const PHOTO_COLS = [
        'commentairePhotos',
        'sousCategorieControlePhoto',
    ];

    /**
     * Affichage de la page.
     */
    public function index()
    {
        return view('eps-export', $this->viewData());
    }

    /**
     * Vérification + génération automatique du fichier.
     */
    public function check(Request $request)
    {
        return $this->analyse($request);
    }

    /**
     * Compatibilité avec l'ancienne route generate.
     * La génération se fait maintenant directement dans check().
     */
    public function generate(Request $request)
    {
        return $this->analyse($request);
    }

    /**
     * Téléchargement du fichier Contestation.
     */
    public function export(Request $request)
    {
        $request->validate([
            'facture_id' => 'required|integer|exists:factures,id',
        ]);

        $relative = $this->contestationPath(
            (int) $request->input('facture_id')
        );

        if (!Storage::disk('local')->exists($relative)) {
            return back()->with(
                'error',
                "Le fichier n'est pas encore généré. Cliquez d'abord sur « Vérifier »."
            );
        }

        return response()->download(
            Storage::disk('local')->path($relative),
            'Contestation_' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Analyse la facture et le fichier export.
     * Génère automatiquement le fichier Contestation.
     */
    private function analyse(Request $request)
    {
        $request->validate([
            'facture_id' => 'required|integer|exists:factures,id',
        ]);

        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $facture = Facture::findOrFail(
            $request->input('facture_id')
        );

        /*
         * Vérification de la facture.
         */
        if (
            !in_array($facture->mode, ['kyntus', 'tisseo'], true)
            || !$facture->fileExists()
        ) {
            return back()->withInput()->with(
                'error',
                "Le fichier de cette facture est introuvable ou ce n'est pas une facture Kyntus/Tisseo."
            );
        }

        /*
         * Lecture de la facture.
         */
        try {
            $lines = $this->readLines(
                Storage::disk('local')->path($facture->file_path)
            );
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with(
                'error',
                'Erreur de lecture de la facture Excel : ' . $e->getMessage()
            );
        }

        if (empty($lines)) {
            return back()->withInput()->with(
                'error',
                'Aucune ligne exploitable dans cette facture.'
            );
        }

        /*
         * Codes EP de la facture.
         */
        $codes = array_map(
            'strval',
            array_keys($lines)
        );

        /*
         * Lecture du fichier export importé.
         */
        try {
            $details = $this->loadDetails(
                $request,
                $facture,
                $codes
            );
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with(
                'error',
                'Erreur de lecture du fichier export : ' . $e->getMessage()
            );
        }

        if (empty($details)) {
            return back()->withInput()->with(
                'error',
                "Aucun EP correspondant n'a été trouvé dans le fichier exporté."
            );
        }

        /*
         * EP présents dans la facture ET dans l'export.
         */
        $nbIgnores = count($lines)
            - count(array_intersect_key($lines, $details));

        $lines = array_intersect_key($lines, $details);

        if (empty($lines)) {
            return back()->withInput()->with(
                'error',
                "Aucun EP de cette facture n'a été trouvé dans le fichier export."
            );
        }

        /*
         * Comparaison des totaux.
         */
        $mine = array_map(
            fn ($line) => $line['TOTAL'],
            $lines
        );

        $theirs = array_map(
            fn ($row) => $row['TOTAL'] ?? null,
            $details
        );

        $aVerifier = [];
        $ras = [];

        $introuvable = 0;
        $totalMine = 0.0;
        $totalTheirs = 0.0;

        foreach ($mine as $code => $myTotal) {
            $code = (string) $code;
            $myTotal = (float) $myTotal;

            $totalMine += $myTotal;

            $other = $theirs[$code] ?? null;

            if ($other === null || $other === '') {
                $introuvable++;

                $aVerifier[] = [
                    'code' => $code,
                    'mine' => $myTotal,
                    'theirs' => null,
                    'ecart' => null,
                    'statut' => 'introuvable',
                    'details' => $details[$code] ?? null,
                ];

                continue;
            }

            $other = (float) $other;

            $totalTheirs += $other;

            if ($other < $myTotal - self::EPSILON) {
                $aVerifier[] = [
                    'code' => $code,
                    'mine' => $myTotal,
                    'theirs' => $other,
                    'ecart' => round($myTotal - $other, 2),
                    'statut' => 'inferieur',
                    'details' => $details[$code] ?? null,
                ];
            } else {
                $ras[] = [
                    'code' => $code,
                    'mine' => $myTotal,
                    'theirs' => $other,
                    'statut' => abs($other - $myTotal) <= self::EPSILON
                        ? 'egal'
                        : 'superieur',
                    'details' => $details[$code] ?? null,
                ];
            }
        }

        /*
         * Résultats de comparaison.
         */
        $result = [
            'nb_total' => count($mine),
            'nb_ras' => count($ras),
            'nb_verifier' => count($aVerifier),
            'introuvable' => $introuvable,
            'ignores' => $nbIgnores,
            'total_mine' => round($totalMine, 2),
            'total_other' => round($totalTheirs, 2),
            'a_verifier' => $aVerifier,
            'ras' => $ras,
        ];

        /*
         * Préparation de l'aperçu et génération automatique.
         */
        $onlyDiff = false;

        try {
            $rows = $this->buildContestationRows(
                $lines,
                $details,
                $onlyDiff
            );

            if (empty($rows)) {
                return back()->withInput()->with(
                    'error',
                    'Aucune ligne à générer.'
                );
            }

            $relative = $this->contestationPath($facture->id);

            $this->writeContestation(
                $rows,
                Storage::disk('local')->path($relative)
            );

            $preview = [
                'total' => count($rows),
                'limit' => self::PREVIEW_LIMIT,
                'rows' => array_slice(
                    $rows,
                    0,
                    self::PREVIEW_LIMIT
                ),
            ];

            $generated = true;

        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with(
                'error',
                'Erreur pendant la génération du fichier Excel : ' . $e->getMessage()
            );
        }

        /*
         * Retour à la page avec les résultats.
         */
        return view('eps-export', array_merge(
            $this->viewData(),
            [
                'result' => $result,
                'selected' => $facture->id,
                'facture' => $facture,
                'preview' => $preview,
                'generated' => $generated,
                'onlyDiff' => $onlyDiff,
            ]
        ));
    }

    /**
     * Charge le fichier Excel exporté.
     * Le dernier export est conservé par facture.
     */
    private function loadDetails(
        Request $request,
        Facture $facture,
        array $codes
    ): array {
        $relative = 'eps_exports/export_' . $facture->id . '.xlsx';

        $sent = $request->file('export_file');

        if ($sent !== null && !$sent->isValid()) {
            throw new \RuntimeException(
                "Le fichier n'a pas pu être envoyé : "
                . $sent->getErrorMessage()
                . ' (vérifiez upload_max_filesize et post_max_size dans php.ini).'
            );
        }

        /*
         * Si un nouveau fichier est envoyé, on remplace l'ancien.
         */
        if ($request->hasFile('export_file')) {
            $request->validate([
                'export_file' => 'required|file|mimes:xlsx|max:307200',
            ], [
                'export_file.mimes' => "Le fichier d'export doit être au format Excel (.xlsx).",
                'export_file.max' => "Le fichier d'export est trop volumineux.",
            ]);

            $request->file('export_file')->storeAs(
                'eps_exports',
                'export_' . $facture->id . '.xlsx',
                'local'
            );
        }

        /*
         * Sinon, on réutilise le dernier export importé.
         */
        if (!Storage::disk('local')->exists($relative)) {
            throw new \RuntimeException(
                "Importez d'abord le fichier d'export Excel de l'autre plateforme."
            );
        }

        return (new EpExportService())->parse(
            Storage::disk('local')->path($relative),
            $codes
        );
    }

    /**
     * Chemin du fichier Contestation.
     */
    private function contestationPath(int $factureId): string
    {
        return 'contestations/contestation_export_' . $factureId . '.xlsx';
    }

    /**
     * Prépare les lignes du tableau et du fichier Excel.
     */
    private function buildContestationRows(
        array $lines,
        array $details,
        bool $onlyDiff = false
    ): array {
        $rows = [];

        foreach ($lines as $code => $mine) {
            $code = (string) $code;

            $other = $details[$code] ?? null;

            $theirTotal = $other['TOTAL'] ?? null;

            $myTotal = (float) $mine['INSTALLATION']
                + (float) $mine['SUPPORT']
                + (float) $mine['DEPLACEMENT'];

            $diff = $theirTotal === null
                ? null
                : round((float) $theirTotal - $myTotal, 2);

            if (
                $onlyDiff
                && ($diff === null || abs($diff) < 0.005)
            ) {
                continue;
            }

            $checks = [];
            $anomalies = [];

            $flat = $this->flatten((array) $other);

            foreach (self::CHECK_COLS as $col) {
                $v = $flat[$this->normKey($col)] ?? null;

                if (is_array($v)) {
                    $v = json_encode(
                        $v,
                        JSON_UNESCAPED_UNICODE
                    );
                }

                if (is_bool($v)) {
                    $v = $v ? 'OK' : 'KO';
                }

                $v = is_string($v) ? trim($v) : $v;

                if ($v === null || $v === '') {
                    $checks[$col] = null;
                    continue;
                }

                $checks[$col] = $v;

                if (
                    !in_array($col, self::PHOTO_COLS, true)
                    && strcasecmp((string) $v, 'OK') !== 0
                ) {
                    $anomalies[] = (string) $v;
                }
            }

            $anomalie = !empty($anomalies)
                ? implode(' | ', array_unique($anomalies))
                : (
                    $diff !== null && abs($diff) < 0.005
                        ? 'RAS'
                        : null
                );

            $rows[] = [
                'code' => $code,
                'etat' => $other['etat'] ?? null,
                'anomalie' => $anomalie,

                'o_inst' => $other['INSTALLATION'] ?? null,
                'o_dep' => $other['DEPLACEMENT'] ?? null,
                'o_total' => $theirTotal,

                'b_inst' => $mine['INSTALLATION'],
                'b_sup' => $mine['SUPPORT'],
                'b_dep' => $mine['DEPLACEMENT'],
                'b_total' => $myTotal,

                'diff' => $diff,
                'checks' => $checks,
                'other' => $other,
            ];
        }

        return $rows;
    }

    /**
     * Génère le fichier Excel de contestation.
     */
    private function writeContestation(array $rows, string $path): void
    {
        $dir = dirname($path);

        if (
            !is_dir($dir)
            && !mkdir($dir, 0775, true)
            && !is_dir($dir)
        ) {
            throw new \RuntimeException(
                'Impossible de créer le dossier de stockage.'
            );
        }

        $orange = (new Style())
            ->setFontBold()
            ->setBackgroundColor('E97132');

        $blue = (new Style())
            ->setFontBold()
            ->setBackgroundColor('156082')
            ->setFontColor(Color::WHITE);

        $yellow = (new Style())
            ->setFontBold()
            ->setBackgroundColor('FFFF00');

        $pink = (new Style())
            ->setFontBold()
            ->setBackgroundColor('F2CEEF');

        $plain = (new Style())->setFontBold();

        $headers = [
            ['idIntervention', $plain],
            ['etat', $plain],
            ['commentaire', $plain],
            ['Version', $plain],
            ['Anomalie', $orange],
            ['INSTALLATION', $orange],
            ['DEPLACEMENT', $orange],
            ['TOTAL', $orange],
            ['INSTALLATION', $blue],
            ['SUPPORT', $blue],
            ['DEPLACEMENT', $blue],
            ['TOTAL', $blue],
            ['Diff', $yellow],
            ['Commentaire KYNTUS', $blue],
            ['Action', $yellow],
            ['Injection', $yellow],
            ['NB JO', $plain],
            ['Analyse photo', $plain],
            ['Analyse GRT RACC & SAV', $plain],
            ['Suivi RPRS RACC', $plain],
            ['NOK COMPLEXE', $plain],
            ['NOK POST RET', $plain],
            ['Pblm acces', $plain],
            ['KX', $plain],
        ];

        foreach (self::CHECK_COLS as $name) {
            $headers[] = [$name, $pink];
        }

        $writer = new XlsxWriter();

        $writer->openToFile($path);

        try {
            $sheet = $writer->getCurrentSheet();

            $sheet->setName('Analyse');

            if (
                class_exists(\OpenSpout\Writer\AutoFilter::class)
                && method_exists($sheet, 'setAutoFilter')
            ) {
                $sheet->setAutoFilter(
                    new \OpenSpout\Writer\AutoFilter(
                        0,
                        1,
                        count($headers) - 1,
                        count($rows) + 1
                    )
                );
            }

            $writer->addRow(
                new Row(
                    array_map(
                        fn ($h) => Cell::fromValue($h[0], $h[1]),
                        $headers
                    )
                )
            );

            foreach ($rows as $r) {
                $other = $r['other'];

                $values = [
                    $r['code'],
                    $other['etat'] ?? null,
                    $other['commentaire'] ?? null,
                    null,
                    $r['anomalie'],

                    $r['o_inst'],
                    $r['o_dep'],
                    $r['o_total'],

                    $r['b_inst'],
                    $r['b_sup'],
                    $r['b_dep'],
                    $r['b_total'],

                    $r['diff'],
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                ];

                foreach (self::CHECK_COLS as $name) {
                    $values[] = $r['checks'][$name] ?? null;
                }

                $writer->addRow(
                    Row::fromValues($values)
                );
            }
        } finally {
            $writer->close();
        }
    }

    /**
     * Lecture du fichier facture.
     */
    private function readLines(string $path): array
    {
        $reader = new XlsxReader();

        $reader->open($path);

        $lines = [];
        $header = null;
        $cols = [];

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $row) {
                    $cells = $row->toArray();

                    if ($header === null) {
                        $header = array_map(
                            fn ($v) => strtoupper(trim((string) $v)),
                            $cells
                        );

                        foreach ([
                            'CODE_INTER',
                            'INSTALLATION',
                            'SUPPORT',
                            'DEPLACEMENT',
                            'TOTAL',
                        ] as $name) {
                            $cols[$name] = array_search(
                                $name,
                                $header,
                                true
                            );
                        }

                        if (
                            $cols['CODE_INTER'] === false
                            || $cols['TOTAL'] === false
                        ) {
                            throw new \RuntimeException(
                                'Colonnes CODE_INTER et TOTAL introuvables dans la facture.'
                            );
                        }

                        continue;
                    }

                    $id = trim(
                        (string) ($cells[$cols['CODE_INTER']] ?? '')
                    );

                    if ($id === '') {
                        continue;
                    }

                    $num = function (string $name) use ($cols, $cells): float {
                        if (
                            !isset($cols[$name])
                            || $cols[$name] === false
                        ) {
                            return 0.0;
                        }

                        $v = $cells[$cols[$name]] ?? 0;

                        return is_numeric($v) ? (float) $v : 0.0;
                    };

                    $lines[$id] = [
                        'INSTALLATION' => $num('INSTALLATION'),
                        'SUPPORT' => $num('SUPPORT'),
                        'DEPLACEMENT' => $num('DEPLACEMENT'),
                        'TOTAL' => $num('TOTAL'),
                    ];
                }

                break;
            }
        } finally {
            $reader->close();
        }

        return $lines;
    }

    /**
     * Normalisation des clés.
     */
    private function normKey(string $k): string
    {
        return strtoupper(
            (string) preg_replace('/[^A-Za-z0-9]/', '', $k)
        );
    }

    /**
     * Aplatissement des données exportées.
     */
    private function flatten(array $data): array
    {
        $out = [];

        foreach ($data as $k => $v) {
            if (is_array($v) && !array_is_list($v)) {
                foreach ($v as $k2 => $v2) {
                    $out[$this->normKey((string) $k2)] ??= $v2;
                }

                continue;
            }

            $out[$this->normKey((string) $k)] = $v;
        }

        return $out;
    }

    /**
     * Données envoyées à la vue.
     */
    private function viewData(): array
    {
        return [
            'factures' => Facture::whereIn(
                'mode',
                ['kyntus', 'tisseo']
            )
                ->latest()
                ->limit(200)
                ->get(),

            'apiMode' => config('services.ep.mode', 'fake'),

            'result' => null,
            'selected' => null,
            'facture' => null,
            'preview' => null,
            'generated' => false,
            'onlyDiff' => false,
        ];
    }
}
