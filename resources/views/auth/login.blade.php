<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

        /* PAGE */
        .page {
            position: relative;
            width: 100vw; height: 100vh;
            background: var(--white);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* LOGOS */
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

        /* MAIN 2-col */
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
        .form-heading { margin-bottom: 32px; text-align: center; }
        .form-heading h1 {
            font-size: 28px; font-weight: 800;
            color: var(--label); letter-spacing: 0.4px;
            line-height: 1.15; margin-bottom: 8px;
        }
        .form-heading p { font-size: 13px; font-weight: 500; color: var(--gray-ph); }

        /* Fields */
        .field + .field { margin-top: 16px; }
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
            padding: 0 48px 0 16px;
            font-family: var(--font); font-size: 13.5px; color: var(--label);
            outline: none;
            transition: border-color var(--ease), background var(--ease), box-shadow var(--ease);
        }
        .input-wrap input::placeholder { color: var(--gray-ph); font-size: 13px; }
        .input-wrap input:focus {
            border-color: var(--navy); background: var(--white);
            box-shadow: 0 0 0 3px rgba(8,10,60,0.08);
        }
        .input-wrap input.err { border-color: var(--red); }

        .toggle-pwd {
            position: absolute; right: 14px;
            background: none; border: none; cursor: pointer;
            color: var(--gray-ph); display: flex; align-items: center; padding: 4px;
            transition: color var(--ease);
        }
        .toggle-pwd:hover { color: var(--navy); }
        .toggle-pwd svg { width: 18px; height: 18px; }

        .field-err { font-size: 11px; color: var(--red); margin-top: 4px; display: none; }

        .alert {
            background: #fdecea; border: 1px solid #f5c6c2; border-radius: 8px;
            color: var(--red); font-size: 12px; font-weight: 500;
            padding: 10px 14px; margin-bottom: 16px; width: 100%;
        }

        /* Extras */
        .extras {
            display: flex; align-items: center; justify-content: space-between;
            margin: 16px 0 104px;   /* 24px normal + 80px turun = 104px */
        }
        .remember {
            display: flex; align-items: center; gap: 8px;
            font-size: 12.5px; font-weight: 500; color: var(--label);
            cursor: pointer; user-select: none;
        }
        .remember input[type="checkbox"] { width: 14px; height: 14px; accent-color: var(--navy); cursor: pointer; }
        .forgot {
            font-size: 12.5px; font-weight: 500; color: var(--navy);
            text-decoration: none; transition: color var(--ease);
        }
        .forgot:hover { color: var(--gold-hover); text-decoration: underline; }

        /* Button */
        .btn-login {
            width: 100%; height: 48px;
            background: var(--gold); color: var(--navy);
            font-family: var(--font); font-size: 14px; font-weight: 700;
            letter-spacing: 1.8px; text-transform: uppercase;
            border: none; border-radius: 50px; cursor: pointer;
            box-shadow: 0 4px 20px rgba(245,197,24,0.45);
            transition: background var(--ease), box-shadow var(--ease), transform var(--ease);
        }
        .btn-login:hover { background: var(--gold-hover); transform: translateY(-1px); box-shadow: 0 6px 24px rgba(245,197,24,0.5); }
        .btn-login:active { transform: translateY(0); }
        .btn-login:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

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
            .form-col { padding: 24px 32px 200px; align-items: center; }
            .form-heading { text-align: center; }
            .form-heading h1 { font-size: 26px; }
            .field, .extras, .btn-login, .alert { width: 100%; max-width: 420px; }
            /* Reset extras margin ke normal di tablet (tidak perlu 80px) */
            .extras { margin: 16px 0 24px; }
        }

        /* ── RESPONSIVE MOBILE ≤ 540px ── */
        @media (max-width: 540px) {
            .logos-bar { padding: 24px 32px 0; gap: 16px; }
            .logo-item  { width: 56px; height: 56px; }

            .main { display: flex; flex-direction: column; }

            /* Ilustrasi muncul di atas */
            .illus-col {
                display: flex !important;
                order: -1;
                justify-content: center; align-items: center;
                padding: 24px 0 8px;
                width: 100%;
            }
            .illus-wrap { max-width: 260px; width: 68vw; }

            /* Form: 32px dari kiri dan kanan frame */
            .form-col {
                order: 0;
                padding: 16px 32px 180px;
                align-items: stretch;   /* stretch agar field full width kolom */
            }
            .form-heading { text-align: center; }
            .form-heading h1 { font-size: 24px; }
            .form-heading p  { font-size: 12.5px; }

            /* Field, extras, btn: full width — sudah dijamin oleh padding 32px form-col */
            .field, .extras, .btn-login, .alert {
                width: 100%;
                max-width: none;   /* hapus max-width dari tablet override */
            }

            /* Extras: kembalikan margin normal di mobile (tidak perlu 80px turun) */
            .extras { margin: 16px 0 24px; }

            /* Wave mobile: hanya tampilkan wave-kiri saja, full width */
            .wave-section {
                height: 140px;
                overflow: hidden;
            }
            /* Sembunyikan wave kanan */
            .wave-section img:last-child { display: none; }
            /* Wave kiri full width */
            .wave-section img:first-child {
                width: 100%;
                height: 140px;
                object-fit: cover;
                object-position: top center;
            }
        }

        /* ── RESPONSIVE MOBILE KECIL ≤ 380px ── */
        @media (max-width: 380px) {
            .logos-bar { padding: 20px 24px 0; gap: 12px; }
            .logo-item  { width: 48px; height: 48px; }
            .form-col   { padding: 12px 24px 180px; }
            .illus-wrap { max-width: 210px; width: 65vw; }
            .form-heading h1 { font-size: 22px; }
            .extras { margin: 16px 0 24px; }
        }
    </style>
</head>
<body>
<div class="page">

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

            @if ($errors->any())
                <div class="alert">{{ $errors->first() }}</div>
            @endif
            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif

            <div class="form-heading">
                <h1>LOGIN</h1>
                <p>SD Negeri 2 BENGKAK</p>
            </div>

            <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                @csrf

                <div class="field">
                    <label for="email">Username<span class="req">*</span></label>
                    <div class="input-wrap">
                        <input type="text" id="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan NISN/NIP/Email"
                            autocomplete="username" autofocus
                            class="{{ $errors->has('email') ? 'err' : '' }}" required>
                    </div>
                    @error('email')
                        <div class="field-err" style="display:block;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password<span class="req">*</span></label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            class="{{ $errors->has('password') ? 'err' : '' }}" required>
                        <button type="button" class="toggle-pwd" id="togglePwd" aria-label="Tampilkan/sembunyikan password">
                            <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="field-err" style="display:block;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="extras">
                    <label class="remember">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Ingat Saya
                    </label>
                    @if (Route::has('password.request'))
                        <a class="forgot" href="{{ route('password.request') }}">Forget Password?</a>
                    @else
                        <a class="forgot" href="#">Forget Password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-login" id="btnLogin">LOGIN</button>
            </form>
        </div>

        {{-- ILUSTRASI --}}
        <div class="illus-col">
            <div class="illus-wrap">
                <img class="illus-bg"
                    src="{{ asset('images/bg-elemen-ilustrasi-abu.png') }}"
                    alt="" aria-hidden="true">
                <img class="illus-person"
                    src="{{ asset('images/ilustrasi-orang.png') }}"
                    alt="Ilustrasi login">
            </div>
        </div>

    </div>{{-- /main --}}

    {{-- WAVE BOTTOM --}}
    <div class="wave-section" aria-hidden="true">
        <img src="{{ asset('images/wave-kiri-dekstop.png') }}"  alt="">
        <img src="{{ asset('images/wave-kanan-dekstop.png') }}" alt="">
    </div>

</div>{{-- /page --}}

<script>
    const toggleBtn = document.getElementById('togglePwd');
    const pwdInput  = document.getElementById('password');
    const eyeOpen   = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            const show = pwdInput.type === 'password';
            pwdInput.type           = show ? 'text'  : 'password';
            eyeOpen.style.display   = show ? 'none'  : '';
            eyeClosed.style.display = show ? ''      : 'none';
        });
    }

    const loginForm = document.getElementById('loginForm');
    const btnLogin  = document.getElementById('btnLogin');
    if (loginForm) {
        loginForm.addEventListener('submit', () => {
            btnLogin.disabled    = true;
            btnLogin.textContent = 'Memproses...';
        });
    }
</script>
</body>
</html>
