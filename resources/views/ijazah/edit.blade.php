<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Edit Ijazah – SIMAPIS</title>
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
    font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}

.edit-card{background:var(--w);border-radius:var(--r);padding:28px;box-shadow:var(--sh);max-width:600px;margin:0 auto;}
.student-info{display:flex;align-items:center;gap:14px;padding:16px;background:var(--sbg);border-radius:12px;margin-bottom:24px;}
.student-av{width:44px;height:44px;border-radius:12px;background:var(--w);
    display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:700;color:var(--navy);flex-shrink:0;}
.student-name{font-size:14px;font-weight:700;color:var(--navy);}
.student-nisn{font-size:11px;color:var(--sub);}

.form-group{margin-bottom:18px;}
.form-label{display:block;font-size:12px;font-weight:600;color:var(--navy);margin-bottom:4px;}
.form-input{width:100%;padding:10px 14px;border-radius:10px;border:1.5px solid var(--bd);
    font-family:var(--font);font-size:13px;background:var(--w);outline:none;transition:border var(--ease);}
.form-input:focus{border-color:var(--navy);}
.form-input:disabled{background:#f3f4f6;color:#9CA3AF;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}

.edit-footer{display:flex;gap:12px;margin-top:24px;padding-top:20px;border-top:1px solid var(--tb-c);}
.edit-footer .btn{flex:1;justify-content:center;}

.upload-optional{border:2px dashed var(--bd);border-radius:12px;padding:20px;text-align:center;cursor:pointer;
    transition:all var(--ease);position:relative;background:var(--pbg);margin-top:6px;}
.upload-optional:hover{border-color:var(--navy);background:var(--sbg);}
.upload-optional input{position:absolute;inset:0;opacity:0;cursor:pointer;}
.upload-optional p{font-size:11px;color:var(--sub);}
.upload-optional p strong{color:var(--navy);}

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
            <h1 class="pg-title" style="margin-bottom:0;">Edit Ijazah</h1>
        </div>

        <div class="edit-card">
            <div class="student-info">
                <div class="student-av">{{ strtoupper(substr($ijazah->getNama(),0,1)) }}</div>
                <div>
                    <div class="student-name">{{ $ijazah->getNama() }}</div>
                    <div class="student-nisn">NISN: {{ $ijazah->getNisn() }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('ijazah.update', $ijazah->id) }}" enctype="multipart/form-data" id="editForm">
                @csrf @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">NIS</label>
                        <input type="text" name="nis" class="form-input" value="{{ old('nis', $ijazah->nis) }}" required>
                        @error('nis')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">NPSN</label>
                        <input type="text" name="npsn" class="form-input" value="{{ old('npsn', $ijazah->npsn) }}" required>
                        @error('npsn')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nomor Ijazah</label>
                        <input type="text" name="nomor_ijazah" class="form-input" value="{{ old('nomor_ijazah', $ijazah->nomor_ijazah) }}" required>
                        @error('nomor_ijazah')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tahun Lulus</label>
                        <input type="text" name="tahun_lulus" class="form-input" value="{{ old('tahun_lulus', $ijazah->tahun_lulus) }}" required maxlength="4">
                        @error('tahun_lulus')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Ganti File (opsional)</label>
                    <div class="upload-optional">
                        <input type="file" name="halaman_depan" accept=".pdf,.jpg,.jpeg,.png">
                        <p>Klik untuk unggah ulang <strong>Halaman Depan</strong> (kosongkan jika tidak diganti)</p>
                    </div>
                    @error('halaman_depan')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <div class="upload-optional">
                        <input type="file" name="halaman_belakang" accept=".pdf,.jpg,.jpeg,.png">
                        <p>Klik untuk unggah ulang <strong>Halaman Belakang</strong> (kosongkan jika tidak diganti)</p>
                    </div>
                    @error('halaman_belakang')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="edit-footer">
                    <a href="{{ route('ijazah.index') }}" class="btn btn-back" style="text-decoration:none;">Batal</a>
                    <button type="submit" class="btn btn-primary" id="btnEdit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>
<script>
document.getElementById('editForm')?.addEventListener('submit',function(){
    document.getElementById('btnEdit').disabled=true;
    document.getElementById('btnEdit').innerHTML='Menyimpan...';
});
</script>
</body>
</html>