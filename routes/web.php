<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\IjazahController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\GrafikPrestasiController;
use App\Http\Controllers\GrafikNilaiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Semua rute di bawah ini mewajibkan pengguna untuk login (terotentikasi)
Route::middleware('auth')->group(function () {
    
    // --- RUTE PROFILE (Bawaan Laravel Starter Kit) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- RUTE MODUL PRESTASI ---
    // Rute kustom untuk OCR, download, dan cetak (harus ditaruh SEBELUM Route::resource)
    Route::post('/prestasi/extract-ocr', [PrestasiController::class, 'extractOCR'])->name('prestasi.ocr');
    Route::get('/prestasi/{id}/download', [PrestasiController::class, 'download'])->name('prestasi.download');
    Route::get('/prestasi/{id}/cetak', [PrestasiController::class, 'cetak'])->name('prestasi.cetak');
    // Otomatis mencakup: index, create, store, show, edit, update, destroy
    Route::resource('prestasi', PrestasiController::class);

    // --- RUTE MODUL IJAZAH ---
    Route::post('/ijazah/extract-ocr', [IjazahController::class, 'extractOCR'])->name('ijazah.ocr');
    Route::get('/ijazah/{id}/download', [IjazahController::class, 'download'])->name('ijazah.download');
    Route::get('/ijazah/{id}/cetak', [IjazahController::class, 'cetak'])->name('ijazah.cetak');
    Route::resource('ijazah', IjazahController::class);

    // --- RUTE MODUL RAPOR ---
    Route::post('/rapor/extract-ocr', [RaporController::class, 'extractOCR'])->name('rapor.ocr');
    Route::get('/rapor/{id}/download', [RaporController::class, 'download'])->name('rapor.download');
    Route::get('/rapor/{id}/cetak', [RaporController::class, 'cetak'])->name('rapor.cetak');
    Route::resource('rapor', RaporController::class);

    // --- RUTE MODUL MONITORING (GRAFIK UNTUK KEPALA SEKOLAH) ---
    Route::get('/monitoring/prestasi', [GrafikPrestasiController::class, 'IndexNilai'])->name('monitoring.prestasi');
    Route::get('/monitoring/nilai', [GrafikNilaiController::class, 'IndexNilai'])->name('monitoring.nilai');

});

require __DIR__.'/auth.php';