<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Dashboard Guru - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .pg-title{font-size:22px;font-weight:800;color:var(--navy);margin-bottom:28px;}
        .sg2{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;}
        .sc{background:var(--w);border-radius:var(--r);padding:22px 24px;box-shadow:var(--sh);}
        .sc-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px;}
        .sc-lbl{font-size:12.5px;font-weight:500;color:var(--sub);}
        .sc-ico{width:50px;height:50px;border-radius:13px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
        .sc-ico svg{width:25px;height:25px;}
        .sc-val{font-size:30px;font-weight:800;color:var(--navy);line-height:1.1;margin-bottom:8px;}
        .sc-tr{display:flex;align-items:center;gap:5px;font-size:11.5px;font-weight:500;}
        .sc-tr svg{width:15px;height:15px;}
        .sc-tr.up{color:var(--green);}
        .sc-tr.dn{color:var(--red);}
        .tr-t{color:var(--sub);font-weight:400;}
        @media(max-width:900px){
            .sg2{grid-template-columns:1fr;gap:13px;}
            .sc{padding:18px 18px;}
            .sc-val{font-size:26px;}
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
        <div class="sg2">
            <div class="sc">
                <div class="sc-top"><span class="sc-lbl">Total Prestasi</span>
                <div class="sc-ico" style="background:#D1FAE5;"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="#10B981" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg></div></div>
                <div class="sc-val">{{ \App\Models\Prestasi::count() }}</div>
                <div class="sc-tr dn"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg><b>4.3%</b><span class="tr-t">Down from past year</span></div>
            </div>
            <div class="sc">
                <div class="sc-top"><span class="sc-lbl">Total Rapor</span>
                <div class="sc-ico" style="background:#FEF9C3;"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="#F59E0B" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg></div></div>
                <div class="sc-val">{{ \App\Models\Rapor::count() }}</div>
                <div class="sc-tr up"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg><b>2.6%</b><span class="tr-t">Up from past year</span></div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
