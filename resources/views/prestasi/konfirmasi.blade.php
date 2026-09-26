<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Konfirmasi Data Prestasi - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .konfirmasi-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;}
        .preview-col{position:sticky;top:32px;display:flex;flex-direction:column;}
        .preview-card,.confirm-card{background:var(--w);border-radius:var(--r);padding:28px;box-shadow:var(--sh);}
        .preview-card{flex:1;}
        .steps{display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:28px;}
        .step{display:flex;align-items:center;gap:6px;font-size:11px;font-weight:600;color:var(--sub);}
        .step-num{width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;
            font-size:11px;font-weight:700;border:2px solid var(--bd);color:var(--bd);}
        .step.done .step-num{background:var(--green);color:var(--w);border-color:var(--green);}
        .step.active .step-num{background:var(--navy);color:var(--w);border-color:var(--navy);}
        .step-line{width:24px;height:2px;background:var(--bd);flex-shrink:0;}
        .student-info{display:flex;align-items:center;gap:14px;padding:16px;background:var(--sbg);border-radius:12px;margin-bottom:24px;}
        .student-av{width:44px;height:44px;border-radius:12px;background:var(--w);
            display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:700;color:var(--navy);flex-shrink:0;}
        .student-name{font-size:14px;font-weight:700;color:var(--navy);}
        .student-nisn{font-size:11px;color:var(--sub);}
        .ocr-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;
            font-size:10px;font-weight:600;background:#FEF9C3;color:#92400e;margin-bottom:16px;}
        .form-input.ocr{background:#fffbeb;border-color:#fcd34d;}
        .form-input.ocr:focus{border-color:#f59e0b;}
        .confirm-footer{display:flex;gap:12px;margin-top:24px;padding-top:20px;border-top:1px solid var(--tb-c);}
        @media(max-width:900px){
            .konfirmasi-grid{grid-template-columns:1fr;}
            .preview-col{position:static;}
            .confirm-card{padding:20px;}
            .form-row{grid-template-columns:1fr;}
            .confirm-footer{flex-direction:column;}
            .steps{gap:4px;}
            .step-line{width:16px;}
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
            <a href="{{ route('prestasi.index') }}" class="btn-back">
                < Kembali
            </a>
            <h1 class="pg-title" style="margin-bottom:0;">Konfirmasi Data</h1>
        </div>

        <div class="steps">
            <div class="step done">
                <span class="step-num">1</span> Upload
            </div>
            <div class="step-line"></div>
            <div class="step active">
                <span class="step-num">2</span> Verifikasi
            </div>
            <div class="step-line"></div>
            <div class="step">
                <span class="step-num">3</span> Selesai
            </div>
        </div>

        <div class="konfirmasi-grid">
            <div class="preview-col">
                <div class="preview-card">
                <div style="font-size:14px;font-weight:700;color:var(--navy);margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--tb-c);display:flex;align-items:center;gap:8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Pratinjau Dokumen
                </div>
                <div style="overflow:hidden;">
                    <div style="background:var(--sbg);padding:6px 10px;font-size:10px;font-weight:600;color:var(--navy);text-align:center;">Dokumen Prestasi</div>
                    <img src="{{ route('temp.file', ['filename' => basename($file_prestasi)]) }}" alt="Dokumen Prestasi" style="width:100%;height:auto;max-height:420px;object-fit:contain;display:block;background:#f5f5f5;" onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22150%22><rect fill=%22%23f5f5f5%22 width=%22200%22 height=%22150%22/><text x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 fill=%22%23999%22 font-size=%2212%22 font-family=%22sans-serif%22>Gagal memuat</text></svg>'">
                </div>
            </div>
            </div>

            <div class="confirm-card">
            <div class="student-info">
                <div class="student-av">{{ strtoupper(substr($siswa->nama,0,1)) }}</div>
                <div>
                    <div class="student-name">{{ $siswa->nama }}</div>
                    <div class="student-nisn">NISN: {{ $siswa->nomor_identitas }}</div>
                </div>
            </div>

            <div class="ocr-badge">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Hasil Scan OCR — Periksa kembali data di bawah sebelum menyimpan
            </div>

            <form method="POST" action="{{ route('prestasi.store') }}" id="confirmForm">
                @csrf
                <input type="hidden" name="user_id" value="{{ $siswa->id }}">
                <input type="hidden" name="file_prestasi" value="{{ $file_prestasi }}">

                <div class="form-group">
                    <label class="form-label">NISN <span class="tag">(Data Siswa)</span></label>
                    <input type="text" class="form-input" value="{{ $siswa->nomor_identitas }}" disabled>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Prestasi <span class="tag">(OCR)</span></label>
                    <input type="text" name="nama_prestasi" class="form-input ocr" value="{{ $ocrData['nama_prestasi'] ?? '' }}" placeholder="Hasil scan nama prestasi" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tingkat <span class="tag">(OCR)</span></label>
                        <select name="tingkat" class="form-select ocr" required>
                            <option value="">Pilih Tingkat</option>
                            @foreach(['Kecamatan','Kabupaten','Provinsi','Nasional','Internasional'] as $t)
                            <option value="{{ $t }}" {{ ($ocrData['tingkat'] ?? '') === $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori <span class="tag">(OCR)</span></label>
                        <select name="kategori" class="form-select ocr" required>
                            <option value="">Pilih Kategori</option>
                            @foreach(['Akademik','Non-Akademik'] as $k)
                            <option value="{{ $k }}" {{ ($ocrData['kategori'] ?? '') === $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tanggal Diperoleh <span class="tag">(OCR)</span></label>
                        <input type="date" name="tanggal_diperoleh" class="form-input ocr" value="{{ $ocrData['tanggal'] ?? '' }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" class="form-input" value="{{ date('Y') }}/{{ date('Y')+1 }}" placeholder="cth: 2025/2026" required>
                    </div>
                </div>

                <p style="font-size:11px;color:var(--sub);margin-top:4px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:inline;vertical-align:middle;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    Data bertanda <span class="tag">(OCR)</span> dapat diedit jika hasil scan kurang tepat.
                </p>


                <div class="confirm-footer">
                    <a href="{{ route('prestasi.upload', $siswa->id) }}" class="btn btn-back" style="text-decoration:none;">Ulangi Upload</a>
                    <button type="submit" class="btn btn-success" id="btnConfirm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
    </main>
</div>
<script>
document.getElementById('confirmForm')?.addEventListener('submit',function(){
    document.getElementById('btnConfirm').disabled=true;
    document.getElementById('btnConfirm').innerHTML='Menyimpan...';
});
</script>
</body>
</html>
