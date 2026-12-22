<?php

namespace App\Services;

use RuntimeException;
use ZipArchive;

class MemberTemplateGenerator
{
    /**
     * Membuat file Excel asli (.xlsx) tanpa library tambahan:
     * - Tiap kolom rapi terpisah (A-F) di semua region Excel Indonesia/Inggris.
     * - Header hijau tebal dengan border & lebar kolom nyaman.
     * - Kolom NIM & No. HP bertipe teks agar angka 0 depan tidak hilang / tidak jadi E+11.
     * - Dropdown pilihan posisi (Kiper, Anchor, Flank, Pivot) langsung di Excel.
     */
    public function generate(string $today): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive tidak tersedia.');
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'ukm_tpl_');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat file template Excel.');
        }

        $headers = ['nim', 'nama', 'angkatan', 'posisi', 'no_hp', 'tanggal_gabung'];
        $examples = [
            ['234110601010', 'Rizky Ramadhan', '2023', 'Pivot', '081234567010', $today],
            ['234110601011', 'Fajar Nugroho', '2024', 'Kiper', '081234567011', $today],
        ];

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->workbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelsXml());
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->sheetXml($headers, $examples));
        $zip->close();

        $binary = file_get_contents($tmpFile);
        @unlink($tmpFile);

        if ($binary === false) {
            throw new RuntimeException('Gagal membaca file template Excel sementara.');
        }

        return $binary;
    }

    private function esc(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Data Anggota" sheetId="1" r:id="rId1"/>'
            . '</sheets>'
            . '</workbook>';
    }

    private function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private function stylesXml(): string
    {
        // Style index:
        // 0 = default
        // 1 = header (bold white text, pitch green fill #15803D, thin border, center)
        // 2 = data text (Calibri 11, text format '@', thin border)
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/><color rgb="FF111312"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF15803D"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFCBD5D1"/></left>'
            . '<right style="thin"><color rgb="FFCBD5D1"/></right>'
            . '<top style="thin"><color rgb="FFCBD5D1"/></top>'
            . '<bottom style="thin"><color rgb="FFCBD5D1"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="3">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="49" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1" applyNumberFormat="1">'
            . '<alignment horizontal="center" vertical="center"/>'
            . '</xf>'
            . '<xf numFmtId="49" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1" applyNumberFormat="1">'
            . '<alignment vertical="center"/>'
            . '</xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    private function sheetXml(array $headers, array $examples): string
    {
        $cols = ['A', 'B', 'C', 'D', 'E', 'F'];
        $rowsXml = '';

        // Header Row (row 1)
        $rowsXml .= '<row r="1" ht="24" customHeight="1">';
        foreach ($headers as $i => $h) {
            $ref = $cols[$i] . '1';
            $rowsXml .= '<c r="' . $ref . '" t="inlineStr" s="1"><is><t>' . $this->esc($h) . '</t></is></c>';
        }
        $rowsXml .= '</row>';

        // Example Rows (rows 2..3)
        foreach ($examples as $rIdx => $row) {
            $rowNum = $rIdx + 2;
            $rowsXml .= '<row r="' . $rowNum . '" ht="20" customHeight="1">';
            foreach ($row as $cIdx => $val) {
                $ref = $cols[$cIdx] . $rowNum;
                $rowsXml .= '<c r="' . $ref . '" t="inlineStr" s="2"><is><t>' . $this->esc((string) $val) . '</t></is></c>';
            }
            $rowsXml .= '</row>';
        }

        // Empty bordered rows (rows 4..30) so user sees a clean ready-to-fill table
        for ($rowNum = 4; $rowNum <= 30; $rowNum++) {
            $rowsXml .= '<row r="' . $rowNum . '" ht="19" customHeight="1">';
            foreach ($cols as $col) {
                $rowsXml .= '<c r="' . $col . $rowNum . '" s="2"/>';
            }
            $rowsXml .= '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews>'
            . '<sheetView workbookViewId="0">'
            . '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>'
            . '</sheetView>'
            . '</sheetViews>'
            . '<cols>'
            . '<col min="1" max="1" width="18" customWidth="1"/>'
            . '<col min="2" max="2" width="26" customWidth="1"/>'
            . '<col min="3" max="3" width="12" customWidth="1"/>'
            . '<col min="4" max="4" width="14" customWidth="1"/>'
            . '<col min="5" max="5" width="18" customWidth="1"/>'
            . '<col min="6" max="6" width="18" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '<dataValidations count="1">'
            . '<dataValidation type="list" allowBlank="1" showInputMessage="1" showErrorMessage="1" sqref="D2:D100" promptTitle="Pilih Posisi" prompt="Pilih: Kiper, Anchor, Flank, atau Pivot">'
            . '<formula1>"Kiper,Anchor,Flank,Pivot"</formula1>'
            . '</dataValidation>'
            . '</dataValidations>'
            . '</worksheet>';
    }
}
