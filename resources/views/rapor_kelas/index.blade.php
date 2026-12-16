<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Rapor Kelas - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .filter-group { display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; margin-bottom:16px; }
        .filter-group .form-group { margin-bottom:0; flex:1; min-width:180px; }
        .nilai-cell { width:70px; text-align:center; }
        .sec-title { font-size:15px; font-weight:700; color:var(--navy); margin:24px 0 10px; }
        .ekstra-chip { display:inline-block; background:#eef5ff; color:#0D5598; border:1px solid #cfe2ff; border-radius:20px; padding:3px 10px; font-size:12px; margin:2px 3px 2px 0; }
        table.rapor-table { width:100%; border-collapse:collapse; font-size:13px; }
        table.rapor-table th, table.rapor-table td { border:1px solid #e3e8ef; padding:6px 8px; text-align:left; vertical-align:middle; }
        table.rapor-table th { background:#f2f5f9; color:var(--navy); font-weight:600; position:sticky; top:0; }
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
            <span class="tb-sem">Rapor Kelas</span>
        </div>
        <div class="tb-av">
            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
        </div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Rapor Kelas</h1>
        <p class="pg-sub">Lihat dan perbarui nilai pengetahuan, ekstrakurikuler, serta catatan wali kelas per siswa.</p>

        @if(session('status'))
        <div class="status-toast">{{ session('status') }}</div>
        @endif

        <form method="GET" action="{{ route('rapor-kelas.index') }}" class="card" style="padding:20px;">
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
                        <a href="{{ route('rapor-kelas.index') }}" class="btn btn-reset">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @if($kelas && $tahunAjaranId)
            @if($mapels->isNotEmpty())
            <div class="sec-title">Nilai Pengetahuan (UAS)</div>
            <form method="POST" action="{{ route('rapor-kelas.nilai.update') }}">
                @csrf
                <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                <div class="card-table" style="overflow:auto;max-height:60vh;">
                    <table class="rapor-table">
                        <thead>
                            <tr>
                                <th style="width:36px;">No</th>
                                <th style="min-width:140px;">Nama Siswa</th>
                                @foreach($mapels as $mp)
                                    <th style="min-width:76px;">{{ $mp->nama_mapel }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($siswa as $i => $s)
                            @php $nilaiSiswa = $nilaiPengetahuan->get($s->id, collect())->keyBy('mapel_id'); @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><strong>{{ $s->nama }}</strong><br><span style="color:var(--gray-ph);font-size:11px;">{{ $s->nomor_identitas }}</span></td>
                                @foreach($mapels as $mp)
                                    @php $nilai = $nilaiSiswa->get($mp->id); @endphp
                                    <td>
                                        <input type="number" step="0.01" min="0" max="100"
                                            name="nilai[{{ $s->id }}][{{ $mp->id }}]"
                                            class="form-input nilai-cell"
                                            value="{{ $nilai ? $nilai->nilai : '' }}" placeholder="-">
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr><td colspan="{{ $mapels->count() + 2 }}" class="empty">Tidak ada siswa di kelas ini.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if($siswa->isNotEmpty())
                <div style="margin-top:12px;">
                    <button type="submit" class="btn-submit">Simpan Nilai</button>
                </div>
                @endif
            </form>
            @endif

            <div class="sec-title">Ekstrakurikuler &amp; Catatan Wali Kelas</div>
            <form method="POST" action="{{ route('rapor-kelas.catatan.update') }}">
                @csrf
                <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                <div class="card-table">
                    <table>
                        <thead><tr><th style="width:36px;">No</th><th style="min-width:150px;">Nama Siswa</th><th style="width:45%;">Ekstrakurikuler</th><th>Catatan Wali Kelas</th></tr></thead>
                        <tbody>
                        @forelse($siswa as $i => $s)
                            @php $cat = $catatan->get($s->id); @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><strong>{{ $s->nama }}</strong><br><span style="color:var(--gray-ph);font-size:11px;">{{ $s->nomor_identitas }}</span></td>
                                <td>
                                    @forelse($ekstra->get($s->id, collect()) as $en)
                                        <span class="ekstra-chip">{{ $en->ekstrakurikuler->nama_ekstra ?? '-' }} · {{ $en->predikat }}</span>
                                    @empty
                                        <span style="color:var(--gray-ph);font-size:12px;">-</span>
                                    @endforelse
                                </td>
                                <td>
                                    <textarea name="catatan[{{ $s->id }}]" class="form-input" rows="2" style="resize:vertical;">{{ old('catatan.' . $s->id, $cat ? $cat->catatan : '') }}</textarea>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty">Tidak ada siswa di kelas ini.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if($siswa->isNotEmpty())
                <div style="margin-top:12px;">
                    <button type="submit" class="btn-submit">Simpan Catatan</button>
                </div>
                @endif
            </form>
        @else
        <div class="status-toast" style="background:#e8f0fe;color:#1a56db;">Silakan pilih kelas dan tahun ajaran untuk menampilkan rapor kelas.</div>
        @endif
    </main>
</div>

</body>
</html>