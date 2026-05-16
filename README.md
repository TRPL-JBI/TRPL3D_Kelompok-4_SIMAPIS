# 🚀 SIMAPIS - Sistem Informasi Manajemen Arsip Prestasi dan Ijazah Siswa

Repositori ini berisi komponen Back-End inti untuk aplikasi **SIMAPIS** yang dibangun menggunakan **Laravel 11** dan database **SQLite**. Dokumentasi ini dibuat sebagai panduan bagi tim pengembang (khususnya tim Frontend) agar dapat melakukan sinkronisasi lingkungan kerja (*environment*) secara instan dan aman.

---

## 📌 Catatan Perkembangan Sistem (Apa yang Sudah Selesai?)
Komponen krusial Back-End telah selesai dikembangkan dengan pendekatan **Clean Code & OOP (Object-Oriented Programming)**:
1. **Otorisasi Multi-User Dinamis**: Penyeragaman peran (*role*) di database menjadi *lowercase* (`admin`, `guru`, `kepala sekolah`, `siswa`) dan penguncian fitur menggunakan method `$user->hasRole()` pada model User.
2. **Controller CRUD & Integrasi Service**:
   * `PrestasiController`: Manajemen data prestasi siswa.
   * `IjazahController`: Manajemen data ijazah (penggabungan halaman PDF).
   * `RaporController`: Pengarsipan lembar rapor semesteran (penggabungan halaman PDF).
3. **Modul Analitik/Monitoring**:
   * `GrafikPrestasiController` & `GrafikNilaiController`: Menyediakan transformasi data mentah menjadi struktur JSON terpadu yang siap dikonsumsi oleh library chart (seperti Chart.js/ApexCharts) pada dashboard Kepala Sekolah.
4. **Log Audit Trail**: Pencatatan otomatis setiap manipulasi berkas penting ke dalam tabel `LogAktivitas`.
5. **Penyediaan Akun Uji Coba**: Penyiapan 5 akun *dummy* terstandarisasi via `UserSeeder`.

---

## 📂 Struktur Folder & File Penting (Acuan Frontend)
Kita menggunakan **Struktur Berbasis Modul (Opsi B)**. Cukup buat satu file utama per halaman, lalu gunakan pengondisian logika `@if` untuk menyembunyikan/menampilkan tombol aksi. Focus direktori:

```text
simapis/
├── app/
│   ├── Http/Controllers/              <-- Tempat semua Controller (Struktur Flat)
│   │   ├── PrestasiController.php
│   │   ├── IjazahController.php
│   │   ├── RaporController.php
│   │   ├── GrafikPrestasiController.php
│   │   └── GrafikNilaiController.php
│   ├── Models/
│   │   └── User.php                   <-- Memuat method authentication hasRole()
│   └── Services/                      <-- Core service pendukung controller
│       ├── FileStorage.php            <-- Manajemen upload/delete file privat
│       └── OCRService.php             <-- Mesin pemindai dokumen teks otomatis
├── database/
│   ├── migrations/                    <-- Cetakan tabel database SIMAPIS
│   └── seeders/
│       └── UserSeeder.php             <-- Penyedia data login testing kelompok
├── routes/
│   └── web.php                        <-- Seluruh pemetaan URL & Route Name Modul
└── resources/
    └── views/                         <-- SEKTOR UTAMA TIM FRONTEND (Blade & Tailwind)
        ├── prestasi/
        │   ├── index.blade.php        <-- Daftar semua prestasi (Gabungan semua role)
        │   ├── create.blade.php       <-- Form tambah prestasi
        │   ├── show.blade.php         <-- Detail pratinjau prestasi
        │   └── edit.blade.php         <-- Form ubah data prestasi
        │   └── cetak.blade.php        <-- Tampilan pratinjau & cetak dokumen prestasi
        ├── ijazah/
        │   ├── index.blade.php        <-- Daftar semua ijazah
        │   ├── create.blade.php       <-- Form upload ijazah
        │   └── show.blade.php         <-- Detail pratinjau ijazah
        │   └── edit.blade.php         <-- Form ubah data ijazah
        │   └── cetak.blade.php        <-- Tampilan pratinjau & cetak dokumen ijazah
        ├── rapor/
        │   ├── index.blade.php        <-- Daftar semua rapor
        │   ├── create.blade.php       <-- Form upload rapor
        │   └── show.blade.php         <-- Detail pratinjau rapor
        │   └── edit.blade.php         <-- Form ubah data rapor
        │   └── cetak.blade.php        <-- Tampilan pratinjau & cetak dokumen rapor
        └── monitoring/
            ├── prestasi.blade.php     <-- Dashboard grafik prestasi (Kepsek)
            └── nilai.blade.php        <-- Dashboard grafik nilai (Kepsek)