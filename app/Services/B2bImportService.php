<?php

namespace App\Services;

use DateTimeInterface;
use OpenSpout\Reader\XLSX\Reader;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;
use SplFileObject;

class B2bImportService
{
    public const CATS_SANS_METRAGE = [];

    public const PTO_SANS_METRAGE = ['E1'];

    private const TECNO_COLS = [
        'eps'  => 'Intervention',
        'code' => 'N° Commande',
        'ref'  => 'FYT',
        'cp'   => 'Code postal',
        'dep'  => 'Département',
        'date' => 'Début INTER',
        'etat' => 'Statut du RDV',
        'pto'  => "Type d'installation validé par la CA",
        'cat'  => 'Typologie PBO-PTO déclarée par le technicien',
        'cat2' => 'Typologie PBO-PTO validée par la CA',
    ];

    private const CLOTURE_COLS = [
        'eps'  => 'Id RDV',
        'typo' => 'Typologie RDV',
        'clot' => 'Intitulé du Code de cloture',
    ];

    private const METRAGE_COLS = [
        'eps'  => 'Intervention',
        'long' => 'Réponse',
    ];

    /**
     * Priorité des catégories.
     * AERIEN et AEROSOUTERRAIN ont la même priorité.
     */
    private const CAT_PRIORITE = [
        'AERIEN'         => 4,
        'AEROSOUTERRAIN' => 4,
        'FACADE'         => 3,
        'SOUTERRAIN'     => 2,
        'IMMEUBLE'       => 1,
    ];

    public function build(
        string $tecnoPath,
        string $cloturePath,
        string $metragePath,
        ?string $tecnoExt = null,
        ?string $clotureExt = null,
        ?string $metrageExt = null
    ): array {
        $tecno = $this->readRows(
            $tecnoPath,
            'Export Tecno',
            self::TECNO_COLS,
            'eps',
            $tecnoExt
        );

        $cloture = $this->readRows(
            $cloturePath,
            'Export Intitulés code clôture',
            self::CLOTURE_COLS,
            'eps',
            $clotureExt
        );

        $metrage = $this->readRows(
            $metragePath,
            'Export Métrage',
            self::METRAGE_COLS,
            'eps',
            $metrageExt
        );

        return $this->merge($tecno, $cloture, $metrage);
    }

    public function merge(array $tecno, array $cloture, array $metrage): array
    {
        $clotureMap = [];

        foreach ($cloture as $r) {
            $eps = $this->text($r['eps'] ?? null);

            if ($eps !== null) {
                $clotureMap[$eps] = $r;
            }
        }

        $metrageMap = [];

        foreach ($metrage as $r) {
            $eps = $this->text($r['eps'] ?? null);

            if ($eps === null || isset($metrageMap[$eps])) {
                continue;
            }

            $n = $this->number($r['long'] ?? null);

            if ($n !== null) {
                $metrageMap[$eps] = $n;
            }
        }

        $lines = [];

        $stats = [
            'total'            => 0,
            'sans_cloture'     => 0,
            'metrage_trouve'   => 0,
            'metrage_manquant' => 0,
        ];

        foreach ($tecno as $r) {
            $eps = $this->text($r['eps'] ?? null);

            if (
                $eps === null ||
                stripos($eps, 'EPS-') !== 0 ||
                isset($lines[$eps])
            ) {
                continue;
            }

            $etat = $this->text($r['etat'] ?? null);

            $pto = $this->pto($r['pto'] ?? null);

            $cat = $this->cat(
                $r['cat'] ?? null,
                $r['cat2'] ?? null
            );

            $cl = $clotureMap[$eps] ?? null;

            $long = $metrageMap[$eps] ?? null;

            $needs = $etat === 'TERMINEE_OK'
                && !in_array($pto, self::PTO_SANS_METRAGE, true)
                && !in_array($cat, self::CATS_SANS_METRAGE, true);

            $stats['total']++;

            if ($cl === null) {
                $stats['sans_cloture']++;
            }

            if ($needs && $long !== null) {
                $stats['metrage_trouve']++;
            }

            if ($needs && $long === null) {
                $stats['metrage_manquant']++;
            }

            $lines[$eps] = [
                'eps'             => $eps,
                'code_partenaire' => $this->text($r['code'] ?? null),
                'ref_partenaire'  => $this->text($r['ref'] ?? null),
                'code_postal'     => $this->text($r['cp'] ?? null),
                'departement'     => $this->text($r['dep'] ?? null),
                'date_rv'         => $this->date($r['date'] ?? null),
                'etat'            => $etat,
                'pto_installed'   => $pto,

                // Catégorie calculée à partir des deux colonnes.
                'cat_racc'        => $cat,

                'long_tir'        => $long,

                'typologie_rdv' => $cl
                    ? $this->text($cl['typo'] ?? null)
                    : null,

                'code_cloture' => $cl
                    ? $this->text($cl['clot'] ?? null)
                    : null,

                'needs_metrage' => $needs,
            ];
        }

        return [
            'lines' => array_values($lines),
            'stats' => $stats,
        ];
    }

    /**
     * Lecture publique d'un export (utilisée par B2bEpExportService).
     * Les alias listés dans $optional peuvent être absents du fichier.
     */
    public function readTable(
        string $path,
        string $label,
        array $cols,
        string $keyAlias,
        ?string $ext = null,
        array $optional = []
    ): array {
        return $this->readRows($path, $label, $cols, $keyAlias, $ext, $optional);
    }

    private function readRows(
        string $path,
        string $label,
        array $cols,
        string $keyAlias,
        ?string $ext = null,
        array $optional = []
    ): array {
        if (!is_file($path)) {
            throw new RuntimeException("$label : fichier introuvable.");
        }

        $rows = [];
        $map = null;
        $seen = 0;

        foreach ($this->iterateRawRows($path, $label, $ext) as $cells) {
            $seen++;

            if ($map === null) {
                $found = [];

                foreach ($cells as $i => $h) {
                    $k = $this->norm($h);

                    foreach ($cols as $alias => $want) {
                        if (
                            $k === $this->norm($want) &&
                            !isset($found[$alias])
                        ) {
                            $found[$alias] = $i;
                        }
                    }
                }

                if (isset($found[$keyAlias])) {
                    $map = $found;

                    $missing = array_diff(
                        array_keys($cols),
                        array_keys($map),
                        $optional
                    );

                    if (!empty($missing)) {
                        throw new RuntimeException(
                            "$label : colonne(s) introuvable(s) : " .
                            implode(
                                ', ',
                                array_map(
                                    fn ($a) => $cols[$a],
                                    $missing
                                )
                            )
                        );
                    }
                } elseif ($seen >= 20) {
                    break;
                }

                continue;
            }

            $item = [];

            foreach ($map as $alias => $i) {
                $item[$alias] = $cells[$i] ?? null;
            }

            $rows[] = $item;
        }

        if ($map === null) {
            throw new RuntimeException(
                "$label : en-têtes introuvables " .
                "(colonne « {$cols[$keyAlias]} » absente)."
            );
        }

        return $rows;
    }

    private function iterateRawRows(
        string $path,
        string $label,
        ?string $ext = null
    ): iterable {
        $ext = strtolower(
            trim((string) ($ext ?: pathinfo($path, PATHINFO_EXTENSION)))
        );

        if (in_array($ext, ['csv', 'txt'], true)) {
            yield from $this->readCsvRows($path);
            return;
        }

        if ($ext === 'xlsx' || $ext === '') {
            $zip = new \ZipArchive();

            if ($zip->open($path) === true) {
                $zip->close();

                yield from $this->readXlsxRows($path);
                return;
            }
        }

        try {
            yield from $this->readSpreadsheetRows($path);
        } catch (\Throwable $e) {
            if ($ext === 'xls') {
                yield from $this->readCsvRows($path);
                return;
            }

            throw new RuntimeException(
                "$label : fichier non lisible (Excel/CSV invalide)."
            );
        }
    }

    private function readXlsxRows(string $path): iterable
    {
        $reader = new Reader();

        $reader->open($path);

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $row) {
                    yield $row->toArray();
                }

                break;
            }
        } finally {
            $reader->close();
        }
    }

    private function readSpreadsheetRows(string $path): iterable
    {
        $reader = IOFactory::createReaderForFile($path);

        $reader->setReadDataOnly(true);

        $spreadsheet = $reader->load($path);

        try {
            $sheet = $spreadsheet->getActiveSheet();

            $highestRow = $sheet->getHighestDataRow();

            $highestColIndex = Coordinate::columnIndexFromString(
                $sheet->getHighestDataColumn()
            );

            for ($rowNum = 1; $rowNum <= $highestRow; $rowNum++) {
                $cells = [];

                for ($col = 1; $col <= $highestColIndex; $col++) {
                    $cells[] = $sheet->getCell([
                        $col,
                        $rowNum
                    ])->getValue();
                }

                yield $cells;
            }
        } finally {
            $spreadsheet->disconnectWorksheets();
        }
    }

    private function readCsvRows(string $path): iterable
    {
        $handle = new SplFileObject($path, 'r');

        $delimiter = $this->detectDelimiter($path);

        $handle->setFlags(
            SplFileObject::READ_CSV |
            SplFileObject::SKIP_EMPTY |
            SplFileObject::DROP_NEW_LINE
        );

        $handle->setCsvControl($delimiter, '"', '\\');

        $firstRow = true;

        while (!$handle->eof()) {
            $line = $handle->fgetcsv();

            if ($line === false || $line === null || $line === [null]) {
                continue;
            }

            $cells = array_map(
                fn ($v) => $this->toUtf8($v),
                $line
            );

            if (
                $firstRow &&
                isset($cells[0]) &&
                is_string($cells[0])
            ) {
                $cells[0] = preg_replace(
                    '/^\xEF\xBB\xBF/',
                    '',
                    $cells[0]
                );
            }

            $firstRow = false;

            yield $cells;
        }
    }

    private function detectDelimiter(string $path): string
    {
        $f = fopen($path, 'rb');

        if ($f === false) {
            return ';';
        }

        $sample = '';

        for ($i = 0; $i < 5 && !feof($f); $i++) {
            $line = fgets($f);

            if ($line !== false && trim($line) !== '') {
                $sample = $line;
                break;
            }
        }

        fclose($f);

        $counts = [
            ';'  => substr_count($sample, ';'),
            ','  => substr_count($sample, ','),
            "\t" => substr_count($sample, "\t"),
        ];

        arsort($counts);

        return array_key_first($counts) ?: ';';
    }

    private function toUtf8($v)
    {
        if (!is_string($v) || $v === '') {
            return $v;
        }

        return mb_check_encoding($v, 'UTF-8')
            ? $v
            : mb_convert_encoding($v, 'UTF-8', 'Windows-1252');
    }

    private function norm($v): string
    {
        $s = mb_strtolower(
            trim((string) preg_replace(
                '/^\xEF\xBB\xBF/',
                '',
                (string) $v
            ))
        );

        $s = strtr($s, [
            'à' => 'a',
            'â' => 'a',
            'ä' => 'a',
            'é' => 'e',
            'è' => 'e',
            'ê' => 'e',
            'ë' => 'e',
            'î' => 'i',
            'ï' => 'i',
            'ô' => 'o',
            'ö' => 'o',
            'ù' => 'u',
            'û' => 'u',
            'ü' => 'u',
            'ç' => 'c',
            'œ' => 'oe',
        ]);

        return preg_replace('/[^a-z0-9]+/', '', $s);
    }

    private function text($v): ?string
    {
        if ($v === null) {
            return null;
        }

        if ($v instanceof DateTimeInterface) {
            return $v->format('Y-m-d H:i:s');
        }

        $s = trim((string) $v);

        return $s === '' ? null : $s;
    }

    private function number($v): ?float
    {
        if (is_int($v) || is_float($v)) {
            return (float) $v;
        }

        $s = str_replace(
            [' ', ','],
            ['', '.'],
            trim((string) $v)
        );

        return ($s !== '' && is_numeric($s))
            ? (float) $s
            : null;
    }

    private function date($v): ?string
    {
        if ($v instanceof DateTimeInterface) {
            return $v->format('Y-m-d H:i:s');
        }

        if (
            is_int($v) ||
            is_float($v) ||
            (
                is_string($v) &&
                is_numeric($v) &&
                (float) $v > 25569
            )
        ) {
            $seconds = (int) round(
                ((float) $v - 25569) * 86400
            );

            return gmdate('Y-m-d H:i:s', $seconds);
        }

        $s = $this->text($v);

        if ($s === null) {
            return null;
        }

        if (
            preg_match(
                '/^(\d{2})\/(\d{2})\/(\d{4})(?:\s+(\d{2}:\d{2}(?::\d{2})?))?$/',
                $s,
                $m
            )
        ) {
            $time = $m[4] ?? '00:00:00';

            if (strlen($time) === 5) {
                $time .= ':00';
            }

            return "{$m[3]}-{$m[2]}-{$m[1]} {$time}";
        }

        $t = strtotime($s);

        return $t === false
            ? null
            : date('Y-m-d H:i:s', $t);
    }

    private function pto($v): ?string
    {
        $s = $this->text($v);

        if ($s === null || is_numeric($s)) {
            return null;
        }

        return mb_strtoupper(
            trim(explode(':', $s, 2)[0])
        );
    }

    /**
     * Normaliser les catégories.
     * Exemple : Aéro-souterrain => AEROSOUTERRAIN.
     */
    private function normalizeCat($value): ?string
    {
        $s = $this->text($value);

        if ($s === null || is_numeric($s)) {
            return null;
        }

        $s = mb_strtoupper(trim($s));

        $s = strtr($s, [
            'É' => 'E',
            'È' => 'E',
            'Ê' => 'E',
            'Ë' => 'E',
            'Ç' => 'C',
            'À' => 'A',
            'Â' => 'A',
            'Ä' => 'A',
            'Î' => 'I',
            'Ï' => 'I',
            'Ô' => 'O',
            'Ö' => 'O',
            'Ù' => 'U',
            'Û' => 'U',
            'Ü' => 'U',
        ]);

        // Supprimer espaces, tirets et caractères spéciaux.
        $s = preg_replace('/[^A-Z0-9]+/', '', $s);

        return $s !== '' ? $s : null;
    }

    /**
     * Choisir la catégorie ayant la priorité la plus élevée
     * entre la déclaration du technicien et la validation CA.
     */
    private function cat($declaree, $validee): ?string
    {
        $best = null;

        foreach ([$declaree, $validee] as $v) {
            $k = $this->normalizeCat($v);

            if (
                $k !== null &&
                isset(self::CAT_PRIORITE[$k]) &&
                (
                    $best === null ||
                    self::CAT_PRIORITE[$k] > self::CAT_PRIORITE[$best]
                )
            ) {
                $best = $k;
            }
        }

        return $best;
    }
}