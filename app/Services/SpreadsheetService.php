<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SpreadsheetService
{
    /** Stream an .xlsx file with a bold header row. */
    public function download(string $filename, array $headers, array $rows, string $title = 'Report'): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(mb_substr($title, 0, 31));
        $sheet->fromArray($headers, null, 'A1');
        if ($rows) {
            $sheet->fromArray(array_map('array_values', $rows), null, 'A2');
        }

        $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(max(count($headers), 1));
        $sheet->getStyle("A1:{$lastColumn}1")->getFont()->setBold(true);
        foreach (range(1, count($headers)) as $i) {
            $sheet->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    /** Read the first sheet of an .xlsx/.xls/.csv file into associative rows keyed by the header row. */
    public function readAssoc(string $path): array
    {
        $rows = IOFactory::load($path)->getActiveSheet()->toArray(null, true, true, false);
        if (count($rows) < 2) {
            return [];
        }
        $headers = array_map(fn ($h) => strtolower(trim(str_replace(' ', '_', (string) $h))), array_shift($rows));

        return collect($rows)
            ->filter(fn ($r) => collect($r)->filter(fn ($v) => trim((string) $v) !== '')->isNotEmpty())
            ->map(fn ($r) => array_combine($headers, array_pad(array_slice($r, 0, count($headers)), count($headers), null)))
            ->values()->all();
    }
}
