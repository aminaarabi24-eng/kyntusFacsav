<?php

namespace App\Services;

use XMLReader;
use ZipArchive;

/**
 * Lecteur .xlsx en streaming (ZipArchive + XMLReader) : 20 à 50 fois plus rapide
 * et beaucoup moins gourmand en mémoire que PhpSpreadsheet pour les gros exports.
 * Les dates restent des numéros de série Excel (traités par GarantieProcessor::toTs).
 */
class XlsxStream
{
    /** Cellules « formule » sans valeur calculée en cache (fichier non enregistré par Excel). */
    public static int $noCache = 0;

    /** Exemples de formules sans valeur (cellule => formule). */
    public static array $noCacheSample = [];

    /** @return \Generator<int, array{name:string, rows:array}> */
    public static function sheets(string $path): \Generator
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new \RuntimeException('Fichier xlsx illisible.');
        }

        $wb = $zip->getFromName('xl/workbook.xml');
        $rels = $zip->getFromName('xl/_rels/workbook.xml.rels');
        if ($wb === false || $rels === false) {
            $zip->close();
            throw new \RuntimeException('Classeur xlsx invalide.');
        }

        // rId => cible
        $targets = [];
        $x = simplexml_load_string($rels);
        foreach ($x->Relationship as $r) {
            $t = (string) $r['Target'];
            $t = ltrim($t, '/');
            if (!str_starts_with($t, 'xl/')) {
                $t = 'xl/' . $t;
            }
            $targets[(string) $r['Id']] = $t;
        }

        $list = [];
        $x = simplexml_load_string($wb);
        $x->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        foreach ($x->sheets->sheet as $s) {
            $rid = (string) $s->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
            if (isset($targets[$rid])) {
                $list[] = ['name' => (string) $s['name'], 'target' => $targets[$rid]];
            }
        }

        $shared = self::sharedStrings($zip, $path);

        foreach ($list as $s) {
            self::$noCache = 0;
            self::$noCacheSample = [];
            $rows = self::readSheet($path, $s['target'], $shared);
            // Les formules sans valeur mise en cache sont lues comme cellules vides.
            // Les FYT manquants seront reconstruits depuis les paires IdRDV/FYT de la feuille export.
            yield ['name' => $s['name'], 'rows' => $rows];
        }

        $zip->close();
    }

    private static function sharedStrings(ZipArchive $zip, string $path): array
    {
        $out = [];
        if ($zip->locateName('xl/sharedStrings.xml') === false) {
            return $out;
        }
        $r = new XMLReader();
        $r->open('zip://' . $path . '#xl/sharedStrings.xml');
        $cur = null;
        $inT = false;
        $skipPh = 0;
        while ($r->read()) {
            if ($r->nodeType === XMLReader::ELEMENT) {
                if ($r->localName === 'si') {
                    $cur = '';
                    if ($r->isEmptyElement) {
                        $out[] = '';
                        $cur = null;
                    }
                } elseif ($r->localName === 'rPh') {
                    $skipPh++;
                } elseif ($r->localName === 't' && $cur !== null && $skipPh === 0) {
                    $cur .= $r->readString();
                }
            } elseif ($r->nodeType === XMLReader::END_ELEMENT) {
                if ($r->localName === 'si' && $cur !== null) {
                    $out[] = $cur;
                    $cur = null;
                } elseif ($r->localName === 'rPh') {
                    $skipPh--;
                }
            }
        }
        $r->close();

        return $out;
    }

    private static function colIndex(string $ref): int
    {
        $n = 0;
        $len = strlen($ref);
        for ($i = 0; $i < $len; $i++) {
            $c = ord($ref[$i]);
            if ($c >= 65 && $c <= 90) {
                $n = $n * 26 + ($c - 64);
            } elseif ($c >= 97 && $c <= 122) {
                $n = $n * 26 + ($c - 96);
            } else {
                break;
            }
        }

        return $n - 1;
    }

    private static function readSheet(string $path, string $target, array $shared): array
    {
        $r = new XMLReader();
        $r->open('zip://' . $path . '#' . $target);

        $rows = [];
        $maxCol = 0;
        $rowNum = 0;
        $row = [];

        while ($r->read()) {
            if ($r->nodeType !== XMLReader::ELEMENT) {
                if ($r->nodeType === XMLReader::END_ELEMENT && $r->localName === 'row') {
                    $rows[$rowNum] = $row;
                }
                continue;
            }

            if ($r->localName === 'row') {
                $a = $r->getAttribute('r');
                $rowNum = $a !== null ? ((int) $a) - 1 : $rowNum + 1;
                $row = [];
                if ($r->isEmptyElement) {
                    $rows[$rowNum] = $row;
                }
            } elseif ($r->localName === 'c') {
                $ref = (string) $r->getAttribute('r');
                $type = $r->getAttribute('t');
                $ci = $ref !== '' ? self::colIndex($ref) : count($row);
                $val = null;

                if (!$r->isEmptyElement) {
                    $depth = $r->depth;
                    $v = null;
                    $inline = null;
                    $hasF = false;
                    $ftxt = '';
                    while ($r->read()) {
                        if ($r->nodeType === XMLReader::END_ELEMENT && $r->depth === $depth) {
                            break;
                        }
                        if ($r->nodeType === XMLReader::ELEMENT) {
                            if ($r->localName === 'f') {
                                $hasF = true;
                                $ftxt = $r->isEmptyElement ? '(formule partagée)' : $r->readString();
                            } elseif ($r->localName === 'v') {
                                $v = $r->readString();
                            } elseif ($r->localName === 'is') {
                                $inline = '';
                            } elseif ($r->localName === 't' && $inline !== null) {
                                $inline .= $r->readString();
                            }
                        }
                    }

                    if ($hasF && ($v === null || $v === '')) {
                        self::$noCache++;
                        if (count(self::$noCacheSample) < 3) {
                            self::$noCacheSample[$ref] = mb_substr($ftxt, 0, 120);
                        }
                    }

                    if ($type === 'inlineStr') {
                        $val = $inline;
                    } elseif ($v !== null && $v !== '') {
                        if ($type === 's') {
                            $val = $shared[(int) $v] ?? null;
                        } elseif ($type === 'str' || $type === 'e') {
                            $val = $v;
                        } elseif ($type === 'b') {
                            $val = $v === '1';
                        } else {
                            $val = is_numeric($v) ? (str_contains($v, '.') || stripos($v, 'e') !== false ? (float) $v : (int) $v) : $v;
                        }
                    }
                }

                if ($val !== null) {
                    $row[$ci] = $val;
                    if ($ci + 1 > $maxCol) {
                        $maxCol = $ci + 1;
                    }
                }
            }
        }
        $r->close();

        // matrice dense (comme toArray) : lignes manquantes = vides, colonnes complétées par null
        $last = $rows ? max(array_keys($rows)) : -1;
        $out = [];
        $blank = $maxCol > 0 ? array_fill(0, $maxCol, null) : [];
        for ($i = 0; $i <= $last; $i++) {
            if (!isset($rows[$i]) || !$rows[$i]) {
                $out[$i] = $blank;
                continue;
            }
            $line = $blank;
            foreach ($rows[$i] as $c => $val) {
                $line[$c] = $val;
            }
            $out[$i] = $line;
            unset($rows[$i]);
        }

        return $out;
    }
}