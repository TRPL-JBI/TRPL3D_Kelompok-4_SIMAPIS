<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Nilai Rapor {{ $siswa->nama }} - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Jarak antar field diseragamkan lewat satu token --gap. */
        :root { --gap: 12px; }

        .sec-title { font-size:14px; font-weight:700; color:var(--navy); margin:0 0 4px; }
        .sec-desc { font-size:12px; color:var(--sub); margin:0 0 16px; }

        /* ── 1. Tabel nilai pengetahuan ── */
        .tabel-nilai td { vertical-align:middle; }
        .tabel-nilai th.c-nilai, .tabel-nilai td.c-nilai { width:112px; text-align:center; }
        .nilai-input { width:92px; text-align:center; }
        .deskripsi { font-size:12px; color:var(--sub); line-height:1.5; }

        /* ── 2. Ekstrakurikuler: grid agar tiap kolom rata di semua baris ── */
        .ekstra-list { display:flex; flex-direction:column; gap:var(--gap); margin-bottom:var(--gap); }
        .ekstra-grid { display:grid; grid-template-columns:minmax(170px,1fr) 104px minmax(190px,1.4fr) 78px; gap:var(--gap); align-items:center; }
        .ekstra-head { padding-bottom:6px; border-bottom:1px solid var(--bd); margin-bottom:2px; }
        .ekstra-head span { font-size:11px; font-weight:700; color:var(--sub); text-transform:uppercase; letter-spacing:.5px; }
        .ekstra-head span:last-child { text-align:center; }
        .ekstra-row .btn-hapus { width:100%; }
        .ekstra-row input[type="hidden"] { display:none; }
        .ekstra-row.akan-dihapus { opacity:.5; }
        .ekstra-row.akan-dihapus select,
        .ekstra-row.akan-dihapus input[type="text"] { text-decoration:line-through; }

        /* ── 3. Ketidakhadiran ── */
        .row3 { display:grid; grid-template-columns:repeat(3, minmax(0,1fr)); gap:var(--gap); }
        .row3 .form-group { margin-bottom:0; }

        .btn-hapus { background:#FEE2E2; color:var(--red); }
        .btn-hapus:hover { background:#FECACA; }

        @media(max-width:820px){
            .ekstra-head { display:none; }
            .ekstra-grid { grid-template-columns:1fr; }
            .row3 { grid-template-columns:1fr; }
        }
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
            <span class="tb-sem">Input Nilai Rapor</span>
        </div>
        <div class="tb-av">
            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
        </div>
    </header>
    
    <main class="pc">
        <a href="{{ route('akademik.index', ['kelas' => $kelasRapor, 'tahun_ajaran_id' => $tahunAjaran->id]) }}" class="btn-back">&larr; Kembali ke Daftar Siswa</a>

        <h1 class="pg-title" style="margin-top:16px;">{{ $siswa->nama }}</h1>
        <p class="pg-sub">{{ $tahunAjaran->getLabelAttribute() }} &middot; Kelas {{ $kelasRapor }} &middot; NISN {{ $siswa->nomor_identitas }}</p>

        @if(session('error'))
        <div class="status-toast" style="background:#FEE2E2;color:#991B1B;">{{ session('error') }}</div>
        @endif

        @if($errors->any())
        <div class="status-toast" style="background:#FEE2E2;color:#991B1B;">
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        @if($keputusan)
        <div class="status-toast" style="background:#D1FAE5;color:#065F46;">
            {{ $siswa->nama }} sudah diputuskan
            {{ $keputusan->naik() ? 'naik kelas ke '.$keputusan->kelas_tujuan : 'tinggal kelas' }}.
            Data rapor di bawah sudah dikunci dan hanya bisa dibaca.
        </div>
        @elseif($terkunci)
        <div class="status-toast" style="background:#D1FAE5;color:#065F46;">
            Rapor semester {{ $tahunAjaran->semester }} {{ $siswa->nama }} sudah ditutup dan dibekukan
            bersama rapor akhir kelasnya. Data di bawah hanya bisa dibaca.
        </div>
        @endif

        <form method="POST" action="{{ route('akademik.nilai.update', ['siswaId' => $siswa->id]) }}">
            @csrf
            <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaran->id }}">

            {{-- Fieldset menonaktifkan seluruh kontrol di dalamnya sekaligus,
                 termasuk tombol Simpan, saat rapor sudah dikunci. --}}
            <fieldset @disabled($terkunci) style="border:0;padding:0;margin:0;min-width:0;">

            <div class="card-table" style="margin-bottom:20px;">
                <div style="padding:20px;border-bottom:1px solid var(--bd);">
                    <h2 class="sec-title">1. Nilai Pengetahuan</h2>
                    <p class="sec-desc">Isi nilai 0&ndash;100 per mata pelajaran. Kosongkan bila belum dinilai.</p>

                    @if($mapels->isEmpty())
                        <div class="empty">Belum ada mata pelajaran aktif untuk kelas {{ $siswa->kelas }}.</div>
                    @else
                    <div style="overflow-x:auto;">
                        <table class="tabel-nilai">
                            <thead>
                                <tr><th>Mata Pelajaran</th><th class="c-nilai">Nilai</th><th>Deskripsi (otomatis)</th></tr>
                            </thead>
                            <tbody>
                            @foreach($mapels as $m)
                                @php $nilai = $nilaiMap[$m->id] ?? null; @endphp
                                <tr>
                                    <td>{{ $m->nama_mapel }}</td>
                                    <td class="c-nilai">
                                        <input type="number" name="mapel[{{ $m->id }}]" min="0" max="100" step="0.01"
                                               class="form-input nilai-input @error('mapel.'.$m->id) is-invalid @enderror"
                                               value="{{ old('mapel.'.$m->id, $nilai?->nilai) }}">
                                    </td>
                                    <td class="deskripsi">
                                        {{ $nilai?->deskripsi ?: '-' }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>

                <div style="padding:20px;border-bottom:1px solid var(--bd);">
                    <h2 class="sec-title">2. Nilai Ekstrakurikuler</h2>
                    <p class="sec-desc">Siswa boleh mengikuti lebih dari satu kegiatan. Tambah baris sebanyak kebutuhan, lalu tekan Simpan. Baris yang dikosongkan tidak disimpan.</p>

                    @php
                        $inputLama = old('ekstrakurikuler');
                        $baris = is_array($inputLama)
                            ? $inputLama
                            : $ekstrakurikuler
                                ->map(fn ($e) => [
                                    'ekstrakurikuler_id' => $e->ekstrakurikuler_id,
                                    'predikat' => $e->predikat,
                                    'keterangan' => $e->keterangan,
                                    'hapus' => 0,
                                ])->all();
                        $barisKosong = ['ekstrakurikuler_id' => '', 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => 0];
                        $baris = array_merge($baris, [$barisKosong, $barisKosong]);
                    @endphp

                    <div class="ekstra-head ekstra-grid">
                        <span>Kegiatan</span>
                        <span>Predikat</span>
                        <span>Keterangan</span>
                        <span>Aksi</span>
                    </div>

                    <div id="ekstra-list" class="ekstra-list">
                        @foreach($baris as $i => $b)
                            <div class="ekstra-row ekstra-grid" data-ekstra-row>
                                <select name="ekstrakurikuler[{{ $i }}][ekstrakurikuler_id]" class="form-select @error('ekstrakurikuler.'.$i.'.ekstrakurikuler_id') is-invalid @enderror">
                                    <option value="">-- Pilih Kegiatan --</option>
                                    @foreach($daftarEkstra as $ex)
                                        <option value="{{ $ex->id }}" @selected((string) ($b['ekstrakurikuler_id'] ?? '') === (string) $ex->id)>{{ $ex->nama_ekstra }}</option>
                                    @endforeach
                                </select>
                                <select name="ekstrakurikuler[{{ $i }}][predikat]" class="form-select">
                                    @foreach(['Baik', 'Cukup', 'Kurang'] as $p)
                                        <option value="{{ $p }}" @selected(($b['predikat'] ?? 'Baik') === $p)>{{ $p }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="ekstrakurikuler[{{ $i }}][keterangan]" class="form-input" maxlength="255"
                                       value="{{ $b['keterangan'] ?? '' }}" placeholder="Opsional — diisi otomatis bila kosong">
                                <button type="button" class="btn btn-sm btn-hapus" data-ekstra-hapus-btn>Hapus</button>
                                <input type="hidden" name="ekstrakurikuler[{{ $i }}][hapus]" value="{{ ! empty($b['hapus']) ? '1' : '0' }}" data-ekstra-hapus>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" class="btn btn-sm btn-outline" id="ekstra-tambah">+ Tambah Kegiatan</button>
                </div>

                <div style="padding:20px;border-bottom:1px solid var(--bd);">
                    <h2 class="sec-title">3. Ketidakhadiran</h2>
                    <p class="sec-desc">Jumlah hari dalam semester berjalan. Isi 0 bila tidak ada.</p>
                    <div class="row3">
                        <div class="form-group">
                            <label class="form-label">Sakit</label>
                            <input type="number" name="sakit" min="0" max="366" class="form-input" value="{{ old('sakit', $absensi->sakit ?? 0) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Izin</label>
                            <input type="number" name="izin" min="0" max="366" class="form-input" value="{{ old('izin', $absensi->izin ?? 0) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanpa Keterangan</label>
                            <input type="number" name="tanpa_keterangan" min="0" max="366" class="form-input" value="{{ old('tanpa_keterangan', $absensi->tanpa_keterangan ?? 0) }}">
                        </div>
                    </div>
                </div>

                <div style="padding:20px;">
                    <h2 class="sec-title">4. Catatan Wali Kelas</h2>
                    <p class="sec-desc">Catatan yang tampil pada bagian penutup rapor.</p>
                    <div class="form-group">
                        <textarea name="catatan" rows="4" maxlength="500" class="form-input" placeholder="Tulis catatan untuk siswa...">{{ old('catatan', $catatan?->catatan) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('akademik.index', ['kelas' => $kelasRapor, 'tahun_ajaran_id' => $tahunAjaran->id]) }}" class="btn-cancel" style="text-align:center;">Kembali</a>
                @unless($terkunci)
                    <button type="submit" class="btn-submit">Simpan Data Rapor</button>
                @endunless
            </div>
            </fieldset>
        </form>
    </main>
</div>

<script>
(function () {
    const list = document.getElementById('ekstra-list');
    const tombolTambah = document.getElementById('ekstra-tambah');
    if (!list || !tombolTambah) return;

    // Jumlah baris terakhir, dipakai untuk memberi indeks baru.
    let indeksBaru = list.querySelectorAll('[data-ekstra-row]').length;

    function tandaiHapus(baris, hapus) {
        baris.classList.toggle('akan-dihapus', hapus);
        baris.querySelector('[data-ekstra-hapus]').value = hapus ? '1' : '0';
        baris.querySelector('[data-ekstra-hapus-btn]').textContent = hapus ? 'Batal' : 'Hapus';
    }

    list.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-ekstra-hapus-btn]');
        if (!btn) return;

        const baris = btn.closest('[data-ekstra-row]');
        const sudahDihapus = baris.querySelector('[data-ekstra-hapus]').value === '1';

        if (sudahDihapus) {
            tandaiHapus(baris, false);
            return;
        }

        const select = baris.querySelector('select[name$="[ekstrakurikuler_id]"]');
        if (select.value !== '' && !confirm('Hapus nilai ekstrakurikuler ini saat disimpan?')) return;

        tandaiHapus(baris, true);
    });

    tombolTambah.addEventListener('click', function () {
        // Baris kosong selalu berada di akhir, dipakai sebagai cetakan.
        const baris = list.lastElementChild.cloneNode(true);
        const i = indeksBaru++;

        baris.classList.remove('akan-dihapus');
        baris.querySelectorAll('select, input').forEach(function (el) {
            el.name = el.name.replace(/\[\d+\]/, '[' + i + ']');
            if (el.tagName === 'SELECT') el.selectedIndex = 0;
            else el.value = el.hasAttribute('data-ekstra-hapus') ? '0' : '';
        });
        baris.querySelector('select[name$="[predikat]"]').value = 'Baik';
        baris.querySelector('[data-ekstra-hapus-btn]').textContent = 'Hapus';

        list.appendChild(baris);
    });
})();
</script>

</body>
</html>
