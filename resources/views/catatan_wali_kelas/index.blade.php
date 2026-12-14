<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Catatan Wali Kelas - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .filter-group { display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; margin-bottom:16px; }
        .filter-group .form-group { margin-bottom:0; flex:1; min-width:180px; }
        .catatan-input { width:100%; min-height:64px; resize:vertical; font-size:13px; }
    </style>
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
            <span class="tb-sem">Catatan Wali Kelas</span>
        </div>
        <div class="tb-av">
            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
        </div>
    </header>
    
    <main class="pc">
        <h1 class="pg-title">Catatan Wali Kelas</h1>
        <p class="pg-sub">Isi catatan perkembangan siswa untuk dicantumkan di rapor.</p>

        @if(session('status'))
        <div class="status-toast">{{ session('status') }}</div>
        @endif

        <form method="GET" action="{{ route('catatan-wali-kelas.index') }}" class="card" style="padding:20px;">
            <div class="filter-group">
                <div class="form-group">
                    <label class="form-label">Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasDiampu as $k)
                            <option value="{{ $k }}" {{ request('kelas') == $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" class="form-select" required>
                        <option value="">-- Pilih Tahun Ajaran --</option>
                        @foreach($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}" {{ request('tahun_ajaran_id') == $ta->id ? 'selected' : '' }}>{{ $ta->getLabelAttribute() }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn-submit" style="width:auto;padding:0 24px;margin-top:0;">Tampilkan</button>
                    @if(request('kelas') || request('tahun_ajaran_id'))
                        <a href="{{ route('catatan-wali-kelas.index') }}" class="btn-cancel">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @if($kelas && $tahunAjaranId)
            <form method="POST" action="{{ route('catatan-wali-kelas.store') }}">
                @csrf
                <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                <div class="card-table">
                    <table>
                        <thead><tr><th style="width:40px;">No</th><th>NISN</th><th>Nama Siswa</th><th>Catatan Wali Kelas</th></tr></thead>
                        <tbody>
                        @forelse($siswa as $i => $s)
                            @php $cat = $catatanMap->get($s->id); @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $s->nomor_identitas }}</td>
                                <td><strong>{{ $s->nama }}</strong></td>
                                <td>
                                    <textarea name="catatan[{{ $s->id }}]" class="form-input catatan-input" placeholder="Tulis catatan untuk {{ $s->nama }}...">{{ old('catatan.' . $s->id, $cat ? $cat->catatan : '') }}</textarea>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty">Tidak ada siswa di kelas ini.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if($siswa->isNotEmpty())
                <div style="margin-top:16px;">
                    <button type="submit" class="btn-submit">Simpan Catatan</button>
                </div>
                @endif
            </form>
        @else
        <div class="status-toast" style="background:#e8f0fe;color:#1a56db;">Silakan pilih kelas dan tahun ajaran untuk menampilkan siswa.</div>
        @endif
    </main>
</div>

</body>
</html>