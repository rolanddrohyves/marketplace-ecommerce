<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Writer\Word2007;
use Symfony\Component\HttpFoundation\StreamedResponse;

abstract class Controller
{
    protected function exportData(iterable $rows, array $columns, string $filenameBase, string $format = 'csv'): StreamedResponse
    {
        $format = strtolower($format);
        $allowed = ['csv', 'excel', 'word', 'pdf'];
        if (!in_array($format, $allowed, true)) {
            $format = 'csv';
        }

        $rows = collect($rows)->all();

        return match ($format) {
            'excel' => $this->downloadExcel($rows, $columns, $filenameBase),
            'word' => $this->downloadWord($rows, $columns, $filenameBase),
            'pdf' => $this->downloadPdf($rows, $columns, $filenameBase),
            default => $this->downloadCsv($rows, $columns, $filenameBase),
        };
    }

    protected function downloadCsv(array $rows, array $columns, string $filenameBase): StreamedResponse
    {
        $filename = $this->sanitizeFileName($filenameBase) . '.csv';

        return response()->streamDownload(function () use ($rows, $columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, array_values($columns), ';');

            foreach ($rows as $row) {
                $record = [];
                foreach (array_keys($columns) as $key) {
                    $record[] = $this->normalizeExportValue(data_get($row, $key, ''));
                }
                fputcsv($handle, $record, ';');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    protected function downloadExcel(array $rows, array $columns, string $filenameBase): StreamedResponse
    {
        $filename = $this->sanitizeFileName($filenameBase) . '.xlsx';

        if (!class_exists(Spreadsheet::class) || !class_exists(Xlsx::class) || !extension_loaded('zip')) {
            return $this->downloadCsv($rows, $columns, $filenameBase);
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Export');

        $headerRow = 1;
        $colIndex = 1;
        foreach (array_values($columns) as $label) {
            $sheet->setCellValueByColumnAndRow($colIndex++, $headerRow, $label);
        }

        $style = $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1');
        $style->getFont()->setBold(true);
        $style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFE2E8F0');

        $rowIndex = 2;
        foreach ($rows as $row) {
            $colIndex = 1;
            foreach (array_keys($columns) as $key) {
                $sheet->setCellValueByColumnAndRow($colIndex++, $rowIndex, $this->normalizeExportValue(data_get($row, $key, '')));
            }
            $rowIndex++;
        }

        foreach (range('A', $sheet->getHighestColumn()) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    protected function downloadWord(array $rows, array $columns, string $filenameBase): StreamedResponse
    {
        if (class_exists(PhpWord::class) && class_exists(Word2007::class) && extension_loaded('zip')) {
            $filename = $this->sanitizeFileName($filenameBase) . '.docx';
            $phpWord = new PhpWord();
            $section = $phpWord->addSection();
            $section->addText('Rapport d\'export', ['bold' => true, 'size' => 18], ['spaceAfter' => 240]);
            $section->addText('Généré le ' . $this->formatExportDate(now()), ['size' => 10], ['spaceAfter' => 200]);

            $table = $section->addTable([
                'borderSize' => 6,
                'borderColor' => 'C0C0C0',
                'cellMargin' => 80,
                'alignment' => 'left',
            ]);

            $table->addRow();
            foreach (array_values($columns) as $label) {
                $cell = $table->addCell(2600);
                $cell->addText($label, ['bold' => true, 'size' => 10]);
            }

            foreach ($rows as $row) {
                $table->addRow();
                foreach (array_keys($columns) as $key) {
                    $value = $this->normalizeExportValue(data_get($row, $key, ''));
                    $table->addCell(2600)->addText($value, ['size' => 9]);
                }
            }

            $writer = new Word2007($phpWord);

            return response()->streamDownload(function () use ($writer) {
                $writer->save('php://output');
            }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']);
        }

        $filename = $this->sanitizeFileName($filenameBase) . '.doc';
        $html = $this->buildHtmlTable($rows, $columns, 'Rapport d\'export', 'Microsoft Word');

        return response()->streamDownload(function () use ($html) {
            echo $html;
        }, $filename, ['Content-Type' => 'application/msword; charset=UTF-8']);
    }

    protected function downloadPdf(array $rows, array $columns, string $filenameBase): StreamedResponse
    {
        $filename = $this->sanitizeFileName($filenameBase) . '.pdf';

        if (!class_exists(Dompdf::class)) {
            return $this->downloadCsv($rows, $columns, $filenameBase);
        }

        $html = $this->buildHtmlTable($rows, $columns, 'Rapport d\'export', 'PDF');
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response()->streamDownload(function () use ($dompdf) {
            echo $dompdf->output();
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    protected function buildHtmlTable(array $rows, array $columns, string $title, string $context): string
    {
        $headerCells = implode('', array_map(fn ($label) => '<th>' . e($label) . '</th>', array_values($columns)));

        $bodyRows = [];
        foreach ($rows as $row) {
            $cells = [];
            foreach (array_keys($columns) as $key) {
                $cells[] = '<td>' . e($this->normalizeExportValue(data_get($row, $key, ''))) . '</td>';
            }
            $bodyRows[] = '<tr>' . implode('', $cells) . '</tr>';
        }

        $body = !empty($bodyRows) ? implode('', $bodyRows) : '<tr><td colspan="' . count($columns) . '">Aucune donnée disponible.</td></tr>';

        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{$title}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #0f172a; margin: 24px; }
        h1 { font-size: 26px; margin-bottom: 12px; }
        .meta { color: #475569; font-size: 12px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; vertical-align: top; }
        th { background: #e2e8f0; font-weight: 700; }
        tr:nth-child(even) td { background: #f8fafc; }
    </style>
</head>
<body>
    <h1>{$title}</h1>
    <div class="meta">Généré le {$this->formatExportDate(now())} · {$context}</div>
    <table>
        <thead>
            <tr>{$headerCells}</tr>
        </thead>
        <tbody>
            {$body}
        </tbody>
    </table>
</body>
</html>
HTML;
    }

    protected function sanitizeFileName(string $value): string
    {
        return preg_replace('/[^A-Za-z0-9_.-]+/', '-', $value) ?: 'export';
    }

    protected function formatExportDate($date): string
    {
        return $date instanceof \DateTimeInterface ? $date->format('d/m/Y H:i') : now()->format('d/m/Y H:i');
    }

    protected function normalizeExportValue(mixed $value): string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('d/m/Y H:i');
        }

        if (is_array($value)) {
            return implode(', ', array_filter(array_map(fn ($item) => is_scalar($item) ? (string) $item : '', $value)));
        }

        if (is_bool($value)) {
            return $value ? 'Oui' : 'Non';
        }

        if ($value === null) {
            return '';
        }

        return trim((string) $value);
    }
}