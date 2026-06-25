<?php

namespace App\Services;

use Illuminate\Support\Facades\Response;

class CsvExportService
{
    /**
     * Export data to CSV format
     *
     * @param array $headers  The CSV headers
     * @param array $data     The data to export
     * @param string $filename The name of the CSV file
     * @return \Illuminate\Http\Response
     */
    public function export(array $headers, array $data, string $filename = 'export.csv')
    {
        $csvHeaders = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($headers, $data) {
            $file = fopen('php://output', 'w');

            fputcsv($file, $headers);

            foreach ($data as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $csvHeaders);
    }
}
