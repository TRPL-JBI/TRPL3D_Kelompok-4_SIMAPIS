# FORMULIR PERANCANGAN CLASS DIAGRAM (REVISI)

**Judul proyek:** Sistem Informasi Manajemen Arsip Prestasi dan Ijazah Siswa (SIMAPIS)

**Nama client:** Mohammad Halidi, S.Pd.

**Tim pengembang:** Tio Krisna Mukti, Firman Ardiansyah, M. Nuris Gustian Arrafi, Anisa Suci Rahmawati, Husnul Alisah

---

## Daftar Isi

1. [Identifikasi Relasi Antar-Class (CRC Card)](#1-identifikasi-relasi-antar-class-crc-card)
   - [A. Controller Classes](#a-controller-classes)
   - [B. Service Classes](#b-service-classes)
   - [C. Model Classes](#c-model-classes)
   - [D. FormRequest Classes](#d-formrequest-classes)
2. [Daftar Atribut dan Method per Class](#2-daftar-atribut-dan-method-per-class)
   - [1. AuthenticatedSessionController](#1-authenticatedsessioncontroller)
   - [2. ForgotPasswordController](#2-forgotpasswordcontroller)
   - [3. ResetPasswordController](#3-resetpasswordcontroller)
   - [4. PasswordController](#4-passwordcontroller)
   - [5. ProfileController](#5-profilecontroller)
   - [6. UserController](#6-usercontroller)
   - [7. PrestasiController](#7-prestasicontroller)
   - [8. IjazahController](#8-ijazahcontroller)
   - [9. RaporController](#9-raporcontroller)
   - [10. TahunAjaranController](#10-tahunajarancontroller)
   - [11. GrafikNilaiController](#11-grafiknilaicontroller)
   - [12. GrafikPrestasiController](#12-grafikprestasicontroller)
   - [13. User (Model)](#13-user-model)
   - [14. Prestasi (Model)](#14-prestasi-model)
   - [15. Ijazah (Model)](#15-ijazah-model)
   - [16. Rapor (Model)](#16-rapor-model)
   - [17. TahunAjaran (Model)](#17-tahunajaran-model)
   - [18. WaliKelas (Model)](#18-walikelas-model)
   - [19. LogAktivitas (Model)](#19-logaktivitas-model)
   - [20. OCRService](#20-ocrservice)
   - [21. FileStorage](#21-filestorage)
   - [22. LoginRequest (FormRequest)](#22-loginrequest-formrequest)
   - [23. ProfileUpdateRequest (FormRequest)](#23-profileupdaterequest-formrequest)

---

## 1. Identifikasi Relasi Antar-Class (CRC Card)

### A. Controller Classes

| Nama class | Superclass | Tanggung Jawab | Kolaborator |
|---|---|---|---|
| **AuthenticatedSessionController** | Controller | Mengelola sesi login (tampilkan form, autentikasi via LoginRequest, redirect by role) dan logout | User (Model), LoginRequest (FormRequest) |
| **ForgotPasswordController** | Controller | Menampilkan form lupa password, memvalidasi email, mengirim tautan reset via Password broker | — (menggunakan `Password::sendResetLink()` facade internal) |
| **ResetPasswordController** | Controller | Menampilkan form reset password, memvalidasi token & password baru, menyimpan password baru | User (Model) |
| **PasswordController** | Controller | Memperbarui password user yang sudah login dari halaman profil | User (Model) |
| **ProfileController** | Controller | Menampilkan & memperbarui data profil user (agama, no. telepon, alamat), menghapus akun | User (Model), ProfileUpdateRequest (FormRequest) |
| **UserController** | Controller | CRUD akun semua role, validasi input, filter berdasarkan role | User (Model) |
| **PrestasiController** | Controller | CRUD prestasi, validasi input & file, ekstraksi OCR, penyimpanan file, pencatatan log | Prestasi (Model), User (Model), OCRService, FileStorage, LogAktivitas |
| **IjazahController** | Controller | CRUD ijazah, validasi input & file, ekstraksi OCR, generate PDF gabungan, pencatatan log | Ijazah (Model), User (Model), OCRService, FileStorage, LogAktivitas |
| **RaporController** | Controller | CRUD rapor, validasi input & file, ekstraksi OCR, generate PDF gabungan, hitung rata-rata nilai | Rapor (Model), User (Model), OCRService, FileStorage, LogAktivitas |
| **TahunAjaranController** | Controller | CRUD tahun ajaran, aktivasi satu aktif, atur wali kelas per tahun ajaran | TahunAjaran (Model), WaliKelas (Model), User (Model) |
| **GrafikNilaiController** | Controller | Olah data statistik rapor (rata-rata UTS & UAS per tahun ajaran) untuk grafik | Rapor (Model) |
| **GrafikPrestasiController** | Controller | Olah data statistik prestasi (jumlah per kategori per tahun) untuk grafik | Prestasi (Model) |

### B. Service Classes

| Nama class | Superclass | Tanggung Jawab | Kolaborator |
|---|---|---|---|
| **OCRService** | — | Ekstraksi teks otomatis dari gambar sertifikat, ijazah, rapor via Tesseract OCR | — |
| **FileStorage** | — | Upload file ke storage, validasi format/ukuran, replace, delete, amankan akses file | Laravel Storage API (eksternal) |

### C. Model Classes

| Nama class | Superclass | Tanggung Jawab | Kolaborator |
|---|---|---|---|
| **User** | Authenticatable | Menyimpan data semua user; mapping name↔nama; relasi ke prestasi, ijazah, rapor | UserController, ProfileController, PasswordController |
| **Prestasi** | Model | Menyimpan metadata pencapaian siswa | User, PrestasiController |
| **Ijazah** | Model | Menyimpan metadata kelulusan siswa | User, IjazahController |
| **Rapor** | Model | Menyimpan metadata rapor/nilai akademik per semester; mapping file_path↔rapor_path | User, RaporController |
| **TahunAjaran** | Model | Menyimpan data tahun ajaran (tahun_awal, tahun_akhir, semester, is_active) | TahunAjaranController, WaliKelas |
| **WaliKelas** | Model | Menyimpan assignment wali kelas per tahun ajaran per kelas | TahunAjaran, User |
| **LogAktivitas** | Model | Mencatat riwayat aksi (tambah/ubah/hapus) oleh pengguna | User |

### D. FormRequest Classes

| Nama class | Superclass | Tanggung Jawab | Kolaborator |
|---|---|---|---|
| **LoginRequest** | FormRequest | Validasi input login, autentikasi dual (email atau nomor_identitas), rate limiting | AuthenticatedSessionController, User (via Auth) |
| **ProfileUpdateRequest** | FormRequest | Validasi input update profil (agama, no_telepon, alamat) | ProfileController |

---

## 2. Daftar Atribut dan Method per Class

### 1. AuthenticatedSessionController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| — | — | — |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `create()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Menampilkan halaman form login (`auth.login`) |
| `store(LoginRequest $request)` | Public (+) | **Parameter:** `LoginRequest $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Menerima data login, memanggil `$request->authenticate()`, meregenerasi session, redirect ke dashboard sesuai role |
| `destroy(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Logout — hapus session via `Auth::guard('web')->logout()`, invalidate session, regenerate token, redirect ke `/login` |
| `redirectByRole()` | Protected (#) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Mencocokkan `Auth::user()->role` dengan route dashboard masing-masing role (default: `/login`) |

---

### 2. ForgotPasswordController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| — | — | — |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `showLinkRequestForm()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Menampilkan halaman form input email (`auth.forgot-password`) |
| `sendResetLinkEmail(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Validasi email, panggil `Password::sendResetLink()`, redirect ke `password.verify_notice` jika sukses, back dengan error jika gagal |

---

### 3. ResetPasswordController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| — | — | — |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `showResetForm(Request $request, $token = null)` | Public (+) | **Parameter:** `Request $request, $token = null`<br>**Return type:** View<br>**Fungsi:** Menampilkan halaman reset password dengan data `$token` dan `$email` dari request |
| `reset(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Validasi token, email, password (min 8, confirmed); panggil `Password::reset()` dengan callback untuk `$user->forceFill(['password' => Hash::make($password)])` + `save()`; redirect ke `login` jika sukses |

---

### 4. PasswordController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| — | — | — |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `update(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Validasi `current_password` (wajib cocok) + `password` (min 8, confirmed); panggil `$request->user()->update(['password' => Hash::make(...)])`; back dengan status `'password-updated'` |

---

### 5. ProfileController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| — | — | — |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `show(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** View<br>**Fungsi:** Menampilkan halaman profil (`profile.show`) dengan data `$request->user()` |
| `edit(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** View<br>**Fungsi:** Menampilkan halaman edit profil (`profile.edit`) dengan data `$request->user()` |
| `update(ProfileUpdateRequest $request)` | Public (+) | **Parameter:** `ProfileUpdateRequest $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Isi `$request->user()->fill($request->validated())` + `save()`, redirect ke `profile.edit` dengan status `'profile-updated'` |
| `destroy(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Validasi password, logout, hapus user via `delete()`, invalidate session, redirect ke `/` |

---

### 6. UserController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| — | — | — |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `index(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** View<br>**Fungsi:** Menampilkan daftar akun berdasarkan role dari query string (`?role=...`) — load view `akun.{role}.index` |
| `create(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** View<br>**Fungsi:** Menampilkan form tambah akun baru — load view `akun.{role}.create` |
| `store(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Validasi data (nomor_identitas, nama, email, password, role, dll), panggil `User::create()`, redirect ke index sesuai role |
| `edit(string $id)` | Public (+) | **Parameter:** `string $id`<br>**Return type:** View<br>**Fungsi:** Cari user via `User::findOrFail($id)`, tampilkan form edit — load view `akun.{role}.edit` |
| `update(Request $request, string $id)` | Public (+) | **Parameter:** `Request $request, string $id`<br>**Return type:** RedirectResponse<br>**Fungsi:** Validasi (ignore unique email/nomor_identitas untuk ID sendiri), update password hanya jika diisi, `$user->update()`, redirect |
| `destroy(string $id)` | Public (+) | **Parameter:** `string $id`<br>**Return type:** RedirectResponse<br>**Fungsi:** Cari user via `User::findOrFail($id)`, `$user->delete()`, redirect ke index sesuai role |

---

### 7. PrestasiController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `ocrService` | OCRService | Protected (#) |
| `fileStorage` | FileStorage | Protected (#) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `__construct(OCRService $ocrService, FileStorage $fileStorage)` | Public (+) | **Parameter:** `OCRService $ocrService, FileStorage $fileStorage`<br>**Return type:** —<br>**Fungsi:** Dependency injection OCRService & FileStorage |
| `index()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Menampilkan daftar prestasi — filter by role (siswa lihat milik sendiri) |
| `create()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Menampilkan form pilih siswa sebelum upload |
| `upload($siswaId)` | Public (+) | **Parameter:** `$siswaId`<br>**Return type:** View<br>**Fungsi:** Menampilkan form upload file untuk siswa tertentu |
| `extractOCR(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** View<br>**Fungsi:** Scan file via OCRService, tampilkan konfirmasi data hasil ekstraksi |
| `store(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Pindahkan file temp ke permanen, simpan data ke Prestasi, catat LogAktivitas |
| `show($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** View<br>**Fungsi:** Detail & preview dokumen prestasi (siswa hanya lihat milik sendiri) |
| `edit($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** View<br>**Fungsi:** Menampilkan form edit data prestasi |
| `update(Request $request, $id)` | Public (+) | **Parameter:** `Request $request, $id`<br>**Return type:** RedirectResponse<br>**Fungsi:** Update data + ganti file jika ada upload baru, catat LogAktivitas |
| `download($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** BinaryFileResponse<br>**Fungsi:** Unduh file fisik prestasi |
| `cetak($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** View<br>**Fungsi:** Halaman cetak yang memicu dialog printer browser |
| `file($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** BinaryFileResponse/Response<br>**Fungsi:** Stream file prestasi inline untuk preview browser |
| `destroy($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** RedirectResponse<br>**Fungsi:** Hapus file via FileStorage + hapus data via delete(), catat LogAktivitas |
| `pindahkanFileTemp(string $tempPath)` | Private (-) | **Parameter:** `string $tempPath`<br>**Return type:** String<br>**Fungsi:** Salin file dari temp ke direktori `prestasi/` permanen, return path final |
| `validasiRequest(Request $request)` | Private (-) | **Parameter:** `Request $request`<br>**Return type:** void<br>**Fungsi:** Validasi file yang diupload (PDF/JPG/PNG, max 2MB) |

---

### 8. IjazahController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `ocrService` | OCRService | Protected (#) |
| `fileStorage` | FileStorage | Protected (#) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `__construct(OCRService $ocrService, FileStorage $fileStorage)` | Public (+) | **Parameter:** `OCRService $ocrService, FileStorage $fileStorage`<br>**Return type:** —<br>**Fungsi:** Dependency injection OCRService & FileStorage |
| `index()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Menampilkan daftar ijazah — filter by role |
| `create()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Menampilkan form pilih siswa |
| `upload($siswaId)` | Public (+) | **Parameter:** `$siswaId`<br>**Return type:** View<br>**Fungsi:** Menampilkan form upload (halaman depan + belakang) untuk siswa tertentu |
| `extractOCR(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** View<br>**Fungsi:** Scan 2 halaman via OCRService, tampilkan konfirmasi |
| `store(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Generate PDF gabungan, simpan ke Ijazah, catat LogAktivitas |
| `show($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** View<br>**Fungsi:** Detail & preview dokumen ijazah (siswa hanya lihat milik sendiri) |
| `edit($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** View<br>**Fungsi:** Menampilkan form edit data ijazah |
| `update($id, Request $request)` | Public (+) | **Parameter:** `$id, Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Update data + generate ulang PDF jika ada file baru, catat LogAktivitas |
| `download($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** BinaryFileResponse<br>**Fungsi:** Unduh file PDF gabungan ijazah |
| `cetak($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** View<br>**Fungsi:** Halaman cetak yang memicu dialog printer browser |
| `file($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** BinaryFileResponse/Response<br>**Fungsi:** Stream file PDF ijazah inline untuk preview browser |
| `destroy($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** RedirectResponse<br>**Fungsi:** Hapus file + data, catat LogAktivitas |
| `validasiRequest(Request $request)` | Private (-) | **Parameter:** `Request $request`<br>**Return type:** void<br>**Fungsi:** Validasi file halaman_depan & halaman_belakang (PDF/JPG/PNG, max 2MB) |
| `generatePDF($halaman_depan, $halaman_belakang)` | Private (-) | **Parameter:** `$halaman_depan, $halaman_belakang` (UploadedFile)<br>**Return type:** String<br>**Fungsi:** Upload 2 file ke temp, gabung via `buatPDFdariGambar()`, hapus temp, return path permanen |
| `generatePDFFromPath(string $pathDepan, string $pathBelakang)` | Private (-) | **Parameter:** `string $pathDepan, string $pathBelakang`<br>**Return type:** String<br>**Fungsi:** Sanitasi path temp via FileStorage, gabung ke PDF, hapus temp, return path permanen |
| `buatPDFdariGambar(string $gambarDepan, string $gambarBelakang)` | Private (-) | **Parameter:** `string $gambarDepan, string $gambarBelakang`<br>**Return type:** String<br>**Fungsi:** Buat dokumen A4 FPDF, tempatkan 2 gambar pada halaman terpisah, simpan ke `ijazah/`, return path |
| `tempelGambarKePDF(FPDF $pdf, string $pathGambar)` | Private (-) | **Parameter:** `FPDF $pdf, string $pathGambar`<br>**Return type:** void<br>**Fungsi:** Hitung dimensi & scaling gambar, tempatkan ke halaman FPDF |

---

### 9. RaporController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `ocrService` | OCRService | Protected (#) |
| `fileStorage` | FileStorage | Protected (#) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `__construct(OCRService $ocrService, FileStorage $fileStorage)` | Public (+) | **Parameter:** `OCRService $ocrService, FileStorage $fileStorage`<br>**Return type:** —<br>**Fungsi:** Dependency injection OCRService & FileStorage |
| `index()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Menampilkan daftar rapor dengan search; siswa hanya lihat milik sendiri |
| `create()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Menampilkan form pilih siswa |
| `upload($siswaId)` | Public (+) | **Parameter:** `$siswaId`<br>**Return type:** View<br>**Fungsi:** Menampilkan form upload (halaman 1, 2, 3) untuk siswa tertentu |
| `extractOCR(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** View<br>**Fungsi:** Scan halaman_satu via OCRService, upload 3 halaman ke temp, tampilkan konfirmasi |
| `store(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Generate PDF gabungan, simpan ke Rapor, catat LogAktivitas |
| `show($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** View<br>**Fungsi:** Detail & preview dokumen rapor (siswa hanya lihat milik sendiri) |
| `edit($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** View<br>**Fungsi:** Menampilkan form edit data rapor |
| `update(Request $request, $id)` | Public (+) | **Parameter:** `Request $request, $id`<br>**Return type:** RedirectResponse<br>**Fungsi:** Update data + generate ulang PDF jika upload baru, catat LogAktivitas |
| `download($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** BinaryFileResponse<br>**Fungsi:** Unduh file PDF gabungan rapor |
| `cetak($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** View<br>**Fungsi:** Halaman cetak yang memicu dialog printer browser |
| `file($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** BinaryFileResponse/Response<br>**Fungsi:** Stream file PDF rapor inline untuk preview browser |
| `destroy($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** RedirectResponse<br>**Fungsi:** Hapus file + data, catat LogAktivitas |
| `generatePDF($halaman_satu, $halaman_dua, $halaman_tiga)` | Private (-) | **Parameter:** `$halaman_satu, $halaman_dua, $halaman_tiga` (UploadedFile)<br>**Return type:** String<br>**Fungsi:** Upload 3 file ke temp, gabung via `buatPDFdariGambar()`, hapus temp, return path permanen |
| `generatePDFFromPath(string $path1, string $path2, string $path3)` | Private (-) | **Parameter:** `string $path1, string $path2, string $path3`<br>**Return type:** String<br>**Fungsi:** Sanitasi 3 path temp via FileStorage, gabung ke PDF, hapus temp, return path permanen |
| `buatPDFdariGambar(array $gambarPaths)` | Private (-) | **Parameter:** `array $gambarPaths`<br>**Return type:** String<br>**Fungsi:** Buat dokumen A4 FPDF, tempatkan gambar per halaman, simpan ke `rapor/`, return path |
| `tempelGambarKePDF(FPDF $pdf, string $pathGambar)` | Private (-) | **Parameter:** `FPDF $pdf, string $pathGambar`<br>**Return type:** void<br>**Fungsi:** Hitung dimensi & scaling gambar, tempatkan ke halaman FPDF |
| `validasiRequest(Request $request)` | Private (-) | **Parameter:** `Request $request`<br>**Return type:** void<br>**Fungsi:** Validasi 3 file (PDF/JPG/PNG, max 2MB) |

---

### 10. TahunAjaranController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| — | — | — |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `index()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Menampilkan daftar tahun ajaran (order by tahun_awal desc, semester Ganjil dulu) |
| `create()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Menampilkan form tambah tahun ajaran |
| `store(Request $request)` | Public (+) | **Parameter:** `Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Validasi input (tahun_awal, tahun_akhir, semester); jika is_active, nonaktifkan semua; `TahunAjaran::create()` |
| `edit($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** View<br>**Fungsi:** Cari via `TahunAjaran::findOrFail($id)`, tampilkan form edit |
| `update($id, Request $request)` | Public (+) | **Parameter:** `$id, Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Validasi; jika is_active, nonaktifkan selain ID ini; `$ta->update()` |
| `destroy($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** RedirectResponse<br>**Fungsi:** Cari via `findOrFail($id)`, `$ta->delete()` — wali_kelas ikut terhapus via cascade |
| `waliKelas($id)` | Public (+) | **Parameter:** `$id`<br>**Return type:** View<br>**Fungsi:** Tampilkan form assignment wali kelas per kelas (I–VI) untuk tahun ajaran tertentu |
| `updateWaliKelas($id, Request $request)` | Public (+) | **Parameter:** `$id, Request $request`<br>**Return type:** RedirectResponse<br>**Fungsi:** Hapus assignment WaliKelas lama per kelas, buat baru jika guru dipilih |

---

### 11. GrafikNilaiController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| — | — | — |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `IndexNilai()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Query `AVG(nilai_uts)`, `AVG(nilai_uas)` per `tahun_ajaran` dari Rapor (hanya untuk role kepala sekolah), format ke chart, tampilkan `monitoring.nilai` |
| `formatToLineChart($collection)` | Private (-) | **Parameter:** `$collection`<br>**Return type:** Array<br>**Fungsi:** Ubah data mentah ke format array: labels (tahun_ajaran), datasets (rata-rata UTS & UAS, dibulatkan 2 desimal), jumlah_keseluruhan |

---

### 12. GrafikPrestasiController

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| — | — | — |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `IndexNilai()` | Public (+) | **Parameter:** —<br>**Return type:** View<br>**Fungsi:** Query `COUNT(*)` per kategori per tahun dari Prestasi (hanya untuk role kepala sekolah), format ke chart, tampilkan `monitoring.prestasi` |
| `formatToLineChart($collection)` | Private (-) | **Parameter:** `$collection`<br>**Return type:** Array<br>**Fungsi:** Ubah data mentah ke format array: labels (tahun), datasets (total Akademik & Non-Akademik per tahun), jumlah_keseluruhan |

---

### 13. User (Model)

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `id` | BigInt (auto) | Private (-) |
| `nomor_identitas` | String | Private (-) |
| `nama` | String | Private (-) |
| `tempat_lahir` | String | Private (-) |
| `tanggal_lahir` | Date | Private (-) |
| `agama` | String | Private (-) |
| `jenis_kelamin` | String | Private (-) |
| `kelas` | String | Private (-) |
| `no_telepon` | String (nullable) | Private (-) |
| `alamat` | Text (nullable) | Private (-) |
| `email` | String | Private (-) |
| `password` | String (hashed) | Private (-) |
| `role` | String | Private (-) |
| `created_at` | Timestamp | Private (-) |
| `updated_at` | Timestamp | Private (-) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `getNameAttribute()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Accessor: mapping `name` → `nama` (kompatibilitas Breeze) |
| `setNameAttribute(string $value)` | Public (+) | **Parameter:** `string $value`<br>**Return type:** void<br>**Fungsi:** Mutator: mapping `name` → simpan ke atribut `nama` |
| `prestasi()` | Public (+) | **Parameter:** —<br>**Return type:** HasMany<br>**Fungsi:** Relasi ke banyak data Prestasi milik siswa |
| `ijazah()` | Public (+) | **Parameter:** —<br>**Return type:** HasOne<br>**Fungsi:** Relasi ke satu data Ijazah milik siswa |
| `rapor()` | Public (+) | **Parameter:** —<br>**Return type:** HasMany<br>**Fungsi:** Relasi ke banyak data Rapor milik siswa |
| `creator()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (admin yang membuat akun ini) |
| `updater()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (admin yang terakhir mengubah akun ini) |
| `hasRole($roles)` | Public (+) | **Parameter:** `string\|array $roles`<br>**Return type:** Boolean<br>**Fungsi:** Cek apakah user memiliki role tertentu |
| `getNisn()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil nomor_identitas |
| `getNama()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil nama lengkap |
| `getTempatLahir()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil tempat lahir |
| `getTanggalLahir()` | Public (+) | **Parameter:** —<br>**Return type:** Date<br>**Fungsi:** Ambil tanggal lahir |
| `getAgama()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil agama |
| `setAgama(string $agama)` | Public (+) | **Parameter:** `string $agama`<br>**Return type:** void<br>**Fungsi:** Update agama + save |
| `getJenisKelamin()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil jenis kelamin |
| `getEmail()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil email |
| `setEmail(string $email)` | Public (+) | **Parameter:** `string $email`<br>**Return type:** void<br>**Fungsi:** Validasi format email, update + save |
| `getRole()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil role |
| `setPassword(string $password)` | Public (+) | **Parameter:** `string $password`<br>**Return type:** void<br>**Fungsi:** Enkripsi bcrypt, update password + save |
| `setRole(string $role)` | Public (+) | **Parameter:** `string $role`<br>**Return type:** void<br>**Fungsi:** Update role + save |
| `getCreatedBy()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Nama admin pembuat via relasi `creator()->nama` (fallback `'-'`) |
| `getUpdatedBy()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Nama admin pengubah via relasi `updater()->nama` (fallback `'-'`) |
| `getCreatedAt()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Waktu dibuat format `d-m-Y H:i:s` (fallback `'-'`) |
| `getUpdatedAt()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Waktu diubah format `d-m-Y H:i:s` (fallback `'-'`) |

---

### 14. Prestasi (Model)

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `id` | BigInt (auto) | Private (-) |
| `user_id` | BigInt (FK) | Private (-) |
| `nama_prestasi` | String | Private (-) |
| `tingkat` | String | Private (-) |
| `kategori` | String | Private (-) |
| `tanggal_diperoleh` | Date | Private (-) |
| `tahun_ajaran` | String | Private (-) |
| `file_path` | String | Private (-) |
| `created_by` | BigInt (FK, nullable) | Private (-) |
| `updated_by` | BigInt (FK, nullable) | Private (-) |
| `created_at` | Timestamp | Private (-) |
| `updated_at` | Timestamp | Private (-) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `user()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (pemilik prestasi) |
| `creator()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (admin pembuat) |
| `updater()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (admin pengubah) |
| `getNisn()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil nomor_identitas dari relasi `user()` (fallback `'-'`) |
| `getNama()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil nama dari relasi `user()` (fallback `'-'`) |
| `getNamaPrestasi()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil nama_prestasi |
| `getTingkat()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil tingkat |
| `getKategori()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil kategori |
| `getTanggal()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil tanggal_diperoleh |
| `getTahunAjaran()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil tahun_ajaran |
| `getFilePath()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil file_path |
| `getCreatedBy()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Nama pembuat via `creator()->nama` (fallback `'-'`) |
| `getUpdatedBy()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Nama pengubah via `updater()->nama` (fallback `'-'`) |
| `getCreatedAt()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Waktu dibuat format `d-m-Y H:i:s` (fallback `'-'`) |
| `getUpdatedAt()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Waktu diubah format `d-m-Y H:i:s` (fallback `'-'`) |
| `setNamaPrestasi(string $nama_prestasi)` | Public (+) | **Parameter:** `string $nama_prestasi`<br>**Return type:** void<br>**Fungsi:** Update nama_prestasi + save |
| `setKategori(string $kategori)` | Public (+) | **Parameter:** `string $kategori`<br>**Return type:** void<br>**Fungsi:** Update kategori + save |

---

### 15. Ijazah (Model)

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `id` | BigInt (auto) | Private (-) |
| `user_id` | BigInt (FK) | Private (-) |
| `nis` | String | Private (-) |
| `nomor_ijazah` | String | Private (-) |
| `tahun_lulus` | String | Private (-) |
| `npsn` | String | Private (-) |
| `file_path` | String | Private (-) |
| `created_by` | BigInt (FK, nullable) | Private (-) |
| `updated_by` | BigInt (FK, nullable) | Private (-) |
| `created_at` | Timestamp | Private (-) |
| `updated_at` | Timestamp | Private (-) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `user()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (pemilik ijazah) |
| `creator()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (admin pembuat) |
| `updator()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (admin pengubah) |
| `getNis()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil nis |
| `getNisn()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil nomor_identitas dari relasi `user()` (fallback `'-'`) |
| `getNama()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil nama dari relasi `user()` (fallback `'-'`) |
| `getTahunLulus()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil tahun_lulus |
| `getNpsn()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil npsn |
| `getFilePath()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil file_path |
| `getCreatedBy()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Nama pembuat via `creator()->nama` (fallback `'-'`) |
| `getUpdatedBy()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Nama pengubah via `updator()->nama` (fallback `'-'`) |
| `getCreatedAt()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Waktu dibuat format `d-m-Y H:i:s` (fallback `'-'`) |
| `getUpdatedAt()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Waktu diubah format `d-m-Y H:i:s` (fallback `'-'`) |

---

### 16. Rapor (Model)

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `id` | BigInt (auto) | Private (-) |
| `user_id` | BigInt (FK) | Private (-) |
| `kelas` | String | Private (-) |
| `semester` | String | Private (-) |
| `tahun_ajaran` | String | Private (-) |
| `rata_rata_nilai` | Decimal/Float | Private (-) |
| `file_path` | String (virtual) | Private (-) |
| `rapor_path` | String (aktual) | Private (-) |
| `created_by` | BigInt (FK, nullable) | Private (-) |
| `updated_by` | BigInt (FK, nullable) | Private (-) |
| `created_at` | Timestamp | Private (-) |
| `updated_at` | Timestamp | Private (-) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `getFilePathAttribute($value)` | Public (+) | **Parameter:** `$value`<br>**Return type:** String<br>**Fungsi:** Accessor: membaca `file_path` dari kolom `rapor_path` |
| `setFilePathAttribute($value)` | Public (+) | **Parameter:** `$value`<br>**Return type:** void<br>**Fungsi:** Mutator: menulis `file_path` ke kolom `rapor_path` |
| `user()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (pemilik rapor) |
| `creator()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (pembuat) |
| `updator()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (pengubah) |
| `getNisn()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil nomor_identitas dari relasi `user()` (fallback `'-'`) |
| `getNama()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil nama dari relasi `user()` (fallback `'-'`) |
| `getKelas()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil kelas |
| `getSemester()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil semester |
| `getTahunAjaran()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil tahun_ajaran |
| `getRataNilai()` | Public (+) | **Parameter:** —<br>**Return type:** Float<br>**Fungsi:** Ambil rata_rata_nilai (cast ke float) |
| `getFilePath()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Ambil file_path (via accessor) |
| `getCreatedBy()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Nama pembuat via `creator()->nama` (fallback `'-'`) |
| `getUpdatedBy()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Nama pengubah via `updator()->nama` (fallback `'-'`) |
| `getCreatedAt()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Waktu dibuat format `d-m-Y H:i:s` (fallback `'-'`) |
| `getUpdatedAt()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Waktu diubah format `d-m-Y H:i:s` (fallback `'-'`) |
| `setKelas(string $kelas)` | Public (+) | **Parameter:** `string $kelas`<br>**Return type:** String<br>**Fungsi:** Update kelas + save, return kelas baru |
| `setSemester(string $semester)` | Public (+) | **Parameter:** `string $semester`<br>**Return type:** String<br>**Fungsi:** Update semester + save, return semester baru |
| `hitungRataNilai(array $nilai)` | Private (-) | **Parameter:** `array $nilai`<br>**Return type:** Float<br>**Fungsi:** Hitung rata-rata dari array nilai, dibulatkan 2 desimal |

---

### 17. TahunAjaran (Model)

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `id` | BigInt (auto) | Private (-) |
| `tahun_awal` | String(4) | Private (-) |
| `tahun_akhir` | String(4) | Private (-) |
| `semester` | String (Ganjil/Genap) | Private (-) |
| `is_active` | Boolean | Private (-) |
| `created_at` | Timestamp | Private (-) |
| `updated_at` | Timestamp | Private (-) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `waliKelas()` | Public (+) | **Parameter:** —<br>**Return type:** HasMany<br>**Fungsi:** Relasi ke banyak data WaliKelas untuk tahun ajaran ini |
| `getLabelAttribute()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Accessor: format `"2025/2026 Semester Genap"` |

---

### 18. WaliKelas (Model)

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `id` | BigInt (auto) | Private (-) |
| `tahun_ajaran_id` | BigInt (FK) | Private (-) |
| `kelas` | String | Private (-) |
| `guru_id` | BigInt (FK) | Private (-) |
| `created_at` | Timestamp | Private (-) |
| `updated_at` | Timestamp | Private (-) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `tahunAjaran()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke TahunAjaran |
| `guru()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (guru yang menjadi wali kelas) |

---

### 19. LogAktivitas (Model)

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `id` | BigInt (auto) | Private (-) |
| `user_id` | BigInt (FK, nullable) | Private (-) |
| `aktivitas` | String | Private (-) |
| `deskripsi` | Text (nullable) | Private (-) |
| `ip_address` | String (nullable) | Private (-) |
| `user_agent` | Text (nullable) | Private (-) |
| `created_at` | Timestamp | Private (-) |
| `updated_at` | Timestamp | Private (-) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `user()` | Public (+) | **Parameter:** —<br>**Return type:** BelongsTo<br>**Fungsi:** Relasi ke User (pelaku aktivitas) |
| `record(string $aktivitas, ?string $deskripsi)` | Public (static +) | **Parameter:** `string $aktivitas, ?string $deskripsi = null`<br>**Return type:** self<br>**Fungsi:** Simpan log baru — user_id dari `auth()->id()`, ip_address dari `request()->ip()`, user_agent dari `request()->userAgent()` |
| `getWaktu()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Format waktu `"07 Jun 2026, 14:30:00"` |
| `getNamaPelaku()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Nama pelaku via relasi `user()->nama` (fallback `'Sistem'`) |
| `getLabelWarna()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Kode warna label: TAMBAH→`success`, UPDATE→`warning`, HAPUS→`danger`, default→`secondary` |

---

### 20. OCRService

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `executableTesseractPath` | String | Private (-) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `__construct()` | Public (+) | **Parameter:** —<br>**Return type:** —<br>**Fungsi:** Inisialisasi path executable Tesseract OCR |
| `scanDocument(string $filePath)` | Public (+) | **Parameter:** `string $filePath`<br>**Return type:** String<br>**Fungsi:** Kirim file gambar ke Tesseract OCR, terima teks mentah (raw text) |
| `cleanText(string $rawText)` | Private (-) | **Parameter:** `string $rawText`<br>**Return type:** String<br>**Fungsi:** Bersihkan simbol aneh hasil OCR yang tidak akurat |
| `extractDataPrestasi(string $text)` | Public (+) | **Parameter:** `string $text`<br>**Return type:** Array<br>**Fungsi:** Ekstrak field spesifik dari sertifikat prestasi (nama lomba, tingkat, kategori, tanggal) via regex |
| `extractDataIjazah(string $text)` | Public (+) | **Parameter:** `string $text`<br>**Return type:** Array<br>**Fungsi:** Ekstrak field dari ijazah (NIS, NPSN, nomor ijazah, tahun lulus) via regex |
| `extractDataRapor(string $text)` | Public (+) | **Parameter:** `string $text`<br>**Return type:** Array<br>**Fungsi:** Ekstrak field dari rapor (semester, kelas, tahun ajaran, nilai) via regex |
| `parseRegex(string $text, string $pattern)` | Private (-) | **Parameter:** `string $text, string $pattern`<br>**Return type:** String<br>**Fungsi:** Helper mencocokkan pola regex, tangani error jika data tidak ditemukan |

---

### 21. FileStorage

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| `disk` | String | Private (-) |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `upload($file, $folder)` | Public (+) | **Parameter:** `$file, $folder`<br>**Return type:** String (path)<br>**Fungsi:** Upload file ke direktori storage, buat nama unik, return path relatif |
| `validateFile($file)` | Public (+) | **Parameter:** `$file`<br>**Return type:** Boolean<br>**Fungsi:** Validasi format file (PDF/JPG/PNG) dan ukuran maksimal |
| `replace($oldPath, $newFile, $folder)` | Public (+) | **Parameter:** `$oldPath, $newFile, $folder`<br>**Return type:** String (path baru)<br>**Fungsi:** Hapus file lama, upload file baru ke folder yang sama, return path baru |
| `delete($path)` | Public (+) | **Parameter:** `$path`<br>**Return type:** Boolean<br>**Fungsi:** Hapus file fisik dari storage berdasarkan path |
| `getFile($path)` | Public (+) | **Parameter:** `$path`<br>**Return type:** Stream/BinaryFileResponse<br>**Fungsi:** Ambil file untuk response download atau stream |
| `sanitizeTempPath($path)` | Public (+) | **Parameter:** `$path`<br>**Return type:** String<br>**Fungsi:** Bersihkan path dari karakter berbahaya (path traversal) via basename + regex |
| `resolveSafeTempPath($path)` | Public (+) | **Parameter:** `$path`<br>**Return type:** String<br>**Fungsi:** Resolve path canonical via realpath(), pastikan masih dalam root storage |

---

### 22. LoginRequest (FormRequest)

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| — | — | — |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `authorize()` | Public (+) | **Parameter:** —<br>**Return type:** Boolean<br>**Fungsi:** return `true` (semua user diizinkan akses) |
| `rules()` | Public (+) | **Parameter:** —<br>**Return type:** Array<br>**Fungsi:** Validasi `email` (required, string), `password` (required, string) |
| `messages()` | Public (+) | **Parameter:** —<br>**Return type:** Array<br>**Fungsi:** Pesan error kustom bahasa Indonesia |
| `authenticate()` | Public (+) | **Parameter:** —<br>**Return type:** void<br>**Fungsi:** Cek rate limit via `ensureIsNotRateLimited()`; `Auth::attempt()` via email — jika gagal, fallback via `nomor_identitas`; jika semua gagal, `RateLimiter::hit()` + throw `ValidationException`; jika sukses, `RateLimiter::clear()` |
| `ensureIsNotRateLimited()` | Public (+) | **Parameter:** —<br>**Return type:** void<br>**Fungsi:** Cek `RateLimiter::tooManyAttempts()` > 5 — jika ya, `event(new Lockout)`, hitung `availableIn()`, throw `ValidationException` dengan pesan throttle |
| `throttleKey()` | Public (+) | **Parameter:** —<br>**Return type:** String<br>**Fungsi:** Key unik rate limiter: `strtolower(email) + '|' + ip()` |

---

### 23. ProfileUpdateRequest (FormRequest)

**Daftar Atribut:**

| Nama Atribut | Tipe Data | Visibilitas |
|---|---|---|
| — | — | — |

**Daftar Method:**

| Nama Method | Visibilitas | Keterangan |
|---|---|---|
| `rules()` | Public (+) | **Parameter:** —<br>**Return type:** Array<br>**Fungsi:** Validasi `agama` (required, string, max 50), `no_telepon` (nullable, string, max 20), `alamat` (nullable, string, max 500) |
