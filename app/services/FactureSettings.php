<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Paramètres de calcul des factures (RACC / SAV / Tisseo).
 * Synchronisé avec l'ordre d'exécution de FactureProcessor.
 */
class FactureSettings
{
    private const CACHE_KEY = 'facture_settings_all';

    /** Règles fixes (non affichées dans la page Paramétrage). */
    private const HIDDEN = [
        'nok_codes',
        'ret1b_code', 'typo_aerien', 'typo_facade', 'typo_chambre', 'typo_interieure',
        'isc_ok_status',
        'ret4a_code', 'ret4a_modele',
        'imc_column', 'imc_keyword',
        'tisseo_exc_code',
    ];

    /** Paramètres affichés dans la page Paramétrage. */
    public static function schema(): array
    {
        return array_diff_key(self::fullSchema(), array_flip(self::HIDDEN));
    }

    private static function fullSchema(): array
    {
        $g1 = 'Étape 1 · Code clôture (INR1e / INR1f / INR2d)';
        $g2 = 'Étape 2 · RET1b (prix selon le PBO)';
        $g3 = 'Étape 3 · Export ISC';
        $g4 = 'Étape 4 · RET4a (déplacement selon le modèle)';
        $g5 = 'Étape 5 · SAV STD (le reste)';
        $g6 = 'Étape 6 · Export GTI';
        $g7 = 'Étape 7 · Non Facturable';
        $g8 = 'Étape 8 · Barème MC (SAV MC)';
        $g9 = 'Étape 9 · PBO Nacelle';
        $g10 = 'Grille tarifaire Tisseo';

        return [
            // ---------------- Étape 1 : CODE CLOTURE ----------------
            'nok_codes' => ['list', $g1, 'Codes clôture concernés', 'Un code par ligne.', ['INR1e', 'INR1f', 'INR2d']],
            'nok_depl' => ['number', $g1, 'DEPLACEMENT · Codes INR', 'INSTALLATION = 0 et ce déplacement appliqué aux codes clôture ci-dessus.', 49],

            // ---------------- Étape 2 : RET1b ----------------
            'ret1b_code' => ['text', $g2, 'Code clôture concerné', 'Seules les lignes avec ce CODE_RESULTAT reçoivent le prix selon la catégorie.', 'RET1b'],
            'typo_aerien' => ['list', $g2, 'Typologie technicien → PBO aérien', 'Une typologie par ligne.', ['AERIEN', 'AEROSOUTERRAIN']],
            'typo_facade' => ['list', $g2, 'Typologie technicien → PBO en façade', 'Une typologie par ligne.', ['FACADE']],
            'typo_chambre' => ['list', $g2, 'Typologie technicien → PBO en chambre', 'Une typologie par ligne.', ['SOUTERRAIN']],
            'typo_interieure' => ['list', $g2, 'Typologie technicien → PBO intérieure', 'Une typologie par ligne.', ['IMMEUBLE']],
            'price_aerien' => ['number', $g2, 'INSTALLATION · PBO aérien', 'Prix appliqué aux RET1b en PBO aérien.', 250],
            'price_facade' => ['number', $g2, 'INSTALLATION · PBO en façade', 'Prix appliqué aux RET1b en PBO en façade.', 218],
            'price_chambre' => ['number', $g2, 'INSTALLATION · PBO en chambre', 'Prix appliqué aux RET1b en PBO en chambre.', 180],
            'price_interieure' => ['number', $g2, 'INSTALLATION · PBO intérieure (Immeuble)', 'Prix appliqué aux RET1b en PBO intérieure.', 99],

            // ---------------- Étape 3 : EXPORT ISC ----------------
            'isc_ok_status' => ['text', $g3, 'Statut considéré « OK »', 'Statut du RDV dans le fichier ISC. Tout autre statut = NOK.', 'TERMINEE_OK'],
            'isc_nok_deplacement' => ['number', $g3, 'Si NOK · DEPLACEMENT', 'DEPLACEMENT appliqué si le statut est NOK (INSTALLATION inchangée).', 30],
            'isc_ok_installation' => ['number', $g3, 'Si OK · INSTALLATION', 'INSTALLATION appliquée si l\'EPS est dans ISC avec statut OK.', 20],
            'isc_ok_deplacement' => ['number', $g3, 'Si OK · DEPLACEMENT', 'DEPLACEMENT appliqué si le statut est OK.', 30],

            // ---------------- Étape 4 : RET4a ----------------
            'ret4a_code' => ['text', $g4, 'Code clôture concerné', 'Lignes dont CODE_RESULTAT = ce code : INSTALLATION passe à 0, puis DEPLACEMENT selon MODELE_INTER.', 'RET4a'],
            'ret4a_modele' => ['text', $g4, 'Modèle d\'intervention spécial', 'Si MODELE_INTER contient ce texte, le déplacement « modèle SAV ISC » est appliqué.', 'SAV ISC'],
            'ret4a_depl_sav_isc' => ['number', $g4, 'DEPLACEMENT · modèle SAV ISC', 'Déplacement appliqué aux RET4a dont MODELE_INTER = SAV ISC (INSTALLATION = 0).', 30],
            'ret4a_depl_autre' => ['number', $g4, 'DEPLACEMENT · autre modèle', 'Déplacement appliqué aux RET4a dont MODELE_INTER est différent de SAV ISC (INSTALLATION = 0).', 49],

            // ---------------- Étape 5 : SAV STD (le reste) ----------------
            'default_installation' => ['number', $g5, 'INSTALLATION · SAV STD (le reste)', 'Appliqué aux lignes n\'ayant déclenché aucune des règles précédentes (étapes 1 à 4).', 68],

            // ---------------- Étape 6 : EXPORT GTI ----------------
            'gti_support' => ['number', $g6, 'SUPPORT · Export GTI', 'SUPPORT appliqué à tous les EPS présents dans le fichier GTI.', 75],

            // ---------------- Étape 7 : NON FACTURABLE ----------------
            'non_facturable_codes' => ['list', $g7, 'Codes clôture non facturables', 'Un code par ligne (ex. INR1a). Tous les montants de ces lignes passent à 0.', ['SNR4e', 'SNR4f', 'INR1c', 'INR1b', 'INR1a', 'INR2c', 'INR2b', 'SNR4g']],

            // ---------------- Étape 8 : MC ----------------
            'imc_column' => ['text', $g8, 'Colonne contenant IMC', 'Colonne de la facture où chercher le mot-clé.', 'REF_PARTENAIRE'],
            'imc_keyword' => ['text', $g8, 'Mot-clé IMC', 'Les lignes dont la colonne ci-dessus contient ce mot suivent le barème.', 'IMC'],
            'imc_deplacement' => ['number', $g8, 'DEPLACEMENT des lignes MC', 'Les lignes MC reçoivent ce déplacement (0 = aucun déplacement).', 0],
            'imc_tiers' => ['tiers', $g8, 'INSTALLATION selon le SAV MC', 'SAV MC = nombre de fois où l\'EPS apparaît dans l\'Export 4. Exemple : de 0 à 1 → 68 €.', [
                ['min' => 0, 'max' => 1, 'value' => 68],
                ['min' => 2, 'max' => 3, 'value' => 110],
                ['min' => 4, 'max' => 9, 'value' => 180],
                ['min' => 10, 'max' => 32, 'value' => 220],
                ['min' => 33, 'max' => 64, 'value' => 580],
                ['min' => 65, 'max' => 128, 'value' => 840],
            ]],

            // ---------------- Étape 9 : NACELLE ----------------
            'pbo_from' => ['number', $g9, 'Nacelle · Installation concernée', 'Si PBO_PHOTO_NACELLE est renseigné et INSTALLATION = cette valeur…', 68],
            'pbo_to' => ['number', $g9, 'Nacelle · Nouvelle installation', '…elle passe à cette valeur.', 113],

            // ---------------- Grille Tisseo ----------------
            'tisseo_installation' => ['map', $g10, 'Installation', 'Une ligne par tarif : valeur Kyntus=valeur Tisseo (ex. 68=92.93).', [
                '0' => 0, '20' => 16.50, '68' => 92.93, '99' => 113.41, '110' => 110.40, '113' => 147.93,
                '180' => 180.00, '218' => 275.27, '220' => 352.00, '250' => 297.48, '580' => 759.00, '840' => 1089.00,
            ]],
            'tisseo_support' => ['map', $g10, 'Support', 'Même format : valeur Kyntus=valeur Tisseo.', ['75' => 85.80, '150' => 171.60]],
            'tisseo_deplacement' => ['map', $g10, 'Déplacement', 'Même format : valeur Kyntus=valeur Tisseo.', ['30' => 53.90, '49' => 53.90]],
            'tisseo_exc_installation' => ['number', $g10, 'Exception · Installation', 'Installation concernée par l\'exception.', 180],
            'tisseo_exc_code' => ['text', $g10, 'Exception · Code clôture', 'Code de clôture concerné.', 'RET1b'],
            'tisseo_exc_value' => ['number', $g10, 'Exception · Prix Tisseo', 'Prix appliqué quand les deux conditions sont réunies.', 177.09],
        ];
    }

    public static function defaults(): array
    {
        $d = [];
        foreach (self::fullSchema() as $key => $def) {
            $d[$key] = $def[4];
        }
        return $d;
    }

    /** Valeurs effectives (défauts + modifications en base). */
    public static function all(): array
    {
        $defaults = self::defaults();

        try {
            $stored = Cache::rememberForever(self::CACHE_KEY, function () {
                return DB::table('facture_settings')->pluck('value', 'key')->all();
            });
        } catch (\Throwable $e) {
            return $defaults; // migration pas encore exécutée
        }

        foreach ($stored as $key => $json) {
            if (array_key_exists($key, $defaults)) {
                $v = json_decode($json, true);
                if ($v !== null || $json === 'null') {
                    $defaults[$key] = $v;
                }
            }
        }

        return $defaults;
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** Valeur → texte affiché dans le formulaire. */
    public static function toText(string $type, mixed $value): string
    {
        switch ($type) {
            case 'list':
                return implode("\n", (array) $value);
            case 'map':
                $out = [];
                foreach ((array) $value as $k => $v) {
                    $out[] = $k . '=' . $v;
                }
                return implode("\n", $out);
            case 'tiers':
                $out = [];
                foreach ((array) $value as $t) {
                    $out[] = $t['min'] . '-' . $t['max'] . '=' . $t['value'];
                }
                return implode("\n", $out);
            default:
                return (string) $value;
        }
    }

    /** Texte du formulaire → valeur. Retourne [valeur, erreur|null]. */
    public static function parse(string $type, ?string $raw): array
    {
        $raw = trim((string) $raw);
        $num = fn ($s) => is_numeric($n = str_replace([',', ' '], ['.', ''], trim($s))) ? (float) $n : null;
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw)), fn ($l) => $l !== ''));

        switch ($type) {
            case 'number':
                $n = $num($raw);
                return $n === null ? [null, 'Nombre attendu.'] : [$n, null];

            case 'text':
                return $raw === '' ? [null, 'Valeur obligatoire.'] : [$raw, null];

            case 'list':
                $lines = array_values(array_unique($lines));
                return $lines ? [$lines, null] : [null, 'Au moins un code est requis.'];

            case 'map':
                $map = [];
                foreach ($lines as $l) {
                    $p = preg_split('/\s*(?:=>|=)\s*/', $l);
                    if (count($p) !== 2 || ($a = $num($p[0])) === null || ($b = $num($p[1])) === null) {
                        return [null, "Ligne invalide : « $l » (format 68=92.93)."];
                    }
                    $map[(string) $a] = $b;
                }
                return $map ? [$map, null] : [null, 'Au moins une ligne est requise.'];

            case 'tiers':
                $tiers = [];
                foreach ($lines as $l) {
                    if (!preg_match('/^(\d+(?:[.,]\d+)?)\s*-\s*(\d+(?:[.,]\d+)?)\s*=\s*(\d+(?:[.,]\d+)?)$/', $l, $m)) {
                        return [null, "Ligne invalide : « $l » (format 0-1=68)."];
                    }
                    $min = $num($m[1]);
                    $max = $num($m[2]);
                    if ($min > $max) {
                        return [null, "Tranche incohérente : « $l » (min > max)."];
                    }
                    $tiers[] = ['min' => $min, 'max' => $max, 'value' => $num($m[3])];
                }
                return $tiers ? [$tiers, null] : [null, 'Au moins une tranche est requise.'];
        }

        return [null, 'Type inconnu.'];
    }

    /** Sauvegarde + historique. Retourne le nombre de paramètres modifiés. */
    public static function save(array $newValues, ?string $user): int
    {
        $current = self::all();
        $changed = 0;
        $now = now();

        DB::transaction(function () use ($newValues, $current, $user, $now, &$changed) {
            foreach ($newValues as $key => $value) {
                if (json_encode($value) === json_encode($current[$key] ?? null)) {
                    continue;
                }

                DB::table('facture_settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => json_encode($value), 'updated_by' => $user, 'updated_at' => $now, 'created_at' => $now]
                );

                DB::table('facture_setting_logs')->insert([
                    'setting_key' => $key,
                    'old_value' => json_encode($current[$key] ?? null),
                    'new_value' => json_encode($value),
                    'changed_by' => $user,
                    'created_at' => $now,
                ]);

                $changed++;
            }
        });

        self::forget();

        return $changed;
    }

    /** Retour aux valeurs d'origine. */
    public static function reset(?string $user): void
    {
        DB::transaction(function () use ($user) {
            DB::table('facture_settings')->delete();
            DB::table('facture_setting_logs')->insert([
                'setting_key' => '*',
                'old_value' => null,
                'new_value' => 'RESET (valeurs par défaut)',
                'changed_by' => $user,
                'created_at' => now(),
            ]);
        });

        self::forget();
    }
}