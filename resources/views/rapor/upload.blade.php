<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Upload Rapor - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .upload-card{background:var(--w);border-radius:var(--r);padding:28px;box-shadow:var(--sh);max-width:600px;margin:0 auto;}
        .upload-head{display:flex;align-items:center;gap:14px;padding-bottom:20px;border-bottom:1px solid var(--tb-c);margin-bottom:24px;}
        .upload-av{width:48px;height:48px;border-radius:12px;background:var(--sbg);display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:var(--navy);flex-shrink:0;}
        .upload-name{font-size:15px;font-weight:700;color:var(--navy);}
        .upload-nisn{font-size:11px;color:var(--sub);}
        .file-zone{border:2px dashed var(--bd);border-radius:12px;padding:32px 20px;text-align:center;cursor:pointer;transition:all var(--ease);position:relative;background:var(--pbg);}
        .file-zone:hover{border-color:var(--navy);background:var(--sbg);}
        .file-zone.has-file{border-color:var(--green);background:#f0fdf4;}
        .file-zone input{position:absolute;inset:0;opacity:0;cursor:pointer;}
        .file-zone-icon{width:40px;height:40px;margin:0 auto 10px;color:#9CA3AF;display:flex;align-items:center;justify-content:center;}
        .file-zone-text{font-size:12px;font-weight:500;color:var(--sub);}
        .file-zone-text strong{color:var(--navy);}
        .file-name{font-size:11px;font-weight:600;color:var(--green);margin-top:8px;display:none;}
        .file-zone.has-file .file-name{display:block;}
        .file-zone.has-file .file-zone-text{display:none;}
        .upload-footer{margin-top:24px;padding-top:20px;border-top:1px solid var(--tb-c);display:flex;gap:12px;justify-content:flex-end;}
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
            <img src="{{ asset('images/logo-sd.webp') }}" alt="">
            <span class="tb-sem">2025/2026 Semester Genap</span>
        </div>
        <div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>
    </header>
    
    <main class="pc">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
            <a href="{{ route('rapor.create') }}" class="btn-back">
                < Kembali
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
function previewFile(input,zoneId,nameId){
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
document.getElementById('uploadForm')?.addEventListener('submit',function(){
    const btn=document.getElementById('btnUpload');
    btn.disabled=true;
    btn.innerHTML='Memproses OCR...';
});
</script>
</body>
</html>
