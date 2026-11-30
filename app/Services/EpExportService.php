<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;

/**
 * Lecture du fichier d'EXPORT Excel de l'autre plateforme (page « Vérification EP · Export »).
 * Classe indépendante de EpApiService : l'API n'est pas utilisée ici.
 */
class EpExportService
{
    /**
     * Colonnes de contrôle lues dans l'export (les autres colonnes du fichier sont ignorées).
     * Les colonnes de base (idIntervention, État, Commentaire, Installation, Déplacement, Total)
     * sont lues en plus.
     */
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

    /**
     * Lit un fichier Excel d'export de l'autre plateforme et renvoie, pour les codes demandés,
     * uniquement les champs utiles (idIntervention, etat, commentaire, INSTALLATION,
     * DEPLACEMENT, TOTAL et les colonnes de contrôle C04_CCR ... KX).
     * Seuls les EP « En attente validation partenaire » sont conservés.
     *
     * Utilisé uniquement par la page « Vérification EP · Export ».
     *
     * @param  string[]  $codes
     * @return array<string, array<string, mixed>>
     */
    public function parse(string $path, array $codes): array
    {
        if (!file_exists($path) || filesize($path) === 0) {
            throw new \RuntimeException("Le fichier d'export est vide ou introuvable.");
        }

        if (!class_exists(\ZipArchive::class)) {
            throw new \RuntimeException("L'extension PHP ZipArchive n'est pas activée.");
        }

        $zip = new \ZipArchive();

        if ($zip->open($path) !== true) {
            throw new \RuntimeException("Le fichier d'export n'est pas un XLSX valide.");
        }

        $zip->close();

        $codes = array_values(array_unique(array_map(
            fn ($code) => trim((string) $code),
            $codes
        )));

        // Préparer les codes recherchés
        $wantedCodes = array_fill_keys($codes, true);

        $allDetails = [];
        $itemsRead = 0;

        // Lecture Excel ligne par ligne
        $reader = new XlsxReader();
        $reader->open($path);

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                $header = null;
                $columns = [];
                $checkColumns = [];
                $rowNumber = 0;

                foreach ($sheet->getRowIterator() as $row) {
                    $cells = $row->toArray();
                    $rowNumber++;

                    // Lire les en-têtes (la ligne qui contient idIntervention)
                    if ($header === null) {
                        $columns = [];

                        foreach ($cells as $index => $value) {
                            $columns[$this->norm((string) $value)] = $index;
                        }

                        $codeColumn = $columns[
                            $this->norm('idIntervention')
                        ] ?? null;

                        if ($codeColumn === null) {
                            // Titres éventuels avant l'en-tête : on regarde les 20 premières lignes
                            if ($rowNumber >= 20) {
                                throw new \RuntimeException(
                                    "La colonne idIntervention est introuvable dans le fichier d'export."
                                );
                            }

                            continue;
                        }

                        // Colonnes de contrôle présentes dans le fichier
                        foreach (self::CHECK_COLS as $name) {
                            $index = $columns[$this->norm($name)] ?? null;

                            if ($index !== null) {
                                $checkColumns[$name] = $index;
                            }
                        }

                        $statusColumn = $columns[
                            $this->norm('État')
                        ] ?? null;

                        $commentColumn = $columns[
                            $this->norm('Commentaire')
                        ] ?? null;

                        $installationColumn = $columns[
                            $this->norm('Installation')
                        ] ?? null;

                        $deplacementColumn = $columns[
                            $this->norm('Déplacement')
                        ] ?? null;

                        $totalColumn = $columns[
                            $this->norm('Total')
                        ] ?? null;

                        $fraisColumn = $columns[
                            $this->norm('C07_FRAIS')
                        ] ?? null;

                        $header = true;
                        continue;
                    }

                    $code = trim((string) ($cells[$codeColumn] ?? ''));

                    if ($code === '') {
                        continue;
                    }

                    $itemsRead++;

                    // Garder uniquement les codes demandés
                    if (!isset($wantedCodes[$code])) {
                        continue;
                    }

                    $etat = $statusColumn !== null
                        ? trim((string) ($cells[$statusColumn] ?? ''))
                        : '';

                    $etatNormalized = $this->norm($etat);

                    // Garder tous les EP en attente validation partenaire
                    if (!str_contains(
                        $etatNormalized,
                        'ATTENTEVALIDATIONPARTENAIRE'
                    )) {
                        continue;
                    }

                    $commentaire = $commentColumn !== null
                        ? ($cells[$commentColumn] ?? null)
                        : null;

                    $installation = $this->numberValue(
                        $installationColumn !== null
                            ? ($cells[$installationColumn] ?? null)
                            : null
                    );

                    $deplacement = $this->numberValue(
                        $deplacementColumn !== null
                            ? ($cells[$deplacementColumn] ?? null)
                            : null
                    );

                    $total = $this->numberValue(
                        $totalColumn !== null
                            ? ($cells[$totalColumn] ?? null)
                            : null
                    );

                    if (
                        $total === null &&
                        ($installation !== null || $deplacement !== null)
                    ) {
                        $total = round(
                            ($installation ?? 0) + ($deplacement ?? 0),
                            2
                        );
                    }

                    $frais = $fraisColumn !== null
                        ? ($cells[$fraisColumn] ?? null)
                        : null;

                    // Colonnes de contrôle utiles uniquement (C04_CCR ... KX)
                    $extra = [];

                    foreach ($checkColumns as $name => $i) {
                        $v = $cells[$i] ?? null;

                        if ($v instanceof \DateTimeInterface) {
                            $v = $v->format('Y-m-d H:i:s');
                        }

                        $extra[$name] = $v;
                    }

                    $allDetails[$code] = [
                        'idIntervention' => $code,
                        'intervention' => $code,
                        'INTERVENTION' => $code,

                        'etat' => $etat,
                        'ETAT' => $etat,

                        'commentaire' => $commentaire,
                        'COMMENTAIRE' => $commentaire,

                        'INSTALLATION' => $installation,
                        'DEPLACEMENT' => $deplacement,
                        'TOTAL' => $total,

                        'C07_FRAIS' => $frais,
                    ] + $extra; // nos clés ci-dessus gardent la priorité
                }

                // قراءة الورقة الأولى فقط
                break;
            }
        } finally {
            $reader->close();
        }

        Log::info('EP Export Excel : résultat', [
            'items_lus' => $itemsRead,
            'codes_demandes' => count($codes),
            'codes_trouves' => count($allDetails),
        ]);

        return $allDetails;
    }

    private function norm(string $value): string
    {
        $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);

        return strtoupper(
            preg_replace('/[^A-Za-z0-9]/', '', $value)
        );
    }

    private function numberValue($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $value = str_replace(
            [' ', ','],
            ['', '.'],
            (string) $value
        );

        return is_numeric($value) ? (float) $value : null;
    }
}