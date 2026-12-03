<?php

namespace App\Services;

/**
 * Lecture de l'export unique de l'étape 3 (facture B2B RACC).
 *
 * Colonnes attendues :
 *   ID Externe | Projet | Visite Technique | T14 – Récupération équipement | T13 – Logistique installateur
 *
 * Retourne : [EPS => ['vt' => ?bool, 'projet' => ?bool, 't13' => ?string, 't14' => ?string]]
 */
class B2bEpExportService
{
    private const COLS = [
        'eps'    => 'ID Externe',
        'projet' => 'Projet',
        'vt'     => 'Visite Technique',
        't14'    => 'T14 – Récupération équipement',
        't13'    => 'T13 – Logistique installateur',
    ];

    /** T14 n'est pas encore utilisé dans le calcul : colonne facultative. */
    private const OPTIONAL = ['t14'];

    public function read(string $path, ?string $ext = null): array
    {
        $rows = (new B2bImportService())->readTable(
            $path,
            'Export Projet / VTT / T13',
            self::COLS,
            'eps',
            $ext,
            self::OPTIONAL
        );

        $out = [];

        foreach ($rows as $r) {
            $eps = strtoupper(trim((string) ($r['eps'] ?? '')));

            if ($eps === '') {
                continue;
            }

            $vt = $this->bool($r['vt'] ?? null);
            $projet = $this->bool($r['projet'] ?? null);
            $t13 = $this->t13($r['t13'] ?? null);
            $t14 = $this->clean($r['t14'] ?? null);

            if (!isset($out[$eps])) {
                $out[$eps] = ['vt' => $vt, 'projet' => $projet, 't13' => $t13, 't14' => $t14];
                continue;
            }

            // EPS présent plusieurs fois : VRAI l'emporte, première valeur non vide sinon.
            $o = &$out[$eps];
            $o['vt'] = ($o['vt'] === true || $vt === true) ? true : ($o['vt'] ?? $vt);
            $o['projet'] = ($o['projet'] === true || $projet === true) ? true : ($o['projet'] ?? $projet);
            $o['t13'] = $o['t13'] ?? $t13;
            $o['t14'] = $o['t14'] ?? $t14;
            unset($o);
        }

        return $out;
    }

    private function clean($v): ?string
    {
        $s = trim((string) $v);

        return $s === '' ? null : $s;
    }

    private function key($v): string
    {
        return preg_replace('/[^a-z0-9]+/', '', strtolower(trim((string) $v)));
    }

    private function bool($v): ?bool
    {
        if (is_bool($v)) {
            return $v;
        }

        $k = $this->key($v);

        if ($k === '') {
            return null;
        }

        if (in_array($k, ['vrai', 'true', 'oui', 'yes', 'x', '1'], true)) {
            return true;
        }

        if (in_array($k, ['faux', 'false', 'non', 'no', '0'], true)) {
            return false;
        }

        return null;
    }

    /** « En Cours » (casse/espaces ignorés) → « En Cours », sinon valeur brute. */
    private function t13($v): ?string
    {
        $s = $this->clean($v);

        if ($s === null) {
            return null;
        }

        return $this->key($s) === 'encours' ? 'En Cours' : $s;
    }
}