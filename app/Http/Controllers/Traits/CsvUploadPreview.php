<?php

namespace App\Http\Controllers\Traits;

use Illuminate\Http\UploadedFile;

trait CsvUploadPreview
{
    protected function parseCsvFile(UploadedFile $file, int $maxRows = 100): array
    {
        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            return [];
        }

        $rows = [];
        $header = null;

        while (($line = fgetcsv($handle, 0, ',')) !== false) {
            if ($header === null) {
                $header = array_map(fn ($column) => trim($column), $line);

                continue;
            }

            if (count($rows) >= $maxRows) {
                break;
            }

            $row = [];
            foreach ($header as $index => $column) {
                $row[$column] = $line[$index] ?? null;
            }

            $rows[] = $row;
        }

        fclose($handle);

        return [
            'header' => $header ?? [],
            'rows' => $rows,
        ];
    }
}
