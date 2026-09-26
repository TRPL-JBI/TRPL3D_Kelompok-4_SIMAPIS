<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Tambah Template Rapor - SIMAPIS</title>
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
    <header class="tb"><div class="tb-L"><button class="hbg" id="hbg"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button><img src="{{ asset('images/logo-sd.png') }}" alt=""><span class="tb-sem">Tambah Template Rapor</span></div><div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div></header>
    <main class="pc">
        <h1 class="pg-title">Tambah Template Rapor</h1>
        <p class="pg-sub">Buat format rapor standar untuk setiap kelas.</p>
        <form method="POST" action="{{ route('template-rapor.store') }}" class="form-card" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <select name="kelas" class="form-select">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach(['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)'] as $k)
                        <option value="{{ $k }}" {{ old('kelas') == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
                @error('kelas')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Nama Sekolah</label>
                <input type="text" name="nama_sekolah" class="form-input" placeholder="SD Negeri 2 Bengkak" value="{{ old('nama_sekolah') }}">
                @error('nama_sekolah')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Instansi Pemerintah</label>
                <input type="text" name="instansi_pemerintah" class="form-input" placeholder="PEMERINTAH KOTA BANYUWANGI" value="{{ old('instansi_pemerintah') }}">
                <span class="form-helper">Baris pertama pada kop rapor.</span>
                @error('instansi_pemerintah')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Dinas Pendidikan</label>
                <input type="text" name="dinas_pendidikan" class="form-input" placeholder="DINAS PENDIDIKAN KOTA BANYUWANGI" value="{{ old('dinas_pendidikan') }}">
                <span class="form-helper">Baris kedua pada kop rapor.</span>
                @error('dinas_pendidikan')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Alamat Sekolah</label>
                <textarea name="alamat_sekolah" class="form-input" rows="2" placeholder="JL. Raya ...{{ "\n" }}Kec. ..., Kab. ..., Provinsi ...">{{ old('alamat_sekolah') }}</textarea>
                <span class="form-helper">Alamat pada kop rapor. Gunakan baris baru untuk membuat dua baris alamat.</span>
                @error('alamat_sekolah')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Kepala Sekolah</label>
                <input type="text" name="kepala_sekolah" class="form-input" placeholder="Nama kepala sekolah" value="{{ old('kepala_sekolah') }}">
                @error('kepala_sekolah')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">NIP Kepala Sekolah</label>
                <input type="text" name="nip_kepala_sekolah" class="form-input" placeholder="NIP kepala sekolah (opsional)" value="{{ old('nip_kepala_sekolah') }}">
                @error('nip_kepala_sekolah')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Logo Sekolah</label>
                <input type="file" name="logo" class="form-input" accept="image/*">
                <span class="form-helper">Format: JPG/PNG, maksimal 2MB.</span>
                @error('logo')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Logo Tut Wuri Handayani</label>
                <input type="file" name="logo_tut_wuri" class="form-input" accept="image/*">
                <span class="form-helper">Format: JPG/PNG, maksimal 2MB. Jika kosong, dipakai logo bawaan.</span>
                @error('logo_tut_wuri')<span class="form-error">{{ $message }}</span>@enderror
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