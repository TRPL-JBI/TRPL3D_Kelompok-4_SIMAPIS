<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Detail Ijazah – SIMAPIS</title>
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
.btn-outline{background:transparent;border:1.5px solid var(--bd);color:var(--navy);}
.btn-outline:hover{background:var(--sbg);}
.btn-success{background:var(--green);color:var(--w);}
.btn-success:hover{background:#059669;}
.btn-back{background:transparent;color:var(--navy);border:1.5px solid var(--bd);padding:8px 16px;border-radius:10px;
    font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}

.detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;}
.detail-card{background:var(--w);border-radius:var(--r);padding:24px;box-shadow:var(--sh);}
.detail-card-full{grid-column:1/-1;}

.card-title{font-size:14px;font-weight:700;color:var(--navy);margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--tb-c);display:flex;align-items:center;gap:8px;}

.profile-header{display:flex;align-items:center;gap:16px;margin-bottom:20px;}
.profile-av{width:56px;height:56px;border-radius:14px;background:var(--sbg);
    display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;color:var(--navy);flex-shrink:0;}
.profile-info{}
.profile-name{font-size:17px;font-weight:700;color:var(--navy);}
.profile-role{font-size:11px;color:var(--sub);margin-top:2px;}

.field-group{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.field{}
.field-label{font-size:10px;font-weight:500;color:var(--sub);text-transform:uppercase;letter-spacing:.3px;margin-bottom:2px;}
.field-value{font-size:13.5px;font-weight:600;color:var(--navy);}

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
            <a href="{{ route('ijazah.index') }}" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
            <h1 class="pg-title" style="margin-bottom:0;">Detail Ijazah</h1>
        </div>

        <div class="detail-grid" style="max-width:700px;margin:0 auto;">
            <div class="detail-card" style="grid-column:1/-1;">
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--tb-c);">
                    <div style="width:48px;height:48px;border-radius:12px;background:var(--sbg);display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:var(--navy);flex-shrink:0;">{{ strtoupper(substr($ijazah->getNama(),0,1)) }}</div>
                    <div>
                        <div style="font-size:16px;font-weight:700;color:var(--navy);">{{ $ijazah->getNama() }}</div>
                        <div style="font-size:11px;color:var(--sub);margin-top:2px;">NISN: {{ $ijazah->getNisn() }}</div>
                    </div>
                </div>
                <div class="preview-frame">
                    <iframe src="{{ route('ijazah.file', $ijazah->id) }}" frameborder="0"></iframe>
                </div>
                <div class="action-bar">
                    <a href="{{ route('ijazah.download', $ijazah->id) }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Unduh File
                    </a>
                    <a href="{{ route('ijazah.cetak', $ijazah->id) }}" class="btn btn-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Cetak
                    </a>
                </div>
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
                        <span>Dibuat oleh <strong>{{ $ijazah->getCreatedBy() }}</strong> pada {{ $ijazah->getCreatedAt() }}</span>
                    </div>
                    @if($ijazah->updated_by)
                    <div class="timeline-item">
                        <span class="timeline-dot" style="background:var(--gold);"></span>
                        <span>Diperbarui oleh <strong>{{ $ijazah->getUpdatedBy() }}</strong> pada {{ $ijazah->getUpdatedAt() }}</span>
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