<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Input Nilai Pengetahuan - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .filter-group { display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; margin-bottom:16px; }
        .filter-group .form-group { margin-bottom:0; flex:1; min-width:180px; }
        .nilai-input { width:90px; text-align:center; }
        .deskripsi-cell { font-size:12px; color:var(--sub); }
        .status-msg { padding:10px 14px; border-radius:8px; font-size:13px; font-weight:500; margin-bottom:16px; }
        .status-ok { background:#e6f4ea; border:1px solid #b7e1cd; color:#137333; }
        .status-info { background:#e8f0fe; border:1px solid #b7cdf4; color:#1a56db; }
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
            <span class="tb-sem">Input Nilai Pengetahuan</span>
        </div>
        <div class="tb-av">
            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
        </div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Input Nilai Pengetahuan</h1>
        <p class="pg-sub">Pilih kelas, tahun ajaran, dan mata pelajaran untuk menginput nilai UAS siswa.</p>

        @if(session('status'))
        <div class="status-msg status-ok">{{ session('status') }}</div>
        @endif

        <form method="GET" action="{{ route('nilai-pengetahuan.index') }}" class="card" style="padding:20px;">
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
                @if($kelas)
                <div class="form-group">
                    <label class="form-label">Mata Pelajaran</label>
                    <select name="mapel_id" class="form-select">
                        <option value="">-- Pilih Mapel --</option>
                        @foreach($mapels as $mp)
                            <option value="{{ $mp->id }}" {{ $mapelId == $mp->id ? 'selected' : '' }}>{{ $mp->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn-submit" style="width:auto;padding:0 24px;margin-top:0;">Tampilkan</button>
                    @if(request('kelas') || request('tahun_ajaran_id'))
                        <a href="{{ route('nilai-pengetahuan.index') }}" class="btn-cancel">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @if($kelas && $tahunAjaranId)
            @if(!$mapelId)
            <div class="status-msg status-info">Pilih salah satu mata pelajaran untuk mulai menginput nilai.</div>
            @else
            <form method="POST" action="{{ route('nilai-pengetahuan.store') }}" id="formNilai">
                @csrf
                <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                <input type="hidden" name="mapel_id" value="{{ $mapelId }}">

                <div class="card-table">
                    <table>
                        <thead><tr><th>No</th><th>NISN</th><th>Nama Siswa</th><th>Nilai UAS</th><th>Deskripsi</th></tr></thead>
                        <tbody>
                        @forelse($siswa as $i => $s)
                            @php
                                $nilai = $nilaiMap->get($s->id);
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $s->nomor_identitas }}</td>
                                <td><strong>{{ $s->nama }}</strong></td>
                                <td>
                                    <input type="number" name="nilai[{{ $s->id }}]"
                                        class="form-input nilai-input"
                                        min="0" max="100" step="0.01"
                                        value="{{ old('nilai.' . $s->id, $nilai ? $nilai->nilai : '') }}"
                                        placeholder="0-100">
                                </td>
                                <td class="deskripsi-cell">
                                    @if($nilai && $nilai->deskripsi)
                                        {{ $nilai->deskripsi }}
                                    @else
                                        <span style="color:var(--gray-ph);">Otomatis</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty">Tidak ada siswa di kelas ini.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if($siswa->isNotEmpty())
                <div style="margin-top:16px;">
                    <button type="submit" class="btn-submit">Simpan Nilai</button>
                </div>
                @endif
            </form>
            @endif
        @else
        <div class="status-msg status-info">Silakan pilih kelas dan tahun ajaran untuk menampilkan siswa.</div>
        @endif
    </main>
</div>

</body>
</html>