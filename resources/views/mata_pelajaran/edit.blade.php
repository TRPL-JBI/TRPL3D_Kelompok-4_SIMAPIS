<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Edit Mapel - SIMAPIS</title>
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
            <span class="tb-sem">Edit Mapel</span>
        </div>
        <div class="tb-av">
            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
        </div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Edit Mata Pelajaran</h1>
        <p class="pg-sub">Perbarui data mata pelajaran kelas {{ $mapel->kelas }}.</p>
        <form method="POST" action="{{ route('mata-pelajaran.update', $mapel->id) }}" class="form-card">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" class="form-input" value="{{ old('nama_mapel', $mapel->nama_mapel) }}">
                @error('nama_mapel')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Kode</label>
                <input type="text" name="kode" class="form-input" value="{{ old('kode', $mapel->kode) }}">
                @error('kode')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <select name="kelas" class="form-select">
                    @foreach($kelasList as $k)
                        <option value="{{ $k }}" {{ old('kelas', $mapel->kelas) == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
                @error('kelas')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="is_aktif" value="1" {{ (old('is_aktif', $mapel->is_aktif)) ? 'checked' : '' }}>
                    <span style="font-size:13px;font-weight:500;color:var(--navy);margin-left:8px;">Aktif</span>
                </label>
            </div>
            <div class="form-group">
                <label class="form-label">Capaian Kompetensi (Nilai Baik)</label>
                <textarea name="capaian_kuat" class="form-input" rows="3" placeholder="Contoh: memahami makna dan mencontohkan perilaku hormat dan patuh kepada orangtua dan guru">{{ old('capaian_kuat', $mapel->capaian_kuat) }}</textarea>
                <span style="font-size:12px;color:#888;">Kalimat apresiasi yang otomatis dipakai saat nilai siswa pada mapel ini baik.</span>
                @error('capaian_kuat')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Capaian Kompetensi (Perlu Peningkatan)</label>
                <textarea name="capaian_perlu" class="form-input" rows="3" placeholder="Contoh: memahami makna dan mencontohkan sikap ikhlas beramal dalam kehidupan sehari-hari">{{ old('capaian_perlu', $mapel->capaian_perlu) }}</textarea>
                <span style="font-size:12px;color:#888;">Kalimat yang otomatis dipakai saat nilai siswa pada mapel ini perlu ditingkatkan.</span>
                @error('capaian_perlu')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-submit">Simpan</button>
                <a href="{{ route('mata-pelajaran.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </main>
</div>

</body>
</html>