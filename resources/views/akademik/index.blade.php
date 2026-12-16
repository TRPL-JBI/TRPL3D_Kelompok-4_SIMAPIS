<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Akademik - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Jarak antar field diseragamkan lewat satu token --gap. */
        :root { --gap: 12px; --gap-ketat: 6px; }

        .filter-group { display:flex; gap:var(--gap); flex-wrap:wrap; align-items:flex-end; margin-bottom:16px; }
        .filter-group .form-group { margin-bottom:0; flex:1; min-width:180px; }

        /* ── Aksi: tinggi tetap agar link & tombol selalu rata ── */
        .btn-aksi { display:inline-flex; align-items:center; justify-content:center; gap:5px; height:32px; padding:0 12px; border-radius:6px; font-size:12px; font-weight:600; text-decoration:none; border:none; cursor:pointer; font-family:var(--font); box-sizing:border-box; white-space:nowrap; }
        .btn-aksi svg { width:14px; height:14px; flex-shrink:0; }
        .btn-nilai { background:#1D4ED8; color:#fff; }
        .btn-cetak { background:var(--green); color:#fff; }
        .btn-cetak:hover, .btn-nilai:hover { opacity:.9; }
        .aksi-cell { display:grid; grid-template-columns:1fr 1fr; gap:var(--gap); }
        .aksi-cell form { display:flex; margin:0; }
        .aksi-cell .btn-aksi { width:100%; }

        /* ── Chip kelengkapan: grid rapat 2x2, bukan field form ── */
        .chip-list { display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:var(--gap-ketat); }
        .chip { display:block; text-align:center; padding:3px 8px; border-radius:20px; font-size:11px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .chip-ok { background:#D1FAE5; color:#065F46; }
        .chip-kosong { background:#F3F4F6; color:var(--sub); }

        /* ── Keterangan siswa & select keputusan ── */
        .sub-teks { display:block; margin-top:2px; font-size:11px; color:var(--sub); line-height:1.4; }
        .select-keputusan { width:100%; padding:7px 10px; border:1px solid var(--bd); border-radius:6px; font-size:12px; color:var(--navy); background:var(--w); font-family:var(--font); outline:none; }
        .baris-zip form { display:flex; align-items:flex-end; gap:var(--gap); }
        .baris-zip .btn-aksi { height:41px; padding:0 18px; transform:translateY(6px); }

        /* ── Keputusan akhir kelas ── */
        .baris-keputusan { display:flex; align-items:center; gap:var(--gap); flex-wrap:wrap; margin-bottom:var(--gap); }
        .baris-keputusan .form-label { margin-bottom:0; }
        .baris-keputusan .grouped { display:flex; gap:var(--gap-ketat); }
        .btn-pilih { background:var(--sbg); color:var(--navy); }
        .btn-pilih:hover { background:#D9DCF0; }
        .btn-simpan-keputusan { background:var(--navy); color:#fff; }
        .btn-simpan-keputusan:hover { opacity:.9; }
        .btn-batal-keputusan { background:#FEE2E2; color:var(--red); }
        .btn-batal-keputusan:hover { background:#FECACA; }
        .btn-simpan-baris { background:#ECFDF5; color:#047857; border:1px solid #A7F3D0; height:32px; }
        .btn-simpan-baris:hover { background:#D1FAE5; }
        .sel-keputusan { display:flex; gap:var(--gap-ketat); align-items:center; }
        .sel-keputusan select { flex:1; min-width:0; }
        .badge-keputusan { display:inline-block; margin-top:3px; padding:1px 7px; border-radius:20px; font-size:10px; font-weight:600; }
        .badge-naik { background:#D1FAE5; color:#065F46; }
        .badge-tinggal { background:#FEF3C7; color:#92400E; }
        .badge-kosong { background:#F3F4F6; color:var(--sub); }

        /* ── Perataan kolom ── */
        .tabel-siswa { table-layout: auto; width: 100%; }
        .tabel-siswa td { vertical-align:middle; padding: 12px 16px; line-height: 1.5; }
        .tabel-siswa th { padding: 14px 16px; white-space: nowrap; }
        .tabel-siswa .c-no, .tabel-siswa .c-kelas { text-align:center; }
        .tabel-siswa th.c-no, .tabel-siswa th.c-kelas { text-align:center; }
        .tabel-siswa .c-no { width: 1%; white-space: nowrap; }
        .tabel-siswa td.nama-siswa { vertical-align: top; white-space: nowrap; }
        .tabel-siswa .nama-wrap { display:flex; flex-direction:column; gap:2px; }
        .tabel-siswa .nama-wrap strong { white-space: nowrap; }

        /* ── Modal konfirmasi keputusan akhir: selalu tepat di tengah layar ── */
        .modal-keputusan { position:fixed; inset:0; z-index:9999; display:none; align-items:center; justify-content:center; padding:20px; background:rgba(15,23,42,.6); }
        .modal-keputusan.tampil { display:flex; }
        .modal-keputusan-box { width:100%; max-width:440px; max-height:82vh; overflow:auto; background:var(--w); border-radius:16px; box-shadow:0 24px 64px rgba(15,23,42,.4); padding:26px 24px 22px; text-align:center; }
        .modal-keputusan-ikon { width:52px; height:52px; margin:0 auto 14px; border-radius:50%; display:flex; align-items:center; justify-content:center; background:#FEF3C7; color:#92400E; }
        .modal-keputusan-ikon svg { width:26px; height:26px; }
        .modal-keputusan-box h2 { margin:0 0 6px; font-size:16px; color:var(--navy); }
        .modal-keputusan-sub { margin:0 0 16px; font-size:12px; color:var(--sub); line-height:1.5; }
        .modal-keputusan-daftar { list-style:none; margin:0 0 16px; padding:0; text-align:left; max-height:34vh; overflow:auto; border:1px solid var(--bd); border-radius:10px; }
        .modal-keputusan-daftar:empty { display:none; }
        .modal-keputusan-item { display:flex; align-items:center; justify-content:space-between; gap:10px; padding:9px 12px; font-size:12px; }
        .modal-keputusan-item + .modal-keputusan-item { border-top:1px solid var(--bd); }
        .modal-keputusan-item strong { color:var(--navy); font-weight:600; }
        .modal-keputusan-label { font-weight:600; white-space:nowrap; }
        .modal-keputusan-label.naik { color:#047857; }
        .modal-keputusan-label.tinggal { color:#B45309; }
        .modal-keputusan-label.kosong { color:var(--sub); }
        .modal-keputusan-catatan { margin:0 0 18px; font-size:11px; color:var(--sub); line-height:1.5; background:var(--sbg); border-radius:8px; padding:10px 12px; text-align:left; }
        .modal-keputusan-aksi { display:flex; gap:10px; }
        .modal-keputusan-aksi .btn-aksi { flex:1; height:40px; font-size:13px; }
        .modal-btn-bahaya { background:var(--red); color:#fff; }
        .modal-btn-bahaya:hover { opacity:.9; }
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
            <span class="tb-sem">
                Akademik
            </span>
        </div>
        <div class="tb-av">
            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
        </div>
    </header>
    
    <main class="pc">
        <h1 class="pg-title">Akademik</h1>
        <p class="pg-sub">Pilih tahun ajaran dan kelas, lalu isi nilai, edit, atau cetak rapor setiap siswa dari satu halaman.</p>

        @if(session('status'))
        <div class="status-toast">{{ session('status') }}</div>
        @endif

        @if(session('error'))
        <div class="status-toast" style="background:#FEE2E2;color:#991B1B;">{{ session('error') }}</div>
        @endif

        @if($tahunAjarans->isEmpty())
        <div class="card" style="padding:20px;border-left:4px solid #F59E0B;">
            <strong>Belum ada tahun ajaran aktif.</strong>
            <p class="form-hint" style="margin-top:6px;">Aktifkan satu tahun ajaran terlebih dahulu. Hanya tahun ajaran aktif yang dapat dipakai untuk menginput nilai dan rapor.</p>
        </div>
        @endif

        <form method="GET" action="{{ route('akademik.index') }}" class="card" style="padding:20px;">
            <div class="filter-group">
                <div class="form-group">
                    <label class="form-label">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" class="form-select" required>
                        <option value="">-- Pilih Tahun Ajaran --</option>
                        @foreach($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}" {{ (string) $tahunAjaranId === (string) $ta->id ? 'selected' : '' }}>{{ $ta->getLabelAttribute() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasDiampu as $k)
                            <option value="{{ $k }}" {{ $kelas === $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;gap:var(--gap);">
                    <button type="submit" class="btn-submit">Tampilkan</button>
                    @if($kelas || $tahunAjaranId)
                        <a href="{{ route('akademik.index') }}" class="btn btn-reset">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @if($kelas && $tahunAjaranId)
            @php
                $isGenap = $taTerpilih && $taTerpilih->semester === 'Genap';
                $totalMapel = $mapelAktif->count();
            @endphp

            @if($siswa->isNotEmpty())
            <div class="baris-zip" style="margin-bottom:20px;">
                <form method="POST" action="{{ route('cetak-rapor.massal') }}" onsubmit="return confirm('Cetak rapor seluruh siswa di kelas {{ $kelas }}?');">
                    @csrf
                    <input type="hidden" name="kelas" value="{{ $kelas }}">
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
@if($isGenap)
                    <div class="form-group" style="margin-bottom:0;width:270px;margin-top:12px;">
                        <label class="form-label">Cetak Semua (ZIP)</label>
                        <p class="form-hint" style="margin-top:4px;">Memakai keputusan akhir yang sudah tersimpan di bawah.</p>
                    </div>
                    @endif
                    <button type="submit" class="btn-aksi btn-cetak">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Cetak Semua (ZIP)
                    </button>
                </form>
            </div>
            @endif

            @if($isGenap && $siswa->isNotEmpty())
            <form method="POST" action="{{ route('akademik.keputusan') }}" id="form-keputusan">
                @csrf
                <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                <div class="baris-keputusan">
                    <span class="form-label">Kenaikan massal:</span>
                    <div class="grouped">
                        <button type="button" class="btn-aksi btn-pilih" data-pilih="naik">Semua Naik Kelas</button>
                        <button type="button" class="btn-aksi btn-pilih" data-pilih="tidak">Semua Tinggal Kelas</button>
                        <button type="button" class="btn-aksi btn-pilih" data-pilih="">Kosongkan</button>
                    </div>
                    <button type="submit" class="btn-aksi btn-simpan-keputusan">Simpan Keputusan</button>
                </div>
            </form>
            @endif

            <div class="card-table">
                <table class="tabel-siswa">
                    <thead>
                        <tr>
                            <th class="c-no">No</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th class="c-kelas">Kelas</th>
                            <th>Kelengkapan</th>
                            @if($isGenap)<th>Keputusan</th>@endif
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($siswa as $i => $s)
                        @php
                            $nilai = $nilaiRingkas[$s->id] ?? null;
                            $terisi = $nilai['terisi'] ?? 0;
                            $lengkapNilai = $totalMapel > 0 && $terisi >= $totalMapel;
                            $jumlahEkstra = $ekstraRingkas[$s->id] ?? 0;
                            $adaAbsensi = $absensiMap->has($s->id);
                            $adaCatatan = $catatanMap->has($s->id);
                            $kelasTampil = $kelasHasilMap->get($s->id) ?? $s->kelas;
                        @endphp
                        <tr>
                            <td class="c-no">{{ $i + 1 }}</td>
                            <td>{{ $s->nomor_identitas }}</td>
                            <td class="nama-siswa">
                                <div class="nama-wrap">
                                    <strong>{{ $s->nama }}</strong>
                                    @if($nilai && $nilai['rata'] !== null)
                                        <span class="sub-teks">Rata-rata: {{ $nilai['rata'] }}</span>
                                    @endif
                                    @if($promosi = $promosiMap->get($s->id))
                                        <span class="badge-keputusan badge-naik" title="Rapornya tetap milik kelas {{ $promosi->kelas_asal }}, kelas siswa sudah {{ $promosi->kelas_tujuan }}.">Naik ke {{ $promosi->kelas_tujuan }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="c-kelas">{{ $kelasTampil }}</td>
                            <td>
                                <div class="chip-list">
                                    <span class="chip {{ $lengkapNilai ? 'chip-ok' : 'chip-kosong' }}">Nilai {{ $terisi }}/{{ $totalMapel }}</span>
                                    <span class="chip {{ $jumlahEkstra > 0 ? 'chip-ok' : 'chip-kosong' }}">Ekstra {{ $jumlahEkstra }}</span>
                                    <span class="chip {{ $adaAbsensi ? 'chip-ok' : 'chip-kosong' }}">Absensi</span>
                                    <span class="chip {{ $adaCatatan ? 'chip-ok' : 'chip-kosong' }}">Catatan</span>
                                </div>
                            </td>
                            @if($isGenap)
                            <td>
                                @php $keputusan = $keputusanMap->get($s->id); @endphp
                                <div class="sel-keputusan">
                                    <select name="keputusan[{{ $s->id }}]" class="select-keputusan" form="form-keputusan"
                                            data-keputusan="{{ $s->id }}"
                                            data-nama="{{ $s->nama }}"
                                            data-kelas="{{ $kelasTampil }}"
                                            data-naik-ke="{{ $kelasBerikut }}">
                                        <option value="">-- Belum --</option>
                                        <option value="naik" @selected($keputusan?->keputusan === 'naik')>Naik Kelas</option>
                                        <option value="tidak" @selected($keputusan?->keputusan === 'tidak')>Tinggal Kelas</option>
                                    </select>
                                    <button type="submit" class="btn-aksi btn-simpan-baris" form="form-keputusan" data-simpan-baris="{{ $s->id }}" title="Simpan keputusan siswa ini saja">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </div>
                                @if($keputusan)
                                    <span class="badge-keputusan {{ $keputusan->naik() ? 'badge-naik' : 'badge-tinggal' }}">Tersimpan: {{ $keputusan->naik() ? 'Naik' : 'Tinggal' }}</span>
                                    <form method="POST" action="{{ route('akademik.keputusan.batal') }}" style="display:inline" data-batal-form data-nama="{{ $s->nama }}">
                                        @csrf
                                        <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                                        <input type="hidden" name="siswa_id" value="{{ $s->id }}">
                                        <button type="submit" class="btn-batal-keputusan" style="border:none;background:none;padding:0;margin-top:3px;font-size:10px;font-weight:600;cursor:pointer;">Batalkan</button>
                                    </form>
                                @else
                                    <span class="badge-keputusan badge-kosong">Belum diputuskan</span>
                                @endif
                            </td>
                            @endif
                            <td>
                                <div class="aksi-cell">
                                    <a class="btn-aksi btn-nilai" href="{{ route('akademik.nilai', ['siswaId' => $s->id, 'kelas' => $kelas, 'tahun_ajaran_id' => $tahunAjaranId]) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        {{ $terisi > 0 ? 'Edit Nilai' : 'Input Nilai' }}
                                    </a>
                                    <form id="cetak-{{ $s->id }}" method="POST" action="{{ route('cetak-rapor.generate') }}">
                                        @csrf
                                        <input type="hidden" name="siswa_id" value="{{ $s->id }}">
                                        <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranId }}">
                                        <button type="submit" class="btn-aksi btn-cetak">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            Cetak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $isGenap ? 7 : 6 }}" class="empty">Tidak ada siswa di kelas ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        @else
        <div class="status-toast" style="background:#e8f0fe;color:#1a56db;">Silakan pilih tahun ajaran dan kelas untuk menampilkan siswa.</div>
        @endif
    </main>
</div>

<div class="modal-keputusan" id="modal-keputusan" role="dialog" aria-modal="true" aria-labelledby="modal-keputusan-judul" aria-hidden="true">
    <div class="modal-keputusan-box">
        <div class="modal-keputusan-ikon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        </div>
        <h2 id="modal-keputusan-judul">Simpan Keputusan Akhir?</h2>
        <p class="modal-keputusan-sub" id="modal-keputusan-sub">Periksa kembali keputusan berikut sebelum disimpan.</p>
        <ul class="modal-keputusan-daftar" id="modal-keputusan-daftar"></ul>
        <p class="modal-keputusan-catatan" id="modal-keputusan-catatan">Setelah disimpan, kelas siswa langsung berubah dan rapor semester Genap serta Ganjil tahun ajaran ini dikunci sebagai arsip.</p>
        <div class="modal-keputusan-aksi">
            <button type="button" class="btn-aksi btn-pilih" id="modal-keputusan-batal">Kembali</button>
            <button type="button" class="btn-aksi btn-simpan-keputusan" id="modal-keputusan-ya">Simpan Keputusan</button>
        </div>
    </div>
</div>

<script>
(function () {
    var formKeputusan = document.getElementById('form-keputusan');
    var modal = document.getElementById('modal-keputusan');
    var daftar = document.getElementById('modal-keputusan-daftar');
    var judul = document.getElementById('modal-keputusan-judul');
    var sub = document.getElementById('modal-keputusan-sub');
    var catatan = document.getElementById('modal-keputusan-catatan');
    var tombolYa = document.getElementById('modal-keputusan-ya');
    var tombolBatal = document.getElementById('modal-keputusan-batal');

    var selects = Array.prototype.slice.call(document.querySelectorAll('select[data-keputusan]'));
    var formAktif = null;

    function tutupModal() {
        if (!modal) return;
        modal.classList.remove('tampil');
        modal.setAttribute('aria-hidden', 'true');
        formAktif = null;
    }

    function labelKeputusan(select) {
        var nilai = select.value;

        if (nilai === 'naik') {
            return {
                teks: 'Naik ke ' + (select.getAttribute('data-naik-ke') || 'kelas berikutnya'),
                kelas: 'naik',
            };
        }

        if (nilai === 'tidak') {
            return {
                teks: 'Tinggal di ' + (select.getAttribute('data-kelas') || 'kelas asal'),
                kelas: 'tinggal',
            };
        }

        return { teks: 'Kosongkan keputusan', kelas: 'kosong' };
    }

    function bukaModal(pengaturan) {
        if (!modal) return;

        formAktif = pengaturan.form;

        judul.textContent = pengaturan.judul || 'Simpan Keputusan Akhir?';
        sub.textContent = pengaturan.sub || 'Periksa kembali keputusan berikut sebelum disimpan.';
        catatan.textContent = pengaturan.catatan || '';
        catatan.style.display = pengaturan.catatan ? '' : 'none';

        tombolYa.textContent = pengaturan.labelYa || 'Simpan Keputusan';
        tombolYa.className = 'btn-aksi ' + (pengaturan.bahaya ? 'modal-btn-bahaya' : 'btn-simpan-keputusan');
        tombolBatal.textContent = pengaturan.labelBatal || 'Kembali';

        daftar.innerHTML = '';

        (pengaturan.items || []).forEach(function (item) {
            var li = document.createElement('li');
            li.className = 'modal-keputusan-item';

            var nama = document.createElement('strong');
            nama.textContent = item.nama;

            var label = document.createElement('span');
            label.className = 'modal-keputusan-label ' + item.kelas;
            label.textContent = item.teks;

            li.appendChild(nama);
            li.appendChild(label);
            daftar.appendChild(li);
        });

        daftar.style.display = (pengaturan.items || []).length ? '' : 'none';

        modal.classList.add('tampil');
        modal.setAttribute('aria-hidden', 'false');
        tombolYa.focus();
    }

    document.querySelectorAll('[data-pilih]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var nilai = tombol.getAttribute('data-pilih');

            selects.forEach(function (s) { s.value = nilai; });
        });
    });

    if (formKeputusan) {
        // Simpan per baris: kunci pilihan ke satu siswa, lalu minta konfirmasi.
        document.querySelectorAll('[data-simpan-baris]').forEach(function (tombol) {
            tombol.addEventListener('click', function (e) {
                e.preventDefault();

                var target = tombol.getAttribute('data-simpan-baris');
                var pilihan = document.querySelector('select[data-keputusan="' + target + '"]');

                if (!pilihan || pilihan.value === '') {
                    window.alert('Pilih dulu keputusan naik atau tinggal kelas untuk siswa ini.');
                    return;
                }

                selects.forEach(function (s) {
                    if (s !== pilihan) { s.value = ''; }
                });

                var label = labelKeputusan(pilihan);

                bukaModal({
                    form: formKeputusan,
                    items: [{
                        nama: pilihan.getAttribute('data-nama') || 'Siswa',
                        teks: label.teks,
                        kelas: label.kelas,
                    }],
                });
            });
        });

        // Simpan massal / tekan Enter: konfirmasi semua siswa yang dipilih.
        formKeputusan.addEventListener('submit', function (e) {
            var items = [];

            selects.forEach(function (s) {
                if (s.value === '') return;

                var label = labelKeputusan(s);

                items.push({
                    nama: s.getAttribute('data-nama') || 'Siswa',
                    teks: label.teks,
                    kelas: label.kelas,
                });
            });

            if (!items.length) {
                e.preventDefault();
                window.alert('Belum ada keputusan yang dipilih.');
                return;
            }

            e.preventDefault();

            bukaModal({
                form: formKeputusan,
                sub: 'Keputusan akhir ' + items.length + ' siswa berikut akan disimpan.',
                items: items,
            });
        });
    }

    // Batalkan keputusan: konfirmasi dengan modal yang sama, gaya bahaya.
    document.querySelectorAll('[data-batal-form]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            bukaModal({
                form: form,
                judul: 'Batalkan Keputusan?',
                sub: 'Keputusan untuk ' + (form.getAttribute('data-nama') || 'siswa ini') + ' akan dihapus.',
                catatan: 'Kelas siswa dikembalikan ke kelas asal dan arsip rapor otomatisnya dilepas. Arsip yang diunggah manual tidak ikut terhapus.',
                labelYa: 'Ya, Batalkan',
                bahaya: true,
            });
        });
    });

    if (tombolYa) {
        tombolYa.addEventListener('click', function () {
            var form = formAktif;
            formAktif = null;
            tutupModal();

            // submit() memanggil pengiriman form tanpa memicu listener submit
            // lagi, jadi konfirmasi tidak berputar dua kali.
            if (form) form.submit();
        });
    }

    if (tombolBatal) {
        tombolBatal.addEventListener('click', tutupModal);
    }

    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) tutupModal();
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && modal.classList.contains('tampil')) {
            tutupModal();
        }
    });
})();
</script>

</body>
</html>
