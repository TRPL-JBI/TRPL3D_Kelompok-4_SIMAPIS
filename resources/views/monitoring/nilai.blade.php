<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Monitoring Nilai – SIMAPIS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
.pg-title{font-size:22px;font-weight:800;color:var(--navy);margin-bottom:28px;}
.cc{background:var(--w);border-radius:var(--r);padding:22px 24px;box-shadow:var(--sh);max-width:800px;}
.cc-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;}
.cc-title{font-size:13.5px;font-weight:700;color:var(--navy);}
.cc-leg{display:flex;gap:14px;margin-bottom:14px;}
.leg{display:flex;align-items:center;gap:5px;font-size:11px;font-weight:500;color:var(--sub);}
.dot{width:8px;height:8px;border-radius:50%;}
.cc canvas{width:100%!important;height:300px!important;}
.st-card{background:var(--w);border-radius:var(--r);padding:20px 24px;box-shadow:var(--sh);display:inline-flex;flex-direction:column;gap:4px;margin-bottom:24px;}
.st-lbl{font-size:12px;font-weight:500;color:var(--sub);}
.st-val{font-size:28px;font-weight:800;color:var(--navy);}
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
        </div>
        <div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Monitoring Nilai Rapor</h1>

        <div class="st-card">
            <span class="st-lbl">Total Rapor Tersimpan</span>
            <span class="st-val">{{ $chartData['jumlah_keseluruhan'] }}</span>
        </div>

        <div class="cc">
            <div class="cc-head"><span class="cc-title">Rata-rata Nilai Per Tahun Ajaran</span></div>
            <div class="cc-leg">
                <span class="leg"><span class="dot" style="background:#F59E0B;"></span>Rata-rata Nilai</span>
            </div>
            <canvas id="lineChart"></canvas>
        </div>
    </main>
</div>

<script>
const labels = @json($chartData['labels']);
const datasets = @json($chartData['datasets']);

new Chart(document.getElementById('lineChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: datasets.map(function(ds) {
            return {
                label: ds.label,
                data: ds.data,
                borderColor: '#F59E0B',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#F59E0B',
                fill: true
            };
        })
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 }, color: '#9CA3AF' } },
            y: { ticks: { stepSize: 25, font: { size: 10 }, color: '#9CA3AF' }, grid: { color: '#E5E7EB' }, max: 100 }
        }
    }
});
</script>
</body>
</html>
