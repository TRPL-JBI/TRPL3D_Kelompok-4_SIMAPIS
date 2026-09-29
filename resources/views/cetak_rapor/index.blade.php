<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Cetak Rapor - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .filter-group { display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; margin-bottom:16px; }
        .filter-group .form-group { margin-bottom:0; flex:1; min-width:180px; }
        .btn-print { display:inline-flex; align-items:center; gap:6px; padding:7px 14px; border-radius:6px; font-size:12px; font-weight:600; text-decoration:none; border:none; cursor:pointer; background:#0D5598; color:#fff; font-family:var(--font); transition:opacity .2s; }
        .btn-print:hover { opacity:.9; }
        .btn-print svg { width:14px; height:14px; }
        .btn-print-all { background:#1e7e34; }
    </style>
</head>
<body>
<div class="overlay" id="ov"></div>
@include('partials.sidebar-dispatcher')
<div class="main">
    <header class="tb"><div class="tb-L"><button class="hbg" id="hbg"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button><img src="{{ asset('images/logo-sd.png') }}" alt=""><span class="tb-sem">Cetak Rapor</span></div><div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div></header>
    <main class="pc">
        <h1 class="pg-title">Cetak Rapor PDF</h1>
        <p class="pg-sub">Pilih kelas dan tahun ajaran, lalu cetak rapor per siswa atau seluruh kelas sekaligus.</p>

        @if(session('status'))
        <div class="status-toast">{{ session('status') }}</div>
        @endif

        <form method="GET" action="{{ route('cetak-rapor.index') }}" class="card" style="padding:20px;">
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
                    <button type="submit" class="btn-submit">Tampilkan</button>
                    @if(request('kelas') || request('tahun_ajaran_id'))
                        <a href="{{ route('cetak-rapor.index') }}" class="btn btn-reset">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @if($kelas && $tahunAjaranId)
            @php $isGenap = $taTerpilih && $taTerpilih->semester === 'Genap'; @endphp
            @if($siswa->isNotEmpty())
            <div style="margin-bottom:14px;">
                <form method="POST" action="{{ route('cetak-rapor.massal') }}" onsubmit="return confirm('Cetak rapor seluruh siswa di kelas {{ $kelas }}?');">
                    @csrf
                    <input type="hidden" name="kelas" value="{{ $kelas }}">
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                    @if($isGenap)
                    <div class="form-group" style="display:inline-block;margin-right:8px;min-width:260px;vertical-align:middle;">
                        <label class="form-label">Keputusan Akhir Tahun — untuk Cetak Semua (ZIP)</label>
                        <select name="keputusan" class="form-select">
                            <option value="naik" {{ old('keputusan') == 'tidak' ? '' : 'selected' }}>Naik Kelas</option>
                            <option value="tidak" {{ old('keputusan') == 'tidak' ? 'selected' : '' }}>Tidak Naik Kelas</option>
                        </select>
                    </div>
                    @endif
                    <button type="submit" class="btn-print btn-print-all">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Cetak Semua (ZIP)
                    </button>
                </form>
            </div>
            @endif

            <div class="card-table">
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px;">No</th><th>NISN</th><th>Nama Siswa</th><th>Kelas</th>
                            @if($isGenap)<th style="width:170px;">Keputusan</th>@endif
                            <th style="width:140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($siswa as $i => $s)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $s->nomor_identitas }}</td>
                            <td><strong>{{ $s->nama }}</strong></td>
                            <td>{{ $s->kelas }}</td>
                            @if($isGenap)
                            <td>
                                <select name="keputusan" class="form-select" form="cetak-{{ $s->id }}">
                                    <option value="naik" selected>Naik Kelas</option>
                                    <option value="tidak">Tidak Naik Kelas</option>
                                </select>
                            </td>
                            @endif
                            <td>
                                <form id="cetak-{{ $s->id }}" method="POST" action="{{ route('cetak-rapor.generate') }}">
                                    @csrf
                                    <input type="hidden" name="siswa_id" value="{{ $s->id }}">
                                    <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                                    <button type="submit" class="btn-print">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        Cetak Rapor
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $isGenap ? 6 : 5 }}" class="empty">Tidak ada siswa di kelas ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        @else
        <div class="status-toast" style="background:#e8f0fe;color:#1a56db;">Silakan pilih kelas dan tahun ajaran untuk menampilkan siswa.</div>
        @endif
    </main>
</div>

</body>
</html>