<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Upload Ijazah – SIMAPIS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<meta name="csrf-token" content="{{ csrf_token() }}">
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