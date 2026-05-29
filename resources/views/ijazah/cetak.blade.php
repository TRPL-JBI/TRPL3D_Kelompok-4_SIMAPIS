<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Cetak Ijazah – SIMAPIS</title>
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
.btn-success{background:var(--green);color:var(--w);}
.btn-success:hover{background:#059669;}
.btn-back{background:transparent;color:var(--navy);border:1.5px solid var(--bd);padding:8px 16px;border-radius:10px;
    font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}

.cetak-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;}
.cetak-card{background:var(--w);border-radius:var(--r);padding:24px;box-shadow:var(--sh);}
.cetak-card-full{grid-column:1/-1;}

.card-title{font-size:14px;font-weight:700;color:var(--navy);margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--tb-c);display:flex;align-items:center;gap:8px;}

.profile-header{display:flex;align-items:center;gap:14px;margin-bottom:20px;}
.profile-av{width:48px;height:48px;border-radius:12px;background:var(--sbg);
    display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:var(--navy);flex-shrink:0;}
.profile-name{font-size:15px;font-weight:700;color:var(--navy);}
.profile-meta{font-size:11px;color:var(--sub);margin-top:1px;}

.preview-frame{background:var(--pbg);border-radius:12px;overflow:hidden;
    border:2px solid var(--bd);margin-bottom:16px;height:420px;}
.preview-frame iframe{width:100%;height:100%;border:none;background:var(--w);}

.form-group{margin-bottom:18px;}
.form-label{display:block;font-size:12px;font-weight:600;color:var(--navy);margin-bottom:4px;}
.form-input{width:100%;padding:10px 14px;border-radius:10px;border:1.5px solid var(--bd);
    font-family:var(--font);font-size:13px;background:var(--w);outline:none;transition:border var(--ease);}
.form-input:focus{border-color:var(--navy);}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}

.setting-item{display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--tb-c);}
.setting-item:last-child{border-bottom:none;}
.setting-label{font-size:13px;font-weight:500;color:var(--navy);}
.setting-desc{font-size:11px;color:var(--sub);}
.toggle{position:relative;width:40px;height:22px;background:var(--bd);border-radius:11px;cursor:pointer;transition:background var(--ease);flex-shrink:0;}
.toggle.on{background:var(--green);}
.toggle::after{content:'';position:absolute;top:2px;left:2px;width:18px;height:18px;
    border-radius:50%;background:var(--w);transition:transform var(--ease);}
.toggle.on::after{transform:translateX(18px);}

.action-print{display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;}
.action-print .btn{flex:1;justify-content:center;}

@media(max-width:900px){
    .cetak-grid{grid-template-columns:1fr;}
    .form-row{grid-template-columns:1fr;}
    .action-print{flex-direction:column;}
}

@media print{
    .sb,.tb,.btn-back,.action-print .btn-back{display:none!important;}
    .main{margin-left:0!important;}
    .pc{padding:0!important;}
    .cetak-card{box-shadow:none!important;border:1px solid #ddd;break-inside:avoid;}
    .preview-frame{height:auto!important;border:none!important;}
    .preview-frame iframe{height:100vh!important;}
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
            <h1 class="pg-title" style="margin-bottom:0;">Cetak Ijazah</h1>
        </div>

        <div class="cetak-grid" style="max-width:700px;margin:0 auto;">
            <div class="cetak-card cetak-card-full">
                <div class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Pratinjau Dokumen
                </div>
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid var(--tb-c);">
                    <div style="width:48px;height:48px;border-radius:12px;background:var(--sbg);display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:var(--navy);flex-shrink:0;">{{ strtoupper(substr($ijazah->getNama(),0,1)) }}</div>
                    <div>
                        <div style="font-size:16px;font-weight:700;color:var(--navy);">{{ $ijazah->getNama() }}</div>
                        <div style="font-size:11px;color:var(--sub);margin-top:2px;">NISN: {{ $ijazah->getNisn() }} · NIS: {{ $ijazah->nis }}</div>
                    </div>
                </div>
                <div class="preview-frame" id="previewDoc">
                    <iframe src="{{ route('ijazah.file', $ijazah->id) }}" frameborder="0"></iframe>
                </div>
                <div class="action-print">
                    <a href="{{ route('ijazah.index') }}" class="btn btn-back">Kembali</a>
                    <a href="{{ route('ijazah.download', $ijazah->id) }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Unduh
                    </a>
                    <button class="btn btn-success" onclick="window.print()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Cetak ({{ $ijazah->getNama() }})
                    </button>
                </div>
            </div>
            <div class="cetak-card cetak-card-full">
                <div class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Pengaturan Cetak
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Salinan</label>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <button type="button" class="btn btn-back" style="padding:6px 12px;font-size:15px;" onclick="ubahSalinan(-1)">−</button>
                        <input type="number" class="form-input" id="jmlSalinan" value="1" min="1" max="99" style="width:64px;text-align:center;">
                        <button type="button" class="btn btn-back" style="padding:6px 12px;font-size:15px;" onclick="ubahSalinan(1)">+</button>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Printer</label>
                    <input type="text" class="form-input" id="namaPrinter" value="Microsoft Print to PDF" placeholder="Nama printer tujuan">
                </div>
                <div class="setting-item">
                    <div>
                        <div class="setting-label">Cetak Warna</div>
                        <div class="setting-desc">Gunakan tinta warna jika tersedia</div>
                    </div>
                    <div class="toggle on" id="toggleWarna" onclick="this.classList.toggle('on')"></div>
                </div>
                <div class="setting-item">
                    <div>
                        <div class="setting-label">Kertas Legal/F4</div>
                        <div class="setting-desc">Gunakan ukuran kertas F4 untuk hasil lebih baik</div>
                    </div>
                    <div class="toggle" id="toggleKertas" onclick="this.classList.toggle('on')"></div>
                </div>
            </div>
        </div>
    </main>
</div>
<script>

function ubahSalinan(d){
    const el=document.getElementById('jmlSalinan');
    let v=parseInt(el.value)||1;
    v=Math.max(1,Math.min(99,v+d));
    el.value=v;
}
</script>
</body>
</html>