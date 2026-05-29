<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Pilih Siswa – SIMAPIS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
:root{
    --navy:#080A3C; --navy2:#1a1d6e;
    --sbg:#E8EAF6; --sw:200px;
    --gold:#F5C518; --hbg-c:#FFCC3E;
    --w:#fff; --pbg:#F0F2FA; --sub:#6B7280;
    --green:#10B981; --red:#EF4444;
    --font:'Poppins',sans-serif; --ease:.22s ease;
    --r:16px; --sh:6px 6px 16px 0px rgba(3,0,71,.50);
    --bd:#D5D8F0; --tb-c:#E1E5F4;
}


/* ── CUSTOM ── */
.btn{display:inline-flex;align-items:center;gap:6px;padding:10px 20px;
    border-radius:10px;font-family:var(--font);font-size:13px;font-weight:600;
    border:none;cursor:pointer;text-decoration:none;transition:all var(--ease);}
.btn-primary{background:var(--navy);color:var(--w);}
.btn-primary:hover{background:var(--navy2);}
.btn-back{background:transparent;color:var(--navy);border:1.5px solid var(--bd);padding:8px 16px;border-radius:10px;
    font-family:var(--font);font-size:12px;font-weight:600;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}

.search-box{display:flex;flex:1;max-width:100%;background:var(--w);border:1px solid var(--bd);border-radius:8px;overflow:hidden;}
.search-box input{flex:1;border:none;padding:10px 14px;outline:none;font-family:var(--font);font-size:13px;}
.search-box button{background:#1D4ED8;color:var(--w);border:none;padding:0 14px;cursor:pointer;display:flex;align-items:center;}
.search-box button svg{width:18px;height:18px;}
.btn{display:inline-flex;align-items:center;gap:6px;padding:10px 16px;border-radius:8px;font-size:13px;font-weight:600;font-family:var(--font);text-decoration:none;cursor:pointer;border:none;}
.btn-reset{background:#EA580C;color:var(--w);}
.tb-cari{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:20px;align-items:center;}

.siswa-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px;}
.siswa-card{background:var(--w);border-radius:var(--r);padding:18px;
    box-shadow:var(--sh);cursor:pointer;transition:transform var(--ease),box-shadow var(--ease);
    display:flex;align-items:center;gap:14px;text-decoration:none;color:inherit;
    border:2px solid transparent;}
.siswa-card:hover{transform:translateY(-2px);box-shadow:8px 8px 20px 0px rgba(3,0,71,.4);border-color:var(--navy);}
.siswa-av{width:44px;height:44px;border-radius:12px;background:var(--sbg);
    display:flex;align-items:center;justify-content:center;
    font-size:17px;font-weight:700;color:var(--navy);flex-shrink:0;}
.siswa-info{min-width:0;flex:1;}
.siswa-name{font-size:14px;font-weight:700;color:var(--navy);}
.siswa-nisn{font-size:11px;color:var(--sub);margin-top:1px;}
.siswa-arrow{color:var(--bd);flex-shrink:0;}
.empty-state{text-align:center;padding:40px 20px;color:var(--sub);}
.empty-state p{font-size:13px;}

@media(max-width:900px){
    .siswa-grid{grid-template-columns:1fr;}
}
</style>
</head>
<body>
<div class="overlay" id="ov"></div>
@include('partials.sidebar-dispatcher')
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
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
            <a href="{{ route('ijazah.index') }}" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
            <h1 class="pg-title" style="margin-bottom:0;">Pilih Siswa</h1>
        </div>

        <p style="font-size:13px;color:var(--sub);margin-bottom:16px;">Pilih siswa pemilik ijazah untuk melanjutkan unggah dokumen.</p>

        <div class="tb-cari">
            <div class="search-box">
                <input type="text" id="searchSiswa" placeholder="Cari nama atau NISN..." oninput="filterSiswa()">
                <button type="button"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg></button>
            </div>
            <button type="button" class="btn btn-reset" onclick="document.getElementById('searchSiswa').value='';filterSiswa();">Reset</button>
        </div>

        @if($siswa->isEmpty())
        <div class="empty-state"><p>Tidak ada data siswa. Silakan tambah data siswa terlebih dahulu.</p></div>
        @else
        <div class="siswa-grid" id="siswaGrid">
            @foreach($siswa as $s)
            <a href="{{ route('ijazah.upload', $s->id) }}" class="siswa-card" data-name="{{ strtolower($s->nama) }}" data-nisn="{{ $s->nomor_identitas }}">
                <div class="siswa-av">{{ strtoupper(substr($s->nama,0,1)) }}</div>
                <div class="siswa-info">
                    <div class="siswa-name">{{ $s->nama }}</div>
                    <div class="siswa-nisn">NISN: {{ $s->nomor_identitas }}</div>
                </div>
                <svg class="siswa-arrow" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
            @endforeach
        </div>
        @endif
    </main>
</div>
<script>

function filterSiswa(){
    const q=document.getElementById('searchSiswa').value.toLowerCase();
    document.querySelectorAll('.siswa-card').forEach(c=>{
        const name=c.dataset.name,nisn=c.dataset.nisn;
        c.style.display=(name.includes(q)||nisn.includes(q))?'flex':'none';
    });
}
</script>
</body>
</html>