<?php

namespace App\Services;

use DateTimeImmutable;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;

class B2bFactureExport
{
    /**
     * En-têtes et couleurs.
     */
    private const COLUMNS = [
        ['EPS', '00B0F0'],
        ['CODE_PARTENAIRE', '00B0F0'],
        ['REF_PARTENAIRE', '00B0F0'],
        ['CODE_POSTAL', '00B0F0'],
        ['DEPARTEMENT', '00B0F0'],
        ['DATE_RV', '00B0F0'],
        ['ETAT', '00B0F0'],
        ['PTO_INSTALLED', '00B0F0'],
        ['CAT_RACC_LOGEMENT_REALISE', '00B0F0'],
        ['LONG_TIR', 'FFC000'],
        ['Typologie RDV', 'FFFF00'],
        ['Intitulé du Code de cloture', 'FFFF00'],
        ['INSTALLATION', 'FBE2D5'],
        ['DEVIS', 'FBE2D5'],
        ['MATERIEL', 'FBE2D5'],
        ['Support', 'FBE2D5'],
        ['POSE_EQPT', 'FBE2D5'],
        ['INSTALL_UNIQUE', 'FBE2D5'],
        ['RACC_KO', 'FBE2D5'],
        ['PREVISITE', 'FBE2D5'],
        ['TOTAL', 'FBE2D5'],
        ['Ordre de travail: Visite Technique', 'C1F0C8'],
        ['Ordre de travail: Projet', 'C1F0C8'],
        ['T13', null],
    ];

    /**
     * Ligne de la base -> ligne Excel.
     */
    public function toRow(array $l): array
    {
        $num = fn ($v) => ($v === null || $v === '')
            ? null
            : (is_numeric($v) ? $v + 0 : $v);

        $flag = fn ($v) => $v === null ? '#N/A' : (bool) $v;

        return [
            $l['eps'] ?? null,
            $num($l['code_partenaire'] ?? null),
            $l['ref_partenaire'] ?? null,
            $num($l['code_postal'] ?? null),
            $num($l['departement'] ?? null),
            $l['date_rv'] ?? null,
            $l['etat'] ?? null,
            $l['pto_installed'] ?? null,
            $l['cat_racc'] ?? null,
            ($l['long_tir'] ?? null) === null ? null : (float) $l['long_tir'],
            $l['typologie_rdv'] ?? null,
            $l['code_cloture'] ?? null,
            (float) ($l['installation'] ?? 0),
            (float) ($l['devis'] ?? 0),
            (float) ($l['materiel'] ?? 0),
            (float) ($l['support'] ?? 0),
            (float) ($l['pose_eqpt'] ?? 0),
            (float) ($l['install_unique'] ?? 0),
            (float) ($l['racc_ko'] ?? 0),
            (float) ($l['previsite'] ?? 0),
            (float) ($l['total'] ?? 0),
            $flag($l['vt'] ?? null),
            $flag($l['projet'] ?? null),
            ($l['t13'] ?? null) ?: '#N/A',
        ];
    }

    /**
     * Génération du fichier Excel.
     *
     * @param array<int, array<string, mixed>> $lines
     */
    public function write(array $lines, string $path): void
    {
        $dir = dirname($path);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new \RuntimeException(
                'Impossible de créer le dossier de stockage.'
            );
        }

        // Tri par REF_PARTENAIRE puis DATE_RV.
        usort($lines, fn ($a, $b) =>
            [
                (string) ($a['ref_partenaire'] ?? ''),
                (string) ($a['date_rv'] ?? ''),
            ] <=> [
                (string) ($b['ref_partenaire'] ?? ''),
                (string) ($b['date_rv'] ?? ''),
            ]
        );

        // Format des dates.
        $dateStyle = (new Style())->setFormat('dd/mm/yyyy hh:mm');

        // Format des prix : positif ; négatif ; zéro.
        // Les cellules restent des nombres Excel.
        $priceStyle = (new Style())->setFormat(
            '#,##0.00 €;-#,##0.00 €;- €'
        );

        $writer = new Writer();
        $writer->openToFile($path);

        $writer->getCurrentSheet()->setName('Feuil1');

        // En-têtes.
        $head = [];

        foreach (self::COLUMNS as [$name, $color]) {
            $style = (new Style())->setFontBold();

            if ($color !== null) {
                $style->setBackgroundColor($color);
            }

            $head[] = Cell::fromValue($name, $style);
        }

        $writer->addRow(new Row($head));

        // Lignes de données.
        foreach ($lines as $l) {
            $cells = [];

            foreach ($this->toRow($l) as $i => $v) {

                // Colonne DATE_RV.
                if ($i === 5 && is_string($v) && $v !== '') {
                    try {
                        $cells[] = Cell::fromValue(
                            new DateTimeImmutable($v),
                            $dateStyle
                        );

                        continue;
                    } catch (\Throwable $e) {
                        // Date illisible : garder la valeur originale.
                    }
                }

                // Colonnes des prix : INSTALLATION à TOTAL.
                if ($i >= 12 && $i <= 20) {
                    $cells[] = Cell::fromValue((float) $v, $priceStyle);
                    continue;
                }

                $cells[] = Cell::fromValue($v);
            }

            $writer->addRow(new Row($cells));
        }

        $writer->close();
    }
}
