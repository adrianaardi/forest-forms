<?php

namespace App\Support;


/**
 * Tiny .xlsx writer with no Composer dependency and no PHP extension needed
 * (the zip container is written by SimpleZipWriter).
 *
 * - Every cell is written as text (inline string). Excel never runs text as a
 *   formula, so values that start with "=" or "+" are safe, and phone numbers
 *   keep their leading zeros.
 * - Header row is bold white on forest green, frozen, with filter buttons.
 * - Rows are streamed to a temp file, so large exports do not fill memory.
 *
 * Usage:
 *   $path = SimpleXlsx::build('Aduan ICT', $headers, $rowsIterable, $widths);
 *   return response()->download($path, 'file.xlsx')->deleteFileAfterSend(true);
 */
class SimpleXlsx
{
    /**
     * @param  string[]  $headers
     * @param  iterable<array<int, scalar|null>>  $rows  each row has one value per header
     * @param  int[]     $widths   optional column widths (characters), one per header
     * @return string    path of the finished .xlsx (a temp file the caller should delete)
     */
    public static function build(string $sheetName, array $headers, iterable $rows, array $widths = []): string
    {
        $colCount = count($headers);
        $sheetFile = tempnam(sys_get_temp_dir(), 'xlsx_sheet_');
        $zipFile   = tempnam(sys_get_temp_dir(), 'xlsx_zip_');

        $fh = fopen($sheetFile, 'wb');
        fwrite($fh, '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0">'
            . '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>'
            . '</sheetView></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/>');

        if ($widths) {
            fwrite($fh, '<cols>');
            foreach ($widths as $i => $w) {
                $n = $i + 1;
                fwrite($fh, '<col min="' . $n . '" max="' . $n . '" width="' . (float) $w . '" customWidth="1"/>');
            }
            fwrite($fh, '</cols>');
        }

        fwrite($fh, '<sheetData>');
        fwrite($fh, self::row(1, $headers, 1));

        $rowNumber = 1;
        foreach ($rows as $row) {
            $rowNumber++;
            fwrite($fh, self::row($rowNumber, array_values($row), 0));
        }

        fwrite($fh, '</sheetData>');
        fwrite($fh, '<autoFilter ref="A1:' . self::column($colCount) . max(1, $rowNumber) . '"/>');
        fwrite($fh, '</worksheet>');
        fclose($fh);

        $zip = new SimpleZipWriter($zipFile);

        $zip->addFromString('[Content_Types].xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>');

        $zip->addFromString('_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/workbook.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . self::escape(self::sheetTitle($sheetName)) . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>');

        // Style 0 = normal, style 1 = bold white text on forest green
        $zip->addFromString('xl/styles.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0D3C26"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="49" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
            . '<xf numFmtId="49" fontId="1" fillId="2" borderId="0" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>');

        $zip->addFile($sheetFile, 'xl/worksheets/sheet1.xml');
        $zip->close();
        @unlink($sheetFile);

        return $zipFile;
    }

    private static function row(int $number, array $values, int $style): string
    {
        $xml = '<row r="' . $number . '">';
        foreach ($values as $i => $value) {
            $text = self::clean($value);
            $ref  = self::column($i + 1) . $number;
            if ($text === '') {
                $xml .= '<c r="' . $ref . '" s="' . $style . '"/>';
            } else {
                $xml .= '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
                    . self::escape($text) . '</t></is></c>';
            }
        }
        return $xml . '</row>';
    }

    /** 1 => A, 27 => AA */
    private static function column(int $n): string
    {
        $s = '';
        while ($n > 0) {
            $n--;
            $s = chr(65 + ($n % 26)) . $s;
            $n = intdiv($n, 26);
        }
        return $s;
    }

    /** Text only, no characters XML cannot hold, and Excel's 32,767 character cell limit */
    private static function clean($value): string
    {
        $text = (string) ($value ?? '');
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $text) ?? '';
        return mb_substr($text, 0, 32000);
    }

    private static function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /** Sheet names: max 31 characters, none of : \ / ? * [ ] */
    private static function sheetTitle(string $name): string
    {
        $name = trim(str_replace([':', '\\', '/', '?', '*', '[', ']'], ' ', $name));
        return mb_substr($name !== '' ? $name : 'Sheet1', 0, 31);
    }
}
