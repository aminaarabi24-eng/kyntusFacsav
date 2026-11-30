<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Row;

class EpApiService
{
    public function fetchDetails(array $codes, array $mine = []): array
    {
        if (empty($codes)) {
            return [];
        }

        $codes = array_values(array_unique(array_map(
            fn ($code) => trim((string) $code),
            $codes
        )));

        // Mode Fake
        if (config('services.ep.mode', 'fake') !== 'live') {
            return $this->fakeDetails($codes, $mine);
        }

        $url = config('services.ep.url');

        if (empty($url)) {
            throw new \RuntimeException(
                "EP_API_URL n'est pas configurée dans le fichier .env."
            );
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'ep_api_');

        if ($tempFile === false) {
            throw new \RuntimeException(
                "Impossible de créer un fichier temporaire."
            );
        }

        try {
            // 1. Appel API en JSON (car l'API renvoie du JSON, pas du XLSX)
            $response = Http::accept('application/json')
                ->connectTimeout(15)
                ->timeout(300)
                ->get($url);

            if ($response->failed()) {
                throw new \RuntimeException(
                    'EP API : erreur HTTP ' . $response->status()
                );
            }

            $json = $response->json();

            if (!is_array($json) || empty($json['ok'])) {
                throw new \RuntimeException(
                    'EP API : réponse JSON invalide ou ok=false'
                );
            }

            // 2. Récupération des colonnes et des données
            // ATTENTION : adaptez la clé 'data' selon la structure réelle de votre API
            // (cela peut être 'rows', 'items', 'lignes', etc.)
            $columns = $json['columns'] ?? [];
            $data    = $json['data'] ?? []; 

            if (empty($columns)) {
                throw new \RuntimeException(
                    "EP API : aucune colonne reçue dans la réponse JSON."
                );
            }

            if (empty($data)) {
                Log::info('EP API : aucune ligne de données reçue.');
                return [];
            }

            // 3. Conversion du JSON en fichier XLSX temporaire
            $writer = new Writer();
            $writer->openToFile($tempFile);

            // Écriture de l'en-tête
            $writer->addRow(Row::fromValues($columns));

            // Écriture des lignes
            foreach ($data as $row) {
                if (array_keys($row) !== range(0, count($row) - 1)) {
                    $ordered = [];
                    foreach ($columns as $colName) {
                        $ordered[] = $row[$colName] ?? '';
                    }
                    $row = $ordered;
                }

                $row = array_map(function ($v) {
                    if ($v instanceof \DateTimeInterface) {
                        return $v->format('Y-m-d H:i:s');
                    }
                    if (is_array($v) || is_object($v)) {
                        return json_encode($v);
                    }
                    return $v;
                }, $row);

                $writer->addRow(Row::fromValues($row));
            }

            $writer->close();

            // 4. Vérification que le fichier XLSX a bien été créé
            if (!file_exists($tempFile) || filesize($tempFile) === 0) {
                throw new \RuntimeException(
                    "Le fichier XLSX temporaire n'a pas pu être généré."
                );
            }

            if (!class_exists(\ZipArchive::class)) {
                throw new \RuntimeException(
                    "L'extension PHP ZipArchive n'est pas activée."
                );
            }

            $zip = new \ZipArchive();
            if ($zip->open($tempFile) !== true) {
                throw new \RuntimeException(
                    "Le fichier XLSX généré n'est pas valide (ZipArchive)."
                );
            }
            $zip->close();

            // 5. Lecture du fichier XLSX généré (logique inchangée)
            $wantedCodes = array_fill_keys($codes, true);
            $allDetails = [];
            $itemsRead = 0;

            $reader = new XlsxReader();
            $reader->open($tempFile);

            try {
                foreach ($reader->getSheetIterator() as $sheet) {
                    $header = null;
                    $columns = [];
                    $rawHeaders = [];

                    foreach ($sheet->getRowIterator() as $row) {
                        $cells = $row->toArray();

                        if ($header === null) {
                            foreach ($cells as $index => $value) {
                                $columns[$this->norm((string) $value)] = $index;
                                $name = trim((string) $value);

                                if ($name !== '' && !in_array($name, $rawHeaders, true)) {
                                    $rawHeaders[$index] = $name;
                                }
                            }

                            $codeColumn = $columns[$this->norm('idIntervention')] ?? null;

                            if ($codeColumn === null) {
                                throw new \RuntimeException(
                                    "La colonne idIntervention est introuvable."
                                );
                            }

                            $statusColumn = $columns[$this->norm('État')] ?? null;
                            $commentColumn = $columns[$this->norm('Commentaire')] ?? null;
                            $installationColumn = $columns[$this->norm('Installation')] ?? null;
                            $deplacementColumn = $columns[$this->norm('Déplacement')] ?? null;
                            $totalColumn = $columns[$this->norm('Total')] ?? null;
                            $fraisColumn = $columns[$this->norm('C07_FRAIS')] ?? null;

                            $header = true;
                            continue;
                        }

                        $code = trim((string) ($cells[$codeColumn] ?? ''));

                        if ($code === '') {
                            continue;
                        }

                        $itemsRead++;

                        if (!isset($wantedCodes[$code])) {
                            continue;
                        }

                        $etat = $statusColumn !== null
                            ? trim((string) ($cells[$statusColumn] ?? ''))
                            : '';

                        $etatNormalized = $this->norm($etat);

                        if (!str_contains($etatNormalized, 'ATTENTEVALIDATIONPARTENAIRE')) {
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

                        if ($total === null && ($installation !== null || $deplacement !== null)) {
                            $total = round(($installation ?? 0) + ($deplacement ?? 0), 2);
                        }

                        $frais = $fraisColumn !== null
                            ? ($cells[$fraisColumn] ?? null)
                            : null;

                        $extra = [];
                        foreach ($rawHeaders as $i => $name) {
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
                        ] + $extra;
                    }

                    break;
                }
            } finally {
                $reader->close();
            }

            Log::info('EP API Excel : résultat', [
                'items_lus' => $itemsRead,
                'codes_demandes' => count($codes),
                'codes_trouves' => count($allDetails),
            ]);

            return $allDetails;

        } catch (\Throwable $e) {
            Log::error('EP API Excel error', [
                'message' => $e->getMessage(),
                'url' => $url,
            ]);

            throw $e;

        } finally {
            if (file_exists($tempFile)) {
                @unlink($tempFile);
            }
        }
    }

    private function norm(string $value): string
    {
        $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $value));
    }

    private function numberValue($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $value = str_replace([' ', ','], ['', '.'], (string) $value);
        return is_numeric($value) ? (float) $value : null;
    }

    private function fakeDetails(array $codes, array $mine): array
    {
        $details = [];

        foreach ($codes as $index => $code) {
            $myTotal = (float) ($mine[$code] ?? 0);

            if ($index % 3 === 0 && $myTotal > 20) {
                $details[$code] = [
                    'intervention' => $code,
                    'etat' => 'En attente validation partenaire',
                    'ETAT' => 'En attente validation partenaire',
                    'commentaire' => 'Déplacement non validé (test fake)',
                    'INSTALLATION' => round($myTotal - 20, 2),
                    'DEPLACEMENT' => 0,
                    'TOTAL' => round($myTotal - 20, 2),
                    'C07_FRAIS' => 'NOK_DEPLACEMENT',
                ];
            } else {
                $details[$code] = [
                    'intervention' => $code,
                    'etat' => 'En attente validation partenaire',
                    'ETAT' => 'En attente validation partenaire',
                    'commentaire' => null,
                    'INSTALLATION' => $myTotal,
                    'DEPLACEMENT' => 0,
                    'TOTAL' => $myTotal,
                    'C07_FRAIS' => 'OK',
                ];
            }
        }

        return $details;
    }
}