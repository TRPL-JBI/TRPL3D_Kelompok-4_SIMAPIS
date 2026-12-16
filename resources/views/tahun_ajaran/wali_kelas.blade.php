<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Atur Wali Kelas - {{ $ta->label ?? $ta->tahun }}</title>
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
            <button class="hbg" id="hbg" aria-label="Menu"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <img src="{{ asset('images/logo-sd.webp') }}" alt="">
            <span class="tb-sem">Atur Wali Kelas</span>
        </div>
        <div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Atur Wali Kelas</h1>
        <p class="pg-sub">{{ $ta->label }}</p>

        @if(session('status'))
        <div class="status-toast">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('tahun-ajaran.wali-kelas.update', $ta->id) }}">
            @csrf
            <div class="wk-grid">
                @foreach($kelasList as $kelas)
                <div class="wk-item">
                    <div class="wk-label">
                        Kelas <span class="wk-badge">{{ $kelas }}</span>
                    </div>
                    @php $current = $waliPerKelas[$kelas] ?? null; @endphp
                    @if($current)
                    <div class="wk-current">Wali kelas saat ini: <strong>{{ $current->nama }}</strong></div>
                    @else
                    <div class="wk-current" style="color:var(--sub);">Belum ada wali kelas</div>
                    @endif
                    <select name="guru_{{ Str::slug($kelas, '_') }}" class="wk-select">
                        <option value="">-- Pilih Wali Kelas --</option>
                        @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ $current && $current->id == $guru->id ? 'selected' : '' }}>{{ $guru->nama }}</option>
                        @endforeach
                    </select>
                </div>
                @endforeach
            </div>
            <div class="form-actions">
                <a href="{{ route('tahun-ajaran.index') }}" class="btn-back">Kembali</a>
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>
        </form>
    </main>
</div>


</body>
</html>