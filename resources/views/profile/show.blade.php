<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Profil - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Profil layout */
        .profil-wrap{display:flex;flex-direction:column;gap:24px;}
        .profil-grid{display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start;}

        /* Card utama */
        .pcard{background:var(--w);border-radius:var(--r);box-shadow:var(--sh);overflow:hidden;}
        .pcard-body-desktop{display:flex;align-items:flex-start;gap:32px;padding:32px;}
        .pcard-ava-col{display:flex;flex-direction:column;align-items:center;flex-shrink:0;width:120px;}
        .p-ava-box-lg{width:120px;height:120px;border-radius:50%;background:var(--navy);display:flex;align-items:center;justify-content:center;font-size:40px;font-weight:800;color:var(--gold);margin-bottom:12px;flex-shrink:0;}

        /* Info list */
        .info-list{flex:1;display:flex;flex-direction:column;gap:0;}
        .info-row{display:flex;align-items:baseline;padding:10px 0;border-bottom:1px solid var(--pbg);}
        .info-row:last-child{border-bottom:none;}
        .info-key{font-size:13px;font-weight:700;color:var(--label-c);min-width:160px;flex-shrink:0;}
        .info-sep{font-size:13px;font-weight:700;color:var(--label-c);margin:0 8px;flex-shrink:0;}
        .info-val{font-size:13px;font-weight:500;color:var(--label-c);}
        .info-val.status-active{color:var(--green);font-weight:700;}

        /* Side cards */
        .side-cards{display:flex;flex-direction:column;gap:24px;}
        .scard{background:var(--w);border-radius:var(--r);box-shadow:var(--sh);padding:24px;}
        .scard-title{font-size:14px;font-weight:700;color:var(--navy);margin-bottom:16px;padding-bottom:12px;border-bottom:1.5px solid var(--pbg);}
        .scard-row{display:flex;align-items:center;gap:12px;padding:8px 0;border-bottom:1px solid var(--pbg);}
        .scard-row:last-child{border-bottom:none;}
        .scard-ico{width:20px;height:20px;flex-shrink:0;color:var(--sub);}
        .scard-ico svg{width:20px;height:20px;}
        .scard-key{font-size:12.5px;font-weight:600;color:var(--navy);min-width:96px;}
        .scard-sep{font-size:12.5px;color:var(--sub);margin:0 4px;}
        .scard-val{font-size:12.5px;font-weight:500;color:var(--sub);}
        .scard-text{font-size:12.5px;font-weight:500;color:var(--sub);line-height:1.7;}

        /* Badge */
        .badge-active{display:inline-block;background:#D1FAE5;color:var(--green);font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;}

        /* Mobile cards */
        .mobile-avatar-card{background:var(--w);border-radius:var(--r);box-shadow:var(--sh);padding:32px 24px;display:flex;flex-direction:column;align-items:center;gap:8px;}
        .mobile-pcard{background:var(--w);border-radius:var(--r);box-shadow:var(--sh);padding:24px;}
        .mobile-pcard-title{font-size:14px;font-weight:700;color:var(--navy);margin-bottom:16px;}
        .mobile-row{padding:8px 0;border-bottom:1px solid var(--pbg);}
        .mobile-row:last-child{border-bottom:none;}
        .mobile-row-key{font-size:10px;font-weight:600;color:var(--sub);text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;}
        .mobile-row-val{font-size:13px;font-weight:600;color:var(--navy);}
        .mobile-row-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;}

        @media(max-width:900px){
            .profil-grid{grid-template-columns:1fr;}
            .pcard-body-desktop{flex-direction:column;align-items:center;gap:24px;padding:24px;}
            .pcard-ava-col{width:100%;}
            .p-ava-box-lg{margin:0 auto 12px;}
            .info-key{min-width:130px;}
        }
        @media(max-width:480px){
            .pcard-body-desktop{padding:20px 16px;}
            .info-key{min-width:110px;font-size:12px;}
            .info-val{font-size:12px;}
            .info-sep{font-size:12px;}
        }
    </style>
</head>
<body>

@php
    $user    = Auth::user();
    $role    = $user->role;
    $inisial = strtoupper(collect(explode(' ', $user->nama))->take(2)->map(fn($w)=>substr($w,0,1))->implode(''));
    $isSiswa = $role === 'siswa';

    /* Route beranda sesuai role */
    $dashRoute = match($role) {
        'admin'          => route('admin.dashboard'),
        'guru'           => route('guru.dashboard'),
        'siswa'          => route('siswa.dashboard'),
        'kepala sekolah' => route('kepsek.dashboard'),
        default          => '#',
    };
@endphp

<div class="overlay" id="ov"></div>

{{-- ═══════════════════════════════════════════════════════
     SIDEBAR — dinamis per role
════════════════════════════════════════════════════════ --}}
@include('partials.sidebar-dispatcher')

{{-- ═══════════════════════════════════════════════════════
     MAIN
════════════════════════════════════════════════════════ --}}
<div class="main">

    {{-- TOPBAR MOBILE --}}
    <header class="tb">
        <div class="tb-L">
            <button class="hbg" id="hbg" aria-label="Menu">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <img src="{{ asset('images/logo-sd.png') }}" alt="">
            <span class="tb-sem">{{ $headerTahunAjaran }}</span>
        </div>
        <div class="tb-av">{{ strtoupper(substr($user->nama,0,1)) }}</div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Profil {{ ucfirst($role) }}</h1>

        {{-- ═══════════════════════════════════════════════
             LAYOUT: SISWA → 2 kolom (utama + side cards)
             LAINNYA → 1 kolom (hanya card utama)
        ════════════════════════════════════════════════ --}}
        @if($isSiswa)
            {{-- Desktop: grid 2 kolom --}}
            <div class="profil-wrap">
                <div class="profil-grid">

                    {{-- ── CARD UTAMA: data profil ── --}}
                    <div class="pcard">
                        <div class="pcard-body-desktop">
                            {{-- Avatar bulat besar --}}
                            <div class="pcard-ava-col">
                                <div class="p-ava-box-lg">{{ $inisial }}</div>
                            </div>

                            {{-- Info list: Key : Value --}}
                            <div class="info-list">
                                <div class="info-row">
                                    <span class="info-key">NISN</span>
                                    <span class="info-sep">:</span>
                                    <span class="info-val">{{ $user->nomor_identitas }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-key">Nama</span>
                                    <span class="info-sep">:</span>
                                    <span class="info-val">{{ $user->nama }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-key">Tempat, Tanggal Lahir</span>
                                    <span class="info-sep">:</span>
                                    <span class="info-val">
                                        {{ $user->tempat_lahir }}, {{ $user->tanggal_lahir ? $user->tanggal_lahir->format('d F Y') : '-' }}
                                    </span>
                                </div>
                                <div class="info-row">
                                    <span class="info-key">Jenis Kelamin</span>
                                    <span class="info-sep">:</span>
                                    <span class="info-val">{{ $user->jenis_kelamin }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-key">Agama</span>
                                    <span class="info-sep">:</span>
                                    <span class="info-val">{{ $user->agama }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-key">Kelas</span>
                                    <span class="info-sep">:</span>
                                    <span class="info-val">—</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-key">E-mail</span>
                                    <span class="info-sep">:</span>
                                    <span class="info-val">{{ $user->email }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-key">No Telepon/HP</span>
                                    <span class="info-sep">:</span>
                                    <span class="info-val">—</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-key">Alamat</span>
                                    <span class="info-sep">:</span>
                                    <span class="info-val">—</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-key">Status</span>
                                    <span class="info-sep">:</span>
                                    <span class="info-val status-active">Aktif</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── SIDE CARDS (siswa only) ── --}}
                    <div class="side-cards">

                        {{-- Informasi Akademik --}}
                        <div class="scard">
                            <div class="scard-title">Informasi Akademik</div>
                            <div class="scard-row">
                                <span class="scard-ico"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 14l9-5-9-5-9 5 9 5z"/></svg></span>
                                <span class="scard-key">Tingkat</span>
                                <span class="scard-sep">:</span>
                                <span class="scard-val">—</span>
                            </div>
                            <div class="scard-row">
                                <span class="scard-ico"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></span>
                                <span class="scard-key">Tahun Ajaran</span>
                                <span class="scard-sep">:</span>
                                <span class="scard-val">2025/2026</span>
                            </div>
                            <div class="scard-row">
                                <span class="scard-ico"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg></span>
                                <span class="scard-key">Semester</span>
                                <span class="scard-sep">:</span>
                                <span class="scard-val">Genap</span>
                            </div>
                            <div class="scard-row">
                                <span class="scard-ico"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></span>
                                <span class="scard-key">Wali Kelas</span>
                                <span class="scard-sep">:</span>
                                <span class="scard-val">—</span>
                            </div>
                        </div>

                        {{-- Informasi Tambahan --}}
                        <div class="scard">
                            <div class="scard-title">Informasi Tambahan</div>
                            <p class="scard-text">
                                Siswa aktif tahun ajaran {{ $headerTahunAjaran }}.
                            </p>
                        </div>

                    </div>{{-- /side-cards --}}
                </div>{{-- /profil-grid --}}
            </div>{{-- /profil-wrap --}}

        @else
            {{-- ── NON-SISWA: 1 card utama saja ── --}}
            <div class="profil-wrap">
                <div class="pcard">
                    <div class="pcard-body-desktop">
                        {{-- Avatar --}}
                        <div class="pcard-ava-col">
                            <div class="p-ava-box-lg">{{ $inisial }}</div>
                        </div>

                        {{-- Info list --}}
                        <div class="info-list">
                            <div class="info-row">
                                <span class="info-key">
                                    {{ $role === 'guru' || $role === 'kepala sekolah' ? 'NIP' : 'Nomor Identitas' }}
                                </span>
                                <span class="info-sep">:</span>
                                <span class="info-val">{{ $user->nomor_identitas }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Nama</span>
                                <span class="info-sep">:</span>
                                <span class="info-val">{{ $user->nama }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Tempat, Tanggal Lahir</span>
                                <span class="info-sep">:</span>
                                <span class="info-val">
                                    {{ $user->tempat_lahir }}, {{ $user->tanggal_lahir ? $user->tanggal_lahir->format('d F Y') : '-' }}
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Jenis Kelamin</span>
                                <span class="info-sep">:</span>
                                <span class="info-val">{{ $user->jenis_kelamin }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Agama</span>
                                <span class="info-sep">:</span>
                                <span class="info-val">{{ $user->agama }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">E-mail</span>
                                <span class="info-sep">:</span>
                                <span class="info-val">{{ $user->email }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">No Telepon/HP</span>
                                <span class="info-sep">:</span>
                                <span class="info-val">—</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Jabatan</span>
                                <span class="info-sep">:</span>
                                <span class="info-val">{{ ucfirst($role) }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Status</span>
                                <span class="info-sep">:</span>
                                <span class="info-val status-active">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>{{-- /profil-wrap --}}
        @endif

        {{-- ─────────────────────────────────────────────
             MOBILE LAYOUT
             (tampil di bawah desktop, hidden di desktop,
              ditimpa oleh CSS media query)
        ────────────────────────────────────────────── --}}
        {{-- Note: layout desktop sudah responsif via CSS.
             Di mobile (<900px), pcard-body-desktop stack ke kolom.
             Tidak perlu HTML terpisah. --}}

    </main>
</div>{{-- /main --}}


</body>
</html>
