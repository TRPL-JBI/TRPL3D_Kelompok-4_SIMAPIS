<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Input Nilai Ekstrakurikuler - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .filter-group { display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; margin-bottom:16px; }
        .filter-group .form-group { margin-bottom:0; flex:1; min-width:180px; }
        .ekstra-list { display:flex; flex-direction:column; gap:6px; }
        .ekstra-item { display:flex; align-items:center; gap:8px; flex-wrap:wrap; font-size:12.5px; color:var(--navy); background:#f6f8fb; border:1px solid #e6ebf1; border-radius:8px; padding:6px 10px; }
        .ekstra-item .badge { font-weight:600; color:#0D5598; }
        .ekstra-item form { margin-left:auto; }
        .btn-del { background:none; border:none; cursor:pointer; color:#d64545; font-weight:600; font-size:12px; }
        .add-form { display:flex; gap:8px; flex-wrap:wrap; align-items:center; margin-top:8px; }
        .add-form select, .add-form input { font-size:12.5px; padding:6px 8px; border-radius:6px; border:1px solid #cdd5df; background:var(--w); color:var(--navy); font-family:var(--font); }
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
            <span class="tb-sem">Nilai Ekstrakurikuler</span>
        </div>
        <div class="tb-av">
            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
        </div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Input Nilai Ekstrakurikuler</h1>
        <p class="pg-sub">Isi predikat dan keterangan kegiatan ekstrakurikuler per siswa.</p>

        @if(session('status'))
        <div class="status-toast">{{ session('status') }}</div>
        @endif

        @if($errors->any())
        <div class="status-toast" style="background:#fee2e2;color:#991b1b;">{{ $errors->first() }}</div>
        @endif

        <form method="GET" action="{{ route('nilai-ekstrakurikuler.index') }}" class="card" style="padding:20px;">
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
                        <a href="{{ route('nilai-ekstrakurikuler.index') }}" class="btn-cancel">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @if($kelas && $tahunAjaranId)
            <div class="card-table">
                <table>
                    <thead><tr><th style="width:40px;">No</th><th>NISN</th><th>Nama Siswa</th><th>Ekstrakurikuler</th></tr></thead>
                    <tbody>
                    @forelse($siswa as $i => $s)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $s->nomor_identitas }}</td>
                            <td><strong>{{ $s->nama }}</strong></td>
                            <td>
                                <div class="ekstra-list">
                                    @forelse($nilaiBySiswa->get($s->id, collect()) as $nila)
                                        <div class="ekstra-item">
                                            <span class="badge">{{ $nila->ekstrakurikuler->nama_ekstra ?? '-' }}</span>
                                            <span>Predikat: {{ $nila->predikat }}</span>
                                            @if($nila->keterangan)<span style="color:var(--sub);">— {{ $nila->keterangan }}</span>@endif
                                            <form method="POST" action="{{ route('nilai-ekstrakurikuler.destroy', $nila->id) }}" onsubmit="return confirm('Hapus nilai ekstrakurikuler ini?');">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="label" value="x">
                                                <button type="submit" class="btn-del">Hapus</button>
                                            </form>
                                        </div>
                                    @empty
                                        <span style="color:var(--gray-ph);font-size:12.5px;">Belum ada nilai ekstrakurikuler.</span>
                                    @endforelse

                                    <form method="POST" action="{{ route('nilai-ekstrakurikuler.store') }}" class="add-form">
                                        @csrf
                                        <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                                        <input type="hidden" name="user_id" value="{{ $s->id }}">
                                        <select name="ekstrakurikuler_id" required>
                                            <option value="">-- Pilih Ekstra --</option>
                                            @foreach($ekstras as $e)
                                                <option value="{{ $e->id }}">{{ $e->nama_ekstra }}</option>
                                            @endforeach
                                        </select>
                                        <select name="predikat" required>
                                            <option value="">-- Predikat --</option>
                                            <option value="Baik">Baik</option>
                                            <option value="Cukup">Cukup</option>
                                            <option value="Kurang">Kurang</option>
                                        </select>
                                        <input type="text" name="keterangan" placeholder="Keterangan (opsional)" style="flex:1;min-width:140px;">
                                        <button type="submit" class="btn-add" style="padding:7px 14px;font-size:12px;">Tambah</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Tidak ada siswa di kelas ini.</td></tr>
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