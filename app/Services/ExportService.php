<?php
declare(strict_types=1);

namespace App\Services;

class ExportService
{
    public static function downloadCsv(string $filename, array $headers, array $rows): never
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        // BOM UTF-8 para compatibilidade com Microsoft Excel
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, $headers, ';');
        foreach ($rows as $row) {
            fputcsv($out, array_map(static fn($v) => (string) ($v ?? ''), $row), ';');
        }
        fclose($out);
        exit;
    }

    public static function downloadExcel(string $filename, string $sheetName, array $headers, array $rows): never
    {
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.xls"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $xmlEsc = static fn(mixed $val): string => htmlspecialchars((string) ($val ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<?mso-application progid="Excel.Sheet"?>' . "\n";
        echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">' . "\n";
        echo '<Styles><Style ss:ID="hdr"><Font ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#141418" ss:Pattern="Solid"/></Style></Styles>' . "\n";
        echo '<Worksheet ss:Name="' . $xmlEsc(substr($sheetName, 0, 31)) . '"><Table>' . "\n";

        echo '<Row>';
        foreach ($headers as $h) {
            echo '<Cell ss:StyleID="hdr"><Data ss:Type="String">' . $xmlEsc($h) . '</Data></Cell>';
        }
        echo "</Row>\n";

        foreach ($rows as $row) {
            echo '<Row>';
            foreach ($row as $cell) {
                $type = (is_int($cell) || is_float($cell)) ? 'Number' : 'String';
                echo '<Cell><Data ss:Type="' . $type . '">' . $xmlEsc($cell) . '</Data></Cell>';
            }
            echo "</Row>\n";
        }

        echo '</Table></Worksheet></Workbook>';
        exit;
    }
}
