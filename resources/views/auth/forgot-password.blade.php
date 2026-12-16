<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SIMAPIS</title>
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
            --gray-bg:    #F2F2F7;
            --gray-border:#DDDDE8;
            --gray-ph:    #9999B3;
            --label:      #1A1A40;
            --red:        #e74c3c;
            --font:       'Poppins', sans-serif;
            --ease:       0.22s ease;
        }

        html, body {
            width: 100%; height: 100%;
            font-family: var(--font);
            background: var(--white);
            overflow: hidden;
        }

        .page {
            position: relative;
            width: 100vw; height: 100vh;
            background: var(--white);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* BUTTON BACK POJOK KIRI/ATAS FORM */
        .btn-back {
            position: absolute;
            top: 32px; left: 40px;
            z-index: 50;
            width: 40px; height: 40px;
            border-radius: 50%;
            background: var(--gold);
            color: var(--navy);
            display: flex; align-items: center; justify-content: center;
            text-decoration: none;
            box-shadow: 0 2px 10px rgba(245,197,24,0.3);
            transition: background var(--ease), transform var(--ease);
        }
        .btn-back:hover { background: var(--gold-hover); transform: scale(1.05); }
        .btn-back svg { width: 20px; height: 20px; font-weight: bold; }

        /* LOGOS BAR */
        .logos-bar {
            position: relative; z-index: 10;
            display: flex; justify-content: center; align-items: center;
            gap: 24px;
            padding: 32px 40px 0;
        }
        .logo-item {
            width: 64px; height: 64px; border-radius: 50%;
            background: var(--white);
            box-shadow: 0 2px 16px rgba(8,10,60,0.13);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; flex-shrink: 0;
        }
        .logo-item img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }

        /* MAIN 2-COL */
        .main {
            position: relative; z-index: 5;
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 0;
        }

        /* FORM COL */
        .form-col {
            display: flex; flex-direction: column; justify-content: center;
            padding: 0 64px 160px 120px;
        }
        .form-heading { margin-bottom: 32px; text-align: left; }
        .form-heading h1 {
            font-size: 28px; font-weight: 800;
            color: var(--navy); letter-spacing: 0.4px;
            line-height: 1.2; margin-bottom: 12px;
            text-transform: uppercase;
        }
        .form-heading p { font-size: 14px; font-weight: 500; color: var(--label); line-height: 1.5; }

        /* Fields */
        .field { margin-bottom: 24px; }
        .field label {
            display: block; font-size: 13px; font-weight: 600;
            color: var(--label); margin-bottom: 8px;
        }
        .field label .req { color: var(--red); }

        .input-wrap { position: relative; display: flex; align-items: center; }
        .input-wrap input {
            width: 100%; height: 48px;
            background: var(--gray-bg);
            border: 1.5px solid var(--gray-border);
            border-radius: 8px;
            padding: 0 16px;
            font-family: var(--font); font-size: 13.5px; color: var(--label);
            outline: none;
            transition: border-color var(--ease), background var(--ease), box-shadow var(--ease);
        }
        .input-wrap input:focus {
            border-color: var(--navy); background: var(--white);
            box-shadow: 0 0 0 3px rgba(8,10,60,0.08);
        }

        .alert {
            background: #fdecea; border: 1px solid #f5c6c2; border-radius: 8px;
            color: var(--red); font-size: 12px; font-weight: 500;
            padding: 10px 14px; margin-bottom: 16px; width: 100%;
        }

        /* Button */
        .btn-submit {
            width: 100%; height: 48px;
            background: var(--gold); color: var(--navy);
            font-family: var(--font); font-size: 14px; font-weight: 700;
            letter-spacing: 1.8px; text-transform: uppercase;
            border: none; border-radius: 50px; cursor: pointer;
            box-shadow: 0 4px 20px rgba(245,197,24,0.45);
            transition: background var(--ease), box-shadow var(--ease), transform var(--ease);
        }
        .btn-submit:hover { background: var(--gold-hover); transform: translateY(-1px); box-shadow: 0 6px 24px rgba(245,197,24,0.5); }
        .btn-submit:disabled { opacity: 0.7; cursor: not-allowed; }

        /* ILLUS COL */
        .illus-col {
            display: flex; align-items: center; justify-content: flex-end;
            padding: 0 120px 160px 40px;
            position: relative;
        }
        .illus-wrap {
            position: relative;
            width: 100%; max-width: 460px;
            display: flex; align-items: center; justify-content: center;
        }
        .illus-bg { width: 100%; height: auto; display: block; border-radius: 50%; }
        .illus-person {
            position: absolute;
            width: 90%; height: auto; object-fit: contain;
            bottom: -8px;
            left: 50%; transform: translateX(-50%);
        }

        /* WAVE BOTTOM */
        .wave-section {
            position: absolute; bottom: 0; left: 0;
            width: 100%; z-index: 4;
            display: flex; align-items: flex-end;
            line-height: 0; pointer-events: none;
        }
        .wave-section img { display: block; width: 50%; height: auto; }

        /* ── RESPONSIVE TABLET ≤ 900px ── */
        @media (max-width: 900px) {
            html, body { overflow: auto; height: auto; }
            .page { height: auto; min-height: 100vh; overflow: visible; }
            .main { grid-template-columns: 1fr; flex: none; }
            .illus-col { display: none; }
            .form-col { padding: 40px 32px 200px; align-items: center; }
            .form-heading { text-align: center; }
            .field, .btn-submit, .alert { width: 100%; max-width: 420px; }
            .btn-back { top: 24px; left: 24px; }
        }

        /* ── RESPONSIVE MOBILE ≤ 540px ── */
        @media (max-width: 540px) {
            .logos-bar { padding: 32px 32px 0; gap: 16px; justify-content: flex-end; padding-right: 32px; }
            .logo-item  { width: 56px; height: 56px; }
            .btn-back { top: 40px; left: 32px; }
            .main { display: flex; flex-direction: column; }
            .illus-col {
                display: flex !important;
                order: -1;
                justify-content: center; align-items: center;
                padding: 40px 0 16px;
                width: 100%;
            }
            .illus-wrap { max-width: 240px; width: 62vw; }
            .form-col {
                order: 0;
                padding: 16px 32px 180px;
                align-items: stretch;
            }
            .form-heading { text-align: center; }
            .form-heading h1 { font-size: 24px; }
            .form-heading p  { font-size: 13px; }
            .field, .btn-submit, .alert { width: 100%; max-width: none; }
            .wave-section { height: 140px; overflow: hidden; }
            .wave-section img:last-child { display: none; }
            .wave-section img:first-child {
                width: 100%; height: 140px;
                object-fit: cover; object-position: top center;
            }
        }
    </style>
</head>
<body>
<div class="page">

    <a href="{{ route('login') }}" class="btn-back" aria-label="Kembali ke halaman login">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
        </svg>
    </a>

    {{-- LOGOS --}}
    <div class="logos-bar">
        <div class="logo-item">
            <img src="{{ asset('images/tut-wuri-handayani.png') }}" alt="Logo Tut Wuri Handayani">
        </div>
        <div class="logo-item">
            <img src="{{ asset('images/logo-sd.webp') }}" alt="Logo SD Negeri 2 Bengkak">
        </div>
    </div>

    {{-- MAIN --}}
    <div class="main">

        {{-- FORM --}}
        <div class="form-col">
            {{-- Alert Sukses Kirim Email --}}
            @if (session('status'))
                <div class="alert" style="background: #e6f4ea; border-color: #b7e1cd; color: #137333;">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Alert Error jika Email Tidak Terdaftar di Database --}}
            @if ($errors->has('email'))
                <div class="alert">
                    {{ $errors->first('email') }}
                </div>
            @endif

            <div class="form-heading">
                <h1>FORGOT PASSWORD</h1>
                <p>Lupa password? silahkan masukkan email untuk merubah password.</p>
            </div>

            <form method="POST" action="{{ route('password.email') }}" id="forgotForm">
                @csrf

                <div class="field">
                    <label for="email">Email<span class="req">*</span></label>
                    <div class="input-wrap">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email atau Username" required autofocus>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="btnSubmit">SEND EMAIL</button>
            </form>
        </div>

        {{-- ILUSTRASI --}}
        <div class="illus-col">
            <div class="illus-wrap">
                <img class="illus-bg" src="{{ asset('images/bg-elemen-ilustrasi-abu.png') }}" alt="" aria-hidden="true">
                <img class="illus-person" src="{{ asset('images/ilustrasi-orang.png') }}" alt="Ilustrasi Forgot Password">
            </div>
        </div>

    </div>

    {{-- WAVE BOTTOM --}}
    <div class="wave-section" aria-hidden="true">
        <img src="{{ asset('images/wave-kiri-dekstop.png') }}" alt="">
        <img src="{{ asset('images/wave-kanan-dekstop.png') }}" alt="">
    </div>

</div>

<script>
    const forgotForm = document.getElementById('forgotForm');
    const btnSubmit   = document.getElementById('btnSubmit');
    if (forgotForm) {
        forgotForm.addEventListener('submit', () => {
            btnSubmit.disabled    = true;
            btnSubmit.textContent = 'Mengirim...';
        });
    }
</script>
</body>
</html>