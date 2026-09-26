<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Dashboard Kepala Sekolah - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .pg-title{font-size:22px;font-weight:800;color:var(--navy);margin-bottom:28px;}
        .sg2{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;margin-bottom:24px;}
        .sc{background:var(--w);border-radius:var(--r);padding:24px;min-height:200px;box-shadow:6px 6px 16px 0px rgba(3,0,71,.50);width:384px;height:200px;display:flex;flex-direction:column;justify-content:space-between;}
        .sc-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px;}
        .sc-lbl{font-size:12.5px;font-weight:500;color:var(--sub);}
        .sc-ico{width:64px;height:64px;border-radius:16px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
        .sc-ico svg{width:32px;height:32px;}
        .sc-val{font-size:36px;font-weight:800;color:var(--navy);line-height:1.1;margin-bottom:12px;margin-top:6px;}
        .sc-tr{display:flex;align-items:center;gap:5px;font-size:11.5px;font-weight:500;}
        .sc-tr svg{width:15px;height:15px;}
        .sc-tr.up{color:var(--green);}
        .sc-tr.dn{color:var(--red);}
        .tr-t{color:var(--sub);font-weight:400;}
        .cg{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;}
        .cc{background:var(--w);border-radius:var(--r);padding:22px 24px;box-shadow:var(--sh);}
        .cc-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;}
        .cc-title{font-size:13.5px;font-weight:700;color:var(--navy);}
        .cc-leg{display:flex;gap:14px;margin-bottom:14px;}
        .leg{display:flex;align-items:center;gap:5px;font-size:11px;font-weight:500;color:var(--sub);}
        .dot{width:8px;height:8px;border-radius:50%;}
        .cc canvas{width:100%!important;height:200px!important;}
        @media(max-width:900px){
            .sg2,.cg{grid-template-columns:1fr;gap:13px;}
            .sc{padding:18px 18px;}
            .sc-val{font-size:28px;}
            .sc-ico{width:50px;height:50px;}
        }
    </style>
</head>
<body>
<div class="overlay" id="ov"></div>
@include('partials.sidebar-dispatcher')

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
                <div class="sc-top"><span class="sc-lbl">Total Rapor</span>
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
                    <span class="leg"><span class="dot" style="background:#EF4444;"></span>Ganjil</span>
                    <span class="leg"><span class="dot" style="background:#7C3AED;"></span>Genap</span>
                </div>
                <canvas id="lineChart"></canvas>
            </div>
        </div>
    </main>
</div>

<script>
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
