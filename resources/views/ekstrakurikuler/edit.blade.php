<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Edit Ekstrakurikuler - SIMAPIS</title>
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
            <span class="tb-sem">Edit Ekstrakurikuler</span>
        </div>
        <div class="tb-av">
            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
        </div>
    </header>
    
    <main class="pc">
        <h1 class="pg-title">Edit Ekstrakurikuler</h1>
        <p class="pg-sub">Perbarui data kegiatan ekstrakurikuler.</p>
        <form method="POST" action="{{ route('ekstrakurikuler.update', $ekstra->id) }}" class="form-card">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Ekstrakurikuler</label>
                <input type="text" name="nama_ekstra" class="form-input" placeholder="Pramuka" value="{{ old('nama_ekstra', $ekstra->nama_ekstra) }}">
                @error('nama_ekstra')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-input" rows="3" placeholder="Deskripsi singkat (opsional)">{{ old('keterangan', $ekstra->keterangan) }}</textarea>
                @error('keterangan')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
                <a href="{{ route('ekstrakurikuler.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </main>
</div>

</body>
</html>