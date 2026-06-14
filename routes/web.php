<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\IjazahController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\GrafikPrestasiController;
use App\Http\Controllers\GrafikNilaiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ═══════════════════════════════════════════════════════════
// ROOT — redirect sesuai kondisi (sudah login atau belum)
// ═══════════════════════════════════════════════════════════
Route::get('/', function () {
    if (Auth::check()) {
        // Sudah login → redirect ke beranda sesuai role
        return match (Auth::user()->role) {
            'admin'          => redirect()->route('admin.dashboard'),
            'guru'           => redirect()->route('guru.dashboard'),
            'siswa'          => redirect()->route('siswa.dashboard'),
            'kepala sekolah' => redirect()->route('kepsek.dashboard'),
            default          => redirect()->route('login'),
        };
    }
    // Belum login → ke halaman login
    return redirect()->route('login');
});

// ═══════════════════════════════════════════════════════════
// GUEST ROUTES
// ═══════════════════════════════════════════════════════════
Route::middleware('guest')->group(function () {

    Route::get('/login',  [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    // Forgot Password
    Route::get('/forgot-password',
        [ForgotPasswordController::class, 'showLinkRequestForm']
    )->name('password.request');

    Route::post('/forgot-password',
        [ForgotPasswordController::class, 'sendResetLinkEmail']
    )->name('password.email');

    // Notifikasi cek email
    Route::get('/verify-email', function () {
        return view('auth.verify-email');
    })->name('password.verify_notice');

    // Reset Password
    Route::get('/reset-password/{token}',
        [ResetPasswordController::class, 'showResetForm']
    )->name('password.reset');

    Route::post('/reset-password',
        [ResetPasswordController::class, 'reset']
    )->name('password.reset.update');
});

// ═══════════════════════════════════════════════════════════
// LOGOUT
// ═══════════════════════════════════════════════════════════
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// ═══════════════════════════════════════════════════════════
// AUTHENTICATED ROUTES
// ═══════════════════════════════════════════════════════════
Route::middleware('auth')->group(function () {

    // ── BERANDA PER ROLE ───────────────────────────────────
    Route::get('/admin/dashboard', function () {
        return view('beranda.admin');
    })->middleware('role:admin')->name('admin.dashboard');

    Route::get('/guru/dashboard', function () {
        return view('beranda.guru');
    })->middleware('role:guru')->name('guru.dashboard');

    Route::get('/siswa/dashboard', function () {
        return view('beranda.siswa');
    })->middleware('role:siswa')->name('siswa.dashboard');

    Route::get('/kepsek/dashboard', function () {
        return view('beranda.kepsek');
    })->middleware('role:kepala sekolah')->name('kepsek.dashboard');

    // ── PROFILE ────────────────────────────────────────────
    Route::get('/profil',       [ProfileController::class, 'show'])->name('profil');
    Route::patch('/profil',     [ProfileController::class, 'update'])->name('profil.update');

    Route::get('/profile',      [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',    [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',   [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── PASSWORD (dipindah dari auth.php yang tidak diload) ─
    Route::put('/password', [\App\Http\Controllers\Auth\PasswordController::class, 'update'])->name('password.update');

    // ── KELOLA AKUN (admin only) ───────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index'])->name('tahun-ajaran.index');
        Route::get('/tahun-ajaran/create', [TahunAjaranController::class, 'create'])->name('tahun-ajaran.create');
        Route::post('/tahun-ajaran', [TahunAjaranController::class, 'store'])->name('tahun-ajaran.store');
        Route::get('/tahun-ajaran/{id}/edit', [TahunAjaranController::class, 'edit'])->name('tahun-ajaran.edit');
        Route::put('/tahun-ajaran/{id}', [TahunAjaranController::class, 'update'])->name('tahun-ajaran.update');
        Route::delete('/tahun-ajaran/{id}', [TahunAjaranController::class, 'destroy'])->name('tahun-ajaran.destroy');

        // ── WAF MONITORING ─────────────────────────────────
        Route::get('/waf',        [\App\Http\Controllers\Admin\WafController::class, 'index'])->name('waf.index');
        Route::get('/waf/{id}',   [\App\Http\Controllers\Admin\WafController::class, 'show'])->name('waf.show');
        Route::delete('/waf/{id}',[\App\Http\Controllers\Admin\WafController::class, 'destroy'])->name('waf.destroy');
        Route::delete('/waf-clear',[\App\Http\Controllers\Admin\WafController::class, 'clear'])->name('waf.clear');
        // Redirect old /tahun-ajaran/wali-kelas (no ID) to index (before {id} routes)
        Route::get('/tahun-ajaran/wali-kelas', fn() => redirect()->route('tahun-ajaran.index'));
        Route::get('/tahun-ajaran/{id}/wali-kelas', [TahunAjaranController::class, 'waliKelas'])->name('tahun-ajaran.wali-kelas');
        Route::post('/tahun-ajaran/{id}/wali-kelas', [TahunAjaranController::class, 'updateWaliKelas'])->name('tahun-ajaran.wali-kelas.update');
    });

    // ── PRESTASI ───────────────────────────────────────────
    Route::post('/prestasi/extract-ocr', [PrestasiController::class, 'extractOCR'])->name('prestasi.ocr');
    Route::get('/prestasi/{id}/download', [PrestasiController::class, 'download'])->name('prestasi.download');
    Route::get('/prestasi/{id}/cetak',    [PrestasiController::class, 'cetak'])->name('prestasi.cetak');
    Route::get('/prestasi/{id}/file',     [PrestasiController::class, 'file'])->name('prestasi.file');
    Route::get('/prestasi/upload/{siswaId}', [PrestasiController::class, 'upload'])->name('prestasi.upload');
    Route::resource('prestasi', PrestasiController::class)->except(['upload']);

    // ── IJAZAH ─────────────────────────────────────────────
    Route::post('/ijazah/extract-ocr', [IjazahController::class, 'extractOCR'])->name('ijazah.ocr');
    Route::get('/ijazah/{id}/download', [IjazahController::class, 'download'])->name('ijazah.download');
    Route::get('/ijazah/{id}/cetak',    [IjazahController::class, 'cetak'])->name('ijazah.cetak');
    Route::get('/ijazah/{id}/file',     [IjazahController::class, 'file'])->name('ijazah.file');
    Route::get('/ijazah/upload/{siswaId}', [IjazahController::class, 'upload'])->name('ijazah.upload');
    Route::resource('ijazah', IjazahController::class)->except(['upload']);

    // ── TEMP FILE — pratinjau gambar sementara saat konfirmasi ──
    Route::get('/temp/{filename}', function ($filename) {
        $filename = basename($filename);
        if (!preg_match('/^[a-zA-Z0-9_.\-]+$/', $filename)) {
            abort(404);
        }
        $path = \Illuminate\Support\Facades\Storage::disk('local')->path('temp/' . $filename);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->file($path);
    })->name('temp.file');

    // ── RAPOR ──────────────────────────────────────────────
    Route::post('/rapor/extract-ocr', [RaporController::class, 'extractOCR'])->name('rapor.ocr');
    Route::get('/rapor/{id}/download', [RaporController::class, 'download'])->name('rapor.download');
    Route::get('/rapor/{id}/cetak',    [RaporController::class, 'cetak'])->name('rapor.cetak');
    Route::get('/rapor/{id}/file',     [RaporController::class, 'file'])->name('rapor.file');
    Route::get('/rapor/upload/{siswaId}', [RaporController::class, 'upload'])->name('rapor.upload');
    Route::resource('rapor', RaporController::class)->except(['upload']);

    // ── MONITORING (kepala sekolah) ────────────────────────
    Route::middleware('role:kepala sekolah')->group(function () {
        Route::get('/monitoring/prestasi', [GrafikPrestasiController::class, 'IndexNilai'])->name('monitoring.prestasi');
        Route::get('/monitoring/nilai',    [GrafikNilaiController::class, 'IndexNilai'])->name('monitoring.nilai');
    });
});