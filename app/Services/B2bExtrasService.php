<?php

namespace App\Services;

use OpenSpout\Reader\XLSX\Reader;
use RuntimeException;

/**
 * Facture B2B — lecture des exports « Projet / VTT » et « T13 ».
 * Les deux sont reliés aux EP par leur numéro EPS.
 */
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

    /** @return array<string, array{vt: bool, projet: bool}>  EPS => drapeaux */
    public function readProjetVtt(string $path): array
    {
        return $this->projetMap($this->readRows($path, 'Export Projet/VTT', self::PROJET_COLS, 'eps'));
    }

    /** @return array<string, string>  EPS => « En Cours » (ou 1er statut trouvé) */
    public function readT13(string $path): array
    {
        return $this->t13Map($this->readRows($path, 'Export T13', self::T13_COLS, 'eps'));
    }

    /* ------------------------------------------------------------------ */
    /*  Logique pure (testable sans fichier)                               */
    /* ------------------------------------------------------------------ */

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

            // Un EPS présent plusieurs fois : TRUE l'emporte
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

            // Un EPS a plusieurs lignes : « En Cours » l'emporte
            if ($this->norm($st) === 'encours') {
                $map[$eps] = 'En Cours';
            } elseif (!isset($map[$eps])) {
                $map[$eps] = $st;
            }
        }

        return $map;
    }

    /* ------------------------------------------------------------------ */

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
        $s = mb_strtolower(trim((string) $v));
        $s = strtr($s, [
            'à' => 'a', 'â' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ù' => 'u', 'û' => 'u', 'ç' => 'c',
        ]);

        return preg_replace('/[^a-z0-9]+/', '', $s);
    }

    /**
     * @param array<string,string> $cols alias => en-tête
     * @return array<int, array<string, mixed>>
     */
    private function readRows(string $path, string $label, array $cols, string $keyAlias): array
    {
        if (!is_file($path)) {
            throw new RuntimeException("$label : fichier introuvable.");
        }

        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException("$label : ce n'est pas un fichier Excel (.xlsx) valide.");
        }
        $zip->close();

        $reader = new Reader();
        $reader->open($path);

        $rows = [];
        $map  = null;
        $seen = 0;

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $row) {
                    $cells = $row->toArray();
                    $seen++;

                    if ($map === null) {
                        $found = [];
                        foreach ($cells as $i => $h) {
                            $k = $this->norm($h);
                            foreach ($cols as $alias => $want) {
                                // en-tête en double : on garde la 1re colonne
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
                            break 2;
                        }

                        continue;
                    }

                    $item = [];
                    foreach ($map as $alias => $i) {
                        $item[$alias] = $cells[$i] ?? null;
                    }
                    $rows[] = $item;
                }

                break; // première feuille seulement
            }
        } finally {
            $reader->close();
        }

        if ($map === null) {
            throw new RuntimeException("$label : en-têtes introuvables (colonne « {$cols[$keyAlias]} » absente).");
        }

        return $rows;
    }
}