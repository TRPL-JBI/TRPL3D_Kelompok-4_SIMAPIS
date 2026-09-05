<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GrafikController;
use App\Http\Controllers\Api\IjazahController;
use App\Http\Controllers\Api\PrestasiController;
use App\Http\Controllers\Api\RaporController;
use App\Http\Controllers\Api\TahunAjaranController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {

        // ── AUTENTIKASI ──────────────────────────────────────
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/logout-all', [AuthController::class, 'logoutAll']);
        Route::put('/auth/password', [AuthController::class, 'changePassword']);

        // ── PRESTASI ─────────────────────────────────────────
        Route::post('/prestasi/extract-ocr', [PrestasiController::class, 'extractOCR']);
        Route::get('/prestasi', [PrestasiController::class, 'index']);
        Route::get('/prestasi/{id}', [PrestasiController::class, 'show']);
        Route::post('/prestasi', [PrestasiController::class, 'store']);
        Route::put('/prestasi/{id}', [PrestasiController::class, 'update']);
        Route::delete('/prestasi/{id}', [PrestasiController::class, 'destroy']);
        Route::get('/prestasi/{id}/download', [PrestasiController::class, 'download']);

        // ── IJAZAH ───────────────────────────────────────────
        Route::post('/ijazah/extract-ocr', [IjazahController::class, 'extractOCR']);
        Route::get('/ijazah', [IjazahController::class, 'index']);
        Route::get('/ijazah/{id}', [IjazahController::class, 'show']);
        Route::post('/ijazah', [IjazahController::class, 'store']);
        Route::put('/ijazah/{id}', [IjazahController::class, 'update']);
        Route::delete('/ijazah/{id}', [IjazahController::class, 'destroy']);
        Route::get('/ijazah/{id}/download', [IjazahController::class, 'download']);

        // ── RAPOR ────────────────────────────────────────────
        Route::post('/rapor/extract-ocr', [RaporController::class, 'extractOCR']);
        Route::get('/rapor', [RaporController::class, 'index']);
        Route::get('/rapor/{id}', [RaporController::class, 'show']);
        Route::post('/rapor', [RaporController::class, 'store']);
        Route::put('/rapor/{id}', [RaporController::class, 'update']);
        Route::delete('/rapor/{id}', [RaporController::class, 'destroy']);
        Route::get('/rapor/{id}/download', [RaporController::class, 'download']);

        // ── GRAFIK ───────────────────────────────────────────
        Route::get('/grafik/prestasi', [GrafikController::class, 'prestasi']);
        Route::get('/grafik/nilai', [GrafikController::class, 'nilai']);

        // ── TAHUN AJARAN ─────────────────────────────────────
        Route::get('/tahun-ajaran/active', [TahunAjaranController::class, 'active']);
        Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index']);
        Route::post('/tahun-ajaran', [TahunAjaranController::class, 'store']);
        Route::get('/tahun-ajaran/{id}/wali-kelas', [TahunAjaranController::class, 'waliKelas']);
        Route::put('/tahun-ajaran/{id}/wali-kelas', [TahunAjaranController::class, 'updateWaliKelas']);
        Route::put('/tahun-ajaran/{id}', [TahunAjaranController::class, 'update']);
        Route::delete('/tahun-ajaran/{id}', [TahunAjaranController::class, 'destroy']);
    });
});
