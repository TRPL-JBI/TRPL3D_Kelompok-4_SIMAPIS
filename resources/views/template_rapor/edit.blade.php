<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Edit Template Rapor – SIMAPIS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="overlay" id="ov"></div>
@include('partials.sidebar-dispatcher')
<div class="main">
    <header class="tb"><div class="tb-L"><button class="hbg" id="hbg"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button><img src="{{ asset('images/logo-sd.png') }}" alt=""><span class="tb-sem">Edit Template Rapor</span></div><div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div></header>
    <main class="pc">
        <h1 class="pg-title">Edit Template Rapor</h1>
        <p class="pg-sub">Perbarui format rapor standar untuk kelas {{ $template->kelas }}.</p>
        <form method="POST" action="{{ route('template-rapor.update', $template->id) }}" class="form-card" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <select name="kelas" class="form-select" disabled>
                    <option value="{{ $template->kelas }}">{{ $template->kelas }}</option>
                </select>
                <input type="hidden" name="kelas" value="{{ $template->kelas }}">
                @error('kelas')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Nama Sekolah</label>
                <input type="text" name="nama_sekolah" class="form-input" value="{{ old('nama_sekolah', $template->nama_sekolah) }}">
                @error('nama_sekolah')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">NPSN</label>
                <input type="text" name="npsn" class="form-input" value="{{ old('npsn', $template->npsn) }}">
                @error('npsn')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-input" value="{{ old('alamat', $template->alamat) }}">
                @error('alamat')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Kepala Sekolah</label>
                <input type="text" name="kepala_sekolah" class="form-input" value="{{ old('kepala_sekolah', $template->kepala_sekolah) }}">
                @error('kepala_sekolah')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">NIP Kepala Sekolah</label>
                <input type="text" name="nip_kepala_sekolah" class="form-input" value="{{ old('nip_kepala_sekolah', $template->nip_kepala_sekolah) }}">
                @error('nip_kepala_sekolah')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Logo Sekolah</label>
                @if($template->logo_path)
                    <div style="margin-bottom:8px;">
                        <img src="{{ asset('storage/' . $template->logo_path) }}" alt="Logo" style="width:56px;height:56px;border-radius:50%;object-fit:cover;">
                        <span style="font-size:12px;color:var(--sub);margin-left:8px;">Logo saat ini</span>
                    </div>
                @endif
                <input type="file" name="logo" class="form-input" accept="image/*">
                <span class="form-helper">Kosongkan jika tidak ingin mengubah logo.</span>
                @error('logo')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-submit">Simpan</button>
                <a href="{{ route('template-rapor.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </main>
</div>

</body>
</html>