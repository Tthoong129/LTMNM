<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelExporter
{
    /**
     * Xuất file Excel (.xls HTML Spreadsheet) có định dạng bảng, màu sắc,
     * căn lề số tiền và độ rộng cột rõ ràng, mở trực tiếp trên Excel/WPS/Sheets.
     *
     * @param  string  $filename  Tên file không cần đuôi .xls (tự thêm .xls)
     * @param  string  $title     Tiêu đề lớn đầu trang
     * @param  string  $subtitle  Dòng mô tả kỳ báo cáo / ngày xuất
     * @param  array<int, array{label:string, align?:string, width?:int}>  $columns
     * @param  array<int, array<int, string|int|float>>  $rows
     * @param  array<int, string|int|float>|null  $summaryRow
     */
    public static function download(
        string $filename,
        string $title,
        string $subtitle,
        array $columns,
        array $rows,
        ?array $summaryRow = null
    ): StreamedResponse {
        $safeName = preg_replace('/\.(csv|xls|xlsx)$/i', '', $filename) . '.xls';

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$safeName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $colCount = max(1, count($columns));

        $callback = function () use ($title, $subtitle, $columns, $rows, $summaryRow, $colCount) {
            echo "\xEF\xBB\xBF";
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">';
            echo '<style>
                body { font-family: "Segoe UI", Arial, sans-serif; color: #1e293b; font-size: 11pt; }
                table { border-collapse: collapse; width: 100%; }
                .co-name { font-size: 10pt; font-weight: bold; color: #4f46e5; text-align: left; border: none; padding: 4px 6px; }
                .doc-title { font-size: 15pt; font-weight: bold; color: #0f172a; text-align: left; border: none; padding: 6px 6px 2px 6px; }
                .doc-sub { font-size: 10pt; font-style: italic; color: #475569; text-align: left; border: none; padding: 2px 6px 12px 6px; }
                th { background-color: #4f46e5; color: #ffffff; font-weight: bold; border: 1px solid #3730a3; padding: 8px 10px; text-align: center; vertical-align: middle; font-size: 10.5pt; }
                td { border: 1px solid #cbd5e1; padding: 6px 10px; vertical-align: middle; font-size: 10pt; }
                tr.even td { background-color: #f8fafc; }
                tr.odd td { background-color: #ffffff; }
                tr.summary td { background-color: #eef2ff; color: #1e1b4b; font-weight: bold; border-top: 2px solid #4f46e5; padding: 8px 10px; }
                .text { mso-number-format: "\@"; }
                .num { mso-number-format: "#,##0"; }
            </style></head><body>';

            echo '<table>';
            echo '<tr><td colspan="' . $colCount . '" class="co-name">CÔNG TY CỔ PHẦN CÔNG NGHỆ HRPRO • HỆ THỐNG QUẢN LÝ NHÂN SỰ</td></tr>';
            echo '<tr><td colspan="' . $colCount . '" class="doc-title">' . e($title) . '</td></tr>';
            echo '<tr><td colspan="' . $colCount . '" class="doc-sub">' . e($subtitle) . '</td></tr>';

            echo '<tr>';
            foreach ($columns as $col) {
                $widthStyle = isset($col['width']) ? ' style="width:' . (int) $col['width'] . 'px;"' : '';
                echo '<th' . $widthStyle . '>' . e($col['label']) . '</th>';
            }
            echo '</tr>';

            foreach ($rows as $rowIdx => $row) {
                $cls = ($rowIdx % 2 === 0) ? 'odd' : 'even';
                echo '<tr class="' . $cls . '">';
                foreach ($columns as $cIdx => $col) {
                    $val = $row[$cIdx] ?? '';
                    $align = $col['align'] ?? 'left';
                    $typeClass = ($col['type'] ?? '') === 'num' ? 'num' : (($col['type'] ?? '') === 'text' ? 'text' : '');
                    echo '<td class="' . $typeClass . '" style="text-align:' . $align . ';">' . e((string) $val) . '</td>';
                }
                echo '</tr>';
            }

            if ($summaryRow !== null) {
                echo '<tr class="summary">';
                foreach ($columns as $cIdx => $col) {
                    $val = $summaryRow[$cIdx] ?? '';
                    $align = $col['align'] ?? 'left';
                    $typeClass = ($col['type'] ?? '') === 'num' ? 'num' : '';
                    echo '<td class="' . $typeClass . '" style="text-align:' . $align . ';">' . e((string) $val) . '</td>';
                }
                echo '</tr>';
            }

            echo '</table></body></html>';
        };

        return response()->stream($callback, 200, $headers);
    }
}
