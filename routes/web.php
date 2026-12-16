
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\SportsFieldController;
use App\Http\Controllers\Admin\SportsFieldPdfController;
use App\Http\Controllers\Admin\SportsFieldExportController;
use App\Models\SportsField;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('portfolio');
})->name('portfolio');

// Halaman Login
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

// Proses Login
Route::post('/login', [AuthController::class, 'authenticate'])
    ->name('login.process');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::prefix('admin')->name('admin.')->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {

            $totalLapangan = SportsField::count();

            $lapanganBaik = SportsField::where('kondisi', 'Baik')->count();

            $lapanganPerbaikan = SportsField::where('kondisi', 'Perlu Perbaikan')->count();

            $lapanganRusak = SportsField::where('kondisi', 'Rusak')->count();

            $lapanganTerbaru = SportsField::latest()
                ->take(5)
                ->get();

            $lapanganPerJenis = SportsField::selectRaw('jenis, COUNT(*) as total')
                ->groupBy('jenis')
                ->orderBy('jenis')
                ->get();

            return view('admin.dashboard', compact(
                'totalLapangan',
                'lapanganBaik',
                'lapanganPerbaikan',
                'lapanganRusak',
                'lapanganTerbaru',
                'lapanganPerJenis'
            ));

        })->name('dashboard');


        // Export PDF
        Route::get('/sports-fields/pdf', [
            SportsFieldPdfController::class,
            'export'
        ])->name('sports-fields.pdf');


        // Export CSV / Excel
        Route::get('/sports-fields/export', [
            SportsFieldExportController::class,
            'export'
        ])->name('sports-fields.export');


        // CRUD Data Lapangan
        Route::resource('sports-fields', SportsFieldController::class)
            ->parameters([
                'sports-fields' => 'sportsField'
            ]);

    });

});
