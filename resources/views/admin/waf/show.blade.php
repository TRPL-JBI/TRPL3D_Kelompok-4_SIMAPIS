<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Detail Log WAF – SIMAPIS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
:root{--navy:#080A3C;--gold:#F5C518;--w:#fff;--pbg:#F2F2F7;--label-c:#1A1A40;--sub:#6B7280;--r:12px;--sh:0 2px 12px rgba(8,10,60,0.08);--tb-c:#E5E7EB;--font:'Poppins',sans-serif}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:var(--font);background:var(--pbg);color:var(--label-c)}
.pc{padding:32px;max-width:1000px;margin:0 auto}
.pg-title{font-size:22px;font-weight:800;color:var(--navy);margin-bottom:24px}
.card{background:var(--w);border-radius:var(--r);box-shadow:var(--sh);padding:24px;margin-bottom:20px}
.card h3{font-size:14px;font-weight:700;color:var(--navy);margin-bottom:16px;padding-bottom:8px;border-bottom:2px solid var(--navy)}
.row{display:flex;padding:8px 0;border-bottom:1px solid var(--tb-c);font-size:13px}
.row:last-child{border-bottom:none}
.row .lbl{width:160px;font-weight:600;color:var(--sub);flex-shrink:0}
.row .val{flex:1;word-break:break-word}
code{background:#F3F4F6;padding:2px 6px;border-radius:4px;font-size:12px}
pre{background:#1a1a2e;color:#e0e0e0;padding:16px;border-radius:8px;font-size:12px;overflow-x:auto;margin-top:8px;white-space:pre-wrap;word-break:break-all}
.badge{display:inline-block;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:600}
.badge-red{background:#FEE2E2;color:#991B1B}
.badge-orange{background:#FEF3C7;color:#92400E}
.badge-blue{background:#DBEAFE;color:#1E40AF}
.badge-gray{background:#F3F4F6;color:#374151}
.back{display:inline-block;margin-bottom:16px;color:var(--navy);text-decoration:none;font-size:13px;font-weight:600}
.back:hover{text-decoration:underline}
</style>
</head>
<body>

<div class="overlay" id="ov"></div>
@include('partials.sidebar-dispatcher')

<div class="main">
    <header class="tb">
        <div class="tb-L">
            <button class="hbg" id="hbg"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <img src="{{ asset('images/logo-sd.webp') }}" alt="">
            <span class="tb-sem">2025/2026 Semester Genap</span>
        </div>
        <div class="tb-av">{{ strtoupper(substr(auth()->user()->nama,0,1)) }}</div>
    </header>

    <main class="pc">
        <a href="{{ route('waf.index') }}" class="back">&larr; Kembali ke Monitoring WAF</a>
        <h1 class="pg-title">Detail Log Serangan</h1>

        <div class="card">
            <h3>Informasi Request</h3>
            <div class="row"><span class="lbl">Waktu</span><span class="val">{{ $log->created_at->format('d/m/Y H:i:s') }}</span></div>
            <div class="row"><span class="lbl">IP Address</span><span class="val"><code>{{ $log->ip_address }}</code></span></div>
            <div class="row"><span class="lbl">Method</span><span class="val">{{ $log->method }}</span></div>
            <div class="row"><span class="lbl">Full URL</span><span class="val"><code>{{ $log->full_url }}</code></span></div>
            <div class="row"><span class="lbl">URI</span><span class="val"><code>{{ $log->uri }}</code></span></div>
            <div class="row"><span class="lbl">Query String</span><span class="val"><code>{{ $log->query_string ?: '-' }}</code></span></div>
            <div class="row"><span class="lbl">User Agent</span><span class="val" style="font-size:11px">{{ $log->user_agent ?: '-' }}</span></div>
            @if($log->user_id)
                <div class="row"><span class="lbl">User ID</span><span class="val">{{ $log->user_id }}</span></div>
            @endif
        </div>

        <div class="card">
            <h3>Deteksi Serangan</h3>
            <div class="row">
                <span class="lbl">Attack Type</span>
                <span class="val">
                    <span class="badge badge-{{ $log->severity === 'CRITICAL' ? 'red' : ($log->severity === 'HIGH' ? 'orange' : ($log->severity === 'MEDIUM' ? 'blue' : 'gray')) }}">
                        {{ $log->attack_type }}
                    </span>
                </span>
            </div>
            <div class="row"><span class="lbl">Severity</span><span class="val">{{ $log->severity }}</span></div>
            <div class="row"><span class="lbl">Location</span><span class="val"><code>{{ $log->location }}</code></span></div>
            <div class="row"><span class="lbl">Action Taken</span><span class="val">{{ $log->action_taken }}</span></div>
        </div>

        <div class="card">
            <h3>Pattern &amp; Payload</h3>
            <div class="row"><span class="lbl">Pattern</span><span class="val"><code>{{ $log->attack_pattern }}</code></span></div>
            <div class="row"><span class="lbl">Payload</span><span class="val">
                @if($log->payload)
                    <pre>{{ $log->payload }}</pre>
                @else
                    -
                @endif
            </span></div>
        </div>

        <a href="{{ route('waf.index') }}" class="back">&larr; Kembali</a>
    </main>
</div>

</body>
</html>
