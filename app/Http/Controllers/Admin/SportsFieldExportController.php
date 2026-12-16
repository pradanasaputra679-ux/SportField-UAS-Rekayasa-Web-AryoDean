<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportsField;

class SportsFieldExportController extends Controller
{
    public function export()
    {
        $sportsFields = SportsField::latest()->get();

        $filename = 'laporan-data-lapangan-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->streamDownload(function () use ($sportsFields) {

            $file = fopen('php://output', 'w');

            // Membantu Excel membaca karakter Indonesia
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'No',
                'Nama Lapangan',
                'Jenis',
                'Lokasi',
                'Kondisi',
                'Deskripsi',
            ], ';');

            foreach ($sportsFields as $index => $field) {
                fputcsv($file, [
                    $index + 1,
                    $field->nama_lapangan,
                    $field->jenis,
                    $field->lokasi,
                    $field->kondisi,
                    $field->deskripsi,
                ], ';');
            }

            fclose($file);

        }, $filename, $headers);
    }
}
