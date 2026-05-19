<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Arsip Prestasi – SIMAPIS</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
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
.overlay{display:none;position:fixed;inset:0;background:rgba(8,10,60,.4);z-index:199;}
.overlay.show{display:block;}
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
.nl{display:flex;align-items:center;gap:8px;padding:8px 12px;
    border-radius:8px;font-size:12.5px;font-weight:600;color:var(--navy);
    text-decoration:none;cursor:pointer;border:none;background:none;
    width:100%;font-family:var(--font);transition:background var(--ease);}
.nl:hover{background:rgba(8,10,60,.06);}
.nl svg{width:15px;height:15px;flex-shrink:0;}
.nl.out{color:var(--red);}
.nl.out:hover{background:rgba(239,68,68,.08);}
.sb-nav form{margin:0;}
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
.main{margin-left:var(--sw);min-height:100vh;display:flex;flex-direction:column;position:relative;}
.main::after{content:'';position:fixed;top:-80px;right:-80px;
    width:280px;height:280px;border-radius:50%;
    background:rgba(8,10,60,.04);pointer-events:none;z-index:0;}
.tb{display:none;background:var(--tb-c);padding:12px 16px;
    align-items:center;justify-content:space-between;
    position:sticky;top:0;z-index:50;box-shadow:0 1px 8px rgba(8,10,60,.08);}
.tb-L{display:flex;align-items:center;gap:12px;}
.tb-L img{width:28px;height:28px;border-radius:50%;}
.tb-sem{font-size:11px;font-weight:600;color:var(--navy);}
.hbg{background:var(--hbg-c);border:none;cursor:pointer;
    width:40px;height:40px;border-radius:12px;
    display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.hbg:hover{background:#e6b800;}
.hbg svg{width:20px;height:20px;color:var(--navy);}
.tb-av{width:32px;height:32px;border-radius:50%;
    background:var(--gold);color:var(--navy);
    display:flex;align-items:center;justify-content:center;
    font-size:12px;font-weight:700;}
.pc{flex:1;padding:32px 32px 40px;position:relative;z-index:1;}
.pg-title{font-size:22px;font-weight:800;color:var(--navy);margin-bottom:28px;}

/* ── CUSTOM STYLES ── */
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;}
.page-header .pg-title{margin-bottom:0;}
.btn{display:inline-flex;align-items:center;gap:6px;padding:10px 20px;
    border-radius:10px;font-family:var(--font);font-size:13px;font-weight:600;
    border:none;cursor:pointer;text-decoration:none;transition:all var(--ease);}
.btn-primary{background:var(--navy);color:var(--w);}
.btn-primary:hover{background:var(--navy2);}
.btn-sm{padding:6px 12px;font-size:11px;border-radius:8px;}
.btn-outline{background:transparent;border:1.5px solid var(--bd);color:var(--navy);}
.btn-outline:hover{background:var(--sbg);}
.btn-danger{background:var(--red);color:var(--w);}
.btn-danger:hover{background:#dc2626;}
.btn-success{background:var(--green);color:var(--w);}
.btn-success:hover{background:#059669;}

/* ── SEARCH & FILTER ── */
.search-bar{display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap;}
.search-bar input{flex:1;min-width:200px;padding:10px 16px;border-radius:10px;
    border:1.5px solid var(--bd);font-family:var(--font);font-size:13px;
    background:var(--w);outline:none;transition:border var(--ease);}
.search-bar input:focus{border-color:var(--navy);}
.search-bar select{padding:10px 16px;border-radius:10px;border:1.5px solid var(--bd);
    font-family:var(--font);font-size:13px;background:var(--w);outline:none;}

/* ── CARD GRID (desktop & mobile) ── */
.arsip-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:20px;}
.arsip-card{background:var(--w);border-radius:var(--r);padding:20px;
    box-shadow:var(--sh);transition:transform var(--ease),box-shadow var(--ease);
    display:flex;flex-direction:column;}
.arsip-card:hover{transform:translateY(-2px);box-shadow:8px 8px 20px 0px rgba(3,0,71,.45);}
.arsip-card-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px;}
.arsip-card-avatar{width:48px;height:48px;border-radius:12px;
    background:var(--sbg);display:flex;align-items:center;justify-content:center;
    font-size:18px;font-weight:700;color:var(--navy);flex-shrink:0;}
.arsip-card-badge{font-size:10px;font-weight:600;padding:3px 10px;
    border-radius:20px;background:#FEF9C3;color:var(--navy);}
.arsip-card-body{flex:1;}
.arsip-card-name{font-size:15px;font-weight:700;color:var(--navy);margin-bottom:2px;}
.arsip-card-nisn{font-size:11px;color:var(--sub);margin-bottom:10px;}
.arsip-card-meta{display:grid;grid-template-columns:1fr 1fr;gap:6px 16px;margin-bottom:14px;}
.arsip-card-meta-label{font-size:10px;font-weight:500;color:var(--sub);text-transform:uppercase;letter-spacing:0.3px;}
.arsip-card-meta-value{font-size:12.5px;font-weight:600;color:var(--navy);}
.arsip-card-actions{display:flex;gap:8px;flex-wrap:wrap;border-top:1px solid var(--tb-c);padding-top:14px;margin-top:auto;}
.arsip-card-actions .btn{flex:1;justify-content:center;min-width:0;}

/* ── EMPTY STATE ── */
.empty-state{text-align:center;padding:60px 20px;color:var(--sub);}
.empty-state svg{width:64px;height:64px;margin-bottom:16px;opacity:.3;}
.empty-state h3{font-size:16px;font-weight:600;color:var(--navy);margin-bottom:6px;}
.empty-state p{font-size:13px;}

/* ── FLASH MESSAGE ── */
.flash{position:fixed;top:20px;right:20px;z-index:999;
    padding:14px 20px;border-radius:12px;font-size:13px;font-weight:600;
    background:var(--green);color:var(--w);box-shadow:var(--sh);
    transform:translateX(120%);transition:transform .4s ease;max-width:360px;}
.flash.show{transform:translateX(0);}
.flash.error{background:var(--red);}

@media(max-width:900px){
    .sb{transform:translateX(-100%);}
    .sb.open{transform:translateX(0);box-shadow:4px 0 24px rgba(8,10,60,.15);}
    .main{margin-left:0;}
    .tb{display:flex;}
    .pc{padding:20px 20px 32px;}
    .pg-title{font-size:18px;margin-bottom:20px;}
    .arsip-grid{grid-template-columns:1fr;gap:16px;}
    .arsip-card{max-width:100%;}
    .search-bar{flex-direction:column;}
    .search-bar input{min-width:0;}
    .page-header{flex-direction:column;align-items:stretch;}
    .page-header .btn{width:100%;justify-content:center;}
}
@media(max-width:480px){
    .pc{padding:16px 16px 24px;}
}
</style>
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
            <button class="ng-btn" onclick="tog(this)">
                <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>Beranda</span><svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc">
                <a href="{{ route('admin.dashboard') }}">Statistik</a>
                <a href="{{ route('profil') }}">Profil</a>
            </div>
        </div>
        <div class="ng">
            <button class="ng-btn open" onclick="tog(this)">
                <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>Arsip</span><svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc open">
                <a href="{{ route('prestasi.index') }}" class="act">Prestasi</a>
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

        @if(session('success'))
        <div class="flash show" id="flash">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="flash show" id="flash">{{ session('error') }}</div>
        @endif

        <div class="page-header">
            <h1 class="pg-title">Arsip Prestasi</h1>
            @if(Auth::user()->hasRole('admin'))
            <a href="{{ route('prestasi.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Prestasi
            </a>
            @endif
        </div>

        @if($prestasi->isEmpty())
        <div class="empty-state">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <h3>Belum Ada Data Prestasi</h3>
            <p>Silakan tambah arsip prestasi siswa terlebih dahulu.</p>
        </div>
        @else
        <div class="arsip-grid">
            @foreach($prestasi as $item)
            <div class="arsip-card">
                <div class="arsip-card-top">
                    <div class="arsip-card-avatar">{{ strtoupper(substr($item->getNama(),0,1)) }}</div>
                    <span class="arsip-card-badge">{{ $item->tingkat }}</span>
                </div>
                <div class="arsip-card-body">
                    <div class="arsip-card-name">{{ $item->getNama() }}</div>
                    <div class="arsip-card-nisn">NISN: {{ $item->getNisn() }}</div>
                    <div class="arsip-card-meta">
                        <div class="arsip-card-meta-item" style="grid-column:1/-1;">
                            <div class="arsip-card-meta-label">Prestasi</div>
                            <div class="arsip-card-meta-value">{{ $item->nama_prestasi }}</div>
                        </div>
                        <div class="arsip-card-meta-item">
                            <div class="arsip-card-meta-label">Kategori</div>
                            <div class="arsip-card-meta-value">{{ $item->kategori }}</div>
                        </div>
                        <div class="arsip-card-meta-item">
                            <div class="arsip-card-meta-label">Tgl. Diperoleh</div>
                            <div class="arsip-card-meta-value">{{ \Carbon\Carbon::parse($item->tanggal_diperoleh)->format('d/m/Y') }}</div>
                        </div>
                    </div>
                </div>
                <div class="arsip-card-actions">
                    <a href="{{ route('prestasi.show', $item->id) }}" class="btn btn-sm btn-outline">Baca</a>
                    @if(Auth::user()->hasRole(['admin', 'siswa']))
                    <a href="{{ route('prestasi.download', $item->id) }}" class="btn btn-sm btn-outline">Unduh</a>
                    <a href="{{ route('prestasi.cetak', $item->id) }}" class="btn btn-sm btn-outline">Cetak</a>
                    @endif
                    @if(Auth::user()->hasRole('admin'))
                    <a href="{{ route('prestasi.edit', $item->id) }}" class="btn btn-sm btn-outline">Edit</a>
                    <form method="POST" action="{{ route('prestasi.destroy', $item->id) }}" style="display:inline;" onsubmit="return confirm('Hapus arsip prestasi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

    </main>
</div>
<script>
function tog(b){b.classList.toggle('open');b.nextElementSibling.classList.toggle('open');}
const hbg=document.getElementById('hbg'),sb=document.getElementById('sb'),ov=document.getElementById('ov');
if(hbg){hbg.addEventListener('click',()=>{sb.classList.toggle('open');ov.classList.toggle('show');});}
if(ov){ov.addEventListener('click',()=>{sb.classList.remove('open');ov.classList.remove('show');});}
setTimeout(()=>{const f=document.getElementById('flash');if(f)f.classList.remove('show');},3000);
</script>
</body>
</html>
