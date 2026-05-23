<?php

use App\Http\Controllers\ArsipController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::inertia('kategori', 'Cakra/Kategori')->name('kategori.index');

    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export/csv', [LaporanController::class, 'exportCsv'])->name('laporan.export.csv');
    Route::get('laporan/export/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');

    Route::get('arsip', [ArsipController::class, 'index'])->name('arsip.index');
    Route::get('arsip/create', [ArsipController::class, 'create'])->name('arsip.create');
    Route::post('arsip', [ArsipController::class, 'store'])->name('arsip.store');
    Route::get('arsip/{arsip}', [ArsipController::class, 'show'])->name('arsip.show');
    Route::get('arsip/{arsip}/download', [ArsipController::class, 'download'])->name('arsip.download');
    Route::delete('arsip/{arsip}', [ArsipController::class, 'destroy'])->name('arsip.destroy');

    Route::resource('petugas', PetugasController::class)->except(['show'])->parameters(['petugas' => 'petugas']);
});

require __DIR__.'/settings.php';
