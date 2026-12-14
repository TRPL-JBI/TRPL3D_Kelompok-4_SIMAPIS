<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sandi Berhasil Diubah - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --navy:       #080A3C;
            --gold:       #F5C518;
            --gold-hover: #ddb000;
            --white:      #ffffff;
            --label:      #1A1A40;
            --font:       'Poppins', sans-serif;
            --ease:       0.22s ease;
        }
        html, body { width: 100%; height: 100%; font-family: var(--font); background: var(--white); overflow: hidden; }
        .page { position: relative; width: 100vw; height: 100vh; background: var(--white); overflow: hidden; display: flex; flex-direction: column; }

        .logos-bar { position: relative; z-index: 10; display: flex; justify-content: center; align-items: center; gap: 24px; padding: 32px 40px 0; }
        .logo-item { width: 64px; height: 64px; border-radius: 50%; background: var(--white); box-shadow: 0 2px 16px rgba(8,10,60,0.13); display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; }
        .logo-item img { width: 100%; height: 100%; object-fit: cover; }

        .main { position: relative; z-index: 5; flex: 1; display: grid; grid-template-columns: 1fr 1fr; min-height: 0; }
        .form-col { display: flex; flex-direction: column; justify-content: center; padding: 0 64px 160px 120px; }
        
        .form-heading { margin-bottom: 32px; text-align: left; }
        .form-heading h1 { font-size: 28px; font-weight: 800; color: var(--navy); line-height: 1.2; margin-bottom: 12px; }
        .form-heading p { font-size: 14px; font-weight: 500; color: var(--label); line-height: 1.6; }

        .btn-login-now {
            display: flex; align-items: center; justify-content: center;
            width: 100%; max-width: 280px; height: 48px;
            background: var(--gold); color: var(--navy);
            font-family: var(--font); font-size: 13px; font-weight: 700;
            letter-spacing: 1px; text-transform: uppercase; text-decoration: none;
            border: none; border-radius: 50px; cursor: pointer;
            box-shadow: 0 4px 20px rgba(245,197,24,0.45); transition: background var(--ease);
        }
        .btn-login-now:hover { background: var(--gold-hover); }

        .illus-col { display: flex; align-items: center; justify-content: flex-end; padding: 0 120px 160px 40px; }
        .illus-wrap { position: relative; width: 100%; max-width: 460px; display: flex; align-items: center; justify-content: center; }
        .illus-bg { width: 100%; height: auto; display: block; border-radius: 50%; }
        .illus-person { position: absolute; width: 90%; height: auto; bottom: -8px; left: 50%; transform: translateX(-50%); }

        .wave-section { position: absolute; bottom: 0; left: 0; width: 100%; z-index: 4; display: flex; align-items: flex-end; line-height: 0; }
        .wave-section img { display: block; width: 50%; height: auto; }

        @media (max-width: 900px) {
            html, body { overflow: auto; height: auto; }
            .page { height: auto; min-height: 100vh; }
            .main { grid-template-columns: 1fr; }
            .illus-col { display: none; }
            .form-col { padding: 40px 32px 200px; align-items: center; }
            .form-heading { text-align: center; }
            .btn-login-now { width: 100%; max-width: 420px; }
        }

        @media (max-width: 540px) {
            .logos-bar { padding: 32px 32px 0; gap: 16px; justify-content: center; }
            .logo-item  { width: 56px; height: 56px; }
            .main { display: flex; flex-direction: column; }
            .illus-col { display: flex !important; order: -1; padding: 40px 0 16px; }
            .illus-wrap { max-width: 240px; width: 62vw; }
            .form-col { padding: 16px 32px 180px; align-items: stretch; }
            .form-heading { text-align: center; }
            .form-heading h1 { font-size: 24px; }
            .btn-login-now { width: 100%; max-width: none; }
            .wave-section { height: 140px; overflow: hidden; }
            .wave-section img:last-child { display: none; }
            .wave-section img:first-child { width: 100%; height: 140px; object-fit: cover; }
        }
    </style>
</head>
<body>
<div class="page">

    <div class="logos-bar">
        <div class="logo-item">
            <img src="{{ asset('images/tut-wuri-handayani.png') }}" alt="Logo">
        </div>
        <div class="logo-item">
            <img src="{{ asset('images/logo-sd.webp') }}" alt="Logo">
        </div>
    </div>

    <div class="main">
        <div class="form-col">
            <div class="form-heading">
                <h1>PASSWORD TELAH DIUBAH</h1>
                <p>Password telah berhasil diubah, silahkan klik tombol di bawah ini untuk kembali ke halaman login.</p>
            </div>

            <a href="{{ route('login') }}" class="btn-login-now">LOGIN NOW</a>
        </div>

        <div class="illus-col">
            <div class="illus-wrap">
                <img class="illus-bg" src="{{ asset('images/bg-elemen-ilustrasi-abu.png') }}" alt="">
                <img class="illus-person" src="{{ asset('images/ilustrasi-orang.png') }}" alt="Ilustrasi Sukses">
            </div>
        </div>
    </div>

    <div class="wave-section">
        <img src="{{ asset('images/wave-kiri-dekstop.png') }}" alt="">
        <img src="{{ asset('images/wave-kanan-dekstop.png') }}" alt="">
    </div>
</div>
</body>
</html>