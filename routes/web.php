<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\TopsisController;
use App\Http\Controllers\HasilController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    if (session()->has('id_user')) {
        return redirect()->route('dashboard');
    }

    return app(AuthController::class)->showLogin();
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::middleware(['admin'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // mitra routes
    Route::get('/mitra', [MitraController::class, 'index'])
        ->name('mitra.index');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/mitra/create', [MitraController::class, 'create'])
        ->name('mitra.create');

    Route::post('/mitra', [MitraController::class, 'store'])
        ->name('mitra.store');

    Route::get('/mitra/{id}/edit', [MitraController::class, 'edit'])
        ->name('mitra.edit');

    Route::put('/mitra/{id}', [MitraController::class, 'update'])
        ->name('mitra.update');

    Route::delete('/mitra/{id}', [MitraController::class, 'destroy'])
        ->name('mitra.destroy');

    // kriteria routes
    Route::get('/kriteria', [KriteriaController::class, 'index'])
        ->name('kriteria.index');

    Route::get('/kriteria/create', [KriteriaController::class, 'create'])
        ->name('kriteria.create');

    Route::post('/kriteria', [KriteriaController::class, 'store'])
        ->name('kriteria.store');

    Route::get('/kriteria/{id}/edit', [KriteriaController::class, 'edit'])
        ->name('kriteria.edit');

    Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])
        ->name('kriteria.update');

    Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroy'])
        ->name('kriteria.destroy');

    // periode routes
    Route::get('/periode', [PeriodeController::class, 'index'])
        ->name('periode.index');

    Route::get('/periode/create', [PeriodeController::class, 'create'])
        ->name('periode.create');

    Route::post('/periode', [PeriodeController::class, 'store'])
        ->name('periode.store');

    Route::get('/periode/{id}/edit', [PeriodeController::class, 'edit'])
        ->name('periode.edit');

    Route::put('/periode/{id}', [PeriodeController::class, 'update'])
        ->name('periode.update');

    Route::delete('/periode/{id}', [PeriodeController::class, 'destroy'])
        ->name('periode.destroy');

    // penilaian routes
    // Data Penilaian
    Route::get('/penilaian', [PenilaianController::class, 'index'])
        ->name('penilaian.index');

    Route::get('/penilaian/{id}/edit', [PenilaianController::class, 'edit'])
        ->name('penilaian.edit');

    Route::put('/penilaian/{id}', [PenilaianController::class, 'update'])
        ->name('penilaian.update');

    // Perhitungan TOPSIS
    Route::get('/topsis', [TopsisController::class, 'index'])
        ->name('topsis.index');

    Route::post('/topsis/simpan', [TopsisController::class, 'simpan'])
        ->name('topsis.simpan');

    // Hasil Perangkingan
    Route::get('/hasil', [HasilController::class, 'index'])
        ->name('hasil.index');

    Route::get('/hasil/export-pdf', [HasilController::class, 'exportPdf'])
        ->name('hasil.exportPdf');

    Route::get('/hasil/export-excel', [HasilController::class, 'exportExcel'])
        ->name('hasil.exportExcel');
});
