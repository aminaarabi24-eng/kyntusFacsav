<?php

namespace App\Services;

use DateTimeInterface;
use OpenSpout\Reader\XLSX\Reader;
use RuntimeException;

/**
 * Facture B2B — marhala 1.
 *
 * Lit les 3 exports (Tecno, Intitulés code clôture, Métrage), les fusionne
 * par EPS et indique quels EP ont besoin d'un métrage saisi à la main.
 */
class B2bImportService
{
    /** Aucune catégorie exclue pour l'instant : le calcul des prix viendra plus tard. */
    public const CATS_SANS_METRAGE = [];

    /** PTO_INSTALLED qui n'ont pas besoin de métrage (prix fixe). */
    public const PTO_SANS_METRAGE = ['E1'];

    private const TECNO_COLS = [
        'eps'      => 'Intervention',
        'code'     => 'N° Commande',
        'ref'      => 'FYT',
        'cp'       => 'Code postal',
        'dep'      => 'Département',
        'date'     => 'Début INTER',
        'etat'     => 'Statut du RDV',
        'pto'      => "Type d'installation validé par la CA",
        'cat'      => 'Typologie PBO-PTO déclarée par le technicien',
        'cat2'     => 'Typologie PBO-PTO validée par la CA',
    ];

    private const CLOTURE_COLS = [
        'eps'   => 'Id RDV',
        'typo'  => 'Typologie RDV',
        'clot'  => 'Intitulé du Code de cloture',
    ];

    private const METRAGE_COLS = [
        'eps'  => 'Intervention',
        'long' => 'Réponse',
    ];

    /**
     * Lit les 3 fichiers puis les fusionne.
     *
     * @return array{lines: array<int, array<string, mixed>>, stats: array<string, int>}
     */
    public function build(string $tecnoPath, string $cloturePath, string $metragePath): array
    {
        $tecno   = $this->readRows($tecnoPath, 'Export Tecno', self::TECNO_COLS, 'eps');
        $cloture = $this->readRows($cloturePath, 'Export Intitulés code clôture', self::CLOTURE_COLS, 'eps');
        $metrage = $this->readRows($metragePath, 'Export Métrage', self::METRAGE_COLS, 'eps');

        return $this->merge($tecno, $cloture, $metrage);
    }

    /**
     * Fusion pure (sans fichier) : facile à tester.
     */
    public function merge(array $tecno, array $cloture, array $metrage): array
    {
        $clotureMap = [];
        foreach ($cloture as $r) {
            $eps = $this->text($r['eps'] ?? null);
            if ($eps !== null) {
                $clotureMap[$eps] = $r;
            }
        }

        // Métrage : 1ʳᵉ valeur numérique de l'EP (« NA » = pas de métrage).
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

            // Les lignes de commentaire qui débordent n'ont pas d'EPS valide.
            if ($eps === null || stripos($eps, 'EPS-') !== 0 || isset($lines[$eps])) {
                continue;
            }

            $etat = $this->text($r['etat'] ?? null);
            $pto  = $this->pto($r['pto'] ?? null);
            $cat  = $this->cat($r['cat'] ?? null, $r['cat2'] ?? null);
            $cl   = $clotureMap[$eps] ?? null;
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
                'eps'            => $eps,
                'code_partenaire' => $this->text($r['code'] ?? null),
                'ref_partenaire' => $this->text($r['ref'] ?? null),
                'code_postal'    => $this->text($r['cp'] ?? null),
                'departement'    => $this->text($r['dep'] ?? null),
                'date_rv'        => $this->date($r['date'] ?? null),
                'etat'           => $etat,
                'pto_installed'  => $pto,
                'cat_racc'       => $cat,
                'long_tir'       => $long,
                'typologie_rdv'  => $cl ? $this->text($cl['typo'] ?? null) : null,
                'code_cloture'   => $cl ? $this->text($cl['clot'] ?? null) : null,
                'needs_metrage'  => $needs,
            ];
        }

        return ['lines' => array_values($lines), 'stats' => $stats];
    }

    /* ------------------------------------------------------------------ */
    /*  Lecture Excel (OpenSpout) : uniquement les colonnes utiles         */
    /* ------------------------------------------------------------------ */

    /**
     * @param array<string,string> $cols  alias => en-tête normalisé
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

        $rows   = [];
        $map    = null;   // alias => index de colonne
        $seen   = 0;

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
                                // dernière colonne portant ce nom : on garde la première
                                if ($k === $this->norm($want) && !isset($found[$alias])) {
                                    $found[$alias] = $i;
                                }
                            }
                        }

                        if (isset($found[$keyAlias])) {
                            $map = $found;
                            $missing = array_diff(array_keys($cols), array_keys($map));
                            if (!empty($missing)) {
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

    /* ------------------------------------------------------------------ */
    /*  Helpers                                                            */
    /* ------------------------------------------------------------------ */

    private function norm($v): string
    {
        $s = mb_strtolower(trim((string) $v));
        $s = strtr($s, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ö' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'œ' => 'oe',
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

        $s = str_replace([' ', ','], ['', '.'], trim((string) $v));

        return ($s !== '' && is_numeric($s)) ? (float) $s : null;
    }

    private function date($v): ?string
    {
        if ($v instanceof DateTimeInterface) {
            return $v->format('Y-m-d H:i:s');
        }

        $s = $this->text($v);
        if ($s === null) {
            return null;
        }

        $t = strtotime($s);

        return $t === false ? null : date('Y-m-d H:i:s', $t);
    }

    /** « E1 : Prise existante… » → « E1 » ; un nombre (ex. 99) → null. */
    private function pto($v): ?string
    {
        $s = $this->text($v);
        if ($s === null || is_numeric($s)) {
            return null;
        }

        return mb_strtoupper(trim(explode(':', $s, 2)[0]));
    }

    /** Ordre de priorité : du plus grand au plus petit. */
    private const CAT_PRIORITE = [
        'AERIEN'     => 4,
        'FACADE'     => 3,
        'SOUTERRAIN' => 2,
        'IMMEUBLE'   => 1,
    ];

    /**
     * Regarde les 2 colonnes (déclarée par le technicien, validée par la CA)
     * et garde la plus grande : AERIEN > FACADE > SOUTERRAIN > IMMEUBLE.
     * Les autres valeurs (99, vide, Aérosouterrain...) sont ignorées.
     */
    private function cat($declaree, $validee): ?string
    {
        $best = null;

        foreach ([$declaree, $validee] as $v) {
            $s = $this->text($v);
            if ($s === null || is_numeric($s)) {
                continue;
            }

            $k = strtr(mb_strtoupper($s), [
                'É' => 'E', 'È' => 'E', 'Ê' => 'E', 'Ç' => 'C', 'À' => 'A',
            ]);

            if (isset(self::CAT_PRIORITE[$k])
                && ($best === null || self::CAT_PRIORITE[$k] > self::CAT_PRIORITE[$best])) {
                $best = $k;
            }
        }

        return $best;
    }
}