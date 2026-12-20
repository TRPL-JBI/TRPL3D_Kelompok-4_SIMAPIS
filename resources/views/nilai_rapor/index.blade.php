<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Nilai Rapor - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .filter-group { display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; margin-bottom:16px; }
        .filter-group .form-group { margin-bottom:0; flex:1; min-width:180px; }
        .stepper { display:flex; gap:10px; flex-wrap:wrap; margin:20px 0; }
        .st-item { flex:1 1 150px; padding:12px 14px; border:2px solid #e3e8ef; border-radius:12px; cursor:pointer; background:#fff; transition:border-color .2s, background .2s, box-shadow .2s; }
        .st-item.curr { border-color:#0D5598; background:#eef5ff; box-shadow:0 2px 8px rgba(13,85,152,.12); }
        .st-item.done { border-color:#9eca9f; }
        .st-item .num { width:26px;height:26px;border-radius:50%;background:#cdd5df;color:#fff;font-weight:700;display:inline-flex;align-items:center;justify-content:center;font-size:13px;margin-right:8px;vertical-align:middle; }
        .st-item.curr .num { background:#0D5598; }
        .st-item.done .num { background:#1e7e34; }
        .st-item .lbl { font-weight:600; color:var(--navy); font-size:13.5px; }
        .st-item .sub { display:block; font-size:11px; color:var(--sub); margin-top:4px; }
        .ws-step { display:none; }
        .ws-step.ws-active { display:block; }
        .ws-actions { display:flex; gap:10px; margin-top:18px; }
        .step-note { font-size:12.5px; color:var(--sub); background:#f6f8fb; border:1px solid #e6ebf1; padding:8px 12px; border-radius:8px; margin-bottom:14px; }
        .wz-input { font-size:12.5px; padding:6px 8px; border-radius:6px; border:1px solid #cdd5df; background:var(--w); color:var(--navy); font-family:var(--font); max-width:90px; }
        .wz-input-wide { width:100%; max-width:100%; }
        .mapel-form select, .add-form select, .add-form input { font-size:12.5px; padding:6px 8px; border-radius:6px; border:1px solid #cdd5df; background:var(--w); color:var(--navy); font-family:var(--font); }
        .ekstra-list { display:flex; flex-direction:column; gap:6px; }
        .ekstra-item { display:flex; align-items:center; gap:8px; flex-wrap:wrap; font-size:12.5px; color:var(--navy); background:#f6f8fb; border:1px solid #e6ebf1; border-radius:8px; padding:6px 10px; }
        .ekstra-item .badge { font-weight:600; color:#0D5598; }
        .ekstra-item form { margin-left:auto; }
        .btn-del { background:none; border:none; cursor:pointer; color:#d64545; font-weight:600; font-size:12px; }
        .add-form { display:flex; gap:8px; flex-wrap:wrap; align-items:center; margin-top:8px; }
        .st-item .num .mark { font-size:14px; }
    </style>
</head>
<body>
<div class="overlay" id="ov"></div>
@include('partials.sidebar-dispatcher')
<div class="main">
    <header class="tb">
        <div class="tb-L">
            <button class="hbg" id="hbg" aria-label="Menu">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <img src="{{ asset('images/logo-sd.png') }}" alt="">
            <span class="tb-sem">Nilai Rapor</span>
        </div>
        <div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}

        </div>
    </header>
    <main class="pc">
        <h1 class="pg-title">Nilai Rapor</h1>
        <p class="pg-sub">Lengkapi nilai, ekstrakurikuler, ketidakhadiran, dan catatan wali kelas secara bertahap.</p>

        @if(session('status'))
        <div class="status-toast">{{ session('status') }}</div>
        @endif

        @if($errors->any())
        <div class="status-toast" style="background:#fee2e2;color:#991b1b;">{{ $errors->first() }}</div>
        @endif

        <form method="GET" action="{{ route('nilai-rapor.index') }}" class="card" style="padding:20px;">
            <div class="filter-group">
                <div class="form-group">
                    <label class="form-label">Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasDiampu as $k)
                            <option value="{{ $k }}" {{ $kelas == $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" class="form-select" required>
                        <option value="">-- Pilih Tahun Ajaran --</option>
                        @foreach($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}" {{ $tahunAjaranId == $ta->id ? 'selected' : '' }}>{{ $ta->getLabelAttribute() }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn-submit">Tampilkan</button>
                    @if($kelas || $tahunAjaranId)
                        <a href="{{ route('nilai-rapor.index') }}" class="btn btn-reset">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @if($kelas && $tahunAjaranId)
            @if($siswa->isEmpty())
            <div class="status-toast" style="background:#fef3c7;color:#92400e;">Tidak ada siswa di kelas ini.</div>
            @else
            <div class="stepper">
                @foreach([1 => ['Nilai Pengetahuan', 'Isi nilai per mapel'], 2 => ['Ekstrakurikuler', 'Predikat & keterangan'], 3 => ['Ketidakhadiran', 'Rekap absensi 1 tahun'], 4 => ['Catatan Wali Kelas', 'Catatan & motivasi']] as $no => [$judul, $sub])
                <div class="st-item {{ $step == $no ? 'curr' : '' }} {{ $progress[$no] ? 'done' : '' }}" data-step="{{ $no }}" onclick="showStep({{ $no }})">
                    <span class="num">
                        @if($progress[$no])
                            <span class="mark">&#10003;</span>
                        @else{{ $no }}@endif
                    </span>
                    <span class="lbl">{{ $judul }}</span>
                    <span class="sub">{{ $sub }}</span>
                </div>
                @endforeach
            </div>

            {{-- STEP 1: NILAI PENGETAHUAN --}}
            <div class="ws-step {{ $step == 1 ? 'ws-active' : '' }}" id="wz-1">
                <div class="step-note">Pilih mata pelajaran, lalu isi nilai 0-100 untuk setiap siswa. Deskripsi dibuat otomatis dari nilai.</div>
                <form method="GET" action="{{ route('nilai-rapor.index') }}" style="margin-bottom:14px;">
                    <input type="hidden" name="kelas" value="{{ $kelas }}">
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                    <input type="hidden" name="step" value="1">
                    <div class="mapel-form">
                        <select name="mapel_id" onchange="this.form.submit()">
                            @foreach($mapels as $mp)
                                <option value="{{ $mp->id }}" {{ $selectedMapel && $selectedMapel->id == $mp->id ? 'selected' : '' }}>{{ $mp->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
                <form method="POST" action="{{ route('nilai-rapor.nilai.store') }}">
                    @csrf
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                    <input type="hidden" name="mapel_id" value="{{ $selectedMapel?->id }}">
                    <div class="card-table">
                        <table>
                            <thead><tr><th style="width:40px;">No</th><th>NISN</th><th>Nama Siswa</th><th style="width:120px;">Nilai</th></tr></thead>
                            <tbody>
                            @foreach($siswa as $i => $s)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $s->nomor_identitas }}</td>
                                    <td><strong>{{ $s->nama }}</strong></td>
                                    <td>
                                        <input type="number" name="nilai[{{ $s->id }}]" class="wz-input" min="0" max="100" step="0.01" value="{{ $nilaiMap->get($s->id)->nilai ?? '' }}" placeholder="0-100">
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="ws-actions">
                        <button type="submit" class="btn-submit">Simpan Nilai</button>
                        <button type="button" class="btn btn-add"  onclick="showStep(2)">Lanjut ke Ekstrakurikuler</button>
                    </div>
                </form>
            </div>

            {{-- STEP 2: EKSTRAKURIKULER --}}
            <div class="ws-step {{ $step == 2 ? 'ws-active' : '' }}" id="wz-2">
                <div class="step-note">Tambahkan kegiatan ekstrakurikuler beserta predikatnya per siswa. Predikat: Baik, Cukup, Kurang.</div>
                <div class="card-table">
                    <table>
                        <thead><tr><th style="width:40px;">No</th><th>NISN</th><th>Nama Siswa</th><th>Ekstrakurikuler</th></tr></thead>
                        <tbody>
                        @foreach($siswa as $i => $s)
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
                                                <form method="POST" action="{{ route('nilai-rapor.ekstra.destroy', $nila->id) }}" onsubmit="return confirm('Hapus nilai ekstrakurikuler ini?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn-del">Hapus</button>
                                                </form>
                                            </div>
                                        @empty
                                            <span style="color:var(--gray-ph);font-size:12.5px;">Belum ada nilai ekstrakurikuler.</span>
                                        @endforelse
                                        <form method="POST" action="{{ route('nilai-rapor.ekstra.store') }}" class="add-form">
                                            @csrf
                                            <input type="hidden" name="kelas" value="{{ $kelas }}">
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
                                            <button type="submit" class="btn btn-add">Tambah</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="ws-actions">
                    <button type="button" class="btn-cancel" onclick="showStep(1)">Kembali</button>
                    <button type="button" class="btn btn-add" onclick="showStep(3)">Lanjut ke Ketidakhadiran</button>
                </div>
            </div>

            {{-- STEP 3: KETIDAKHADIRAN --}}
            <div class="ws-step {{ $step == 3 ? 'ws-active' : '' }}" id="wz-3">
                <div class="step-note">Isi rekap ketidakhadiran siswa selama 1 tahun ajaran (hari). Data ini otomatis tampil di bagian C rapor PDF.</div>
                <form method="POST" action="{{ route('nilai-rapor.ketidakhadiran.store') }}">
                    @csrf
                    <input type="hidden" name="kelas" value="{{ $kelas }}">
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                    <div class="card-table">
                        <table>
                            <thead><tr><th style="width:40px;">No</th><th>NISN</th><th>Nama Siswa</th><th style="width:110px;">Sakit</th><th style="width:110px;">Izin</th><th style="width:110px;">Tanpa Keterangan</th></tr></thead>
                            <tbody>
                            @foreach($siswa as $i => $s)
                                @php $k = $ketidakhadiranMap->get($s->id); @endphp
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $s->nomor_identitas }}</td>
                                    <td><strong>{{ $s->nama }}</strong></td>
                                    <td><input type="number" name="ketidakhadiran[{{ $s->id }}][sakit]" class="wz-input" min="0" max="366" value="{{ $k?->sakit }}" placeholder="0-10"></td>
                                    <td><input type="number" name="ketidakhadiran[{{ $s->id }}][izin]" class="wz-input" min="0" max="366" value="{{ $k?->izin ?? '' }}" placeholder="0-10"></td>
                                    <td><input type="number" name="ketidakhadiran[{{ $s->id }}][tanpa_keterangan]" class="wz-input" min="0" max="366" value="{{ $k?->tanpa_keterangan }}" placeholder="0-10"></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="ws-actions">
                        <button type="submit" class="btn-submit">Simpan Ketidakhadiran</button>
                    </div>
                </form>
                <div class="ws-actions">
                    <button type="button" class="btn-cancel" onclick="showStep(2)">Kembali</button>
                    <button type="button" class="btn btn-add" onclick="showStep(4)">Lanjut ke Catatan Wali Kelas</button>
                </div>
            </div>

            {{-- STEP 4: CATATAN WALI KELAS --}}
            <div class="ws-step {{ $step == 4 ? 'ws-active' : '' }}" id="wz-4">
                <div class="step-note">Tulis catatan singkat untuk masing-masing siswa. Catatan tampil di bagian D rapor PDF.</div>
                <form method="POST" action="{{ route('nilai-rapor.catatan.store') }}">
                    @csrf
                    <input type="hidden" name="kelas" value="{{ $kelas }}">
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                    <div class="card-table">
                        <table>
                            <thead><tr><th style="width:40px;">No</th><th>NISN</th><th>Nama Siswa</th><th>Catatan Wali Kelas</th></tr></thead>
                            <tbody>
                            @foreach($siswa as $i => $s)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $s->nomor_identitas }}</td>
                                    <td><strong>{{ $s->nama }}</strong></td>
                                    <td>
                                        <textarea name="catatan[{{ $s->id }}]" class="wz-input wz-input-wide" rows="3" placeholder="Contoh: Ananda sudah menunjukkan semangat belajar, tingkatkan kerajinan mengerjakan tugas.">{{ $catatanMap->get($s->id)->catatan ?? '' }}</textarea>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="ws-actions">
                        <button type="submit" class="btn-submit">Simpan Catatan</button>
                    </div>
                </form>
                <div class="ws-actions">
                    <button type="button" class="btn-cancel" onclick="showStep(3)">Kembali</button>
                </div>
                <div class="step-note" style="margin-top:16px;">Selesai. Rapor siap dicetak melalui menu <strong>Cetak Rapor PDF</strong>.</div>
            </div>
            @endif
        @else
        <div class="status-toast" style="background:#e8f0fe;color:#1a56db;">Silakan pilih kelas dan tahun ajaran untuk menampilkan form nilai rapor.</div>
        @endif
    </main>
</div>

<script>
function showStep(n) {
    for (let i = 1; i <= 4; i++) {
        const el = document.getElementById('wz-' + i);
        if (el) el.classList.toggle('ws-active', i === n);
    }
    document.querySelectorAll('.st-item').forEach(function (it) {
        it.classList.toggle('curr', Number(it.dataset.step) === n);
    });
    const top = document.querySelector('.stepper');
    if (top) top.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>
</body>
</html>
