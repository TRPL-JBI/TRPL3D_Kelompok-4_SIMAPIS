# Laporan Implementasi Web Application Firewall (WAF) — SIMAPIS

## 1. Latar Belakang

Sistem Informasi Manajemen Arsip Prestasi, Ijazah, dan Rapor (SIMAPIS) adalah aplikasi web yang menyimpan data sensitif siswa, guru, dan sekolah. Sebagai aplikasi yang diakses oleh berbagai pengguna (admin, guru, siswa, kepala sekolah) melalui jaringan internet, SIMAPIS rentan terhadap serangan siber seperti:

- **SQL Injection** — manipulasi query database
- **XSS (Cross-Site Scripting)** — injeksi skrip jahat
- **Path Traversal** — akses file di luar direktori yang diizinkan
- **Command Injection** — eksekusi perintah sistem
- **File Inclusion (LFI/RFI)** — include file jarak jauh

Oleh karena itu, diperlukan Web Application Firewall (WAF) kustom yang terintegrasi langsung ke dalam aplikasi untuk mendeteksi dan memblokir serangan sebelum mencapai logic aplikasi. WAF kustom dipilih agar:

- Monitoring dapat dilakukan langsung dari dashboard admin SIMAPIS
- Rules deteksi dapat disesuaikan dengan kebutuhan spesifik aplikasi
- Semua serangan tercatat dalam database untuk analisis forensik

## 2. Tujuan

1. Mendeteksi dan memblokir serangan web berbasis signature
2. Mencatat seluruh percobaan serangan ke dalam tabel `waf_logs`
3. Menyediakan dashboard monitoring untuk admin
4. Mengelompokkan serangan berdasarkan severity (LOW, MEDIUM, HIGH, CRITICAL)

## 3. Arsitektur WAF

### 3.1 Alur Kerja

```
Request Masuk
     │
     ▼
┌─────────────────────────────┐
│  WafMiddleware (Global)     │
│  1. Cek excludedPaths       │
│  2. Decode URI/Query/Body   │
│  3. Scan 7 kategori rules   │
│  4. Jika cocok → BLOCK/LOG  │
└─────────┬───────────────────┘
          │
          ▼
┌─────────────────────────────┐
│  Controller / Logic Aplikasi│
└─────────────────────────────┘
```

Middleware WafMiddleware dipasang secara **global** di `bootstrap/app.php` menggunakan `->withMiddleware()`, sehingga semua request HTTP (kecuali path yang di-exclude) akan melewati pemeriksaan keamanan.

### 3.2 Struktur Komponen

```
app/
├── Http/
│   └── Middleware/
│       └── WafMiddleware.php      ← Logic deteksi & pemblokiran
├── Models/
│   └── WafLog.php                 ← Model ORM untuk tabel waf_logs
├── Http/
│   └── Controllers/
│       └── Admin/
│           └── WafController.php  ← Controller dashboard monitoring
database/
└── migrations/
    └── 2026_06_07_213450_create_waf_logs_table.php
routes/
└── web.php                        ← Route WAF (prefix admin)
resources/
└── views/
    └── admin/
        └── waf/
            ├── index.blade.php    ← Dashboard monitoring
            └── show.blade.php     ← Detail payload serangan
```

## 4. Tabel Log WAF

Tabel `waf_logs` menyimpan data serangan dengan struktur berikut:

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| id | bigint (PK) | Primary key |
| ip_address | varchar(45) | IP address penyerang |
| method | varchar(10) | HTTP method (GET/POST/PUT/DELETE) |
| full_url | text | URL lengkap request |
| uri | text | Path URI request |
| query_string | text | Query string parameter |
| user_agent | text | User-Agent header |
| attack_type | varchar(50) | Jenis serangan (SQL Injection, XSS, dll) |
| attack_pattern | text | Regex pattern yang cocok |
| payload | text | Potongan payload yang terdeteksi |
| location | varchar(20) | Lokasi deteksi (REQUEST_URI/QUERY_STRING/REQUEST_BODY/HEADER) |
| severity | varchar(10) | Tingkat keparahan (LOW/MEDIUM/HIGH/CRITICAL) |
| action_taken | varchar(20) | Tindakan (BLOCKED/LOGGED_ONLY) |
| user_id | bigint (nullable) | ID user yang login (jika ada) |
| created_at | timestamp | Waktu serangan |

## 5. Kategori Deteksi

### 5.1 SQL Injection (severity: CRITICAL)
- **Lokasi**: QUERY_STRING, REQUEST_BODY, REQUEST_URI
- **Contoh pola**: `UNION SELECT`, `OR 1=1`, `DROP TABLE`, `SLEEP()`, `BENCHMARK()`
- **Cara kerja**: Mendeteksi keyword SQL berbahaya yang dikombinasikan dengan struktur query

### 5.2 Cross-Site Scripting / XSS (severity: CRITICAL)
- **Lokasi**: QUERY_STRING, REQUEST_BODY, REQUEST_URI
- **Contoh pola**: `<script>`, `javascript:`, `onerror=`, `alert()`, `eval()`
- **Cara kerja**: Mendeteksi tag HTML berbahaya dan event handler JavaScript

### 5.3 Path Traversal (severity: HIGH)
- **Lokasi**: REQUEST_URI, QUERY_STRING
- **Contoh pola**: `../`, `..\\`, `%2e%2e%2f`, `/etc/passwd`
- **Cara kerja**: Mendeteksi upaya akses direktori di luar document root

### 5.4 Command Injection (severity: CRITICAL)
- **Lokasi**: QUERY_STRING, REQUEST_BODY, REQUEST_URI
- **Contoh pola**: `` `command` ``, `whoami`, `cat /etc`, `; sh`, `exec()`, `system()`
- **Cara kerja**: Mendeteksi perintah sistem operasi dalam input

### 5.5 File Inclusion (severity: CRITICAL)
- **Lokasi**: QUERY_STRING, REQUEST_BODY
- **Contoh pola**: `include()`, `base64_decode()`, `php://input`, `data://`
- **Cara kerja**: Mendeteksi upaya LFI (Local File Inclusion) dan RFI (Remote File Inclusion)

### 5.6 Parameter Pollution (severity: MEDIUM)
- **Lokasi**: REQUEST_BODY, QUERY_STRING
- **Contoh pola**: `is_admin=1`, `role_id=1`, `GRANT PRIVILEGES`
- **Cara kerja**: Mendeteksi upaya privilege escalation via parameter

### 5.7 Suspicious Header (severity: MEDIUM)
- **Lokasi**: HEADER (User-Agent)
- **Contoh pola**: User-Agent mengandung `sqlmap`, `nikto`, `nmap`, `burp suite`, `curl`
- **Cara kerja**: Mendeteksi tools otomatis yang digunakan untuk penetration testing

## 6. Dashboard Monitoring WAF

Admin dapat mengakses dashboard WAF melalui menu "WAF Monitoring" di sidebar (khusus role admin).

### 6.1 Statistik (4 kartu)
| Kartu | Deskripsi |
|-------|-----------|
| Total Request Diblokir | Jumlah seluruh serangan yang berhasil diblokir |
| Serangan Hari Ini | Jumlah serangan yang terjadi hari ini |
| Jenis Serangan Terdeteksi | Banyaknya jenis serangan unik yang pernah terdeteksi |
| Serangan Terbanyak (1 IP) | Jumlah serangan dari IP paling aktif |

### 6.2 Grafik
Grafik batang menampilkan tren serangan selama 7 hari terakhir untuk membantu admin melihat pola serangan.

### 6.3 Filter & Pencarian
- Pencarian teks (IP, URI, payload)
- Filter berdasarkan jenis serangan (attack_type)
- Filter berdasarkan severity

### 6.4 Tabel Log
Tabel menampilkan 50 data per halaman dengan kolom: Waktu, IP, Method, URI, Attack Type, Severity, Location, Payload, Aksi (Detail/Hapus).

### 6.5 Detail Log
Halaman detail menampilkan informasi lengkap request dan serangan, termasuk payload mentah yang diformat dalam `<pre>`.

## 7. Cara Kerja Middleware

```
function handle(Request $request, Closure $next): Response
{
    // 1. Cek apakah path masuk excludedPaths (/_debugbar/, /waf/*)
    if (isExcluded($request->path()))
        return $next($request)

    // 2. Decode input dari berbagai lokasi
    checks = [
        REQUEST_URI    → uri + urldecode(uri)
        QUERY_STRING   → query + urldecode(query)
        REQUEST_BODY   → body + urldecode(body) + json_encode(allInputs)
        HEADER         → userAgent + headers
    ]

    // 3. Loop semua rules & lokasi
    for each attackType → rules:
        for each location → patterns:
            if preg_match(pattern, content):
                // 4. LOG ke database (WafLog::create)
                // 5. Jika severity != LOW → BLOCK (403)
                //    Jika severity == LOW → hanya LOG, lanjutkan request

    // 6. Jika tidak ada kecocokan → lanjutkan ke controller
    return $next($request)
}
```

### Excluded Paths
- `/up` — health check
- `/_debugbar/*` — Laravel Debugbar
- `/ignition/*` — Laravel error page
- `/telescope/*` — Laravel Telescope
- `/waf/*` — halaman monitoring WAF sendiri

## 8. Registrasi Middleware

Di `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
        'waf'  => \App\Http\Middleware\WafMiddleware::class,
    ]);
    // Global — berlaku untuk semua request web
    $middleware->append(\App\Http\Middleware\WafMiddleware::class);
})
```

## 9. Route API

| Method | URL | Controller | Deskripsi |
|--------|-----|-----------|-----------|
| GET | `/waf` | WafController@index | Dashboard monitoring |
| GET | `/waf/{id}` | WafController@show | Detail log serangan |
| DELETE | `/waf/{id}` | WafController@destroy | Hapus satu log |
| DELETE | `/waf-clear` | WafController@clear | Hapus semua log |

Semua route WAF berada di dalam grup middleware `role:admin`, sehingga hanya admin yang dapat mengaksesnya.

## 10. Cara Pengujian

### 10.1 Uji SQL Injection
```
GET /siswa?search=1' OR '1'='1
GET /prestasi?id=1 UNION SELECT * FROM users
```

**Hasil yang diharapkan**: Response HTTP 403 "Request diblokir oleh WAF. Deteksi: SQL Injection"

### 10.2 Uji XSS
```
GET /siswa?search=<script>alert('xss')</script>
```

**Hasil yang diharapkan**: Response HTTP 403 "Request diblokir oleh WAF. Deteksi: XSS"

### 10.3 Uji Path Traversal
```
GET /../../etc/passwd
```

**Hasil yang diharapkan**: Response HTTP 403 "Request diblokir oleh WAF. Deteksi: Path Traversal"

### 10.4 Verifikasi Log
Setelah pengujian, buka dashboard WAF di `/waf` untuk melihat log serangan yang tercatat.

## 11. Kesimpulan

Implementasi WAF kustom pada SIMAPIS berhasil menyediakan:

1. **Deteksi multi-layer** — Memindai 4 lokasi (URI, query string, request body, header) dengan 7 kategori deteksi dan 70+ regex pattern
2. **Pemblokiran bertingkat** — Severity CRITICAL/HIGH langsung diblokir (403), MEDIUM diblokir, LOW hanya dicatat
3. **Logging lengkap** — Semua serangan tercatat di database dengan detail IP, payload, dan konteks request
4. **Dashboard monitoring** — Admin dapat memonitor serangan secara real-time dengan statistik, grafik, dan filter
5. **Zero-day ready** — Rules bersifat modular; pola baru dapat ditambahkan kapan saja tanpa mengubah struktur kode

Dengan implementasi ini, SIMAPIS memiliki lapisan keamanan tambahan di level aplikasi yang melindungi data sensitif siswa dan sekolah dari serangan siber berbasis web.
