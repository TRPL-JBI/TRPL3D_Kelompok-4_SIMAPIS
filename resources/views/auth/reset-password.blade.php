<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SIMAPIS</title>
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

        html, body { width: 100%; height: 100%; font-family: var(--font); background: var(--white); overflow: hidden; }
        .page { position: relative; width: 100vw; height: 100vh; background: var(--white); overflow: hidden; display: flex; flex-direction: column; }

        .btn-back {
            position: absolute; top: 32px; left: 40px; z-index: 50;
            width: 40px; height: 40px; border-radius: 50%;
            background: var(--gold); color: var(--navy);
            display: flex; align-items: center; justify-content: center; text-decoration: none;
            box-shadow: 0 2px 10px rgba(245,197,24,0.3); transition: background var(--ease);
        }
        .btn-back:hover { background: var(--gold-hover); }

        .logos-bar { position: relative; z-index: 10; display: flex; justify-content: center; align-items: center; gap: 24px; padding: 32px 40px 0; }
        .logo-item { width: 64px; height: 64px; border-radius: 50%; background: var(--white); box-shadow: 0 2px 16px rgba(8,10,60,0.13); display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; }
        .logo-item img { width: 100%; height: 100%; object-fit: cover; }

        .main { position: relative; z-index: 5; flex: 1; display: grid; grid-template-columns: 1fr 1fr; min-height: 0; }
        .form-col { display: flex; flex-direction: column; justify-content: center; padding: 0 64px 160px 120px; }
        
        .form-heading { margin-bottom: 32px; text-align: left; }
        .form-heading h1 { font-size: 28px; font-weight: 800; color: var(--navy); margin-bottom: 8px; text-transform: uppercase; }
        .form-heading p { font-size: 14px; font-weight: 500; color: var(--gray-ph); }

        .field { margin-bottom: 16px; width: 100%; }
        .field label { display: block; font-size: 13px; font-weight: 600; color: var(--label); margin-bottom: 8px; }
        .field label .req { color: var(--red); }

        .input-wrap { position: relative; display: flex; align-items: center; }
        .input-wrap input {
            width: 100%; height: 48px; background: var(--gray-bg); border: 1.5px solid var(--gray-border); border-radius: 8px;
            padding: 0 48px 0 16px; font-family: var(--font); font-size: 13.5px; color: var(--label); outline: none;
        }
        .input-wrap input:focus { border-color: var(--navy); background: var(--white); }
        
        .toggle-pwd { position: absolute; right: 14px; background: none; border: none; cursor: pointer; color: var(--gray-ph); display: flex; align-items: center; padding: 4px; }
        .toggle-pwd svg { width: 18px; height: 18px; }

        .btn-submit {
            width: 100%; height: 48px; background: var(--gold); color: var(--navy);
            font-family: var(--font); font-size: 14px; font-weight: 700; letter-spacing: 1.8px; text-transform: uppercase;
            border: none; border-radius: 50px; cursor: pointer; margin-top: 8px;
            box-shadow: 0 4px 20px rgba(245,197,24,0.45); transition: background var(--ease);
        }
        .btn-submit:hover { background: var(--gold-hover); }

        .alert {
            padding: 12px 16px; border-radius: 8px; font-size: 13px; font-weight: 500;
            margin-bottom: 16px; width: 100%;
        }
        .alert-success { background: #e6f4ea; border: 1px solid #b7e1cd; color: #137333; }
        .alert-error   { background: #fdecea; border: 1px solid #f5c6cb; color: #c0392b; }
        .field-err {
            display: none; margin-top: 6px; font-size: 12px; font-weight: 500; color: var(--red);
        }
        .btn-login-link {
            display: inline-block; margin-top: 16px; font-size: 13px; font-weight: 600;
            color: var(--navy); text-decoration: none;
        }
        .btn-login-link:hover { color: var(--gold-hover); text-decoration: underline; }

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
            .field, .btn-submit { width: 100%; max-width: 420px; }
            .btn-back { top: 24px; left: 24px; }
        }

        @media (max-width: 540px) {
            .logos-bar { padding: 32px 32px 0; gap: 16px; justify-content: flex-end; }
            .logo-item  { width: 56px; height: 56px; }
            .btn-back { top: 40px; left: 32px; }
            .main { display: flex; flex-direction: column; }
            .illus-col { display: flex !important; order: -1; padding: 40px 0 16px; }
            .illus-wrap { max-width: 240px; width: 62vw; }
            .form-col { padding: 16px 32px 180px; align-items: stretch; }
            .form-heading { text-align: center; }
            .form-heading h1 { font-size: 24px; }
            .field, .btn-submit { width: 100%; max-width: none; }
            .wave-section { height: 140px; overflow: hidden; }
            .wave-section img:last-child { display: none; }
            .wave-section img:first-child { width: 100%; height: 140px; object-fit: cover; }
        }
    </style>
</head>
<body>
<div class="page">

    <a href="{{ route('login') }}" class="btn-back">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
        </svg>
    </a>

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
                <h1>RESET PASSWORD</h1>
                <p>Silahkan masukkan password baru anda</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.reset.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="field">
                    <label for="password">Masukkan password baru<span class="req">*</span></label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password" placeholder="Masukkan password baru" required>
                    </div>
                    @error('password')
                        <div class="field-err" style="display:block;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi password baru<span class="req">*</span></label>
                    <div class="input-wrap">
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi password baru" required>
                    </div>
                    @error('password')
                        <div class="field-err" style="display:block;">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-submit">RESET PASSWORD</button>

                <a href="{{ route('login') }}" class="btn-login-link">← Back to Login</a>
            </form>
        </div>

        <div class="illus-col">
            <div class="illus-wrap">
                <img class="illus-bg" src="{{ asset('images/bg-elemen-ilustrasi-abu.png') }}" alt="">
                <img class="illus-person" src="{{ asset('images/ilustrasi-orang.png') }}" alt="Ilustrasi Reset">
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