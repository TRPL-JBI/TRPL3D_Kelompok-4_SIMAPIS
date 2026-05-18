<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Upload Ijazah – SIMAPIS</title>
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
    --r:16px; --sh:6px 6px 16px 0px rgba(3,0,71,.50);
    --bd:#D5D8F0; --tb-c:#E1E5F4;
}
html,body{font-family:var(--font);background:var(--pbg);min-height:100vh;}
.overlay{display:none;position:fixed;inset:0;background:rgba(8,10,60,.4);z-index:199;}
.overlay.show{display:block;}
.sb{position:fixed;top:0;left:0;width:var(--sw);height:100vh;
    background:var(--sbg);display:flex;flex-direction:column;
    z-index:200;transition:transform var(--ease);overflow-y:auto;border-right:1px solid var(--bd);}
.sb-logo{padding:16px 14px 14px;display:flex;align-items:center;gap:10px;border-bottom:1px solid var(--bd);flex-shrink:0;}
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
    font-size:12px;font-weight:500;color:var(--sub);text-decoration:none;}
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
.sb-user{margin:8px;padding:10px 12px;border-radius:8%;display:flex;align-items:center;gap:8px;
    flex-shrink:0;background:var(--navy);}
.sb-user .av{width:36px;height:36px;border-radius:50%;background:var(--gold);color:var(--navy);
    display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;
    flex-shrink:0;border:2px solid rgba(255,255,255,.15);}
.sb-user .info{min-width:0;flex:1;}
.sb-user .un{font-size:12px;font-weight:700;color:var(--w);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sb-user .ue{font-size:9.5px;color:rgba(255,255,255,.55);}
.main{margin-left:var(--sw);min-height:100vh;display:flex;flex-direction:column;}
.tb{display:none;background:var(--tb-c);padding:12px 16px;align-items:center;justify-content:space-between;
    position:sticky;top:0;z-index:50;box-shadow:0 1px 8px rgba(8,10,60,.08);}
.tb-L{display:flex;align-items:center;gap:12px;}
.tb-L img{width:28px;height:28px;border-radius:50%;}
.tb-sem{font-size:11px;font-weight:600;color:var(--navy);}
.hbg{background:var(--hbg-c);border:none;cursor:pointer;width:40px;height:40px;
    border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.hbg svg{width:20px;height:20px;color:var(--navy);}
.tb-av{width:32px;height:32px;border-radius:50%;background:var(--gold);color:var(--navy);
    display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;}
.pc{flex:1;padding:32px 32px 40px;position:relative;z-index:1;}
.pg-title{font-size:22px;font-weight:800;color:var(--navy);margin-bottom:28px;}

/* ── CUSTOM ── */
.btn{display:inline-flex;align-items:center;gap:6px;padding:10px 20px;
    border-radius:10px;font-family:var(--font);font-size:13px;font-weight:600;
    border:none;cursor:pointer;text-decoration:none;transition:all var(--ease);}
.btn-primary{background:var(--navy);color:var(--w);}
.btn-primary:hover{background:var(--navy2);}
.btn-primary:disabled{opacity:.5;cursor:not-allowed;}
.btn-back{background:transparent;color:var(--navy);border:1.5px solid var(--bd);padding:8px 16px;border-radius:10px;
    font-family:var(--font);font-size:12px;font-weight:600;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}

.upload-card{background:var(--w);border-radius:var(--r);padding:28px;box-shadow:var(--sh);max-width:600px;margin:0 auto;}
.upload-head{display:flex;align-items:center;gap:14px;padding-bottom:20px;border-bottom:1px solid var(--tb-c);margin-bottom:24px;}
.upload-av{width:48px;height:48px;border-radius:12px;background:var(--sbg);
    display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:var(--navy);flex-shrink:0;}
.upload-info{}
.upload-name{font-size:15px;font-weight:700;color:var(--navy);}
.upload-nisn{font-size:11px;color:var(--sub);}

.form-group{margin-bottom:20px;}
.form-label{display:block;font-size:12px;font-weight:600;color:var(--navy);margin-bottom:6px;}
.file-zone{border:2px dashed var(--bd);border-radius:12px;padding:32px 20px;
    text-align:center;cursor:pointer;transition:all var(--ease);position:relative;
    background:var(--pbg);}
.file-zone:hover{border-color:var(--navy);background:var(--sbg);}
.file-zone.has-file{border-color:var(--green);background:#f0fdf4;}
.file-zone input{position:absolute;inset:0;opacity:0;cursor:pointer;}
.file-zone-icon{width:40px;height:40px;margin:0 auto 10px;
    color:#9CA3AF;display:flex;align-items:center;justify-content:center;}
.file-zone-text{font-size:12px;font-weight:500;color:var(--sub);}
.file-zone-text strong{color:var(--navy);}
.file-name{font-size:11px;font-weight:600;color:var(--green);margin-top:8px;display:none;}
.file-zone.has-file .file-name{display:block;}
.file-zone.has-file .file-zone-text{display:none;}

.upload-footer{margin-top:24px;padding-top:20px;border-top:1px solid var(--tb-c);display:flex;gap:12px;justify-content:flex-end;}
.upload-footer .btn{flex:1;justify-content:center;}

.alert{background:#FEF9C3;border-radius:12px;padding:14px 18px;font-size:12px;font-weight:500;color:var(--navy);margin-bottom:20px;display:flex;align-items:flex-start;gap:10px;}
.alert svg{width:18px;height:18px;flex-shrink:0;margin-top:1px;}

@media(max-width:900px){
    .sb{transform:translateX(-100%);}
    .sb.open{transform:translateX(0);box-shadow:4px 0 24px rgba(8,10,60,.15);}
    .main{margin-left:0;}
    .tb{display:flex;}
    .pc{padding:20px 20px 32px;}
    .pg-title{font-size:18px;}
    .upload-card{padding:20px;}
    .upload-footer{flex-direction:column;}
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
                <a href="{{ route('prestasi.index') }}">Prestasi</a>
                <a href="{{ route('ijazah.index') }}" class="act">Ijazah</a>
                <a href="{{ route('rapor.index') }}">Rapor</a>
            </div>
        </div>
        <div class="ng">
            <button class="ng-btn" onclick="tog(this)">
                <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>Akademik</span><svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc"><a href="#">Kurikulum</a><a href="#">Jadwal</a></div>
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
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
            <a href="{{ route('ijazah.create') }}" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
            <h1 class="pg-title" style="margin-bottom:0;">Upload Ijazah</h1>
        </div>

        <div class="upload-card">
            <div class="upload-head">
                <div class="upload-av">{{ strtoupper(substr($siswa->nama,0,1)) }}</div>
                <div class="upload-info">
                    <div class="upload-name">{{ $siswa->nama }}</div>
                    <div class="upload-nisn">NISN: {{ $siswa->nomor_identitas }}</div>
                </div>
            </div>

            <div class="alert">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Unggah foto scan ijazah halaman depan dan belakang. Format: PDF, JPG, PNG. Maks: 2MB per file.</span>
            </div>

            <form method="POST" action="{{ route('ijazah.ocr') }}" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <input type="hidden" name="student_id" value="{{ $siswa->id }}">

                <div class="form-group">
                    <label class="form-label">Halaman Depan</label>
                    <div class="file-zone" id="zoneDepan">
                        <input type="file" name="halaman_depan" accept=".pdf,.jpg,.jpeg,.png" required onchange="previewFile(this,'depan')">
                        <div class="file-zone-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        </div>
                        <div class="file-zone-text">Klik untuk unggah <strong>Halaman Depan</strong></div>
                        <div class="file-name" id="fileDepanName"></div>
                    </div>
                    @error('halaman_depan')<small style="color:var(--red);font-size:11px;margin-top:4px;display:block;">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Halaman Belakang</label>
                    <div class="file-zone" id="zoneBelakang">
                        <input type="file" name="halaman_belakang" accept=".pdf,.jpg,.jpeg,.png" required onchange="previewFile(this,'belakang')">
                        <div class="file-zone-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        </div>
                        <div class="file-zone-text">Klik untuk unggah <strong>Halaman Belakang</strong></div>
                        <div class="file-name" id="fileBelakangName"></div>
                    </div>
                    @error('halaman_belakang')<small style="color:var(--red);font-size:11px;margin-top:4px;display:block;">{{ $message }}</small>@enderror
                </div>

                <div class="upload-footer">
                    <a href="{{ route('ijazah.create') }}" class="btn btn-back" style="flex:1;justify-content:center;text-decoration:none;">Batal</a>
                    <button type="submit" class="btn btn-primary" id="btnUpload">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        Upload &amp; Scan OCR
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>
<script>
function tog(b){b.classList.toggle('open');b.nextElementSibling.classList.toggle('open');}
const hbg=document.getElementById('hbg'),sb=document.getElementById('sb'),ov=document.getElementById('ov');
if(hbg){hbg.addEventListener('click',()=>{sb.classList.toggle('open');ov.classList.toggle('show');});}
if(ov){ov.addEventListener('click',()=>{sb.classList.remove('open');ov.classList.remove('show');});}

function previewFile(input,side){
    const zone=document.getElementById(side==='depan'?'zoneDepan':'zoneBelakang');
    const nameEl=document.getElementById(side==='depan'?'fileDepanName':'fileBelakangName');
    if(input.files&&input.files[0]){
        zone.classList.add('has-file');
        nameEl.textContent=input.files[0].name+' ('+Math.round(input.files[0].size/1024)+'KB)';
    }else{
        zone.classList.remove('has-file');
        nameEl.textContent='';
    }
}

document.getElementById('uploadForm').addEventListener('submit',function(){
    document.getElementById('btnUpload').disabled=true;
    document.getElementById('btnUpload').innerHTML='Memproses OCR...';
});
</script>
</body>
</html>