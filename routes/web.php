<?php

use App\Http\Controllers\Admin\WafController;
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CatatanWaliKelasController;
use App\Http\Controllers\CetakRaporController;
use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\GrafikNilaiController;
use App\Http\Controllers\GrafikPrestasiController;
use App\Http\Controllers\IjazahController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\NilaiEkstrakurikulerController;
use App\Http\Controllers\NilaiPengetahuanController;
use App\Http\Controllers\NilaiRaporController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\RaporKelasController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\TemplateRaporController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// ═══════════════════════════════════════════════════════════
// ROOT — redirect sesuai kondisi (sudah login atau belum)
// ═══════════════════════════════════════════════════════════
Route::get('/', function () {
    if (Auth::check()) {
        // Sudah login → redirect ke beranda sesuai role
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'guru' => redirect()->route('guru.dashboard'),
            'siswa' => redirect()->route('siswa.dashboard'),
            'kepala sekolah' => redirect()->route('kepsek.dashboard'),
            default => redirect()->route('login'),
        };
    }

    // Belum login → ke halaman login
    return redirect()->route('login');
});

// ═══════════════════════════════════════════════════════════
// GUEST ROUTES
// ═══════════════════════════════════════════════════════════
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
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

    Route::get('/kepala-sekolah/dashboard', function () {
        return view('beranda.kepsek');
    })->middleware('role:kepala sekolah')->name('kepsek.dashboard');

    // ── PROFILE ────────────────────────────────────────────
    Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profil.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── PASSWORD (dipindah dari auth.php yang tidak diload) ─
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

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
        Route::get('/waf', [WafController::class, 'index'])->name('waf.index');
        Route::get('/waf/{id}', [WafController::class, 'show'])->name('waf.show');
        Route::delete('/waf/{id}', [WafController::class, 'destroy'])->name('waf.destroy');
        Route::delete('/waf-clear', [WafController::class, 'clear'])->name('waf.clear');
        // Redirect old /tahun-ajaran/wali-kelas (no ID) to index (before {id} routes)
        Route::get('/tahun-ajaran/wali-kelas', fn () => redirect()->route('tahun-ajaran.index'));
        Route::get('/tahun-ajaran/{id}/wali-kelas', [TahunAjaranController::class, 'waliKelas'])->name('tahun-ajaran.wali-kelas');
        Route::post('/tahun-ajaran/{id}/wali-kelas', [TahunAjaranController::class, 'updateWaliKelas'])->name('tahun-ajaran.wali-kelas.update');

        // ── TEMPLATE RAPOR (admin only) ─────────────────────
        Route::get('/template-rapor', [TemplateRaporController::class, 'index'])->name('template-rapor.index');
        Route::get('/template-rapor/create', [TemplateRaporController::class, 'create'])->name('template-rapor.create');
        Route::post('/template-rapor', [TemplateRaporController::class, 'store'])->name('template-rapor.store');
        Route::get('/template-rapor/{id}/edit', [TemplateRaporController::class, 'edit'])->name('template-rapor.edit');
        Route::put('/template-rapor/{id}', [TemplateRaporController::class, 'update'])->name('template-rapor.update');
        Route::post('/template-rapor/{id}/aktifkan', [TemplateRaporController::class, 'aktifkan'])->name('template-rapor.aktifkan');
        Route::delete('/template-rapor/{id}', [TemplateRaporController::class, 'destroy'])->name('template-rapor.destroy');

        // ── MATA PELAJARAN (admin only) ─────────────────────
        Route::get('/mata-pelajaran', [MataPelajaranController::class, 'index'])->name('mata-pelajaran.index');
        Route::get('/mata-pelajaran/create', [MataPelajaranController::class, 'create'])->name('mata-pelajaran.create');
        Route::post('/mata-pelajaran', [MataPelajaranController::class, 'store'])->name('mata-pelajaran.store');
        Route::get('/mata-pelajaran/{id}/edit', [MataPelajaranController::class, 'edit'])->name('mata-pelajaran.edit');
        Route::put('/mata-pelajaran/{id}', [MataPelajaranController::class, 'update'])->name('mata-pelajaran.update');
        Route::get('/mata-pelajaran/{id}/toggle', [MataPelajaranController::class, 'toggle'])->name('mata-pelajaran.toggle');
        Route::delete('/mata-pelajaran/{id}', [MataPelajaranController::class, 'destroy'])->name('mata-pelajaran.destroy');

        // ── EKSTRAKURIKULER (admin only, master data) ───────
        Route::get('/ekstrakurikuler', [EkstrakurikulerController::class, 'index'])->name('ekstrakurikuler.index');
        Route::get('/ekstrakurikuler/create', [EkstrakurikulerController::class, 'create'])->name('ekstrakurikuler.create');
        Route::post('/ekstrakurikuler', [EkstrakurikulerController::class, 'store'])->name('ekstrakurikuler.store');
        Route::get('/ekstrakurikuler/{id}/edit', [EkstrakurikulerController::class, 'edit'])->name('ekstrakurikuler.edit');
        Route::put('/ekstrakurikuler/{id}', [EkstrakurikulerController::class, 'update'])->name('ekstrakurikuler.update');
        Route::delete('/ekstrakurikuler/{id}', [EkstrakurikulerController::class, 'destroy'])->name('ekstrakurikuler.destroy');
    });

    // ── INPUT NILAI & CATATAN (guru/wali kelas only — FR-15) ──
    Route::middleware('role:guru')->group(function () {
        // ── INPUT NILAI PENGETAHUAN ─────────────────────────
        Route::get('/nilai-pengetahuan', [NilaiPengetahuanController::class, 'index'])->name('nilai-pengetahuan.index');
        Route::post('/nilai-pengetahuan', [NilaiPengetahuanController::class, 'store'])->name('nilai-pengetahuan.store');

        // ── INPUT NILAI EKSTRAKURIKULER ─────────────────────
        Route::get('/nilai-ekstrakurikuler', [NilaiEkstrakurikulerController::class, 'index'])->name('nilai-ekstrakurikuler.index');
        Route::post('/nilai-ekstrakurikuler', [NilaiEkstrakurikulerController::class, 'store'])->name('nilai-ekstrakurikuler.store');
        Route::delete('/nilai-ekstrakurikuler/{id}', [NilaiEkstrakurikulerController::class, 'destroy'])->name('nilai-ekstrakurikuler.destroy');

        // ── CATATAN WALI KELAS ──────────────────────────────
        Route::get('/catatan-wali-kelas', [CatatanWaliKelasController::class, 'index'])->name('catatan-wali-kelas.index');
        Route::post('/catatan-wali-kelas', [CatatanWaliKelasController::class, 'store'])->name('catatan-wali-kelas.store');

        // ── NILAI RAPOR — WIZARD GABUNGAN ───────────────────
        Route::get('/nilai-rapor', [NilaiRaporController::class, 'index'])->name('nilai-rapor.index');
        Route::post('/nilai-rapor/nilai', [NilaiRaporController::class, 'storeNilai'])->name('nilai-rapor.nilai.store');
        Route::post('/nilai-rapor/ekstra', [NilaiRaporController::class, 'storeEkstra'])->name('nilai-rapor.ekstra.store');
        Route::delete('/nilai-rapor/ekstra/{id}', [NilaiRaporController::class, 'destroyEkstra'])->name('nilai-rapor.ekstra.destroy');
        Route::post('/nilai-rapor/ketidakhadiran', [NilaiRaporController::class, 'storeKetidakhadiran'])->name('nilai-rapor.ketidakhadiran.store');
        Route::post('/nilai-rapor/catatan', [NilaiRaporController::class, 'storeCatatan'])->name('nilai-rapor.catatan.store');

        // ── RAPOR KELAS — VIEW/EDIT NILAI & CATATAN ─────────
        Route::get('/rapor-kelas', [RaporKelasController::class, 'index'])->name('rapor-kelas.index');
        Route::post('/rapor-kelas/nilai', [RaporKelasController::class, 'updateNilai'])->name('rapor-kelas.nilai.update');
        Route::post('/rapor-kelas/catatan', [RaporKelasController::class, 'updateCatatan'])->name('rapor-kelas.catatan.update');

        // ── AKADEMIK — SATU MENU GABUNGAN ───────────────────
        Route::get('/akademik', [AkademikController::class, 'index'])->name('akademik.index');
        Route::get('/akademik/nilai/{siswaId}', [AkademikController::class, 'nilai'])->name('akademik.nilai');
        Route::post('/akademik/nilai/{siswaId}', [AkademikController::class, 'update'])->name('akademik.nilai.update');

        // ── KEPUTUSAN AKHIR KELAS ───────────────────────────
        Route::post('/akademik/keputusan', [AkademikController::class, 'simpanKeputusan'])->name('akademik.keputusan');
        Route::post('/akademik/keputusan/batal', [AkademikController::class, 'batalkanKeputusan'])->name('akademik.keputusan.batal');
    });

    // ── CETAK RAPOR PDF ─────────────────────────────────────
    Route::middleware('role:guru,admin')->group(function () {
        Route::get('/cetak-rapor', [CetakRaporController::class, 'index'])->name('cetak-rapor.index');
        Route::post('/cetak-rapor/siswa', [CetakRaporController::class, 'generate'])->name('cetak-rapor.generate');
        Route::post('/cetak-rapor/massal', [CetakRaporController::class, 'generateMassal'])->name('cetak-rapor.massal');
    });

    // ── PRESTASI ───────────────────────────────────────────
    Route::post('/prestasi/extract-ocr', [PrestasiController::class, 'extractOCR'])->name('prestasi.ocr');
    Route::get('/prestasi/{id}/download', [PrestasiController::class, 'download'])->name('prestasi.download');
    Route::get('/prestasi/{id}/cetak', [PrestasiController::class, 'cetak'])->name('prestasi.cetak');
    Route::get('/prestasi/{id}/file', [PrestasiController::class, 'file'])->name('prestasi.file');
    Route::get('/prestasi/upload/{siswaId}', [PrestasiController::class, 'upload'])->name('prestasi.upload');
    Route::resource('prestasi', PrestasiController::class)->except(['upload']);

    // ── IJAZAH ─────────────────────────────────────────────
    Route::post('/ijazah/extract-ocr', [IjazahController::class, 'extractOCR'])->name('ijazah.ocr');
    Route::get('/ijazah/{id}/download', [IjazahController::class, 'download'])->name('ijazah.download');
    Route::get('/ijazah/{id}/cetak', [IjazahController::class, 'cetak'])->name('ijazah.cetak');
    Route::get('/ijazah/{id}/file', [IjazahController::class, 'file'])->name('ijazah.file');
    Route::get('/ijazah/upload/{siswaId}', [IjazahController::class, 'upload'])->name('ijazah.upload');
    Route::resource('ijazah', IjazahController::class)->except(['upload']);

    // ── TEMP FILE — pratinjau gambar sementara saat konfirmasi ──
    Route::get('/temp/{filename}', function ($filename) {
        $filename = basename($filename);
        if (! preg_match('/^[a-zA-Z0-9_.\-]+$/', $filename)) {
            abort(404);
        }
        $path = Storage::disk('local')->path('temp/'.$filename);
        if (! file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    })->name('temp.file');

    // ── RAPOR ──────────────────────────────────────────────
    Route::post('/rapor/extract-ocr', [RaporController::class, 'extractOCR'])->name('rapor.ocr');
    Route::get('/rapor/{id}/download', [RaporController::class, 'download'])->name('rapor.download');
    Route::get('/rapor/{id}/cetak', [RaporController::class, 'cetak'])->name('rapor.cetak');
    Route::get('/rapor/{id}/file', [RaporController::class, 'file'])->name('rapor.file');
    Route::get('/rapor/upload/{siswaId}', [RaporController::class, 'upload'])->name('rapor.upload');
    Route::resource('rapor', RaporController::class)->except(['upload']);

    // ── MONITORING (kepala sekolah) ────────────────────────
    Route::middleware('role:kepala sekolah')->group(function () {
        Route::get('/monitoring/prestasi', [GrafikPrestasiController::class, 'IndexNilai'])->name('monitoring.prestasi');
        Route::get('/monitoring/nilai', [GrafikNilaiController::class, 'IndexNilai'])->name('monitoring.nilai');
    });
});
