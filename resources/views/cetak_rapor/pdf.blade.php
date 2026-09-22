<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 14mm 15mm 14mm 15mm;
        }

        body {
            font-family: "DejaVu Serif", serif;
            font-size: 10pt;
            color: #000;
            line-height: 1.35;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-logo {
            width: 26mm;
            text-align: center;
            vertical-align: middle;
        }

        .kop-logo img {
            width: 24mm;
            height: 24mm;
            object-fit: contain;
        }

        .kop-body {
            text-align: center;
            vertical-align: middle;
            line-height: 1.35;
        }

        .kop-nama-sekolah {
            font-size: 13pt;
            font-weight: bold;
        }

        .kop-alamat {
            font-size: 9pt;
        }

        .kop-garis-tebal {
            border-bottom: 1.4pt solid #000;
            margin-top: 3mm;
        }

        .kop-garis-tipis {
            border-bottom: 0.6pt solid #000;
            margin-top: 1mm;
        }

        .judul {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            margin: 4mm 0 3mm 0;
            letter-spacing: 0.5pt;
        }

        .tabel {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3mm;
        }

        .tabel th,
        .tabel td {
            border: 0.6pt solid #000;
            padding: 1.2mm 2mm;
            vertical-align: top;
            box-sizing: border-box;
            word-wrap: break-word;
        }

        .tabel th {
            background: #ededed;
            font-weight: bold;
            text-align: center;
            white-space: nowrap;
        }

        .tabel .kol-1 {
            width: 10mm;
            text-align: center;
        }

        .tabel .kol-2 {
            width: 70mm;
        }

        .tabel .kol-3 {
            width: 28mm;
            text-align: center;
        }

        .tabel .kol-sisa {
            text-align: left;
        }

        .identitas .lbl {
            font-weight: normal;
        }


        .identitas td {
            font-size: 9pt;
            border: none;
        }

        .identitas .c1 {
            width: 36mm;
        }

        .identitas .c2 {
            width: 80mm;
        }

        .identitas .c3 {
            width: 28mm;
        }

        .identitas .c4 {
            width: 56mm;
        }

        .capaian + .capaian {
            margin-top: 1mm;
            padding-top: 1mm;
        }

        .absensi .lbl {
            width: 60mm;
        }

        .ttd td {
            height: 36mm;
            vertical-align: top;
            border: none;
            padding: 2mm;
            text-align: center;
        }

        .ttd .isi {
            height: 26mm;
        }
    </style>
</head>
<body>

<table class="kop-table">
        <tr>
            <td class="kop-logo">
                @if ($logoTutWuriDataUri)
                    <img src="{{ $logoTutWuriDataUri }}" alt="Tut Wuri Handayani">
                @endif
            </td>
            <td class="kop-body">
                <div class="kop-pemerintah-kota">{{ $kopInstansi }}<br>{{ $kopDinas }}</div>
                <div class="kop-nama-sekolah">{{ $namaSekolah }}</div>
                <div class="kop-alamat">{!! nl2br(e($kopAlamat)) !!}</div>
            </td>
            <td class="kop-logo">
                @if ($logoDataUri)
                    <img src="{{ $logoDataUri }}" alt="logo">
                @endif
            </td>
        </tr>
    </table>

    <div class="kop-garis-tebal"></div>
    <div class="kop-garis-tipis"></div>

    <div class="judul">LAPORAN HASIL BELAJAR<br>(RAPOR)</div>

<table class="tabel identitas">
        <tr>
            <td class="c1 lbl" width="28mm">Nama Peserta Didik</td>
            <td class="c2 val" width="28mm">: {{ $siswa->nama }}</td>
            <td class="c3 lbl" width="28mm">Kelas</td>
            <td class="c4 val" width="28mm">: {{ $siswa->kelas }}</td>
        </tr>
        <tr>
            <td class="c1 lbl" width="28mm">NISN/NIS</td>
            <td class="c2 val" width="28mm">: {{ $siswa->nomor_identitas }}</td>
            <td class="c3 lbl" width="28mm">Tahun Pelajaran</td>
            <td class="c4 val" width="28mm">: {{ $tahunPelajaran }}</td>
        </tr>
    </table>

    <h4>A. Nilai dan Capaian Kompetensi</h4>
    <table class="tabel">
        <thead>
            <tr>
                <th class="kol-1">No.</th>
                <th>Mata Pelajaran</th>
                <th class="kol-3">Nilai</th>
                <th>Capaian Kompetensi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barisNilai as $i => $baris)
                <tr>
                    <td class="kol-1">{{ $i + 1 }}</td>
                    <td>{{ $baris['nama'] }}</td>
                    <td class="kol-3">{{ $baris['nilai'] }}</td>
                    <td>
                        @foreach ($baris['capaian'] as $barisCapaian)
                            <div class="capaian">{{ $barisCapaian }}</div>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="kol-1">-</td>
                    <td colspan="3">Belum ada data mata pelajaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h4>B. Ekstrakurikuler</h4>
    <table class="tabel">
        <thead>
            <tr>
                <th class="kol-1">No.</th>
                <th>Kegiatan Ekstrakurikuler</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barisEkstra as $i => $baris)
                <tr>
                    <td class="kol-1">{{ $i + 1 }}</td>
                    <td>{{ $baris['nama'] }}</td>
                    <td>{{ $baris['ket'] }}</td>
                </tr>
            @empty
                <tr>
                    <td class="kol-1">-</td>
                    <td colspan="2">Belum ada data ekstrakurikuler.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h4>C. Ketidakhadiran</h4>    
    <table class="tabel absensi">
        <tr>
            <th colspan="2" style="text-align:left;">Ketidakhadiran</th>
        </tr>
        <tr>
            <td class="lbl">Sakit</td>
            <td>{{ $sakit === null ? '-' : $sakit.' hari' }}</td>
        </tr>
        <tr>
            <td class="lbl">Izin</td>
            <td>{{ $izin === null ? '-' : $izin.' hari' }}</td>
        </tr>
        <tr>
            <td class="lbl">Tanpa Keterangan</td>
            <td>{{ $tanpaKeterangan === null ? '-' : $tanpaKeterangan.' hari' }}</td>
        </tr>
    </table>

    <h4>D. Catatan Wali Kelas</h4>    
    <table class="tabel">
        <tr>
            <th style="text-align:left;">Catatan Guru</th>
        </tr>
        <tr>
            <td>{{ $catatanTeks }}</td>
        </tr>
    </table>

    <table class="tabel ttd">
        <tr>
            <td>
                <div>Mengetahui:</div>
                <div>Orang Tua/Wali,</div>
                <div class="isi"></div>
                <div>-</div>
            </td>
            <td>
                <div>Kepala Sekolah:</div>
                <div class="isi"></div>
                <div>{{ $kepalaSekolah }}</div>
                <div>{{ $nipKepala }}</div>
            </td>
            <td>
                <div>{{ $tanggal }}</div>
                <div>Guru Kelas,</div>
                <div class="isi"></div>
                <div>{{ $guruKelas }}</div>
            </td>
        </tr>
    </table>

</body>
</html>