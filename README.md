## Tim Pengembang

| Nama | NIM | Role |
|------|-----|------|
| Firman Ardiansyah | 362458302101 | Developer |
| Tio Krisna Mukti | 362458302126 | Developer |
| Moh. Nuris Gustian Arrafi | 362458302040 | Developer |
| Anisa Suci Rahmawati | 362458302145 | Developer |
| Husnul Alisah | 362458302038 | Developer |

---

# SIMAPIS — Sistem Informasi Manajemen Arsip Prestasi & Ijazah Siswa

SIMAPIS adalah sistem berbasis web untuk digitalisasi arsip sekolah di SD Negeri 2 Bengkak, Banyuwangi. Dibangun dengan Laravel, sistem ini memungkinkan pengelolaan dokumen prestasi, ijazah, dan rapor secara aman, cepat, dan terintegrasi dengan 4 role pengguna.

---

## Fitur

- **Kelola Arsip Prestasi** — Upload, konfirmasi OCR, unduh, cetak dokumen prestasi siswa
- **Kelola Arsip Ijazah** — Upload, konfirmasi OCR, unduh, cetak dokumen ijazah siswa
- **Kelola Arsip Rapor** — Upload, konfirmasi OCR, unduh, cetak dokumen rapor siswa
- **Manajemen Akun** — 4 role: admin, guru, siswa, kepala sekolah dengan hak akses berbeda
- **Profil Pengguna** — Pengaturan data pribadi
- **Grafik Monitoring** — Visualisasi data arsip untuk kepala sekolah
- **Backup Data** — Backup database otomatis

---

## Framework & Teknologi

| Teknologi | Versi |
|-----------|-------|
| Laravel | 13 |
| PHP | ^8.3 |
| Database | SQLite |
| Frontend | Blade + Tailwind CSS |
| OCR | Tesseract OCR |
| PDF | FPDF |

---

## Panduan Instalasi

### Prasyarat

- PHP ^8.3
- Composer
- Node.js & npm
- Tesseract OCR (untuk fitur scan dokumen)

### Langkah instalasi

```bash
# 1. Clone repositori
git clone <url-repositori> simapis
cd simapis

# 2. Install dependency PHP
composer install

# 3. Salin file environment
copy .env.example .env
# atau: cp .env.example .env

# 4. Generate key aplikasi
php artisan key:generate

# 5. Buat database SQLite
type nul > database\database.sqlite
# atau: touch database/database.sqlite

# 6. Jalankan migrasi dan seeder
php artisan migrate --seed
# atau: php artisan db:seed --class=UserSeeder

# 7. Install dependency frontend
npm install

# 8. Build asset frontend
npm run dev
```

### Menjalankan aplikasi

```bash
php artisan serve
```

Akses di `http://localhost:8000`.

### Akun uji coba

| Role | Email | Password |
|------|-------|----------|
| Admin | adminsimapis1@gmail.com | ciumdulu |
| Guru | gurusimapis@gmail.com | guru1234 |
| Siswa | upinsiswa@gmail.com | upin1234 |
| Kepala Sekolah | kepseksimapis@gmail.com | kepsek1234 |

---

## Struktur Folder

```
simapis/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/              -- Controller dashboard admin
│   │   │   ├── Auth/               -- Controller autentikasi
│   │   │   ├── GrafikNilaiController.php
│   │   │   ├── GrafikPrestasiController.php
│   │   │   ├── IjazahController.php
│   │   │   ├── PrestasiController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── RaporController.php
│   │   │   ├── TahunAjaranController.php
│   │   │   └── UserController.php
│   │   └── Middleware/
│   │       ├── RoleMiddleware.php   -- RBAC (pembatasan akses per role)
│   │       ├── RoleManager.php
│   │       └── WafMiddleware.php    -- WAF kustom (SQLi, XSS, dll)
│   ├── Models/
│   │   ├── Ijazah.php
│   │   ├── LogAktivitas.php         -- Audit log
│   │   ├── Prestasi.php
│   │   ├── Rapor.php
│   │   ├── TahunAjaran.php
│   │   ├── User.php
│   │   ├── WafLog.php
│   │   └── WaliKelas.php
│   ├── Providers/
│   └── Services/
│       ├── FileStorage.php          -- Upload/download file aman
│       └── OCRService.php           -- Ekstraksi teks via Tesseract OCR
├── bootstrap/
├── config/
├── database/
│   ├── migrations/                  -- Skema tabel
│   └── seeders/                     -- Data awal (UserSeeder dll)
├── docs/
│   ├── laporan-waf.md
│   └── presentasi.html
├── public/
├── resources/
│   └── views/
│       ├── admin/                   -- Dashboard admin
│       ├── ijazah/                  -- View modul ijazah
│       ├── prestasi/                -- View modul prestasi
│       ├── rapor/                   -- View modul rapor
│       ├── monitoring/              -- Grafik kepala sekolah
│       └── partials/                -- Layout parsial (sidebar, navbar)
├── routes/
│   ├── web.php                      -- Route utama
│   └── auth.php                     -- Route autentikasi
├── storage/
└── vendor/
```
