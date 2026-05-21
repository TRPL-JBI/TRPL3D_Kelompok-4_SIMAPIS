<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Upload Rapor – SIMAPIS</title>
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
            <a href="{{ route('rapor.create') }}" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
            <h1 class="pg-title" style="margin-bottom:0;">Upload Rapor</h1>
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
                <span>Unggah foto scan rapor (3 halaman). Format: PDF, JPG, PNG. Maks: 2MB per file.</span>
            </div>

            <form method="POST" action="{{ route('rapor.ocr') }}" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <input type="hidden" name="student_id" value="{{ $siswa->id }}">

                <div class="form-group">
                    <label class="form-label">Halaman 1 (Depan)</label>
                    <div class="file-zone" id="fileZone1">
                        <input type="file" name="halaman_satu" accept=".pdf,.jpg,.jpeg,.png" required onchange="previewFile(this, 'fileZone1', 'fileName1')">
                        <div class="file-zone-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        </div>
                        <div class="file-zone-text">Klik untuk unggah <strong>Halaman 1</strong></div>
                        <div class="file-name" id="fileName1"></div>
                    </div>
                    @error('halaman_satu')<small style="color:var(--red);font-size:11px;margin-top:4px;display:block;">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Halaman 2</label>
                    <div class="file-zone" id="fileZone2">
                        <input type="file" name="halaman_dua" accept=".pdf,.jpg,.jpeg,.png" required onchange="previewFile(this, 'fileZone2', 'fileName2')">
                        <div class="file-zone-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        </div>
                        <div class="file-zone-text">Klik untuk unggah <strong>Halaman 2</strong></div>
                        <div class="file-name" id="fileName2"></div>
                    </div>
                    @error('halaman_dua')<small style="color:var(--red);font-size:11px;margin-top:4px;display:block;">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Halaman 3 (Belakang)</label>
                    <div class="file-zone" id="fileZone3">
                        <input type="file" name="halaman_tiga" accept=".pdf,.jpg,.jpeg,.png" required onchange="previewFile(this, 'fileZone3', 'fileName3')">
                        <div class="file-zone-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        </div>
                        <div class="file-zone-text">Klik untuk unggah <strong>Halaman 3</strong></div>
                        <div class="file-name" id="fileName3"></div>
                    </div>
                    @error('halaman_tiga')<small style="color:var(--red);font-size:11px;margin-top:4px;display:block;">{{ $message }}</small>@enderror
                </div>

                <div class="upload-footer">
                    <a href="{{ route('rapor.create') }}" class="btn btn-back" style="flex:1;justify-content:center;text-decoration:none;">Batal</a>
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

function previewFile(input, zoneId, nameId){
    const zone=document.getElementById(zoneId);
    const nameEl=document.getElementById(nameId);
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
