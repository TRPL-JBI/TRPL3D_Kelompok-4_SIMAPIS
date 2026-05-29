<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Detail Prestasi – SIMAPIS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
.detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;}
.detail-card{background:var(--w);border-radius:var(--r);padding:24px;box-shadow:var(--sh);}
.detail-card-full{grid-column:1/-1;}
.card-title{font-size:14px;font-weight:700;color:var(--navy);margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--tb-c);display:flex;align-items:center;gap:8px;}
.preview-frame{background:var(--pbg);border-radius:12px;overflow:hidden;
    border:2px solid var(--bd);margin-bottom:16px;height:420px;}
.preview-frame iframe{width:100%;height:100%;border:none;background:var(--w);}
.action-bar{display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;}
.action-bar .btn{flex:1;justify-content:center;}
.timeline{font-size:12px;color:var(--sub);}
.timeline-item{display:flex;align-items:center;gap:8px;padding:6px 0;}
.timeline-dot{width:6px;height:6px;border-radius:50%;background:var(--bd);flex-shrink:0;}
@media(max-width:900px){
    .detail-grid{grid-template-columns:1fr;}
    .field-group{grid-template-columns:1fr;}
    .action-bar{flex-direction:column;}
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
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
            <h1 class="pg-title" style="margin-bottom:0;">Detail Prestasi</h1>
        </div>

        <div class="detail-grid" style="max-width:700px;margin:0 auto;">
            <div class="detail-card" style="grid-column:1/-1;">
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--tb-c);">
                    <div style="width:48px;height:48px;border-radius:12px;background:var(--sbg);display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:var(--navy);flex-shrink:0;">{{ strtoupper(substr($prestasi->getNama(),0,1)) }}</div>
                    <div>
                        <div style="font-size:16px;font-weight:700;color:var(--navy);">{{ $prestasi->getNama() }}</div>
                        <div style="font-size:11px;color:var(--sub);margin-top:2px;">NISN: {{ $prestasi->getNisn() }}</div>
                    </div>
                </div>
                <div class="preview-frame">
                    <iframe src="{{ route('prestasi.file', $prestasi->id) }}" frameborder="0"></iframe>
                </div>
                @if(Auth::user()->hasRole(['admin', 'siswa']))
                <div class="action-bar">
                    <a href="{{ route('prestasi.download', $prestasi->id) }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Unduh File
                    </a>
                    <a href="{{ route('prestasi.cetak', $prestasi->id) }}" class="btn btn-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Cetak
                    </a>
                </div>
                @endif
            </div>

            @if(Auth::user()->hasRole(['admin']))
            <div class="detail-card detail-card-full">
                <div class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Riwayat Data
                </div>
                <div class="timeline">
                    <div class="timeline-item">
                        <span class="timeline-dot" style="background:var(--navy);"></span>
                        <span>Dibuat oleh <strong>{{ $prestasi->getCreatedBy() }}</strong> pada {{ $prestasi->getCreatedAt() }}</span>
                    </div>
                    @if($prestasi->updated_by)
                    <div class="timeline-item">
                        <span class="timeline-dot" style="background:var(--gold);"></span>
                        <span>Diperbarui oleh <strong>{{ $prestasi->getUpdatedBy() }}</strong> pada {{ $prestasi->getUpdatedAt() }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </main>
</div>

</body>
</html>
