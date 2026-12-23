<?php

namespace App\Http\Controllers;

use App\Services\FactureSettings;
use App\Services\GarantieBundle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminFactureSettingsController extends Controller
{
    public function index()
    {
        $schema = FactureSettings::schema();
        $values = FactureSettings::all();
        $defaults = FactureSettings::defaults();

        $groups = [];
        foreach ($schema as $key => [$type, $group, $label, $help]) {
            $groups[$group][$key] = [
                'type' => $type,
                'label' => $label,
                'help' => $help,
                'text' => old("s.$key", FactureSettings::toText($type, $values[$key])),
                'rows' => match ($type) {
                    'tiers' => $this->tierRows($key, $values[$key]),
                    'bundle_rows' => $this->bundleRows($key, $values[$key]),
                    default => [],
                },
                'modified' => json_encode($values[$key]) !== json_encode($defaults[$key]),
            ];
        }

        try {
            $manualPaidCount = count(GarantieBundle::loadManual());
        } catch (\Throwable $e) {
            $manualPaidCount = 0;
        }

        try {
            $logs = DB::table('facture_setting_logs')->orderByDesc('id')->limit(20)->get();
        } catch (\Throwable $e) {
            $logs = collect();
        }

        return view('admin.facture-settings', compact('groups', 'logs', 'manualPaidCount'));
    }

    public function update(Request $request)
    {
        $input = (array) $request->input('s', []);
        $new = [];
        $errors = [];

        foreach (FactureSettings::schema() as $key => [$type, , $label]) {
            if ($type === 'tiers') {
                [$value, $err] = $this->parseTiers((array) $request->input("t.$key", []));
            } elseif ($type === 'bundle_rows') {
                [$value, $err] = $this->parseBundleRows((array) $request->input("b.$key", []));
            } else {
                [$value, $err] = FactureSettings::parse($type, $input[$key] ?? '');
            }

            if (!$err && $key === 'bundle_sample_rows') {
                if ($value < 10 || $value > 50000) {
                    $err = 'Doit être compris entre 10 et 50 000 lignes.';
                } else {
                    $value = (int) round($value);
                }
            }

            if ($err) {
                $errors["s.$key"] = "$label : $err";
            } else {
                $new[$key] = $value;
            }
        }

        if ($errors) {
            return back()->withInput()->withErrors($errors);
        }

        $count = FactureSettings::save($new, session('username'));

        return redirect()->route('admin.facture.settings')->with(
            'success',
            $count ? "$count paramètre(s) mis à jour. Les prochaines factures et analyses utiliseront ces valeurs." : 'Aucune modification.'
        );
    }

    /** Lignes du tableau de tranches (+ 2 lignes vides pour en ajouter). */
    private function tierRows(string $key, array $stored): array
    {
        $rows = old("t.$key");

        if (!is_array($rows)) {
            $rows = array_map(fn ($t) => ['min' => $t['min'], 'max' => $t['max'], 'value' => $t['value']], $stored);
        }

        return array_merge(array_values($rows), [['min' => '', 'max' => '', 'value' => ''], ['min' => '', 'max' => '', 'value' => '']]);
    }

    /** Tableau de tranches → valeur validée. */
    private function parseTiers(array $rows): array
    {
        $num = fn ($v) => is_numeric($n = str_replace([',', ' '], ['.', ''], trim((string) $v))) ? (float) $n : null;
        $tiers = [];

        foreach ($rows as $r) {
            $min = trim((string) ($r['min'] ?? ''));
            $max = trim((string) ($r['max'] ?? ''));
            $val = trim((string) ($r['value'] ?? ''));

            if ($min === '' && $max === '' && $val === '') {
                continue; // ligne vide
            }

            if ($num($min) === null || $num($max) === null || $num($val) === null) {
                return [null, 'Chaque tranche doit avoir « de », « à » et un prix numériques.'];
            }

            if ($num($min) > $num($max)) {
                return [null, "Tranche incohérente : de $min à $max."];
            }

            $tiers[] = ['min' => $num($min), 'max' => $num($max), 'value' => $num($val)];
        }

        return $tiers ? [$tiers, null] : [null, 'Au moins une tranche est requise.'];
    }

    /** Lignes du tableau ID BUNDLE (+ 2 lignes vides pour en ajouter). */
    private function bundleRows(string $key, array $stored): array
    {
        $rows = old("b.$key");
        if (!is_array($rows)) {
            $rows = $stored;
        }

        $rows = array_map(fn ($r) => [
            'bundle' => (string) ($r['bundle'] ?? ''),
            'eps' => (string) ($r['eps'] ?? ''),
            'mt' => (string) ($r['mt'] ?? ''),
            'periode' => (string) ($r['periode'] ?? ''),
        ], array_values($rows));

        return array_merge($rows, [
            ['bundle' => '', 'eps' => '', 'mt' => '', 'periode' => ''],
            ['bundle' => '', 'eps' => '', 'mt' => '', 'periode' => ''],
        ]);
    }

    /** Tableau ID BUNDLE → valeur validée (vide autorisé). */
    private function parseBundleRows(array $rows): array
    {
        $num = fn ($v) => is_numeric($n = str_replace([',', ' ', "\xC2\xA0"], ['.', '', ''], trim((string) $v))) ? (float) $n : null;
        $out = [];

        foreach ($rows as $r) {
            if (!is_array($r)) {
                continue;
            }

            $bundle = trim((string) ($r['bundle'] ?? ''));
            $eps = mb_strtoupper(trim((string) ($r['eps'] ?? '')));
            $mtRaw = trim((string) ($r['mt'] ?? ''));
            $periode = trim((string) ($r['periode'] ?? ''));

            if ($bundle === '' && $eps === '' && $mtRaw === '' && $periode === '') {
                continue; // ligne vide
            }

            if ($bundle === '' && $eps === '') {
                return [null, 'Chaque ligne doit avoir un ID BUNDLE ou un Id RDV (EPS).'];
            }

            $mt = $num($mtRaw);
            if ($mt === null) {
                $ref = $eps !== '' ? $eps : $bundle;
                return [null, "MT invalide pour « $ref » (ex. 92,93)."];
            }

            if ($mt < 0) {
                $ref = $eps !== '' ? $eps : $bundle;
                return [null, "MT négatif interdit pour « $ref »."];
            }

            $out[] = [
                'bundle' => $bundle,
                'eps' => $eps,
                'mt' => $mt,
                'periode' => $periode,
            ];
        }

        return [$out, null];
    }

    public function reset()
    {
        FactureSettings::reset(session('username'));

        return redirect()->route('admin.facture.settings')->with('success', 'Paramètres remis aux valeurs d\'origine.');
    }
}