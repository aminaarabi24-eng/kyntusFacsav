<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Services\EpExportService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as PsXlsxWriter;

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
        $key = $this->keyFromRequest($request);

        if ($key === null) {
            return back()->with(
                'error',
                "Facture introuvable. Cliquez d'abord sur « Vérifier »."
            );
        }

        $relative = $this->contestationPath($key);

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
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        /*
         * Facture : archivée sur la plateforme OU importée depuis l'ordinateur.
         */
        $inv = $this->resolveInvoice($request);

        if (isset($inv['error'])) {
            return back()->withInput()->with('error', $inv['error']);
        }

        $facture = $inv['facture'];
        $key = $inv['key'];

        /*
         * Lecture de la facture.
         */
        try {
            $lines = $this->readLines($inv['path']);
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
                $key,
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

            $relative = $this->contestationPath($key);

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
                'selected' => $inv['selected'],
                'source' => $inv['source'],
                'invoiceToken' => $inv['token'],
                'invoiceName' => $inv['name'],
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
        string $key,
        array $codes
    ): array {
        $relative = 'eps_exports/export_' . $key . '.xlsx';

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
                // « extensions » (nom du fichier) et non « mimes » : PHP détecte parfois un export .xlsx
                // de l'autre plateforme comme application/zip, ce qui le faisait refuser à tort.
                'export_file' => 'required|file|extensions:xlsx,xlsm,xls,csv,txt|max:307200',
            ], [
                'export_file.extensions' => "Le fichier d'export doit être au format Excel (.xlsx, .xls) ou CSV (fichier reçu : "
                    . $request->file('export_file')->getClientOriginalName() . ').',
                'export_file.max' => "Le fichier d'export est trop volumineux.",
            ]);

            // Converti en .xlsx si besoin (ancien .xls, CSV...), pour que la lecture fonctionne toujours.
            $this->storeUploadedAsXlsx(
                $request->file('export_file'),
                'eps_exports/export_' . $key . '.xlsx'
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
     * Enregistre un fichier envoyé au format .xlsx.
     *  - XLSX / XLSM (archive ZIP) : conservé tel quel, même si PHP en détecte un autre type MIME.
     *  - autre format (ancien .xls, CSV/TXT, .xls en HTML...) : converti en .xlsx.
     */
    private function storeUploadedAsXlsx(UploadedFile $file, string $relative): void
    {
        $disk = Storage::disk('local');
        $dir = dirname($relative);
        $disk->makeDirectory($dir);

        $source = $file->getRealPath();
        $head = (string) @file_get_contents($source, false, null, 0, 4);

        if (str_starts_with($head, 'PK')) {
            $disk->putFileAs($dir, $file, basename($relative));

            return;
        }

        try {
            $reader = IOFactory::createReaderForFile($source);

            if (method_exists($reader, 'setReadDataOnly')) {
                $reader->setReadDataOnly(true);
            }

            $spreadsheet = $reader->load($source);

            (new PsXlsxWriter($spreadsheet))->save($disk->path($relative));

            $spreadsheet->disconnectWorksheets();
        } catch (\Throwable $e) {
            report($e);

            throw new \RuntimeException(
                'Format non reconnu (fichier « ' . $file->getClientOriginalName() . ' »). '
                . 'Ouvrez-le dans Excel puis « Enregistrer sous » .xlsx. (' . $e->getMessage() . ')'
            );
        }
    }

    /**
     * Chemin du fichier Contestation.
     */
    private function contestationPath(string $key): string
    {
        return 'contestations/contestation_export_' . $key . '.xlsx';
    }

    /**
     * Clé (id d'archive ou "u"+token d'un fichier importé) depuis la requête.
     */
    private function keyFromRequest(Request $request): ?string
    {
        if ($request->input('source') === 'upload') {
            $token = (string) $request->input('invoice_token');

            if (
                preg_match('/^[a-f0-9]{16}$/', $token)
                && Storage::disk('local')->exists('eps_invoices/' . $token . '.xlsx')
            ) {
                return 'u' . $token;
            }

            return null;
        }

        $id = (int) $request->input('facture_id');

        return $id > 0 && Facture::whereKey($id)->exists()
            ? (string) $id
            : null;
    }

    /**
     * Détermine la facture à utiliser :
     *  - source "archive" : facture déjà dans la plateforme
     *  - source "upload"  : fichier Excel importé depuis l'ordinateur
     */
    private function resolveInvoice(Request $request): array
    {
        $source = $request->input('source') === 'upload' ? 'upload' : 'archive';

        if ($source === 'upload') {
            $sent = $request->file('invoice_file');

            if ($sent !== null && !$sent->isValid()) {
                return ['error' => "La facture n'a pas pu être envoyée : "
                    . $sent->getErrorMessage()
                    . ' (vérifiez upload_max_filesize et post_max_size dans php.ini).'];
            }

            if ($sent !== null) {
                $request->validate([
                    'invoice_file' => 'required|file|extensions:xlsx,xlsm,xls,csv,txt|max:307200',
                ], [
                    'invoice_file.extensions' => 'La facture doit être au format Excel (.xlsx, .xls) ou CSV (fichier reçu : '
                        . $sent->getClientOriginalName() . ').',
                    'invoice_file.max' => 'La facture est trop volumineuse.',
                ]);

                $token = bin2hex(random_bytes(8));

                $this->storeUploadedAsXlsx($sent, 'eps_invoices/' . $token . '.xlsx');

                $name = mb_substr(basename($sent->getClientOriginalName()), 0, 150);
            } else {
                $token = (string) $request->input('invoice_token');

                if (
                    !preg_match('/^[a-f0-9]{16}$/', $token)
                    || !Storage::disk('local')->exists('eps_invoices/' . $token . '.xlsx')
                ) {
                    return ['error' => "Importez d'abord votre facture Excel (.xlsx)."];
                }

                $name = mb_substr(
                    basename((string) $request->input('invoice_name', 'Facture importée.xlsx')),
                    0,
                    150
                );
            }

            return [
                'key' => 'u' . $token,
                'path' => Storage::disk('local')->path('eps_invoices/' . $token . '.xlsx'),
                'facture' => (object) [
                    'file_name' => $name,
                    'mode_label' => 'Facture importée (Excel)',
                    'created_at' => now(),
                ],
                'selected' => null,
                'source' => 'upload',
                'token' => $token,
                'name' => $name,
            ];
        }

        $request->validate([
            'facture_id' => 'required|integer|exists:factures,id',
        ]);

        $facture = Facture::findOrFail($request->input('facture_id'));

        if (
            !in_array($facture->mode, ['kyntus', 'tisseo'], true)
            || !$facture->fileExists()
        ) {
            return ['error' => "Le fichier de cette facture est introuvable ou ce n'est pas une facture Kyntus/Tisseo."];
        }

        return [
            'key' => (string) $facture->id,
            'path' => Storage::disk('local')->path($facture->file_path),
            'facture' => $facture,
            'selected' => $facture->id,
            'source' => 'archive',
            'token' => null,
            'name' => null,
        ];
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
            'source' => 'archive',
            'invoiceToken' => null,
            'invoiceName' => null,
            'facture' => null,
            'preview' => null,
            'generated' => false,
            'onlyDiff' => false,
        ];
    }
}