<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Dashboard Admin - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .pg-title{font-size:22px;font-weight:800;color:var(--navy);margin-bottom:28px;}
        .sg{display:grid;gap:48px;margin-bottom:48px;}
        .sg.c3{grid-template-columns:repeat(auto-fill, 384px);}
        .sg.c2{grid-template-columns:384px;}
        .sg.c1{grid-template-columns:384px;}
        .sc{background:var(--w);border-radius:var(--r);padding:24px;min-height:200px;box-shadow:6px 6px 16px 0px rgba(3,0,71,.50);width:384px;height:200px;display:flex;flex-direction:column;justify-content:space-between;}
        .sc-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:8px;}
        .sc-lbl{font-size:13px;font-weight:600;color:var(--navy);}
        .sc-ico{width:56px;height:56px;border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;}
        .sc-ico img{width:100%;height:100%;object-fit:cover;border-radius:14px;}
        .sc-val{font-size:36px;font-weight:800;color:var(--navy);line-height:1.1;margin:8px 0 12px;}
        .sc-tr{display:flex;align-items:center;gap:6px;font-size:12px;font-weight:500;}
        .sc-tr svg{width:16px;height:16px;}
        .sc-tr.up{color:var(--green);}
        .sc-tr.dn{color:var(--red);}
        .tr-t{color:var(--sub);font-weight:400;}
        .cg{display:grid;grid-template-columns:repeat(2,1fr);gap:24px;}
        .cc{background:var(--w);border-radius:var(--r);padding:24px;box-shadow:6px 6px 16px 0px rgba(3,0,71,.50);}
        .cc-title{font-size:14px;font-weight:700;color:var(--navy);margin-bottom:4px;}
        .cc-leg{display:flex;gap:16px;margin-bottom:16px;}
        .leg{display:flex;align-items:center;gap:5px;font-size:11.5px;font-weight:500;color:var(--sub);}
        .dot{width:8px;height:8px;border-radius:50%;}
        .cc canvas{width:100%!important;height:200px!important;}
        @media(max-width:900px){
            .sg{gap:24px;margin-bottom:24px;}
            .sg.c3,.sg.c2,.sg.c1{grid-template-columns:1fr;gap:24px;max-width:none;}
            .cg{grid-template-columns:1fr;gap:24px;}
            .sc{min-height:160px;max-width:338px;width:100%;margin-left:auto;margin-right:auto;padding:20px;}
            .cc{max-width:338px;width:100%;margin-left:auto;margin-right:auto;}
            .sc-val{font-size:28px;margin:6px 0 10px;}
            .sc-ico{width:48px;height:48px;}
        }
        @media(max-width:480px){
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
            <button class="hbg" id="hbg" aria-label="Menu"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <img src="{{ asset('images/logo-sd.png') }}" alt="">
            <span class="tb-sem">2025/2026 Semester Genap</span>
        </div>
        <div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>
    </header>
    <main class="pc">
        <h1 class="pg-title">Statistik</h1>

        <div class="sg c3">
            <div class="sc">
                <div class="sc-top">
                    <span class="sc-lbl">Total User</span>
                    <div class="sc-ico" style="background:#EEF2FF;"><img src="{{ asset('images/icon-user.png') }}" alt="User"></div>
                </div>
                <div class="sc-val">{{ \App\Models\User::count() }}</div>
                <div class="sc-tr up"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg><b>8.5%</b><span class="tr-t">Up from past year</span></div>
            </div>
            <div class="sc">
                <div class="sc-top">
                    <span class="sc-lbl">Total Prestasi</span>
                    <div class="sc-ico" style="background:#D1FAE5;"><img src="{{ asset('images/icon-prestasi.png') }}" alt="Prestasi"></div>
                </div>
                <div class="sc-val">{{ \App\Models\Prestasi::count() }}</div>
                <div class="sc-tr dn"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg><b>4.3%</b><span class="tr-t">Down from past year</span></div>
            </div>
            <div class="sc">
                <div class="sc-top">
                    <span class="sc-lbl">Total Ijazah</span>
                    <div class="sc-ico" style="background:#FEF9C3;"><img src="{{ asset('images/icon-ijazah-rapor.png') }}" alt="Ijazah"></div>
                </div>
                <div class="sc-val">{{ \App\Models\Ijazah::count() }}</div>
                <div class="sc-tr up"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg><b>1.3%</b><span class="tr-t">Up from past week</span></div>
            </div>
        </div>
        <div class="sg c1">
            <div class="sc">
                <div class="sc-top">
                    <span class="sc-lbl">Total Rapor</span>
                    <div class="sc-ico" style="background:#FEF9C3;"><img src="{{ asset('images/icon-ijazah-rapor.png') }}" alt="Rapor"></div>
                </div>
                <div class="sc-val">{{ \App\Models\Rapor::count() }}</div>
                <div class="sc-tr up"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg><b>2.6%</b><span class="tr-t">Up from past year</span></div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
