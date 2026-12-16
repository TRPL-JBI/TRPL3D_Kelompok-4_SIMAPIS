<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Tambah Tahun Ajaran - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="overlay" id="ov"></div>
@include('partials.sidebar-dispatcher')
<div class="main">
    <header class="tb">
        <div class="tb-L">
            <button class="hbg" id="hbg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <img src="{{ asset('images/logo-sd.webp') }}" alt="">
            <span class="tb-sem">Tambah Tahun Ajaran</span>
        </div>
        <div class="tb-av">
            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
        </div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Tambah Tahun Ajaran</h1>
        <p class="pg-sub">Buat tahun ajaran baru untuk mengelola wali kelas.</p>
        <form method="POST" action="{{ route('tahun-ajaran.store') }}" class="form-card">
            @csrf
            <div class="form-group">
                <label class="form-label">Tahun Awal</label>
                <input type="text" name="tahun_awal" class="form-input" placeholder="2025" value="{{ old('tahun_awal') }}" maxlength="4">
                @error('tahun_awal')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Tahun Akhir</label>
                <input type="text" name="tahun_akhir" class="form-input" placeholder="2026" value="{{ old('tahun_akhir') }}" maxlength="4">
                @error('tahun_akhir')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Semester</label>
                <select name="semester" class="form-select">
                    <option value="">-- Pilih Semester --</option>
                    <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
                @error('semester')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}>
                    <span style="font-size:13px;font-weight:500;color:var(--navy);margin-left:8px;">Aktifkan sebagai tahun ajaran berjalan</span>
                </label>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-submit">Simpan</button>
                <a href="{{ route('tahun-ajaran.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </main>
</div>

</body>
</html>