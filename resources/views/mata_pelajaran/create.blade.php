<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Tambah Mapel - SIMAPIS</title>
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
            <span class="tb-sem">Tambah Mapel</span>
        </div>
        <div class="tb-av">
            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
        </div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Tambah Mata Pelajaran</h1>
        <p class="pg-sub">Set mata pelajaran untuk setiap kelas sesuai kurikulum.</p>
        <form method="POST" action="{{ route('mata-pelajaran.store') }}" class="form-card">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" class="form-input" placeholder="Matematika" value="{{ old('nama_mapel') }}">
                @error('nama_mapel')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Kode</label>
                <input type="text" name="kode" class="form-input" placeholder="MTK (opsional)" value="{{ old('kode') }}">
                @error('kode')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="semua_kelas" value="1" id="semuaKelas" {{ old('semua_kelas', '1') ? 'checked' : '' }}>
                    <span style="font-size:13px;font-weight:500;color:var(--navy);margin-left:8px;">Terapkan ke semua kelas (I sampai VI)</span>
                </label>
                <span style="font-size:12px;color:#888;display:block;margin-top:4px;">
                    Dipakai untuk mapel yang sama di semua kelas, misalnya Matematika atau Bahasa Indonesia. Kalau ada kelas yang berbeda, hapus mapelnya lewat filter kelas di halaman daftar.
                </span>
            </div>
            <div class="form-group" id="grpKelas" style="{{ old('semua_kelas', '1') ? 'display:none;' : '' }}">
                <label class="form-label">Kelas</label>
                <select name="kelas" class="form-select">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k }}" {{ old('kelas') == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
                <span style="font-size:12px;color:#888;">Pilih kelas ini kalau mapel hanya dipakai di satu kelas.</span>
                @error('kelas')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="is_aktif" value="1" {{ old('is_aktif') ? 'checked' : '' }}>
                    <span style="font-size:13px;font-weight:500;color:var(--navy);margin-left:8px;">Aktif</span>
                </label>
            </div>
            <div class="form-group">
                <label class="form-label">Capaian Kompetensi (Nilai Baik)</label>
                <textarea name="capaian_kuat" class="form-input" rows="3" placeholder="Contoh: memahami makna dan mencontohkan perilaku hormat dan patuh kepada orangtua dan guru">{{ old('capaian_kuat') }}</textarea>
                <span style="font-size:12px;color:#888;">Kalimat apresiasi yang otomatis dipakai saat nilai siswa pada mapel ini baik.</span>
                @error('capaian_kuat')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Capaian Kompetensi (Perlu Peningkatan)</label>
                <textarea name="capaian_perlu" class="form-input" rows="3" placeholder="Contoh: memahami makna dan mencontohkan sikap ikhlas beramal dalam kehidupan sehari-hari">{{ old('capaian_perlu') }}</textarea>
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

<script>
(function () {
    var cb = document.getElementById('semuaKelas');
    var grp = document.getElementById('grpKelas');
    var sel = grp.querySelector('select[name="kelas"]');
    function sync() {
        grp.style.display = cb.checked ? 'none' : '';
        sel.disabled = cb.checked;
    }
    cb.addEventListener('change', sync);
    sync();
})();
</script>
</body>
</html>