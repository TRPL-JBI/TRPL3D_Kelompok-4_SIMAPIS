<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Dashboard Kepala Sekolah – SIMAPIS</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{--navy:#080A3C;--sbg:#E8EAF6;--sw:200px;--gold:#F5C518;--w:#fff;--pbg:#F0F2FA;--sub:#6B7280;--green:#10B981;--red:#EF4444;--font:'Poppins',sans-serif;--ease:.22s ease;--r:14px;--sh:0 2px 16px rgba(8,10,60,.07);--bd:#D5D8F0;}
html,body{font-family:var(--font);background:var(--pbg);min-height:100vh;}
.overlay{display:none;position:fixed;inset:0;background:rgba(8,10,60,.4);z-index:199;}.overlay.show{display:block;}
.sb{position:fixed;top:0;left:0;width:var(--sw);height:100vh;background:var(--sbg);display:flex;flex-direction:column;z-index:200;transition:transform var(--ease);overflow-y:auto;border-right:1px solid var(--bd);}
.sb-logo{padding:18px 14px 14px;display:flex;align-items:center;gap:10px;border-bottom:1px solid var(--bd);flex-shrink:0;}
.sb-logo img{width:46px;height:46px;border-radius:50%;object-fit:cover;}
.sb-logo-txt{font-size:10px;font-weight:700;color:var(--navy);line-height:1.4;}
.sb-logo-txt small{display:block;font-size:9px;font-weight:500;color:var(--sub);}
.sb-nav{flex:1;padding:10px 8px;}
.ng{margin-bottom:1px;}
.ng-btn{width:100%;display:flex;align-items:center;justify-content:space-between;padding:8px 12px;border-radius:8px;background:none;border:none;cursor:pointer;font-family:var(--font);font-size:12.5px;font-weight:600;color:var(--navy);text-align:left;transition:background var(--ease);}
.ng-btn:hover{background:rgba(8,10,60,.06);}
.ng-btn .L{display:flex;align-items:center;gap:8px;}.ng-btn .L svg{width:15px;height:15px;}
.ng-btn .ch{width:13px;height:13px;transition:transform .2s;color:var(--sub);}
.ng-btn.open .ch{transform:rotate(180deg);}
.nc{display:none;padding:2px 0 2px 35px;}.nc.open{display:block;}
.nc a{display:block;padding:6px 10px;border-radius:7px;font-size:12px;font-weight:500;color:var(--sub);text-decoration:none;transition:background var(--ease),color var(--ease);}
.nc a:hover{background:rgba(8,10,60,.06);color:var(--navy);}.nc a.act{background:var(--navy);color:var(--w);font-weight:600;}
.nl{display:flex;align-items:center;gap:8px;padding:8px 12px;border-radius:8px;font-size:12.5px;font-weight:600;color:var(--navy);text-decoration:none;cursor:pointer;border:none;background:none;width:100%;font-family:var(--font);transition:background var(--ease);}
.nl:hover{background:rgba(8,10,60,.06);}.nl svg{width:15px;height:15px;}
.nl.out{color:var(--red);}.nl.out:hover{background:rgba(239,68,68,.08);}
.sb-user{padding:12px 12px;border-top:1px solid var(--bd);display:flex;align-items:center;gap:9px;flex-shrink:0;background:var(--navy);}
.sb-user .av{width:32px;height:32px;border-radius:50%;background:var(--gold);color:var(--navy);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;}
.sb-user .un{font-size:11.5px;font-weight:600;color:var(--w);}.sb-user .ue{font-size:9.5px;color:rgba(255,255,255,.5);}
.sb-user .dt{margin-left:auto;color:rgba(255,255,255,.4);background:none;border:none;cursor:pointer;padding:3px;}.sb-user .dt svg{width:14px;height:14px;}
.main{margin-left:var(--sw);min-height:100vh;display:flex;flex-direction:column;position:relative;}
.main::after{content:'';position:fixed;top:-80px;right:-80px;width:280px;height:280px;border-radius:50%;background:rgba(8,10,60,.04);pointer-events:none;z-index:0;}
.tb{display:none;background:var(--w);padding:11px 18px;align-items:center;justify-content:space-between;box-shadow:0 1px 6px rgba(8,10,60,.07);position:sticky;top:0;z-index:50;}
.tb-L{display:flex;align-items:center;gap:9px;}.tb-L img{width:26px;height:26px;border-radius:50%;}
.tb-sem{font-size:10.5px;font-weight:600;color:var(--sub);}
.hbg{background:none;border:none;cursor:pointer;padding:5px;color:var(--navy);display:flex;}.hbg svg{width:21px;height:21px;}
.tb-av{width:30px;height:30px;border-radius:50%;background:var(--gold);color:var(--navy);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;}
.pc{flex:1;padding:32px 32px 40px;position:relative;z-index:1;}
.pg-title{font-size:22px;font-weight:800;color:var(--navy);margin-bottom:28px;}
/* Kepsek: stat 2 kartu besar */
.sg2{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;margin-bottom:24px;}
.sc{background:var(--w);border-radius:var(--r);padding:22px 24px;box-shadow:var(--sh);}
.sc-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px;}
.sc-lbl{font-size:12.5px;font-weight:500;color:var(--sub);}
.sc-ico{width:64px;height:64px;border-radius:16px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.sc-ico svg{width:32px;height:32px;}
.sc-val{font-size:36px;font-weight:800;color:var(--navy);line-height:1.1;margin-bottom:12px;margin-top:6px;}
.sc-tr{display:flex;align-items:center;gap:5px;font-size:11.5px;font-weight:500;}
.sc-tr svg{width:15px;height:15px;}
.sc-tr.up{color:var(--green);}.sc-tr.dn{color:var(--red);}
.tr-t{color:var(--sub);font-weight:400;}
/* Grafik */
.cg{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;}
.cc{background:var(--w);border-radius:var(--r);padding:22px 24px;box-shadow:var(--sh);}
.cc-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;}
.cc-title{font-size:13.5px;font-weight:700;color:var(--navy);}
.cc-leg{display:flex;gap:14px;margin-bottom:14px;}
.leg{display:flex;align-items:center;gap:5px;font-size:11px;font-weight:500;color:var(--sub);}
.dot{width:8px;height:8px;border-radius:50%;}
.cc canvas{width:100%!important;height:200px!important;}
@media(max-width:900px){
    .sb{transform:translateX(-100%);}
    .sb.open{transform:translateX(0);box-shadow:4px 0 24px rgba(8,10,60,.15);}
    .main{margin-left:0;}.tb{display:flex;}
    .pc{padding:18px 18px 32px;}.pg-title{font-size:17px;margin-bottom:16px;}
    .sg2,.cg{grid-template-columns:1fr;gap:13px;}
    .sc{padding:18px 18px;}.sc-val{font-size:28px;}.sc-ico{width:50px;height:50px;}
}
</style>
</head>
<body>
<div class="overlay" id="ov"></div>
<aside class="sb" id="sb">
    <div class="sb-logo">
        <img src="{{ asset('images/logo-sd.png') }}" alt="">
        <div class="sb-logo-txt">SIMAPIS<small>SD NEGERI 2 BENGKAK</small></div>
    </div>
    <nav class="sb-nav">
        <!-- Beranda -->
        <div class="ng">
            <button class="ng-btn open" onclick="tog(this)">
                <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>Beranda</span>
                <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc open">
                <a href="{{ route('kepsek.dashboard') }}" class="act">Statistik</a>
                <a href="{{ route('profil') }}">Profil</a>
            </div>
        </div>
        <!-- Monitoring -->
        <div class="ng">
            <button class="ng-btn" onclick="tog(this)">
                <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>Monitoring</span>
                <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc">
                <a href="{{ route('monitoring.prestasi') }}">Grafik Prestasi</a>
                <a href="{{ route('monitoring.nilai') }}">Grafik Nilai</a>
            </div>
        </div>
        <!-- Arsip -->
        <div class="ng">
            <button class="ng-btn" onclick="tog(this)">
                <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>Arsip</span>
                <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="nc">
                <a href="{{ route('prestasi.index') }}">Prestasi</a>
                <a href="{{ route('ijazah.index') }}">Ijazah</a>
                <a href="{{ route('rapor.index') }}">Rapor</a>
            </div>
        </div>
        <!-- Keluar -->
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button type="submit" class="nl out"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>Keluar</button>
        </form>
    </nav>
    <div class="sb-user">
        <div class="av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>
        <div><div class="un">{{ Auth::user()->nama }}</div><div class="ue">{{ Auth::user()->email }}</div></div>
        <button class="dt"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg></button>
    </div>
</aside>

<div class="main">
    <header class="tb">
        <div class="tb-L">
            <button class="hbg" id="hbg"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <img src="{{ asset('images/logo-sd.png') }}" alt="">
            <span class="tb-sem">2025/2026 Semester Genap</span>
        </div>
        <div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Statistik</h1>

        <!-- 2 Stat Cards Besar -->
        <div class="sg2">
            <div class="sc">
                <div class="sc-top"><span class="sc-lbl">Total Prestasi</span>
                <div class="sc-ico" style="background:#D1FAE5;"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="#10B981" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg></div></div>
                <div class="sc-val">{{ \App\Models\Prestasi::count() }}</div>
                <div class="sc-tr dn"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg><b>4.3%</b><span class="tr-t">Down from yesterday</span></div>
            </div>
            <div class="sc">
                <div class="sc-top"><span class="sc-lbl">Total Raport</span>
                <div class="sc-ico" style="background:#FEF9C3;"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="#F59E0B" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg></div></div>
                <div class="sc-val">{{ \App\Models\Rapor::count() }}</div>
                <div class="sc-tr up"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg><b>1.3%</b><span class="tr-t">Up from past week</span></div>
            </div>
        </div>

        <!-- 2 Grafik -->
        <div class="cg">
            <!-- Bar Chart: Prestasi Siswa -->
            <div class="cc">
                <div class="cc-head"><span class="cc-title">Prestasi Siswa</span></div>
                <div class="cc-leg">
                    <span class="leg"><span class="dot" style="background:#EF4444;"></span>Akademik</span>
                    <span class="leg"><span class="dot" style="background:#7C3AED;"></span>Non-Akademik</span>
                </div>
                <canvas id="barChart"></canvas>
            </div>
            <!-- Line Chart: Nilai Raport -->
            <div class="cc">
                <div class="cc-head"><span class="cc-title">Nilai Raport Siswa</span></div>
                <div class="cc-leg">
                    <span class="leg"><span class="dot" style="background:#EF4444;"></span>UTS</span>
                    <span class="leg"><span class="dot" style="background:#7C3AED;"></span>UAS</span>
                </div>
                <canvas id="lineChart"></canvas>
            </div>
        </div>
    </main>
</div>

<script>
function tog(b){b.classList.toggle('open');b.nextElementSibling.classList.toggle('open');}
const hbg=document.getElementById('hbg'),sb=document.getElementById('sb'),ov=document.getElementById('ov');
hbg.addEventListener('click',()=>{sb.classList.toggle('open');ov.classList.toggle('show');});
ov.addEventListener('click',()=>{sb.classList.remove('open');ov.classList.remove('show');});

// Bar Chart — Prestasi Siswa
const barCtx = document.getElementById('barChart').getContext('2d');
new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: ['2019','2020','2021','2022','2023','2024','2025'],
        datasets: [
            {label:'Akademik',    data:[72,18,42,48,80,28,32], backgroundColor:'#EF4444', borderRadius:4, barPercentage:.4},
            {label:'Non-Akademik',data:[25,12,55,38,62,52,48], backgroundColor:'#7C3AED', borderRadius:4, barPercentage:.4}
        ]
    },
    options:{
        responsive:true, maintainAspectRatio:false,
        plugins:{legend:{display:false}},
        scales:{
            x:{grid:{display:false}, ticks:{font:{size:10},color:'#9CA3AF'}},
            y:{max:100, ticks:{stepSize:25,font:{size:10},color:'#9CA3AF'}, grid:{color:'#E5E7EB'}}
        }
    }
});

// Line Chart — Nilai Raport
const lineCtx = document.getElementById('lineChart').getContext('2d');
new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: ['2021','2022','2023','2024','2025'],
        datasets: [
            {label:'UTS', data:[65,55,75,72,62], borderColor:'#EF4444', backgroundColor:'transparent', tension:.4, pointRadius:4, pointBackgroundColor:'#EF4444'},
            {label:'UAS', data:[50,48,52,45,35], borderColor:'#7C3AED', backgroundColor:'transparent', tension:.4, pointRadius:4, pointBackgroundColor:'#7C3AED'}
        ]
    },
    options:{
        responsive:true, maintainAspectRatio:false,
        plugins:{legend:{display:false}},
        scales:{
            x:{grid:{display:false}, ticks:{font:{size:10},color:'#9CA3AF'}},
            y:{max:100, ticks:{stepSize:25,font:{size:10},color:'#9CA3AF'}, grid:{color:'#E5E7EB'}}
        }
    }
});
</script>
</body>
</html>