<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Paramètres de calcul des factures (RACC / SAV / Tisseo).
 * Les valeurs par défaut = les règles historiques : si rien n'est
 * modifié en base, le calcul reste strictement identique.
 */
class FactureSettings
{
    private const CACHE_KEY = 'facture_settings_all';

    /**
     * key => [type, groupe, libellé, aide, valeur par défaut]
     * types : number | text | list | map | tiers
     */
    /** Règles fixes (non affichées dans la page Paramétrage : seuls les prix sont modifiables). */
    private const HIDDEN = [
        'ret1b_code', 'typo_aerien', 'typo_facade', 'typo_chambre', 'typo_interieure',
        'non_facturable_codes', 'isc_ok_status', 'imc_column', 'imc_keyword', 'tisseo_exc_code',
        'ret4a_code', 'ret4a_modele', 'nok_codes',
    ];

    /** Paramètres affichés dans la page Paramétrage (prix uniquement). */
    public static function schema(): array
    {
        return array_diff_key(self::fullSchema(), array_flip(self::HIDDEN));
    }

    private static function fullSchema(): array
    {
        $g1 = 'Étape 1 · RET1b (prix selon le PBO)';
        $g2 = 'Étape 2 · Prix par défaut';
        $g2b = 'Étape 2b · RET4a (déplacement selon le modèle)';
        $g2c = 'Étape 2c · NOK hors SAV ISC (INR1e / INR1f / INR2d)';
        $g3 = 'Étape 3 · ISC SAV';
        $g4 = 'Étape 4 · GTI';
        $g5 = 'Étape 5 · Barème IMC (SAV MC)';
        $g6 = 'Étape 6 · PBO nacelle';
        $g7 = 'Grille tarifaire Tisseo';
        $b1 = 'B2B RACC · Prix fixes';
        $b2 = 'B2B RACC · Grille IMMEUBLE';
        $b3 = 'B2B RACC · Grille AÉRIEN';
        $b4 = 'B2B RACC · Grille FAÇADE';
        $b5 = 'B2B RACC · Grille SOUTERRAIN';
        $b6 = 'B2B RACC · TERMINEE_NOK, doublons et prévisite';
        $s1 = 'B2B SAV · Facturable (prix par défaut)';
        $s2 = 'B2B SAV · Problème d\'accès PBO / PM';
        $s3 = 'B2B SAV · RET4a';
        $s4 = 'B2B SAV · Reprise RACC (RET1b) selon le type de desserte';
        $p1 = 'PRESTA · Prix fixes';
        $p2 = 'PRESTA · Audit Adduction';
        $p3 = 'PRESTA · Remise en état PM';
        $p4 = 'PRESTA · REC PM / Audit PM';

        $schema = [
            // ---------------- Étape 1 ----------------
            'ret1b_code' => ['text', $g1, 'Code clôture concerné', 'Seules les lignes avec ce CODE_RESULTAT reçoivent le prix selon la catégorie.', 'RET1b'],
            'typo_aerien' => ['list', $g1, 'Typologie technicien → PBO aérien', 'Une typologie par ligne.', ['AERIEN', 'AEROSOUTERRAIN']],
            'typo_facade' => ['list', $g1, 'Typologie technicien → PBO en façade', 'Une typologie par ligne.', ['FACADE']],
            'typo_chambre' => ['list', $g1, 'Typologie technicien → PBO en chambre', 'Une typologie par ligne.', ['SOUTERRAIN']],
            'typo_interieure' => ['list', $g1, 'Typologie technicien → PBO intérieure', 'Une typologie par ligne.', ['IMMEUBLE']],
            'price_aerien' => ['number', $g1, 'INSTALLATION · PBO aérien', 'Prix appliqué aux RET1b en PBO aérien.', 250],
            'price_facade' => ['number', $g1, 'INSTALLATION · PBO en façade', 'Prix appliqué aux RET1b en PBO en façade.', 218],
            'price_chambre' => ['number', $g1, 'INSTALLATION · PBO en chambre', 'Prix appliqué aux RET1b en PBO en chambre.', 180],
            'price_interieure' => ['number', $g1, 'INSTALLATION · PBO intérieure', 'Prix appliqué aux RET1b en PBO intérieure.', 99],

            // ---------------- Étape 2 ----------------
            'non_facturable_codes' => ['list', $g2, 'Codes non facturables', 'Un code par ligne. Tous les montants de ces lignes passent à 0.', ['SNR4e', 'SNR4f', 'INR1c', 'INR1b', 'INR1a', 'INR2c', 'INR2b', 'SNR4g']],
            'default_installation' => ['number', $g2, 'INSTALLATION par défaut', 'Pour toutes les autres lignes facturables (ni RET1b, ni non facturable).', 68],

            // ---------------- Étape 2b ----------------
            'ret4a_code' => ['text', $g2b, 'Code clôture concerné', 'Lignes dont CODE_RESULTAT = ce code : INSTALLATION et DEPLACEMENT passent à 0, puis DEPLACEMENT selon MODELE_INTER.', 'RET4a'],
            'ret4a_modele' => ['text', $g2b, 'Modèle d\'intervention spécial', 'Si MODELE_INTER contient ce texte, le déplacement « modèle spécial » est appliqué.', 'SAV ISC'],
            'ret4a_depl_sav_isc' => ['number', $g2b, 'DEPLACEMENT · modèle SAV ISC', 'Déplacement appliqué aux RET4a dont MODELE_INTER = SAV ISC (INSTALLATION = 0).', 30],
            'ret4a_depl_autre' => ['number', $g2b, 'DEPLACEMENT · autre modèle', 'Déplacement appliqué aux RET4a dont MODELE_INTER est différent de SAV ISC (INSTALLATION = 0).', 49],

            // ---------------- Étape 3 ----------------
            'isc_ok_status' => ['text', $g3, 'Statut considéré « OK »', 'Statut du RDV dans le fichier ISC. Tout autre statut = NOK.', 'TERMINEE_OK'],
            'isc_ok_installation' => ['number', $g3, 'Si OK · INSTALLATION', 'INSTALLATION appliquée si l\'EPS est dans ISC avec statut OK.', 20],
            'isc_ok_deplacement' => ['number', $g3, 'Si OK · DEPLACEMENT', 'DEPLACEMENT appliqué si le statut est OK.', 30],
            'isc_nok_deplacement' => ['number', $g3, 'Si NOK · DEPLACEMENT', 'DEPLACEMENT appliqué si le statut est NOK (INSTALLATION inchangée).', 30],

            // ---------------- Étape 4 ----------------
            'gti_support' => ['number', $g4, 'SUPPORT pour les EPS du fichier GTI', 'SUPPORT appliqué à tous les EPS présents dans GTI.', 75],

            // ---------------- Étape 5 ----------------
            'imc_column' => ['text', $g5, 'Colonne contenant IMC', 'Colonne de la facture où chercher le mot-clé.', 'REF_PARTENAIRE'],
            'imc_keyword' => ['text', $g5, 'Mot-clé IMC', 'Les lignes dont la colonne ci-dessus contient ce mot suivent le barème.', 'IMC'],
            'imc_deplacement' => ['number', $g5, 'DEPLACEMENT des lignes IMC', 'Les lignes IMC reçoivent ce déplacement (0 = aucun déplacement).', 0],
            'imc_tiers' => ['tiers', $g5, 'INSTALLATION selon le SAV MC', 'SAV MC = nombre de fois où l\'EPS apparaît dans l\'Export 4. Exemple : de 0 à 1 → 68 €. Les 2 lignes vides servent à ajouter une tranche.', [
                ['min' => 0, 'max' => 1, 'value' => 68],
                ['min' => 2, 'max' => 3, 'value' => 110],
                ['min' => 4, 'max' => 9, 'value' => 180],
                ['min' => 10, 'max' => 32, 'value' => 220],
                ['min' => 33, 'max' => 64, 'value' => 580],
                ['min' => 65, 'max' => 128, 'value' => 840],
            ]],

            // ---------------- Étape 6 ----------------
            'pbo_from' => ['number', $g6, 'PBO · Installation concernée', 'Si PBO_PHOTO_NACELLE est renseigné et INSTALLATION = cette valeur…', 68],
            'pbo_to' => ['number', $g6, 'PBO · Nouvelle installation', '…elle passe à cette valeur.', 113],

            // ---------------- Étape 2c ----------------
            'nok_codes' => ['list', $g2c, 'Codes clôture concernés', 'Un code par ligne.', ['INR1e', 'INR1f', 'INR2d']],
            'nok_depl' => ['number', $g2c, 'DEPLACEMENT', 'Lignes NOK dont le code clôture est dans la liste et dont MODELE_INTER ne contient pas SAV ISC : INSTALLATION = 0 et ce déplacement.', 49],

            // ---------------- B2B ----------------
            'b2b_e1_installation' => ['number', $b1, 'PTO_INSTALLED E1 · INSTALLATION', 'Prix fixe d\'installation quand PTO_INSTALLED = E1.', 90.0],
            'b2b_e1_materiel' => ['number', $b1, 'PTO_INSTALLED E1 · MATERIEL', 'Prix fixe de matériel quand PTO_INSTALLED = E1.', 3.1],
            'b2b_install_unique' => ['number', $b1, 'INSTALL_UNIQUE', 'TERMINEE_OK + typologie RACC_AVEC_MER.', 40.0],
            'b2b_pose_eqpt' => ['number', $b1, 'POSE_EQPT', 'T13 = « En Cours » (OK et NOK).', 15.0],
            'b2b_support' => ['number', $b1, 'SUPPORT', 'Lignes marquées Projet.', 35.0],
            'b2b_seuil_tir' => ['number', $b1, 'Seuil longueur de tirage (m)', 'Au-dessus de cette longueur, on applique les prix « > seuil » des grilles.', 350.0],

            'b2b_imm_inst' => ['number', $b2, 'INSTALLATION', 'Catégorie IMMEUBLE (même prix quelle que soit la longueur).', 190.0],
            'b2b_imm_mat' => ['number', $b2, 'MATERIEL', 'Catégorie IMMEUBLE.', 31.0],

            'b2b_aer_inst_p' => ['number', $b3, 'INSTALLATION · ≤ seuil', 'AÉRIEN, longueur ≤ seuil.', 380.0],
            'b2b_aer_mat_p' => ['number', $b3, 'MATERIEL · ≤ seuil', 'AÉRIEN, longueur ≤ seuil.', 70.0],
            'b2b_aer_inst_g' => ['number', $b3, 'INSTALLATION · > seuil', 'AÉRIEN, longueur > seuil.', 470.0],
            'b2b_aer_mat_g' => ['number', $b3, 'MATERIEL · > seuil', 'AÉRIEN, longueur > seuil.', 129.26],

            'b2b_fac_inst_p' => ['number', $b4, 'INSTALLATION · ≤ seuil', 'FAÇADE, longueur ≤ seuil.', 350.0],
            'b2b_fac_mat_p' => ['number', $b4, 'MATERIEL · ≤ seuil', 'FAÇADE, longueur ≤ seuil.', 55.0],
            'b2b_fac_inst_g' => ['number', $b4, 'INSTALLATION · > seuil', 'FAÇADE, longueur > seuil.', 440.0],
            'b2b_fac_mat_g' => ['number', $b4, 'MATERIEL · > seuil', 'FAÇADE, longueur > seuil.', 83.1],

            'b2b_sou_inst_p' => ['number', $b5, 'INSTALLATION · ≤ seuil', 'SOUTERRAIN, longueur ≤ seuil.', 290.0],
            'b2b_sou_mat_p' => ['number', $b5, 'MATERIEL · ≤ seuil', 'SOUTERRAIN, longueur ≤ seuil.', 70.0],
            'b2b_sou_inst_g' => ['number', $b5, 'INSTALLATION · > seuil', 'SOUTERRAIN, longueur > seuil.', 380.0],
            'b2b_sou_mat_g' => ['number', $b5, 'MATERIEL · > seuil', 'SOUTERRAIN, longueur > seuil.', 123.9],

            'b2b_racc_ko' => ['number', $b6, 'RACC_KO', 'TERMINEE_NOK (sauf codes de clôture exclus).', 120.0],
            'b2b_racc_codes_exclus' => ['list', $b6, 'Codes de clôture exclus du RACC_KO', 'Un code de clôture par ligne. Un TERMINEE_NOK avec un de ces codes ne reçoit pas le RACC_KO (sauf NOK retenu par la règle des doublons). Majuscules, accents et ponctuation sont ignorés.', [
                'CLIENT : REFUS TRAVAUX CLIENT (APRES RDV)',
                'ORGANISATION INSTALLATEUR',
                'CLIENT : CLIENT N HABITE PAS A L ADRESSE INDIQUEE',
                'CLIENT ABSENT',
            ]],
            'b2b_previsite' => ['number', $b6, 'PREVISITE', 'NOK en VT sans aucun autre montant.', 150.0],
            'b2b_reduc_190' => ['number', $b6, 'Réduction doublon · installation 190', 'Retirée de l\'installation du dernier OK quand elle vaut le prix IMMEUBLE.', 30.0],
            'b2b_reduc_autre' => ['number', $b6, 'Réduction doublon · autres installations', 'Retirée de l\'installation du dernier OK (hors E1).', 50.0],

            // ---------------- B2B SAV ----------------
            'b2b_sav_default_installation' => ['number', $s1, 'INSTALLATION', 'Lignes facturables (aucune autre règle).', 68.0],
            'b2b_sav_default_support' => ['number', $s1, 'SUPPORT', 'Lignes facturables (aucune autre règle).', 20.0],

            'b2b_sav_acces_installation' => ['number', $s2, 'INSTALLATION', 'Intitulé CC = Problème d\'accès PBO ou PM.', 20.0],
            'b2b_sav_acces_deplacement' => ['number', $s2, 'DEPLACEMENT', 'Intitulé CC = Problème d\'accès PBO ou PM.', 30.0],

            'b2b_sav_ret4a_installation' => ['number', $s3, 'INSTALLATION', 'CODE_RESULTAT = RET4a.', 20.0],
            'b2b_sav_ret4a_deplacement' => ['number', $s3, 'DEPLACEMENT', 'CODE_RESULTAT = RET4a.', 30.0],

            'b2b_sav_price_chambre' => ['number', $s4, 'CHAMBRE · INSTALLATION', 'CODE_RESULTAT = RET1b, type dessete = CHAMBRE.', 180.0],
            'b2b_sav_price_aerien' => ['number', $s4, 'AÉRIEN · INSTALLATION', 'CODE_RESULTAT = RET1b, type dessete = AERIEN.', 250.0],
            'b2b_sav_price_facade' => ['number', $s4, 'FAÇADE · INSTALLATION', 'CODE_RESULTAT = RET1b, type dessete = FACADE.', 218.0],
            'b2b_sav_price_interieure' => ['number', $s4, 'INTÉRIEUR · INSTALLATION', 'CODE_RESULTAT = RET1b, type dessete = INTERIEUR.', 99.0],

            // ---------------- PRESTA ----------------
            'presta_deplacement' => ['number', $p1, 'DEPLACEMENT', 'Déplacement d\'un technicien : toutes les lignes TERMINEE_NOK, et les prestations terminées OK (sauf Expertise et Audit PM).', 49],
            'presta_jarretiere' => ['number', $p1, 'Prix par jarretière (Désaturation)', 'JARRETIERES = nombre de jarretières (COMPLEMENT D INFO) × ce prix.', 5],
            'presta_expertise' => ['number', $p1, 'Expertise (INSTALLATION)', 'Expertise terminée OK : installation, sans déplacement.', 92],

            'presta_audit_global' => ['number', $p2, 'Contrôle global PM + photos', 'Prix par « global_PM » dans COMPLEMENT D INFO.', 15],
            'presta_audit_port' => ['number', $p2, 'Relevé atténuation au port de collecte', 'Prix par « port_coll » dans COMPLEMENT D INFO.', 13],
            'presta_audit_coupleur' => ['map', $p2, 'Relevés par coupleur 1vX', 'Une ligne par coupleur : taille=prix (ex. 8=20 pour 1v8). 1v12 est facturé comme 1v8 ; ajoutez une ligne pour une autre taille.', [
                '4' => 12, '8' => 20, '12' => 20, '16' => 30, '32' => 45, '64' => 60, '128' => 100,
            ]],

            'presta_re_install' => ['number', $p3, 'INSTALLATION par coupleur', 'Prix d\'installation de chaque coupleur remplacé.', 25],
            'presta_re_materiel' => ['map', $p3, 'MATERIEL par coupleur 1vX', 'Une ligne par coupleur : taille=prix (ex. 16=40 pour 1v16). 1v4 est facturé comme 1v8.', [
                '2' => 22, '4' => 28, '8' => 28, '16' => 40, '32' => 96, '64' => 140, '128' => 285,
            ]],

            'presta_tranches' => ['tiers', $p4, 'INSTALLATION selon le nombre (COMPLEMENT D INFO)', 'Utilisé par REC PM (déplacement en plus) et Audit PM (sans déplacement). Exemple : de 0 à 32 → 89 €. Les 2 lignes vides servent à ajouter une tranche.', [
                ['min' => 0, 'max' => 32, 'value' => 89],
                ['min' => 33, 'max' => 64, 'value' => 189],
                ['min' => 65, 'max' => 9999, 'value' => 329],
            ]],

            // ---------------- Tisseo ----------------
            'tisseo_installation' => ['map', $g7, 'Installation', 'Une ligne par tarif : valeur Kyntus=valeur Tisseo (ex. 68=92.93).', [
                '0' => 0, '20' => 16.50, '68' => 92.93, '99' => 113.41, '110' => 110.40, '113' => 147.93,
                '180' => 180.00, '218' => 275.27, '220' => 352.00, '250' => 297.48, '580' => 759.00, '840' => 1089.00,
            ]],
            'tisseo_support' => ['map', $g7, 'Support', 'Même format : valeur Kyntus=valeur Tisseo.', ['75' => 85.80, '150' => 171.60]],
            'tisseo_deplacement' => ['map', $g7, 'Déplacement', 'Même format : valeur Kyntus=valeur Tisseo.', ['30' => 53.90, '49' => 53.90]],
            'tisseo_exc_installation' => ['number', $g7, 'Exception · Installation', 'Installation concernée par l\'exception.', 180],
            'tisseo_exc_code' => ['text', $g7, 'Exception · Code clôture', 'Code de clôture concerné.', 'RET1b'],
            'tisseo_exc_value' => ['number', $g7, 'Exception · Prix Tisseo', 'Prix appliqué quand les deux conditions sont réunies.', 177.09],
        ];

        // ---------------- B2B RACC Tesseo : mêmes règles, prix propres à Tesseo ----------------
        $tess = [
            'b2b_e1_installation' => 94.0, 'b2b_e1_materiel' => 4.6,
            'b2b_imm_inst' => 190.0, 'b2b_imm_mat' => 21.1,
            'b2b_aer_inst_p' => 450.0, 'b2b_aer_mat_p' => 71.6, 'b2b_aer_inst_g' => 535.0, 'b2b_aer_mat_g' => 71.6,
            'b2b_fac_inst_p' => 390.0, 'b2b_fac_mat_p' => 65.5, 'b2b_fac_inst_g' => 475.0, 'b2b_fac_mat_g' => 65.5,
            'b2b_sou_inst_p' => 250.0, 'b2b_sou_mat_p' => 65.5, 'b2b_sou_inst_g' => 407.0, 'b2b_sou_mat_g' => 65.5,
            'b2b_support' => 50.0,
        ];
        $skip = ['b2b_reduc_190', 'b2b_reduc_autre'];
        $bt6 = 'B2B RACC Tesseo · TERMINEE_NOK, doublons et prévisite';

        foreach ($schema as $key => $def) {
            if (!str_starts_with($key, 'b2b_') || str_starts_with($key, 'b2b_sav_') || in_array($key, $skip, true)) {
                continue;
            }
            $def[1] = str_replace('B2B RACC', 'B2B RACC Tesseo', $def[1]);
            if (array_key_exists($key, $tess)) {
                $def[count($def) - 1] = $tess[$key];
            }
            $schema['b2b_tess_' . substr($key, 4)] = $def;
        }

        $schema['b2b_tess_install_unique_nok'] = ['number', 'B2B RACC Tesseo · Prix fixes', 'INSTALL_UNIQUE · NOK', 'TERMINEE_NOK + typologie RACC_AVEC_MER. Mettre 0 pour désactiver.', 30.0];
        $schema['b2b_tess_reduc_imm'] = ['number', $bt6, 'Réduction doublon · IMMEUBLE', 'Retirée de l\'installation du dernier OK (catégorie IMMEUBLE).', 30.0];
        $schema['b2b_tess_reduc_aer'] = ['number', $bt6, 'Réduction doublon · AÉRIEN', 'Retirée de l\'installation du dernier OK (catégorie AÉRIEN).', 50.0];
        $schema['b2b_tess_reduc_fac'] = ['number', $bt6, 'Réduction doublon · FAÇADE', 'Retirée de l\'installation du dernier OK (catégorie FAÇADE).', 50.0];
        $schema['b2b_tess_reduc_sou'] = ['number', $bt6, 'Réduction doublon · SOUTERRAIN', 'Retirée de l\'installation du dernier OK (catégorie SOUTERRAIN).', 45.0];

        return $schema;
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
                    $min = $num($m[1]); $max = $num($m[2]);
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