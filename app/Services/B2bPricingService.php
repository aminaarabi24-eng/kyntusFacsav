<?php

namespace App\Services;

/**
 * Facture B2B — calcul des prix.
 */
class B2bPricingService
{
    public const SEUIL_TIR = 350;

    public const E1 = [
        'installation' => 90.0,
        'materiel' => 3.1,
    ];

    /**
     * Catégorie => [inst <=350, mat <=350, inst >350, mat >350].
     */
    public const GRILLE = [
        'IMMEUBLE'        => [190.0, 31.0, 190.0, 31.0],
        'AERIEN'          => [380.0, 70.0, 470.0, 129.26],
        'AEROSOUTERRAIN'  => [380.0, 70.0, 470.0, 129.26],
        'FACADE'          => [350.0, 55.0, 440.0, 83.1],
        'SOUTERRAIN'      => [290.0, 70.0, 380.0, 123.9],
    ];

    public const INSTALL_UNIQUE = 40.0;
    public const POSE_EQPT = 15.0;
    public const POSE_EQPT_TESSEO = 8.0;
    public const SUPPORT = 35.0;
    public const PREVISITE = 150.0;
    public const RACC_KO = 120.0;

    public const REDUC_190 = 30.0;
    public const REDUC_AUTRE = 50.0;

    /**
     * Codes de clôture exclus du RACC_KO
     * pour les interventions sans doublon.
     */
    private const NOK_EXCLUS_RACC_KO = [
        'CLIENT : REFUS TRAVAUX CLIENT (APRES RDV)',
        'ORGANISATION INSTALLATEUR',
        'CLIENT : CLIENT N HABITE PAS A L ADRESSE INDIQUEE',
        'CLIENT ABSENT',
    ];

    private ?array $settings;

    /** kyntus (par défaut) ou tesseo : Tesseo lit ses propres prix (b2b_tess_*). */
    private string $societe;

    public function __construct(?array $settings = null, string $societe = 'kyntus')
    {
        $this->settings = $settings;
        $this->societe = strtolower($societe) === 'tesseo' ? 'tesseo' : 'kyntus';
    }

    /**
     * Récupération des paramètres.
     */
    private function s(string $key, float $fallback): float
    {
        if ($this->settings === null) {
            try {
                $this->settings = FactureSettings::all();
            } catch (\Throwable $e) {
                $this->settings = [];
            }
        }

        // Tesseo : on lit d'abord le prix Tesseo (b2b_tess_*), sinon le prix commun.
        if ($this->societe === 'tesseo' && str_starts_with($key, 'b2b_')) {
            $tess = $this->settings['b2b_tess_' . substr($key, 4)] ?? null;
            if (is_numeric($tess)) {
                return (float) $tess;
            }
        }

        $v = $this->settings[$key] ?? null;

        return is_numeric($v) ? (float) $v : $fallback;
    }

    /**
     * Grille tarifaire.
     */
    private function grille(): array
    {
        $imm = [
            $this->s('b2b_imm_inst', 190.0),
            $this->s('b2b_imm_mat', 31.0),
        ];

        $aer = [
            $this->s('b2b_aer_inst_p', 380.0),
            $this->s('b2b_aer_mat_p', 70.0),
            $this->s('b2b_aer_inst_g', 470.0),
            $this->s('b2b_aer_mat_g', 129.26),
        ];

        return [
            'IMMEUBLE' => [
                $imm[0],
                $imm[1],
                $imm[0],
                $imm[1],
            ],

            'AERIEN' => $aer,

            // Même tarifs que AERIEN.
            'AEROSOUTERRAIN' => $aer,

            'FACADE' => [
                $this->s('b2b_fac_inst_p', 350.0),
                $this->s('b2b_fac_mat_p', 55.0),
                $this->s('b2b_fac_inst_g', 440.0),
                $this->s('b2b_fac_mat_g', 83.1),
            ],

            'SOUTERRAIN' => [
                $this->s('b2b_sou_inst_p', 290.0),
                $this->s('b2b_sou_mat_p', 70.0),
                $this->s('b2b_sou_inst_g', 380.0),
                $this->s('b2b_sou_mat_g', 123.9),
            ],
        ];
    }

    /**
     * Réduction doublon Tesseo selon la catégorie (IMMEUBLE 30, AERIEN 50,
     * FACADE 50, SOUTERRAIN 45 par défaut — modifiable dans Paramétrage).
     */
    private function reductionTesseo(string $cat): float
    {
        $cat = strtoupper(trim($cat));

        return match ($cat) {
            'IMMEUBLE' => $this->s('b2b_reduc_imm', 30.0),
            'AERIEN', 'AEROSOUTERRAIN' => $this->s('b2b_reduc_aer', 50.0),
            'FACADE' => $this->s('b2b_reduc_fac', 50.0),
            'SOUTERRAIN' => $this->s('b2b_reduc_sou', 45.0),
            default => $this->s('b2b_reduc_autre', self::REDUC_AUTRE),
        };
    }

    /**
     * Normalisation du code de clôture.
     */
    private function normalizeCodeCloture($value): string
    {
        $v = (string) $value;

        // accents -> lettres simples
        $v = strtr($v, [
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'à' => 'a', 'â' => 'a',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ù' => 'u', 'û' => 'u', 'ç' => 'c',
            'É' => 'E', 'È' => 'E', 'À' => 'A', 'Ç' => 'C',
        ]);

        $v = strtoupper($v);

        // apostrophes, ":", "(", ")", "-" ... -> espace, puis espaces multiples -> un seul
        $v = preg_replace('/[^A-Z0-9]+/', ' ', $v);

        return trim((string) $v);
    }

    /**
     * Vérifier si le code de clôture est exclu.
     */
    private function isExcludedNok(array $line): bool
    {
        $code = $this->normalizeCodeCloture(
            $line['code_cloture'] ?? ''
        );

        // Liste modifiable dans Paramétrage > Facture B2B RACC (repli : constante)
        $this->s('b2b_racc_ko', 0.0); // charge les paramètres si besoin
        $liste = null;
        if ($this->societe === 'tesseo') {
            $liste = $this->settings['b2b_tess_racc_codes_exclus'] ?? null;
        }
        if (!is_array($liste) || !$liste) {
            $liste = $this->settings['b2b_racc_codes_exclus'] ?? null;
        }

        if (!is_array($liste) || !$liste) {
            $liste = self::NOK_EXCLUS_RACC_KO;
        }

        $exclus = array_map(
            fn ($c) => $this->normalizeCodeCloture($c),
            $liste
        );

        return in_array($code, $exclus, true);
    }

    /**
     * Calcul principal de la facture.
     */
    public function compute(array $lines): array
    {
        $stats = [
            'total' => count($lines),
            'doublons' => 0,
            'racc_ko' => 0,
            'reductions' => 0,
            'previsite' => 0,
            'support' => 0,
            'pose_eqpt' => 0,
            'sans_prix' => 0,
        ];

        /*
         * ETAPE 1 :
         * Calcul des prix de base.
         */
        $priced = [];

        foreach ($lines as $k => $l) {
            $priced[$k] = $this->base($l, $stats);
        }

        /*
         * ETAPE 2 :
         * Regroupement des interventions par REF_PARTENAIRE.
         */
        $groups = [];

        foreach ($lines as $k => $l) {
            $ref = trim(
                (string) ($l['ref_partenaire'] ?? '')
            );

            if ($ref !== '') {
                $groups[$ref][] = $k;
            }
        }

        /*
         * Cette liste contient les NOK qui ont été
         * sélectionnés par la règle des doublons.
         *
         * true  = reçoit RACC_KO de 120 €.
         * false = ne reçoit pas RACC_KO.
         *
         * IMPORTANT :
         * Pour ces interventions, le code de clôture
         * ne bloque pas le paiement.
         */
        $raccKoByDoublon = [];

        foreach ($groups as $keys) {
            if (count($keys) < 2) {
                continue;
            }

            /*
             * Trier du plus ancien au plus récent.
             */
            usort($keys, function ($a, $b) use ($lines) {
                return [
                    (string) ($lines[$a]['date_rv'] ?? ''),
                    $a,
                ] <=> [
                    (string) ($lines[$b]['date_rv'] ?? ''),
                    $b,
                ];
            });

            /*
             * Récupérer les interventions NOK.
             */
            $noks = array_values(array_filter(
                $keys,
                fn ($k) => strtoupper(trim(
                    (string) ($lines[$k]['etat'] ?? '')
                )) === 'TERMINEE_NOK'
            ));

            /*
             * Récupérer les interventions OK.
             */
            $oks = array_values(array_filter(
                $keys,
                fn ($k) => strtoupper(trim(
                    (string) ($lines[$k]['etat'] ?? '')
                )) === 'TERMINEE_OK'
            ));

            /*
             * Aucun NOK : pas de règle NOK à appliquer.
             */
            if (!$noks) {
                continue;
            }

            $stats['doublons']++;

            /*
             * REGLE DOUBLONS POUR RACC_KO.
             *
             * 1. On désactive RACC_KO pour tous les NOK
             *    du même REF_PARTENAIRE.
             *
             * 2. On sélectionne le NOK le plus récent.
             *
             * 3. Ce NOK reçoit 120 €.
             *
             * 4. On ne vérifie PAS le code de clôture.
             *
             * Cette règle fonctionne pour :
             * - 2 NOK ;
             * - 1 OK + 1 NOK ;
             * - 1 OK + plusieurs NOK ;
             * - plusieurs NOK sans OK.
             */

            foreach ($noks as $nokKey) {
                $raccKoByDoublon[$nokKey] = false;
            }

            /*
             * Le dernier NOK chronologiquement reçoit 120 €.
             *
             * Aucun contrôle de code_cloture ici.
             */
            $lastNok = end($noks);

            $raccKoByDoublon[$lastNok] = true;

            /*
             * ANCIENNE REGLE DE REDUCTION.
             *
             * Si le groupe contient des OK et des NOK,
             * réduction sur le OK le plus récent.
             */
            if ($oks) {
                $lastOk = end($oks);

                $inst = $priced[$lastOk]['installation'];

                /*
                 * Pas de réduction sur E1.
                 */
                if (
                    $inst > 0 &&
                    abs(
                        $inst - $this->s(
                            'b2b_e1_installation',
                            self::E1['installation']
                        )
                    ) > 0.001
                ) {
                    /*
                     * Installation = 190 € => réduction 30 €.
                     * Autre installation => réduction 50 €.
                     */
                    if ($this->societe === 'tesseo') {
                        // Tesseo : réduction propre à la catégorie du dernier OK.
                        $reduc = $this->reductionTesseo(
                            (string) ($lines[$lastOk]['cat_racc'] ?? '')
                        );
                    } else {
                    $reduc = abs(
                        $inst - $this->s(
                            'b2b_imm_inst',
                            190.0
                        )
                    ) < 0.001
                        ? $this->s(
                            'b2b_reduc_190',
                            self::REDUC_190
                        )
                        : $this->s(
                            'b2b_reduc_autre',
                            self::REDUC_AUTRE
                        );
                    }

                    $priced[$lastOk]['installation'] =
                        $inst - $reduc;

                    $stats['reductions']++;
                }
            }
        }

        /*
         * ETAPE 3 :
         * APPLICATION DES CONDITIONS.
         *
         * ORDRE :
         * 1. PREVISITE
         * 2. T13 / POSE_EQPT
         * 3. PROJET / SUPPORT
         * 4. CODE DE CLOTURE / RACC_KO
         * 5. TOTAL FINAL
         */
        foreach ($lines as $k => $l) {
            $p = &$priced[$k];

            $etat = strtoupper(trim(
                (string) ($l['etat'] ?? '')
            ));

            /*
             * CONDITION 1 : PREVISITE.
             *
             * Conditions :
             * - TERMINEE_NOK
             * - Visite Technique = VRAI
             * - TOTAL avant T13, Projet et RACC_KO = 0.
             */
            $totalAvantConditions =
                $p['installation'] +
                $p['devis'] +
                $p['materiel'] +
                $p['install_unique'];

            if (
                $etat === 'TERMINEE_NOK' &&
                ($l['vt'] ?? null) === true &&
                abs($totalAvantConditions) < 0.001
            ) {
                $p['previsite'] = $this->s(
                    'b2b_previsite',
                    self::PREVISITE
                );

                $stats['previsite']++;
            }

            /*
             * CONDITION 2 : T13 / POSE_EQPT.
             *
             * T13 = En Cours => 15 € (Kyntus) / 8 € (Tisseo).
             * Applicable à TERMINEE_OK et TERMINEE_NOK.
             */
            if (
                trim((string) ($l['t13'] ?? '')) === 'En Cours'
            ) {
                // Tesseo (Tisseo) : 8 € ; Kyntus : 15 €.
                $p['pose_eqpt'] = $this->societe === 'tesseo'
                    ? $this->s('b2b_tess_pose_eqpt', self::POSE_EQPT_TESSEO)
                    : $this->s('b2b_pose_eqpt', self::POSE_EQPT);

                $stats['pose_eqpt']++;
            }

            /*
             * CONDITION 3 : PROJET / SUPPORT.
             *
             * Projet = VRAI => 35 €.
             */
            if (($l['projet'] ?? null) === true) {
                $p['support'] = $this->s(
                    'b2b_support',
                    self::SUPPORT
                );

                $stats['support']++;
            }

            /*
             * CONDITION 4 : RACC_KO.
             *
             * Étape 4a — règle DOUBLONS (inchangée) :
             *   dans un groupe de même REF_PARTENAIRE, le NOK le plus récent
             *   reçoit 120 € (le code de clôture n'est pas contrôlé),
             *   les autres NOK du groupe sont à 0.
             *
             * Étape 4b — règle « 4 codes de clôture exclus » (appliquée ensuite) :
             *   tout TERMINEE_NOK dont le code de clôture n'est PAS dans les
             *   4 codes exclus reçoit 120 €.
             *   Un NOK dont le code est dans les 4 codes exclus n'est pas touché
             *   par cette règle : il garde ce que l'étape 4a lui a donné.
             */
            if ($etat === 'TERMINEE_NOK') {

                // 4a : doublons (sans doublon : 120 sauf codes exclus)
                if (array_key_exists($k, $raccKoByDoublon)) {
                    $applyRaccKo = $raccKoByDoublon[$k];
                } else {
                    $applyRaccKo = !$this->isExcludedNok($l);
                }

                // 4b : code hors des 4 codes exclus => 120
                if (!$this->isExcludedNok($l)) {
                    $applyRaccKo = true;
                }

                if ($applyRaccKo) {
                    $p['racc_ko'] = $this->s(
                        'b2b_racc_ko',
                        self::RACC_KO
                    );

                    $stats['racc_ko']++;
                }
            }

            /*
             * CONDITION 5 : TOTAL FINAL.
             */
            $p['total'] = round(
                $p['installation'] +
                $p['devis'] +
                $p['materiel'] +
                $p['support'] +
                $p['pose_eqpt'] +
                $p['install_unique'] +
                $p['racc_ko'] +
                $p['previsite'],
                2
            );

            unset($p);
        }

        /*
         * ETAPE 4 :
         * Ajouter les prix calculés aux lignes originales.
         */
        foreach ($lines as $k => $l) {
            foreach ($priced[$k] as $f => $v) {
                $lines[$k][$f] = $v;
            }
        }

        return [
            'lines' => $lines,
            'stats' => $stats,
        ];
    }

    /**
     * Calcul des prix de base.
     *
     * Cette fonction calcule uniquement :
     * - INSTALL_UNIQUE
     * - INSTALLATION
     * - MATERIEL
     *
     * PREVISITE, T13, PROJET et RACC_KO sont calculés
     * ensuite dans compute().
     */
    private function base(array $l, array &$stats): array
    {
        $p = [
            'installation' => 0.0,
            'devis' => 0.0,
            'materiel' => 0.0,
            'support' => 0.0,
            'pose_eqpt' => 0.0,
            'install_unique' => 0.0,
            'racc_ko' => 0.0,
            'previsite' => 0.0,
            'total' => 0.0,
        ];

        $etat = strtoupper(trim(
            (string) ($l['etat'] ?? '')
        ));

        /*
         * INSTALL_UNIQUE :
         * TERMINEE_OK seulement.
         */
        if (
            $etat === 'TERMINEE_OK' &&
            strtoupper(trim(
                (string) ($l['typologie_rdv'] ?? '')
            )) === 'RACC_AVEC_MER'
        ) {
            $p['install_unique'] = $this->s(
                'b2b_install_unique',
                self::INSTALL_UNIQUE
            );
        }

        /*
         * INSTALL_UNIQUE (Tesseo) : TERMINEE_NOK + RACC_AVEC_MER.
         */
        if (
            $this->societe === 'tesseo' &&
            $etat === 'TERMINEE_NOK' &&
            strtoupper(trim(
                (string) ($l['typologie_rdv'] ?? '')
            )) === 'RACC_AVEC_MER'
        ) {
            $p['install_unique'] = $this->s(
                'b2b_install_unique_nok',
                30.0
            );
        }

        /*
         * Les états différents de TERMINEE_OK
         * ne reçoivent pas de prix d'installation.
         */
        if ($etat !== 'TERMINEE_OK') {
            return $p;
        }

        $pto = strtoupper(trim(
            (string) ($l['pto_installed'] ?? '')
        ));

        $cat = strtoupper(trim(
            (string) ($l['cat_racc'] ?? '')
        ));

        $grille = $this->grille();

        /*
         * PTO E1.
         */
        if ($pto === 'E1') {
            $p['installation'] = $this->s(
                'b2b_e1_installation',
                self::E1['installation']
            );

            $p['materiel'] = $this->s(
                'b2b_e1_materiel',
                self::E1['materiel']
            );

        } elseif (
            isset($grille[$cat]) &&
            (
                $cat === 'IMMEUBLE' ||
                ($l['long_tir'] ?? null) !== null
            )
        ) {
            $big = $cat !== 'IMMEUBLE' &&
                (float) $l['long_tir'] > $this->s(
                    'b2b_seuil_tir',
                    (float) self::SEUIL_TIR
                );

            $g = $grille[$cat];

            $p['installation'] = $big
                ? $g[2]
                : $g[0];

            $p['materiel'] = $big
                ? $g[3]
                : $g[1];

        } else {
            $stats['sans_prix']++;
        }

        return $p;
    }
}