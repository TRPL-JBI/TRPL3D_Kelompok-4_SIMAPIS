<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Edit Rapor - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .edit-card{background:var(--w);border-radius:var(--r);padding:28px;box-shadow:var(--sh);max-width:600px;margin:0 auto;}
        .preview-card{background:var(--w);border-radius:var(--r);padding:20px;box-shadow:var(--sh);max-width:600px;margin:0 auto 24px;}
        .card-title{font-size:13px;font-weight:700;color:var(--navy);margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid var(--tb-c);display:flex;align-items:center;gap:6px;}
        .preview-frame{background:var(--pbg);border-radius:10px;overflow:hidden;border:1.5px solid var(--bd);margin-bottom:12px;height:260px;}
        .preview-frame iframe{width:100%;height:100%;border:none;background:var(--w);}
        .btn-baca{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:10px;font-family:var(--font);font-size:12px;font-weight:600;border:none;cursor:pointer;text-decoration:none;transition:all var(--ease);background:var(--navy);color:var(--w);justify-content:center;}
        .btn-baca:hover{background:var(--navy2);}
        .student-info{display:flex;align-items:center;gap:14px;padding:16px;background:var(--sbg);border-radius:12px;margin-bottom:24px;}
        .student-av{width:44px;height:44px;border-radius:12px;background:var(--w);display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:700;color:var(--navy);flex-shrink:0;}
        .student-name{font-size:14px;font-weight:700;color:var(--navy);}
        .student-nisn{font-size:11px;color:var(--sub);}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .edit-footer{display:flex;gap:12px;margin-top:24px;padding-top:20px;border-top:1px solid var(--tb-c);}
        .upload-optional{border:2px dashed var(--bd);border-radius:12px;padding:20px;text-align:center;cursor:pointer;transition:all var(--ease);position:relative;background:var(--pbg);margin-top:6px;}
        .upload-optional:hover{border-color:var(--navy);background:var(--sbg);}
        .upload-optional.has-file{border-color:var(--green);background:#f0fdf4;}
        .upload-optional input{position:absolute;inset:0;opacity:0;cursor:pointer;}
        .upload-optional p{font-size:11px;color:var(--sub);}
        .upload-optional p strong{color:var(--navy);}
        .file-name{font-size:11px;font-weight:600;color:var(--green);margin-top:6px;display:none;}
        .upload-optional.has-file .file-name{display:block;}
        .upload-optional.has-file p{display:none;}
        .error-text{font-size:11px;color:var(--red);margin-top:3px;}
        @media(max-width:900px){
            .edit-card{padding:20px;}
            .form-row{grid-template-columns:1fr;}
            .edit-footer{flex-direction:column;}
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
            <a href="{{ route('rapor.index') }}" class="btn-back">
                < Kembali
            </a>
            <h1 class="pg-title" style="margin-bottom:0;">Edit Rapor</h1>
        </div>

        <div class="edit-card">
            <div class="student-info">
                <div class="student-av">{{ strtoupper(substr($rapor->getNama(),0,1)) }}</div>
                <div>
                    <div class="student-name">{{ $rapor->getNama() }}</div>
                    <div class="student-nisn">NISN: {{ $rapor->getNisn() }}</div>
                </div>
            </div>

            <div class="preview-card">
                <div class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Dokumen Saat Ini
                </div>
                <div class="preview-frame">
                    <iframe src="{{ route('rapor.file', $rapor->id) }}" frameborder="0"></iframe>
                </div>
                <a href="{{ route('rapor.cetak', $rapor->id) }}" class="btn btn-baca">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Baca Dokumen
                </a>
            </div>

            <form method="POST" action="{{ route('rapor.update', $rapor->id) }}" enctype="multipart/form-data" id="editForm">
                @csrf @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-select" required>
                            @foreach(['Ganjil','Genap'] as $s)
                            <option value="{{ $s }}" {{ old('semester', $rapor->semester) === $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('semester')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="kelas" class="form-input" value="{{ old('kelas', $rapor->kelas) }}" required>
                        @error('kelas')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" class="form-input" value="{{ old('tahun_ajaran', $rapor->tahun_ajaran) }}" required>
                        @error('tahun_ajaran')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Rata-rata Nilai</label>
                        <input type="number" name="rata_rata_nilai" class="form-input" value="{{ old('rata_rata_nilai', $rapor->rata_rata_nilai) }}" min="0" max="100" step="0.01">
                        @error('rata_rata_nilai')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Ganti Halaman 1 (opsional)</label>
                    <div class="upload-optional" id="zone1">
                        <input type="file" name="halaman_satu" accept=".pdf,.jpg,.jpeg,.png" onchange="previewFile(this, 'zone1', 'name1')">
                        <p>Klik untuk unggah ulang <strong>Halaman 1</strong> (kosongkan jika tidak diganti)</p>
                        <div class="file-name" id="name1"></div>
                    </div>
                    @error('halaman_satu')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Ganti Halaman 2 (opsional)</label>
                    <div class="upload-optional" id="zone2">
                        <input type="file" name="halaman_dua" accept=".pdf,.jpg,.jpeg,.png" onchange="previewFile(this, 'zone2', 'name2')">
                        <p>Klik untuk unggah ulang <strong>Halaman 2</strong> (kosongkan jika tidak diganti)</p>
                        <div class="file-name" id="name2"></div>
                    </div>
                    @error('halaman_dua')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Ganti Halaman 3 (opsional)</label>
                    <div class="upload-optional" id="zone3">
                        <input type="file" name="halaman_tiga" accept=".pdf,.jpg,.jpeg,.png" onchange="previewFile(this, 'zone3', 'name3')">
                        <p>Klik untuk unggah ulang <strong>Halaman 3</strong> (kosongkan jika tidak diganti)</p>
                        <div class="file-name" id="name3"></div>
                    </div>
                    @error('halaman_tiga')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="edit-footer">
                    <a href="{{ route('rapor.index') }}" class="btn btn-back" style="text-decoration:none;">Batal</a>
                    <button type="submit" class="btn btn-submit" id="btnEdit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Simpan Perubahan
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
document.getElementById('editForm')?.addEventListener('submit',function(){
    document.getElementById('btnEdit').disabled=true;
    document.getElementById('btnEdit').innerHTML='Menyimpan...';
});
</script>
</body>
</html>
