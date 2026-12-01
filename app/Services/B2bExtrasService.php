<?php
 
namespace App\Services;
 
use OpenSpout\Reader\XLSX\Reader;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;
use SplFileObject;
 
class B2bExtrasService
{
    private const PROJET_COLS = [
        'eps'    => 'Ordre de travail: ID Externe',
        'vt'     => 'Ordre de travail: Visite Technique',
        'projet' => 'Ordre de travail: Projet',
    ];
 
    private const T13_COLS = [
        'eps'    => 'IDRDV',
        'statut' => 'Statut Lien',
    ];
 
    public function readProjetVtt(string $path, ?string $ext = null): array
    {
        return $this->projetMap($this->readRows($path, 'Export Projet/VTT', self::PROJET_COLS, 'eps', $ext));
    }
 
    public function readT13(string $path, ?string $ext = null): array
    {
        return $this->t13Map($this->readRows($path, 'Export T13', self::T13_COLS, 'eps', $ext));
    }
 
    public function projetMap(array $rows): array
    {
        $map = [];
 
        foreach ($rows as $r) {
            $eps = $this->eps($r['eps'] ?? null);
            if ($eps === null) {
                continue;
            }
 
            $vt     = $this->bool($r['vt'] ?? null);
            $projet = $this->bool($r['projet'] ?? null);
 
            $map[$eps] = [
                'vt'     => ($map[$eps]['vt'] ?? false) || $vt,
                'projet' => ($map[$eps]['projet'] ?? false) || $projet,
            ];
        }
 
        return $map;
    }
 
    public function t13Map(array $rows): array
    {
        $map = [];
 
        foreach ($rows as $r) {
            $eps = $this->eps($r['eps'] ?? null);
            $st  = trim((string) ($r['statut'] ?? ''));
 
            if ($eps === null || $st === '') {
                continue;
            }
 
            if ($this->norm($st) === 'encours') {
                $map[$eps] = 'En Cours';
            } elseif (!isset($map[$eps])) {
                $map[$eps] = $st;
            }
        }
 
        return $map;
    }
 
    private function eps($v): ?string
    {
        $s = strtoupper(trim((string) $v));
 
        return $s === '' ? null : $s;
    }
 
    private function bool($v): bool
    {
        if (is_bool($v)) {
            return $v;
        }
 
        if (is_int($v) || is_float($v)) {
            return $v == 1;
        }
 
        return in_array(strtoupper(trim((string) $v)), ['1', 'TRUE', 'VRAI', 'OUI', 'YES'], true);
    }
 
    private function norm($v): string
    {
        $s = mb_strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $v)));
        $s = strtr($s, [
            'à' => 'a', 'â' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ù' => 'u', 'û' => 'u', 'ç' => 'c',
        ]);
 
        return preg_replace('/[^a-z0-9]+/', '', $s);
    }
 
    private function readRows(
        string $path,
        string $label,
        array $cols,
        string $keyAlias,
        ?string $ext = null
    ): array {
        if (!is_file($path)) {
            throw new RuntimeException("$label : fichier introuvable.");
        }
 
        $rows = [];
        $map  = null;
        $seen = 0;
 
        foreach ($this->iterateRawRows($path, $label, $ext) as $cells) {
            $seen++;
 
            if ($map === null) {
                $found = [];
                foreach ($cells as $i => $h) {
                    $k = $this->norm($h);
                    foreach ($cols as $alias => $want) {
                        if ($k === $this->norm($want) && !isset($found[$alias])) {
                            $found[$alias] = $i;
                        }
                    }
                }
 
                if (isset($found[$keyAlias])) {
                    $map     = $found;
                    $missing = array_diff(array_keys($cols), array_keys($map));
                    if ($missing) {
                        throw new RuntimeException(
                            "$label : colonne(s) introuvable(s) : "
                            . implode(', ', array_map(fn ($a) => $cols[$a], $missing))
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
            throw new RuntimeException("$label : en-têtes introuvables (colonne « {$cols[$keyAlias]} » absente).");
        }
 
        return $rows;
    }
 
    private function iterateRawRows(string $path, string $label, ?string $ext = null): iterable
    {
        $ext = strtolower(trim((string) ($ext ?: pathinfo($path, PATHINFO_EXTENSION))));
 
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
 
            throw new RuntimeException("$label : fichier non lisible (Excel/CSV invalide).");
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
            $highestColIndex = Coordinate::columnIndexFromString($sheet->getHighestDataColumn());
 
            for ($rowNum = 1; $rowNum <= $highestRow; $rowNum++) {
                $cells = [];
                for ($col = 1; $col <= $highestColIndex; $col++) {
                    $cells[] = $sheet->getCell([$col, $rowNum])->getValue();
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
 
        $handle->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY | SplFileObject::DROP_NEW_LINE);
        $handle->setCsvControl($delimiter, '"', '\\');
 
        $firstRow = true;
 
        while (!$handle->eof()) {
            $line = $handle->fgetcsv();
 
            if ($line === false || $line === null || $line === [null]) {
                continue;
            }
 
            $cells = array_map(fn ($v) => $this->toUtf8($v), $line);
 
            if ($firstRow && isset($cells[0]) && is_string($cells[0])) {
                $cells[0] = preg_replace('/^\xEF\xBB\xBF/', '', $cells[0]);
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
}