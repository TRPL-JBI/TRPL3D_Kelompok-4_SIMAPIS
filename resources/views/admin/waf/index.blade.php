<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>WAF Monitoring – SIMAPIS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
:root{--navy:#080A3C;--gold:#F5C518;--gold-hover:#ddb000;--w:#fff;--pbg:#F2F2F7;--label-c:#1A1A40;--sub:#6B7280;--green:#10B981;--red:#EF4444;--orange:#F59E0B;--font:'Poppins',sans-serif;--r:12px;--sh:0 2px 12px rgba(8,10,60,0.08);--tb-c:#E5E7EB}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:var(--font);background:var(--pbg);color:var(--label-c)}
.pc{padding:32px;max-width:1400px;margin:0 auto}
.pg-title{font-size:22px;font-weight:800;color:var(--navy);margin-bottom:24px}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px}
.stat-card{background:var(--w);border-radius:var(--r);box-shadow:var(--sh);padding:20px}
.stat-card .num{font-size:28px;font-weight:800}
.stat-card .lbl{font-size:12px;color:var(--sub);margin-top:4px}
.stat-card.red .num{color:var(--red)}
.stat-card.green .num{color:var(--green)}
.stat-card.orange .num{color:var(--orange)}
.stat-card.navy .num{color:var(--navy)}
.filters{background:var(--w);border-radius:var(--r);box-shadow:var(--sh);padding:16px 20px;margin-bottom:16px;display:flex;gap:12px;flex-wrap:wrap;align-items:center}
.filters input,.filters select{padding:8px 12px;border:1.5px solid var(--tb-c);border-radius:6px;font-family:var(--font);font-size:12px;outline:none}
.filters input:focus,.filters select:focus{border-color:var(--navy)}
.filters .btn{background:var(--navy);color:var(--w);border:none;padding:8px 16px;border-radius:6px;cursor:pointer;font-family:var(--font);font-size:12px;font-weight:600}
.filters .btn:hover{opacity:.9}
.table-wrap{background:var(--w);border-radius:var(--r);box-shadow:var(--sh);overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:12px}
th{background:var(--navy);color:var(--w);padding:10px 12px;text-align:left;font-weight:600;white-space:nowrap}
td{padding:8px 12px;border-bottom:1px solid var(--tb-c);vertical-align:top}
tr:hover td{background:#F9FAFB}
.badge{display:inline-block;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:600}
.badge-red{background:#FEE2E2;color:#991B1B}
.badge-orange{background:#FEF3C7;color:#92400E}
.badge-green{background:#D1FAE5;color:#065F46}
.badge-blue{background:#DBEAFE;color:#1E40AF}
.badge-gray{background:#F3F4F6;color:#374151}
.payload{max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;display:inline-block;cursor:pointer}
.payload:hover{white-space:normal;overflow:visible;background:#FFF7ED;padding:2px 4px;border-radius:4px}
.pagination{display:flex;justify-content:center;gap:4px;padding:16px 0}
.pagination a,.pagination span{padding:6px 12px;border:1px solid var(--tb-c);border-radius:4px;text-decoration:none;font-size:12px;color:var(--navy)}
.pagination .active{background:var(--navy);color:var(--w);border-color:var(--navy)}
.chart-wrap{background:var(--w);border-radius:var(--r);box-shadow:var(--sh);padding:20px;margin-bottom:24px}
.chart-wrap h3{font-size:14px;font-weight:700;margin-bottom:16px}
.chart{display:flex;align-items:flex-end;gap:8px;height:160px;padding:0 4px}
.chart-bar{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px}
.chart-bar .bar{width:100%;min-height:4px;border-radius:4px 4px 0 0;transition:height .3s}
.chart-bar .bar-label{font-size:10px;color:var(--sub);writing-mode:vertical-lr;text-orientation:mixed;transform:rotate(180deg)}
.alert{background:#D1FAE5;color:#065F46;padding:12px 16px;border-radius:8px;font-size:13px;font-weight:600;margin-bottom:20px}
.action-bar{display:flex;gap:8px;margin-bottom:16px}
.btn-danger{background:var(--red);color:var(--w);border:none;padding:8px 16px;border-radius:6px;cursor:pointer;font-family:var(--font);font-size:12px;font-weight:600;text-decoration:none;display:inline-block}
.btn-danger:hover{opacity:.9}
@media(max-width:768px){
.pc{padding:16px}
.stats{grid-template-columns:1fr 1fr}
.filters{flex-direction:column}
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
        <div class="tb-av">{{ strtoupper(substr(auth()->user()->nama,0,1)) }}</div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Web Application Firewall — Monitoring</h1>

        @if(session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        {{-- ── STATS ── --}}
        <div class="stats">
            <div class="stat-card red">
                <div class="num">{{ $totalBlocked }}</div>
                <div class="lbl">Total Request Diblokir</div>
            </div>
            <div class="stat-card orange">
                <div class="num">{{ $totalToday }}</div>
                <div class="lbl">Serangan Hari Ini</div>
            </div>
            <div class="stat-card navy">
                <div class="num">{{ $attackTypes->count() }}</div>
                <div class="lbl">Jenis Serangan Terdeteksi</div>
            </div>
            <div class="stat-card green">
                <div class="num">{{ $topIps->first()?->total ?? 0 }}</div>
                <div class="lbl">Serangan Terbanyak (1 IP)</div>
            </div>
        </div>

        {{-- ── CHART ── --}}
        <div class="chart-wrap">
            <h3>Serangan 7 Hari Terakhir</h3>
            <div class="chart">
                @php $maxChart = max($chartData) ?: 1; @endphp
                @foreach($chartLabels as $i => $label)
                    @php $height = max(4, ($chartData[$i] / $maxChart) * 140); @endphp
                    <div class="chart-bar">
                        <span style="font-size:10px;font-weight:600">{{ $chartData[$i] }}</span>
                        <div class="bar" style="height:{{ $height }}px;background:var(--navy)"></div>
                        <span class="bar-label">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ── TOP ATTACK TYPES ── --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
            <div class="chart-wrap">
                <h3>Jenis Serangan</h3>
                @foreach($attackTypes as $at)
                    <div style="display:flex;justify-content:space-between;font-size:12px;padding:6px 0;border-bottom:1px solid var(--tb-c)">
                        <span>{{ $at->attack_type }}</span>
                        <span style="font-weight:700">{{ $at->total }}</span>
                    </div>
                @endforeach
            </div>
            <div class="chart-wrap">
                <h3>Severity</h3>
                @foreach($severityCounts as $sc)
                    <div style="display:flex;justify-content:space-between;font-size:12px;padding:6px 0;border-bottom:1px solid var(--tb-c)">
                        <span>
                            <span class="badge badge-{{ $sc->severity === 'CRITICAL' ? 'red' : ($sc->severity === 'HIGH' ? 'orange' : ($sc->severity === 'MEDIUM' ? 'blue' : 'gray')) }}">{{ $sc->severity }}</span>
                        </span>
                        <span style="font-weight:700">{{ $sc->total }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ── TOP IPs ── --}}
        <div class="chart-wrap" style="margin-bottom:16px">
            <h3>10 IP Paling Aktif Menyerang</h3>
            <table>
                <tr><th>IP Address</th><th>Total Serangan</th></tr>
                @foreach($topIps as $ip)
                    <tr>
                        <td>{{ $ip->ip_address }}</td>
                        <td><strong>{{ $ip->total }}</strong></td>
                    </tr>
                @endforeach
            </table>
        </div>

        {{-- ── ACTION BAR ── --}}
        <div class="action-bar">
            <form action="{{ route('waf.clear') }}" method="POST" onsubmit="return confirm('Hapus semua log?')">
                @csrf
                @method('delete')
                <button type="submit" class="btn-danger">Hapus Semua Log</button>
            </form>
        </div>

        {{-- ── FILTERS ── --}}
        <div class="filters">
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%">
                <input type="text" name="search" placeholder="Cari IP / URI / payload..." value="{{ request('search') }}">
                <select name="attack_type">
                    <option value="">Semua Jenis</option>
                    @foreach($attackTypes as $at)
                        <option value="{{ $at->attack_type }}" @selected(request('attack_type') === $at->attack_type)>{{ $at->attack_type }}</option>
                    @endforeach
                </select>
                <select name="severity">
                    <option value="">Semua Severity</option>
                    <option value="LOW" @selected(request('severity') === 'LOW')>LOW</option>
                    <option value="MEDIUM" @selected(request('severity') === 'MEDIUM')>MEDIUM</option>
                    <option value="HIGH" @selected(request('severity') === 'HIGH')>HIGH</option>
                    <option value="CRITICAL" @selected(request('severity') === 'CRITICAL')>CRITICAL</option>
                </select>
                <button type="submit" class="btn">Filter</button>
                <a href="{{ route('waf.index') }}" style="padding:8px 12px;color:var(--sub);text-decoration:none;font-size:12px">Reset</a>
            </form>
        </div>

        {{-- ── TABLE ── --}}
        <div class="table-wrap">
            <table>
                <tr>
                    <th>Waktu</th>
                    <th>IP</th>
                    <th>Method</th>
                    <th>URI</th>
                    <th>Attack Type</th>
                    <th>Severity</th>
                    <th>Location</th>
                    <th>Payload</th>
                    <th>Aksi</th>
                </tr>
                @forelse($logs as $log)
                    <tr>
                        <td style="white-space:nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td><code>{{ $log->ip_address }}</code></td>
                        <td>{{ $log->method }}</td>
                        <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{ $log->uri }}">{{ $log->uri }}</td>
                        <td><span class="badge badge-{{ $log->severity === 'CRITICAL' ? 'red' : ($log->severity === 'HIGH' ? 'orange' : ($log->severity === 'MEDIUM' ? 'blue' : 'gray')) }}">{{ $log->attack_type }}</span></td>
                        <td>{{ $log->severity }}</td>
                        <td><code>{{ $log->location }}</code></td>
                        <td><span class="payload" title="{{ $log->payload }}">{{ $log->payload ?: '-' }}</span></td>
                        <td>
                            <a href="{{ route('waf.show', $log->id) }}" style="color:var(--navy);font-size:11px;text-decoration:none">Detail</a>
                            <form action="{{ route('waf.destroy', $log->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus log ini?')">
                                @csrf @method('delete')
                                <button type="submit" style="background:none;border:none;color:var(--red);font-size:11px;cursor:pointer;font-family:var(--font)">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center;padding:32px;color:var(--sub)">Belum ada serangan yang tercatat.</td></tr>
                @endforelse
            </table>
        </div>

        <div class="pagination">
            {{ $logs->links() }}
        </div>
    </main>
</div>

</body>
</html>
