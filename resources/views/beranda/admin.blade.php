<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Dashboard Admin – SIMAPIS</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
    --navy:#080A3C; --navy2:#1a1d6e;
    --sbg:#E8EAF6; --sw:200px;
    --gold:#F5C518; --hbg-c:#FFCC3E;
    --w:#fff; --pbg:#F0F2FA; --sub:#6B7280;
    --green:#10B981; --red:#EF4444;
    --font:'Poppins',sans-serif; --ease:.22s ease;
    --r:16px;
    --sh:6px 6px 16px 0px rgba(3,0,71,.50);
    --bd:#D5D8F0; --tb-c:#E1E5F4;
}
html,body{font-family:var(--font);background:var(--pbg);min-height:100vh;}

/* OVERLAY */
.overlay{display:none;position:fixed;inset:0;background:rgba(8,10,60,.4);z-index:199;}
.overlay.show{display:block;}

/* ═══ SIDEBAR ═══════════════════════════════════════════════════════════ */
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

/* Accordion */
.ng{margin-bottom:2px;}
.ng-btn{width:100%;display:flex;align-items:center;justify-content:space-between;
    padding:8px 12px;border-radius:8px;background:none;border:none;cursor:pointer;
    font-family:var(--font);font-size:12.5px;font-weight:600;color:var(--navy);
    text-align:left;transition:background var(--ease);}
.ng-btn:hover{background:rgba(8,10,60,.06);}
.ng-btn .L{display:flex;align-items:center;gap:8px;}
.ng-btn .L svg{width:15px;height:15px;flex-shrink:0;}
.ng-btn .ch{width:13px;height:13px;flex-shrink:0;
    transition:transform .2s;color:var(--sub);}
.ng-btn.open .ch{transform:rotate(180deg);}
.nc{display:none;padding:2px 0 2px 35px;}
.nc.open{display:block;}
.nc a{display:block;padding:6px 10px;border-radius:7px;
    font-size:12px;font-weight:500;color:var(--sub);
    text-decoration:none;transition:background var(--ease),color var(--ease);}
.nc a:hover{background:rgba(8,10,60,.06);color:var(--navy);}
.nc a.act{background:var(--navy);color:var(--w);font-weight:600;}

/* Single link */
.nl{display:flex;align-items:center;gap:8px;padding:8px 12px;
    border-radius:8px;font-size:12.5px;font-weight:600;color:var(--navy);
    text-decoration:none;cursor:pointer;border:none;background:none;
    width:100%;font-family:var(--font);transition:background var(--ease);}
.nl:hover{background:rgba(8,10,60,.06);}
.nl svg{width:15px;height:15px;flex-shrink:0;}
.nl.out{color:var(--red);}
.nl.out:hover{background:rgba(239,68,68,.08);}

/* ── SIDEBAR USER — border-radius 8% SESUAI FIGMA ──────────────────── */
.sb-user{
    margin:8px;                  /* 8px margin dari tepi sidebar */
    padding:10px 12px;           /* padding kelipatan 4 */
    border-radius:8%;            /* Figma: 8% → menghasilkan bentuk pill melebar */
    display:flex;align-items:center;gap:8px;
    flex-shrink:0;background:var(--navy);
}
.sb-user .av{
    width:36px;height:36px;border-radius:50%;
    background:var(--gold);color:var(--navy);
    display:flex;align-items:center;justify-content:center;
    font-size:13px;font-weight:800;flex-shrink:0;
    border:2px solid rgba(255,255,255,.15);
}
.sb-user .info{min-width:0;flex:1;}
.sb-user .un{font-size:12px;font-weight:700;color:var(--w);
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sb-user .ue{font-size:9.5px;color:rgba(255,255,255,.55);margin-top:1px;
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sb-user .dt{margin-left:auto;flex-shrink:0;
    color:rgba(255,255,255,.55);background:none;border:none;
    cursor:pointer;padding:4px;display:flex;align-items:center;}
.sb-user .dt svg{width:14px;height:14px;}

/* ═══ MAIN ══════════════════════════════════════════════════════════════ */
.main{margin-left:var(--sw);min-height:100vh;
    display:flex;flex-direction:column;position:relative;}
.main::after{content:'';position:fixed;top:-80px;right:-80px;
    width:280px;height:280px;border-radius:50%;
    background:rgba(8,10,60,.04);pointer-events:none;z-index:0;}

/* ═══ TOPBAR MOBILE ══════════════════════════════════════════════════ */
.tb{display:none;                /* hidden desktop */
    background:var(--tb-c);      /* #E1E5F4 abu sesuai Figma */
    padding:12px 16px;
    align-items:center;justify-content:space-between;
    position:sticky;top:0;z-index:50;
    box-shadow:0 1px 8px rgba(8,10,60,.08);}
.tb-L{display:flex;align-items:center;gap:12px;}
.tb-L img{width:28px;height:28px;border-radius:50%;}
.tb-sem{font-size:11px;font-weight:600;color:var(--navy);}

/* Hamburger — bg #FFCC3E, radius 12px sesuai Figma */
.hbg{background:var(--hbg-c);
    border:none;cursor:pointer;
    width:40px;height:40px;border-radius:12px;
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;transition:background var(--ease);}
.hbg:hover{background:#e6b800;}
.hbg svg{width:20px;height:20px;color:var(--navy);}

.tb-av{width:32px;height:32px;border-radius:50%;
    background:var(--gold);color:var(--navy);
    display:flex;align-items:center;justify-content:center;
    font-size:12px;font-weight:700;}

/* ═══ PAGE CONTENT ══════════════════════════════════════════════════ */
.pc{flex:1;padding:32px 32px 40px;position:relative;z-index:1;}
.pg-title{font-size:22px;font-weight:800;color:var(--navy);margin-bottom:28px;}

/* ═══ STAT GRID ═════════════════════════════════════════════════════ */
/* Desktop: gap 48px */
.sg{display:grid;gap:48px;margin-bottom:48px;}
.sg.c3{grid-template-columns:repeat(auto-fill, 392px);}
.sg.c2{grid-template-columns:repeat();}
.sg.c1{grid-template-columns:repeat(1,1fr);max-width:calc((100% - 48px)/2);}

/* ── STAT CARD ──────────────────────────────────────────────────────
   Desktop: min-height 200px
   Drop shadow: x6 y6 blur16 spread0 #030047 50%
-------------------------------------------------------------------- */
.sc{
    background:var(--w);
    border-radius:var(--r);
    padding:24px;
    min-height:200px;
    box-shadow:6px 6px 16px 0px rgba(3,0,71,.50);
    display:flex;flex-direction:column;
    justify-content:space-between;
}
.sc-top{display:flex;align-items:flex-start;
    justify-content:space-between;margin-bottom:8px;}
.sc-lbl{font-size:13px;font-weight:600;color:var(--navy);}

/* Icon box */
.sc-ico{
    width:56px;height:56px;border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;overflow:hidden;
}
.sc-ico img{width:100%;height:100%;object-fit:cover;border-radius:14px;}

.sc-val{font-size:36px;font-weight:800;color:var(--navy);
    line-height:1.1;margin:8px 0 12px;}

.sc-tr{display:flex;align-items:center;gap:6px;
    font-size:12px;font-weight:500;}
.sc-tr svg{width:16px;height:16px;}
.sc-tr.up{color:var(--green);}
.sc-tr.dn{color:var(--red);}
.tr-t{color:var(--sub);font-weight:400;}

/* Chart cards */
.cg{display:grid;grid-template-columns:repeat(2,1fr);gap:24px;}
.cc{background:var(--w);border-radius:var(--r);padding:24px;
    box-shadow:6px 6px 16px 0px rgba(3,0,71,.50);}
.cc-title{font-size:14px;font-weight:700;color:var(--navy);margin-bottom:4px;}
.cc-leg{display:flex;gap:16px;margin-bottom:16px;}
.leg{display:flex;align-items:center;gap:5px;
    font-size:11.5px;font-weight:500;color:var(--sub);}
.dot{width:8px;height:8px;border-radius:50%;}
.cc canvas{width:100%!important;height:200px!important;}

/* ═══ RESPONSIVE ════════════════════════════════════════════════════ */
@media(max-width:900px){
    .sb{transform:translateX(-100%);}
    .sb.open{transform:translateX(0);
        box-shadow:4px 0 24px rgba(8,10,60,.15);}
    .main{margin-left:0;}
    .tb{display:flex;}

    /* Content: padding kiri-kanan 32px sesuai permintaan */
    .pc{padding:20px 32px 32px;}
    .pg-title{font-size:18px;margin-bottom:20px;}

    /* Mobile: 1 kolom, gap 24px */
    .sg{gap:24px;margin-bottom:24px;}
    .sg.c3,.sg.c2,.sg.c1{
        grid-template-columns:1fr;
        gap:24px;max-width:none;}
    .cg{grid-template-columns:1fr;gap:24px;}

    /* Card mobile: 338×160, centered */
    .sc{
        min-height:160px;
        max-width:338px;
        width:100%;
        margin-left:auto;margin-right:auto;
        padding:20px;
    }
    .cc{max-width:338px;width:100%;
        margin-left:auto;margin-right:auto;}

    .sc-val{font-size:28px;margin:6px 0 10px;}
    .sc-ico{width:48px;height:48px;}
}
@media(max-width:480px){
    .pc{padding:16px 32px 24px;}
    .sc-val{font-size:26px;}
}</style>
</head>
<body>
<div class="overlay" id="ov"></div>
<aside class="sb" id="sb">
    <div class="sb-logo">
        <img src="{{ asset('images/logo-sd.png') }}" alt="Logo">
        <div class="sb-logo-txt">SIMAPIS<small>SD NEGERI 2 BENGKAK</small></div>
    </div>
    <nav class="sb-nav">
        <div class="ng">
            <button class="ng-btn open" onclick="tog(this)">
                <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>Beranda</span><svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc open">
                <a href="{{ route('admin.dashboard') }}" class="act">Statistik</a>
                <a href="{{ route('profil') }}">Profil</a>
            </div>
        </div>
        <div class="ng">
            <button class="ng-btn" onclick="tog(this)">
                <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>Arsip</span><svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc">
                <a href="{{ route('prestasi.index') }}">Prestasi</a>
                <a href="{{ route('ijazah.index') }}">Ijazah</a>
                <a href="{{ route('rapor.index') }}">Rapor</a>
            </div>
        </div>
        <div class="ng">
            <button class="ng-btn" onclick="tog(this)">
                <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>Akademik</span><svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc">
                <a href="#">Kurikulum</a>
                <a href="#">Jadwal</a>
            </div>
        </div>
        <div class="ng">
            <button class="ng-btn" onclick="tog(this)">
                <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>Akun</span><svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc">
                <a href="{{ route('users.index',['role'=>'admin']) }}">Admin</a>
                <a href="{{ route('users.index',['role'=>'guru']) }}">Guru</a>
                <a href="{{ route('users.index',['role'=>'siswa']) }}">Siswa</a>
                <a href="{{ route('users.index',['role'=>'kepsek']) }}">Kepala Sekolah</a>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button type="submit" class="nl out"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>Keluar</button>
        </form>
    </nav>
    <div class="sb-user">
        <div class="av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>
        <div class="info">
            <div class="un">{{ Auth::user()->nama }}</div>
            <div class="ue">{{ Auth::user()->email }}</div>
        </div>
        <button class="dt"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg></button>
    </div>
</aside>
<div class="main">
    <header class="tb">
        <div class="tb-L">
            <button class="hbg" id="hbg" aria-label="Menu"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <img src="{{ asset('images/logo-sd.png') }}" alt="">
            <span class="tb-sem">2025/2026 Semester Genap</span>
        </div>
        <div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>
    </header>
    <main class="pc">
        <h1 class="pg-title">Statistik</h1>

        <div class="sg c3">
            <div class="sc">
                <div class="sc-top">
                    <span class="sc-lbl">Total User</span>
                    <div class="sc-ico" style="background:#EEF2FF;"><img src="{{ asset('images/icon-user.png') }}" alt="User"></div>
                </div>
                <div class="sc-val">{{ \App\Models\User::count() }}</div>
                <div class="sc-tr up"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg><b>8.5%</b><span class="tr-t">Up from past year</span></div>
            </div>
            <div class="sc">
                <div class="sc-top">
                    <span class="sc-lbl">Total Prestasi</span>
                    <div class="sc-ico" style="background:#D1FAE5;"><img src="{{ asset('images/icon-prestasi.png') }}" alt="Prestasi"></div>
                </div>
                <div class="sc-val">{{ \App\Models\Prestasi::count() }}</div>
                <div class="sc-tr dn"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg><b>4.3%</b><span class="tr-t">Down from past year</span></div>
            </div>
            <div class="sc">
                <div class="sc-top">
                    <span class="sc-lbl">Total Ijazah</span>
                    <div class="sc-ico" style="background:#FEF9C3;"><img src="{{ asset('images/icon-ijazah-rapor.png') }}" alt="Ijazah"></div>
                </div>
                <div class="sc-val">{{ \App\Models\Ijazah::count() }}</div>
                <div class="sc-tr up"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg><b>1.3%</b><span class="tr-t">Up from past week</span></div>
            </div>
        </div>
        <div class="sg c1">
            <div class="sc">
                <div class="sc-top">
                    <span class="sc-lbl">Total Rapor</span>
                    <div class="sc-ico" style="background:#FEF9C3;"><img src="{{ asset('images/icon-ijazah-rapor.png') }}" alt="Rapor"></div>
                </div>
                <div class="sc-val">{{ \App\Models\Rapor::count() }}</div>
                <div class="sc-tr up"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg><b>2.6%</b><span class="tr-t">Up from past year</span></div>
            </div>
        </div>
    </main>
</div>
<script>
function tog(b){b.classList.toggle('open');b.nextElementSibling.classList.toggle('open');}
const hbg=document.getElementById('hbg'),sb=document.getElementById('sb'),ov=document.getElementById('ov');
if(hbg){hbg.addEventListener('click',()=>{sb.classList.toggle('open');ov.classList.toggle('show');});}
if(ov){ov.addEventListener('click',()=>{sb.classList.remove('open');ov.classList.remove('show');});}
</script>
</body>
</html>