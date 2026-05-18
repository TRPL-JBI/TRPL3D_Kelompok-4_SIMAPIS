<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Profil – SIMAPIS</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ═══════════════════════════════════════════════════════════
   RESET & VARIABLES
═══════════════════════════════════════════════════════════ */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
    --navy:#080A3C; --navy2:#1a1d6e;
    --sbg:#E8EAF6; --sw:200px;
    --gold:#F5C518; --hbg-c:#FFCC3E;
    --w:#fff; --pbg:#F0F2FA; --sub:#6B7280;
    --green:#10B981; --red:#EF4444;
    --font:'Poppins',sans-serif; --ease:.22s ease;
    --r:12px;
    --sh:6px 6px 16px 0px rgba(3,0,71,.50);
    --bd:#D5D8F0; --tb-c:#E1E5F4;
    --label-c:#080A3C;
}
html,body{font-family:var(--font);background:var(--pbg);min-height:100vh;}

/* ═══════════════════════════════════════════════════════════
   OVERLAY
═══════════════════════════════════════════════════════════ */
.overlay{display:none;position:fixed;inset:0;background:rgba(8,10,60,.4);z-index:199;}
.overlay.show{display:block;}

/* ═══════════════════════════════════════════════════════════
   SIDEBAR
═══════════════════════════════════════════════════════════ */
.sb{position:fixed;top:0;left:0;width:var(--sw);height:100vh;
    background:var(--sbg);display:flex;flex-direction:column;
    z-index:200;transition:transform var(--ease);overflow-y:auto;
    border-right:1px solid var(--bd);}

.sb-logo{padding:16px 14px 14px;display:flex;align-items:center;
    gap:10px;border-bottom:1px solid var(--bd);flex-shrink:0;}
.sb-logo img{width:48px;height:48px;border-radius:50%;object-fit:cover;}
.sb-logo-txt{font-size:10px;font-weight:700;color:var(--navy);line-height:1.4;}
.sb-logo-txt small{display:block;font-size:9px;font-weight:500;color:var(--sub);}

.sb-nav{flex:1;padding:8px;}

.ng{margin-bottom:2px;}
.ng-btn{width:100%;display:flex;align-items:center;justify-content:space-between;
    padding:8px 12px;border-radius:8px;background:none;border:none;cursor:pointer;
    font-family:var(--font);font-size:12.5px;font-weight:600;color:var(--navy);
    text-align:left;transition:background var(--ease);}
.ng-btn:hover{background:rgba(8,10,60,.06);}
.ng-btn .L{display:flex;align-items:center;gap:8px;}
.ng-btn .L svg{width:15px;height:15px;flex-shrink:0;}
.ng-btn .ch{width:13px;height:13px;flex-shrink:0;transition:transform .2s;color:var(--sub);}
.ng-btn.open .ch{transform:rotate(180deg);}
.nc{display:none;padding:2px 0 2px 35px;}
.nc.open{display:block;}
.nc a{display:block;padding:6px 10px;border-radius:7px;
    font-size:12px;font-weight:500;color:var(--sub);
    text-decoration:none;transition:background var(--ease),color var(--ease);}
.nc a:hover{background:rgba(8,10,60,.06);color:var(--navy);}
.nc a.act{background:var(--navy);color:var(--w);font-weight:600;}

.nl{display:flex;align-items:center;gap:8px;padding:8px 12px;border-radius:8px;
    font-size:12.5px;font-weight:600;color:var(--navy);text-decoration:none;
    cursor:pointer;border:none;background:none;width:100%;
    font-family:var(--font);transition:background var(--ease);}
.nl:hover{background:rgba(8,10,60,.06);}
.nl svg{width:15px;height:15px;flex-shrink:0;}
.nl.out{color:var(--red);}
.nl.out:hover{background:rgba(239,68,68,.08);}

/* Sidebar user — border-radius 8% sesuai Figma */
.sb-user{margin:8px;padding:10px 12px;border-radius:8%;
    display:flex;align-items:center;gap:8px;
    flex-shrink:0;background:var(--navy);}
.sb-user .av{width:36px;height:36px;border-radius:50%;
    background:var(--gold);color:var(--navy);
    display:flex;align-items:center;justify-content:center;
    font-size:13px;font-weight:800;flex-shrink:0;
    border:2px solid rgba(255,255,255,.15);}
.sb-user .info{min-width:0;flex:1;}
.sb-user .un{font-size:12px;font-weight:700;color:var(--w);
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sb-user .ue{font-size:9.5px;color:rgba(255,255,255,.55);margin-top:1px;
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sb-user .dt{margin-left:auto;flex-shrink:0;
    color:rgba(255,255,255,.55);background:none;border:none;
    cursor:pointer;padding:4px;display:flex;align-items:center;}
.sb-user .dt svg{width:14px;height:14px;}

/* ═══════════════════════════════════════════════════════════
   MAIN AREA
═══════════════════════════════════════════════════════════ */
.main{margin-left:var(--sw);min-height:100vh;
    display:flex;flex-direction:column;position:relative;}

/* ═══════════════════════════════════════════════════════════
   TOPBAR MOBILE — bg #E1E5F4, hamburger #FFCC3E
═══════════════════════════════════════════════════════════ */
.tb{display:none;background:var(--tb-c);
    padding:12px 16px;align-items:center;justify-content:space-between;
    position:sticky;top:0;z-index:50;
    box-shadow:0 1px 8px rgba(8,10,60,.08);}
.tb-L{display:flex;align-items:center;gap:12px;}
.tb-L img{width:28px;height:28px;border-radius:50%;}
.tb-sem{font-size:11px;font-weight:600;color:var(--navy);}
.hbg{background:var(--hbg-c);border:none;cursor:pointer;
    width:40px;height:40px;border-radius:12px;
    display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.hbg svg{width:20px;height:20px;color:var(--navy);}
.tb-av{width:32px;height:32px;border-radius:50%;
    background:var(--gold);color:var(--navy);
    display:flex;align-items:center;justify-content:center;
    font-size:12px;font-weight:700;}

/* ═══════════════════════════════════════════════════════════
   PAGE CONTENT
═══════════════════════════════════════════════════════════ */
.pc{flex:1;padding:32px 32px 40px;}
.pg-title{font-size:22px;font-weight:800;color:var(--navy);margin-bottom:24px;}

/* ═══════════════════════════════════════════════════════════
   PROFIL LAYOUT — desktop: 2 kolom (siswa) atau 1 kolom
   Gap antar card: 24px (desktop & mobile)
═══════════════════════════════════════════════════════════ */
.profil-wrap{display:flex;flex-direction:column;gap:24px;}

/* Desktop: untuk siswa, split 2 kolom:
   kiri = card utama, kanan = info akademik + info tambahan */
.profil-grid{
    display:grid;
    grid-template-columns:1fr 360px; /* kiri utama, kanan side cards */
    gap:24px;
    align-items:start;
}

/* ═══════════════════════════════════════════════════════════
   CARD UTAMA — layout Figma desktop
   Kiri: avatar inisial + data list
═══════════════════════════════════════════════════════════ */
.pcard{
    background:var(--w);
    border-radius:var(--r);
    box-shadow:var(--sh);
    overflow:hidden;
}

/* Avatar area — kotak dengan inisial, sesuai Figma mobile */
.pcard-avatar-wrap{
    display:flex;flex-direction:column;
    align-items:center;justify-content:center;
    padding:32px 32px 24px;
    border-bottom:1px solid var(--pbg);
}
.p-ava-box{
    width:96px;height:96px;
    border-radius:16px;           /* Figma: rounded square */
    background:var(--pbg);
    border:1.5px solid var(--bd);
    display:flex;align-items:center;justify-content:center;
    font-size:32px;font-weight:800;color:var(--navy);
    margin-bottom:16px;
    letter-spacing:1px;
}
.p-name{font-size:16px;font-weight:700;color:var(--navy);
    text-align:center;margin-bottom:4px;}
.p-nisn{font-size:12px;font-weight:500;color:var(--sub);text-align:center;}

/* Desktop card utama: avatar kiri, data kanan */
.pcard-body-desktop{
    display:flex;align-items:flex-start;gap:32px;
    padding:32px;
}
.pcard-ava-col{
    display:flex;flex-direction:column;align-items:center;
    flex-shrink:0;width:120px;
}
.p-ava-box-lg{
    width:120px;height:120px;
    border-radius:50%;
    background:var(--navy);
    display:flex;align-items:center;justify-content:center;
    font-size:40px;font-weight:800;color:var(--gold);
    margin-bottom:12px;
    flex-shrink:0;
}

/* Info list Figma desktop: "Label   : Value" */
.info-list{flex:1;display:flex;flex-direction:column;gap:0;}
.info-row{
    display:flex;align-items:baseline;
    padding:10px 0;
    border-bottom:1px solid var(--pbg);
}
.info-row:last-child{border-bottom:none;}
.info-key{
    font-size:13px;font-weight:700;color:var(--label-c);
    min-width:160px;flex-shrink:0;
}
.info-sep{
    font-size:13px;font-weight:700;color:var(--label-c);
    margin:0 8px;flex-shrink:0;
}
.info-val{
    font-size:13px;font-weight:500;color:var(--label-c);
}
.info-val.status-active{color:var(--green);font-weight:700;}

/* ═══════════════════════════════════════════════════════════
   SIDE CARDS (hanya siswa) — Informasi Akademik + Tambahan
═══════════════════════════════════════════════════════════ */
.side-cards{display:flex;flex-direction:column;gap:24px;}

.scard{
    background:var(--w);
    border-radius:var(--r);
    box-shadow:var(--sh);
    padding:24px;
}
.scard-title{
    font-size:14px;font-weight:700;
    color:var(--navy);
    margin-bottom:16px;
    padding-bottom:12px;
    border-bottom:1.5px solid var(--pbg);
}

/* Baris info side card */
.scard-row{
    display:flex;align-items:center;
    gap:12px;padding:8px 0;
    border-bottom:1px solid var(--pbg);
}
.scard-row:last-child{border-bottom:none;}
.scard-ico{width:20px;height:20px;flex-shrink:0;color:var(--sub);}
.scard-ico svg{width:20px;height:20px;}
.scard-key{font-size:12.5px;font-weight:600;color:var(--navy);min-width:96px;}
.scard-sep{font-size:12.5px;color:var(--sub);margin:0 4px;}
.scard-val{font-size:12.5px;font-weight:500;color:var(--sub);}

/* Informasi tambahan — plain text */
.scard-text{font-size:12.5px;font-weight:500;color:var(--sub);line-height:1.7;}

/* ═══════════════════════════════════════════════════════════
   MOBILE CARD — mengikuti desain Figma mobile
   (avatar kotak inisial, kemudian card Informasi Pribadi,
    Kontak, Informasi Utama)
═══════════════════════════════════════════════════════════ */
.mobile-avatar-card{
    background:var(--w);border-radius:var(--r);
    box-shadow:var(--sh);padding:32px 24px;
    display:flex;flex-direction:column;align-items:center;gap:8px;
}
.mobile-pcard{
    background:var(--w);border-radius:var(--r);
    box-shadow:var(--sh);padding:24px;
}
.mobile-pcard-title{
    font-size:14px;font-weight:700;color:var(--navy);
    margin-bottom:16px;
}
.mobile-row{padding:8px 0;border-bottom:1px solid var(--pbg);}
.mobile-row:last-child{border-bottom:none;}
.mobile-row-key{font-size:10px;font-weight:600;color:var(--sub);
    text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;}
.mobile-row-val{font-size:13px;font-weight:600;color:var(--navy);}
.mobile-row-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;}

/* ═══════════════════════════════════════════════════════════
   STATUS BADGE
═══════════════════════════════════════════════════════════ */
.badge-active{
    display:inline-block;
    background:#D1FAE5;color:var(--green);
    font-size:11px;font-weight:700;
    padding:3px 10px;border-radius:20px;
}

/* ═══════════════════════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════════════════════ */
@media(max-width:900px){
    /* Sidebar slide in */
    .sb{transform:translateX(-100%);}
    .sb.open{transform:translateX(0);box-shadow:4px 0 24px rgba(8,10,60,.15);}
    .main{margin-left:0;}
    .tb{display:flex;}

    /* Content */
    .pc{padding:20px 16px 32px;}
    .pg-title{font-size:18px;margin-bottom:20px;}

    /* Grid profil: 1 kolom */
    .profil-grid{grid-template-columns:1fr;}

    /* Desktop body: stack jadi kolom */
    .pcard-body-desktop{flex-direction:column;align-items:center;gap:24px;padding:24px;}
    .pcard-ava-col{width:100%;}
    .p-ava-box-lg{margin:0 auto 12px;}
    .info-key{min-width:130px;}
}
@media(max-width:480px){
    .pc{padding:16px 16px 24px;}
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
<aside class="sb" id="sb">
    <div class="sb-logo">
        <img src="{{ asset('images/logo-sd.png') }}" alt="Logo">
        <div class="sb-logo-txt">SIMAPIS<small>SD NEGERI 2 BENGKAK</small></div>
    </div>

    <nav class="sb-nav">

        {{-- Beranda --}}
        <div class="ng">
            <button class="ng-btn open" onclick="tog(this)">
                <span class="L">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Beranda
                </span>
                <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc open">
                <a href="{{ route('admin.dashboard') }}">Statistik</a>
                <a href="{{ route('profil') }}" class="act">Profil</a>
            </div>
        </div>

        {{-- Arsip --}}
        <div class="ng">
            <button class="ng-btn" onclick="tog(this)">
                <span class="L">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Arsip
                </span>
                <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc">
                <a href="{{ route('prestasi.index') }}">Prestasi</a>
                <a href="{{ route('ijazah.index') }}">Ijazah</a>
                <a href="{{ route('rapor.index') }}">Rapor</a>
            </div>
        </div>

        {{-- Akademik (admin only) --}}
        @if($role === 'admin')
        <div class="ng">
            <button class="ng-btn" onclick="tog(this)">
                <span class="L">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                    Akademik
                </span>
                <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc">
                <a href="#">Kurikulum</a>
                <a href="#">Jadwal</a>
            </div>
        </div>
        <div class="ng">
            <button class="ng-btn" onclick="tog(this)">
                <span class="L">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Akun
                </span>
                <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc">
                <a href="{{ route('users.index',['role'=>'admin']) }}">Admin</a>
                <a href="{{ route('users.index',['role'=>'guru']) }}">Guru</a>
                <a href="{{ route('users.index',['role'=>'siswa']) }}">Siswa</a>
                <a href="{{ route('users.index',['role'=>'kepsek']) }}">Kepala Sekolah</a>
            </div>
        </div>
        @endif

        {{-- Monitoring (kepsek only) --}}
        @if($role === 'kepala sekolah')
        <div class="ng">
            <button class="ng-btn" onclick="tog(this)">
                <span class="L">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Monitoring
                </span>
                <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc">
                <a href="{{ route('monitoring.prestasi') }}">Grafik Prestasi</a>
                <a href="{{ route('monitoring.nilai') }}">Grafik Nilai</a>
            </div>
        </div>
        @endif

        {{-- Keluar --}}
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button type="submit" class="nl out">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar
            </button>
        </form>
    </nav>

    {{-- Sidebar user — border-radius 8% --}}
    <div class="sb-user">
        <div class="av">{{ strtoupper(substr($user->nama,0,1)) }}</div>
        <div class="info">
            <div class="un">{{ $user->nama }}</div>
            <div class="ue">{{ $user->email }}</div>
        </div>
        <button class="dt">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/>
            </svg>
        </button>
    </div>
</aside>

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
            <span class="tb-sem">2025/2026 Semester Genap</span>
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
                                Siswa aktif tahun ajaran 2025/2026 Semester Genap.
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

<script>
function tog(b){b.classList.toggle('open');b.nextElementSibling.classList.toggle('open');}
const hbg=document.getElementById('hbg'),sb=document.getElementById('sb'),ov=document.getElementById('ov');
if(hbg){hbg.addEventListener('click',()=>{sb.classList.toggle('open');ov.classList.toggle('show');});}
if(ov){ov.addEventListener('click',()=>{sb.classList.remove('open');ov.classList.remove('show');});}
</script>
</body>
</html>