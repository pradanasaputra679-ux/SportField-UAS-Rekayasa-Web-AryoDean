<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportsField;
use Barryvdh\DomPDF\Facade\Pdf;

class SportsFieldPdfController extends Controller
{
    public function export()
    {
        $sportsFields = SportsField::latest()->get();

        $pdf = Pdf::loadView('admin.sports_fields.pdf', [
            'sportsFields' => $sportsFields,
            'tanggalCetak' => now()->translatedFormat('d F Y'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-lapangan.pdf');
    }
}