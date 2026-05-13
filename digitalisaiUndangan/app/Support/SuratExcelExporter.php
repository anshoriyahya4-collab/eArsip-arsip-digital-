<?php

namespace App\Support;

use Illuminate\Support\Collection;
use ZipArchive;

class SuratExcelExporter
{
    public static function make(Collection $surats, array $filters = []): string
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'surat_export_');
        $zip = new ZipArchive();

        if ($zip->open($tempPath, ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat file Excel.');
        }

        $zip->addFromString('[Content_Types].xml', self::contentTypes());
        $zip->addFromString('_rels/.rels', self::rootRels());
        $zip->addFromString('xl/workbook.xml', self::workbook());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRels());
        $zip->addFromString('xl/styles.xml', self::styles());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::sheet($surats, $filters));
        $zip->addFromString('docProps/core.xml', self::coreProperties());
        $zip->addFromString('docProps/app.xml', self::appProperties());
        $zip->close();

        $content = file_get_contents($tempPath);
        @unlink($tempPath);

        return $content;
    }

    private static function sheet(Collection $surats, array $filters): string
    {
        $rows = [];
        $rows[] = self::row(1, [
            self::stringCell('A1', 'Laporan Arsip Surat', 1),
        ], 30);
        $rows[] = self::row(2, [
            self::stringCell('A2', 'Diekspor pada ' . now()->format('d/m/Y H:i') . ' WIB', 2),
        ], 22);
        $rows[] = self::row(3, [
            self::stringCell('A3', self::filterSummary($filters), 2),
        ], 22);
        $rows[] = self::row(4, []);

        $headers = [
            'No',
            'Judul Surat',
            'Nomor Surat',
            'Tanggal Surat',
            'Kategori',
            'Pengirim',
            'Penerima',
            'Keterangan',
            'Dibuat Pada',
        ];

        $rows[] = self::row(5, self::cellsFromValues(5, $headers, 3), 25);

        if ($surats->isEmpty()) {
            $rows[] = self::row(6, [
                self::stringCell('A6', 'Tidak ada data surat sesuai filter.', 8),
            ], 24);
        } else {
            foreach ($surats->values() as $index => $surat) {
                $rowNumber = $index + 6;
                $rowStyle = $index % 2 === 0 ? 4 : 5;

                $rows[] = self::row($rowNumber, [
                    self::numberCell('A' . $rowNumber, (string) ($index + 1), 6),
                    self::stringCell('B' . $rowNumber, $surat->judul_surat, $rowStyle),
                    self::stringCell('C' . $rowNumber, $surat->nomor_surat, $rowStyle),
                    self::dateCell('D' . $rowNumber, $surat->tanggal_surat, 9),
                    self::stringCell('E' . $rowNumber, $surat->kategori_surat, 7),
                    self::stringCell('F' . $rowNumber, $surat->pengirim, $rowStyle),
                    self::stringCell('G' . $rowNumber, $surat->penerima, $rowStyle),
                    self::stringCell('H' . $rowNumber, $surat->keterangan ?: '-', $rowStyle),
                    self::dateCell('I' . $rowNumber, $surat->created_at, 10),
                ], 38);
            }
        }

        $lastRow = max(6, $surats->count() + 5);
        $lastDataRow = max(5, $lastRow);

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>'
            . '<dimension ref="A1:I' . $lastRow . '"/>'
            . '<sheetViews><sheetView workbookViewId="0" showGridLines="0">'
            . '<pane ySplit="5" topLeftCell="A6" activePane="bottomLeft" state="frozen"/>'
            . '<selection pane="bottomLeft" activeCell="A6" sqref="A6"/>'
            . '</sheetView></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="18"/>'
            . '<cols>'
            . '<col min="1" max="1" width="7" customWidth="1"/>'
            . '<col min="2" max="2" width="32" customWidth="1"/>'
            . '<col min="3" max="3" width="24" customWidth="1"/>'
            . '<col min="4" max="4" width="15" customWidth="1"/>'
            . '<col min="5" max="5" width="17" customWidth="1"/>'
            . '<col min="6" max="7" width="24" customWidth="1"/>'
            . '<col min="8" max="8" width="42" customWidth="1"/>'
            . '<col min="9" max="9" width="20" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>' . implode('', $rows) . '</sheetData>'
            . '<autoFilter ref="A5:I' . $lastDataRow . '"/>'
            . '<mergeCells count="3"><mergeCell ref="A1:I1"/><mergeCell ref="A2:I2"/><mergeCell ref="A3:I3"/></mergeCells>'
            . '<pageMargins left="0.25" right="0.25" top="0.5" bottom="0.5" header="0.3" footer="0.3"/>'
            . '<pageSetup orientation="landscape" fitToWidth="1" fitToHeight="0"/>'
            . '</worksheet>';
    }

    private static function cellsFromValues(int $rowNumber, array $values, int $style): array
    {
        $cells = [];

        foreach ($values as $index => $value) {
            $cellRef = self::columnName($index + 1) . $rowNumber;
            $cells[] = is_numeric($value) && $index === 0
                ? self::numberCell($cellRef, (string) $value, $style)
                : self::stringCell($cellRef, (string) $value, $style);
        }

        return $cells;
    }

    private static function filterSummary(array $filters): string
    {
        $parts = [];

        if (! empty($filters['search'])) {
            $parts[] = 'Pencarian: ' . $filters['search'];
        }

        if (! empty($filters['kategori'])) {
            $parts[] = 'Kategori: ' . $filters['kategori'];
        }

        if (! empty($filters['tanggal_mulai']) || ! empty($filters['tanggal_akhir'])) {
            $parts[] = 'Periode: ' . ($filters['tanggal_mulai'] ?: '-') . ' s/d ' . ($filters['tanggal_akhir'] ?: '-');
        }

        return $parts ? implode(' | ', $parts) : 'Filter: Semua data';
    }

    private static function row(int $number, array $cells, ?int $height = null): string
    {
        $attrs = ' r="' . $number . '"';

        if ($height !== null) {
            $attrs .= ' ht="' . $height . '" customHeight="1"';
        }

        return '<row' . $attrs . '>' . implode('', $cells) . '</row>';
    }

    private static function stringCell(string $cellRef, string $value, int $style): string
    {
        return '<c r="' . $cellRef . '" t="inlineStr" s="' . $style . '"><is><t xml:space="preserve">'
            . self::escape($value)
            . '</t></is></c>';
    }

    private static function numberCell(string $cellRef, string $value, int $style): string
    {
        return '<c r="' . $cellRef . '" s="' . $style . '"><v>' . $value . '</v></c>';
    }

    private static function dateCell(string $cellRef, mixed $date, int $style): string
    {
        if (! $date instanceof \DateTimeInterface) {
            return self::stringCell($cellRef, '-', $style);
        }

        $serial = ($date->getTimestamp() / 86400) + 25569;

        return '<c r="' . $cellRef . '" s="' . $style . '"><v>' . rtrim(rtrim(number_format($serial, 8, '.', ''), '0'), '.') . '</v></c>';
    }

    private static function styles(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="2"><numFmt numFmtId="164" formatCode="dd/mm/yyyy"/><numFmt numFmtId="165" formatCode="dd/mm/yyyy hh:mm"/></numFmts>'
            . '<fonts count="5">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="18"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><sz val="10"/><color rgb="FFE2E8F0"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><sz val="10"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="5">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1E3A8A"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF2563EB"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="3">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFE2E8F0"/></left><right style="thin"><color rgb="FFE2E8F0"/></right><top style="thin"><color rgb="FFE2E8F0"/></top><bottom style="thin"><color rgb="FFE2E8F0"/></bottom><diagonal/></border>'
            . '<border><bottom style="medium"><color rgb="FF1D4ED8"/></bottom></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="11">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1"><alignment vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1"><alignment horizontal="center" vertical="top"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1"><alignment horizontal="center" vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyNumberFormat="1"><alignment horizontal="center" vertical="top"/></xf>'
            . '<xf numFmtId="165" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyNumberFormat="1"><alignment horizontal="center" vertical="top"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '<dxfs count="0"/><tableStyles count="0" defaultTableStyle="TableStyleMedium2" defaultPivotStyle="PivotStyleLight16"/>'
            . '</styleSheet>';
    }

    private static function contentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
            . '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>'
            . '</Types>';
    }

    private static function rootRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            . '</Relationships>';
    }

    private static function workbook(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Data Surat" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    private static function workbookRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private static function coreProperties(): string
    {
        $now = now()->toIso8601String();

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:title>Laporan Arsip Surat</dc:title>'
            . '<dc:creator>Arsip Digital Aptika</dc:creator>'
            . '<cp:lastModifiedBy>Arsip Digital Aptika</cp:lastModifiedBy>'
            . '<dcterms:created xsi:type="dcterms:W3CDTF">' . $now . '</dcterms:created>'
            . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . $now . '</dcterms:modified>'
            . '</cp:coreProperties>';
    }

    private static function appProperties(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">'
            . '<Application>Arsip Digital Aptika</Application>'
            . '</Properties>';
    }

    private static function columnName(int $columnNumber): string
    {
        $name = '';

        while ($columnNumber > 0) {
            $columnNumber--;
            $name = chr(65 + ($columnNumber % 26)) . $name;
            $columnNumber = intdiv($columnNumber, 26);
        }

        return $name;
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
    }
}
