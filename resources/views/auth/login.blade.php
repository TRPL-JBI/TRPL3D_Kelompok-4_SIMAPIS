<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMAPIS</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ===========================
           CSS VARIABLES & RESET
        =========================== */
        :root {
            --navy:        #1A1A40;
            --navy-dark:   #12123A;
            --navy-mid:    #1E1E50;
            --gold:        #F5C518;
            --gold-hover:  #e0b200;
            --gold-shadow: rgba(245, 197, 24, 0.45);
            --white:       #ffffff;
            --gray-input:  #F0F0F5;
            --gray-border: #DDDDE8;
            --gray-text:   #9999B3;
            --label-color: #2A2A5A;
            --error-color: #e74c3c;
            --radius-input: 6px;
            --radius-btn:   50px;
            --font:        'Poppins', sans-serif;
            --transition:  0.25s ease;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            width: 100%;
            margin: 0;
            padding: 0;
            font-family: var(--font);
            background-color: var(--white);
            overflow: hidden; /* no scroll — full screen */
        }

        /* ===========================
           PAGE WRAPPER — full screen
        =========================== */
        .page-wrapper {
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: stretch;
            justify-content: stretch;
            padding: 0;
            margin: 0;
            background: var(--white);
        }

        /* ===========================
           CARD — full screen, no card
        =========================== */
        .login-card {
            position: relative;
            width: 100%;
            height: 100%;
            background: var(--white);
            border-radius: 0;
            overflow: hidden;
            box-shadow: none;
            display: flex;
            flex-direction: column;
        }

        /* ===========================
           TOP LOGOS BAR
        =========================== */
        .logos-bar {
            display: flex;
            justify-content: center;
            gap: 28px;
            padding: 28px 40px 0;
            position: relative;
            z-index: 2;
        }

        .logo-item {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 12px rgba(26,26,64,0.14);
            overflow: hidden;
            flex-shrink: 0;
        }

        .logo-item img {
            width: 90%;
            height: 90%;
            object-fit: contain;
        }

        /* SVG logo placeholder (jika tidak ada gambar logo) */
        .logo-svg {
            width: 40px;
            height: 40px;
        }

        /* ===========================
           CARD BODY (2 COLUMNS)
        =========================== */
        .card-body {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            padding: 0;
            position: relative;
            z-index: 2;
            min-height: 0;
        }

        /* ===========================
           LEFT COLUMN — FORM
        =========================== */
        .form-col {
            align-items: flex-start;
            display: flex;
            flex-direction: column;
            justify-content: center;
            /* 120px dari sisi kiri layar (kelipatan 8) */
            padding: 0 64px 120px 120px;
        }

        /* Form elements: lebar penuh kolom, tanpa max-width pembatas */
        .form-col > * {
            width: 100%;
        }

        .form-title {
            font-size: 28px;
            font-weight: 800;
            color: var(--label-color);
            letter-spacing: 0.5px;
            margin-bottom: 8px;   /* kelipatan 8 */
            line-height: 1.2;
        }

        .form-subtitle {
            font-size: 13px;
            font-weight: 500;
            color: var(--gray-text);
            margin-bottom: 32px;  /* kelipatan 8 */
            letter-spacing: 0.2px;
        }

        /* Field group — margin kelipatan 8 */
        .field-group {
            margin-bottom: 16px;  /* 16 = 8×2 */
        }

        .field-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--label-color);
            margin-bottom: 8px;   /* 8×1 */
        }

        .field-label span.required {
            color: var(--error-color);
            margin-left: 1px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper input {
            width: 100%;
            height: 48px;         /* 8×6 */
            background: var(--gray-input);
            border: 1.5px solid var(--gray-border);
            border-radius: var(--radius-input);
            padding: 0 48px 0 16px; /* 8×6, 8×2 — kelipatan 8 */
            font-family: var(--font);
            font-size: 13.5px;
            color: var(--label-color);
            outline: none;
            transition: border-color var(--transition), box-shadow var(--transition), background var(--transition);
        }

        .input-wrapper input::placeholder {
            color: var(--gray-text);
            font-size: 13px;
        }

        .input-wrapper input:focus {
            border-color: var(--navy);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(26,26,64,0.09);
        }

        .input-wrapper input.is-invalid {
            border-color: var(--error-color);
            background: #fff8f8;
        }

        /* Toggle password icon */
        .toggle-pwd {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            color: var(--gray-text);
            display: flex;
            align-items: center;
            transition: color var(--transition);
        }
        .toggle-pwd:hover { color: var(--navy); }
        .toggle-pwd svg { width: 18px; height: 18px; display: block; }

        /* Error message */
        .field-error {
            font-size: 11px;
            color: var(--error-color);
            margin-top: 4px;
            display: none;
        }

        /* Session alert */
        .alert-error {
            background: #fdecea;
            border: 1px solid #f5c6c2;
            border-radius: var(--radius-input);
            color: var(--error-color);
            font-size: 12px;
            font-weight: 500;
            padding: 10px 14px;
            margin-bottom: 16px;
        }

        /* ===========================
           EXTRAS ROW (Remember + Forgot)
        =========================== */
        .extras-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;  /* 8×3 */
            margin-top: 8px;      /* 8×1 */
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            color: var(--label-color);
            user-select: none;
        }

        .remember-label input[type="checkbox"] {
            width: 14px;
            height: 14px;
            accent-color: var(--navy);
            cursor: pointer;
        }

        .forgot-link {
            font-size: 12px;
            font-weight: 500;
            color: var(--navy);
            text-decoration: none;
            transition: color var(--transition);
        }
        .forgot-link:hover { color: var(--gold-hover); text-decoration: underline; }

        /* ===========================
           SUBMIT BUTTON
        =========================== */
        .btn-login {
            width: 100%;
            height: 48px;         /* 8×6 */
            background: var(--gold);
            color: var(--navy);
            font-family: var(--font);
            font-size: 13.5px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border: none;
            border-radius: var(--radius-btn);
            cursor: pointer;
            transition: background var(--transition), box-shadow var(--transition), transform var(--transition);
            box-shadow: 0 4px 18px var(--gold-shadow);
        }

        .btn-login:hover {
            background: var(--gold-hover);
            box-shadow: 0 6px 24px var(--gold-shadow);
            transform: translateY(-1px);
        }

        .btn-login:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px var(--gold-shadow);
        }

        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        /* ===========================
           RIGHT COLUMN — ILLUSTRATION
        =========================== */
        .illus-col {
            display: flex;
            align-items: center;
            justify-content: flex-end;   /* dorong ilustrasi ke kanan */
            /* 120px dari sisi kanan layar (kelipatan 8) */
            padding: 0 120px 120px 40px;
            position: relative;
        }

        .illus-col svg.illustration {
            width: 100%;
            max-width: 520px;    /* lebih besar dari sebelumnya (420px) */
            height: auto;
            position: relative;
            z-index: 2;
        }

        /* ===========================
           WAVE / HILL BOTTOM
           (spans full card width)
        =========================== */
        .wave-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            z-index: 1;
            line-height: 0;
        }

        .wave-bottom svg {
            display: block;
            width: 100%;
        }

        /* ===========================
           DECORATIVE LEAVES
        =========================== */
        .leaves-left {
            position: absolute;
            bottom: 70px;
            left: 20px;
            z-index: 3;
            width: 56px;
        }

        .leaves-right {
            position: absolute;
            bottom: 70px;
            right: 20px;
            z-index: 3;
            width: 56px;
        }

        /* small person decoration inside wave */
        .deco-person {
            position: absolute;
            bottom: 56px;
            left: calc(50% - 220px);
            z-index: 3;
            width: 42px;
        }

        /* ===========================
           RESPONSIVE — TABLET & MOBILE
        =========================== */
        @media (max-width: 820px) {

            /* ── Layout dasar mobile ── */
            body          { overflow: auto; height: auto; }
            .page-wrapper { height: auto; min-height: 100vh; padding: 0; }

            /* login-card: flex column biasa, TIDAK pakai overflow:hidden
               agar wave absolute bisa keluar dengan benar */
            .login-card {
                height: auto;
                min-height: 100vh;
                overflow: visible;   /* ← kunci: jangan clip wave */
                position: relative;
            }

            /* card-body: flex column agar order bekerja */
            .card-body {
                display: flex;
                flex-direction: column;
                grid-template-columns: unset;
                position: static;    /* wave absolute relatif ke .login-card */
            }

            /* ── Ilustrasi: muncul di atas, center sempurna ── */
            .illus-col {
                display: flex !important;
                order: -1;
                flex-direction: row;
                align-items: center;
                justify-content: center;
                /* padding SAMA kiri & kanan — pastikan center */
                padding: 24px 0 16px;
                width: 100%;
                box-sizing: border-box;
            }

            /* SVG ilustrasi: blok, margin auto = center absolut */
            .illus-col svg.illustration {
                display: block;
                width: 260px;        /* ukuran fixed di mobile, tidak bergantung % */
                max-width: 72vw;     /* batas relatif viewport agar tidak overflow */
                height: auto;
                margin-left: auto;
                margin-right: auto;
            }

            /* ── Form: center, 32px kiri-kanan ── */
            .form-col {
                order: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                /* padding-bottom = memberi ruang wave (130px) + jarak tombol (80px) */
                padding: 8px 32px 210px;
            }

            /* Judul & subtitle center */
            .form-title    { text-align: center; font-size: 24px; width: 100%; }
            .form-subtitle { text-align: center; margin-bottom: 20px; width: 100%; }

            /* Field, row, button full-width */
            .field-group { width: 100%; }
            .extras-row  { width: 100%; }
            .btn-login   { width: 100%; }
            .alert-error { width: 100%; }

            /* ── Wave: KEMBALI ke absolute, biarkan height auto (tidak di-override) ──
               SVG viewBox="0 0 960 160" dengan preserveAspectRatio="none" sudah
               stretch penuh. Cukup pastikan .wave-bottom punya height yang cukup. */
            .wave-bottom {
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                height: 130px;      /* tinggi wave di mobile — cukup untuk terlihat */
                overflow: hidden;   /* clip rapi, tanpa gap */
                line-height: 0;
                z-index: 1;
            }

            .wave-bottom svg {
                display: block;
                width: 100%;
                height: 100%;       /* SVG fill kontainer sepenuhnya */
                transform: none;    /* reset scaleY dari sebelumnya */
            }

            /* Daun posisi relatif ke wave 130px */
            .leaves-left  { bottom: 72px;  width: 44px; left: 16px; }
            .leaves-right { bottom: 72px;  width: 44px; right: 16px; }

            /* Deco orang kecil */
            .deco-person  { bottom: 60px;  width: 32px; }
        }

        /* ===========================
           RESPONSIVE — MOBILE KECIL (< 420px)
        =========================== */
        @media (max-width: 420px) {
            .logos-bar { padding: 16px 32px 0; gap: 16px; }
            .logo-item { width: 48px; height: 48px; }
            .form-title { font-size: 22px; }
            /* padding-bottom tetap sama */
            .form-col { padding: 8px 32px 210px; }
            /* ilustrasi sedikit lebih kecil di HP kecil */
            .illus-col svg.illustration { width: 220px; max-width: 65vw; }
        }
    </style>
</head>
<body>

<div class="page-wrapper">
    <div class="login-card">

        {{-- ========================
             LOGOS TOP
        ========================= --}}
        <div class="logos-bar">
            {{--
                Ganti src dengan path logo asli Anda.
                Contoh: <img src="{{ asset('images/logo-dinas.png') }}" alt="Logo Dinas">
                Saat ini menggunakan SVG placeholder berbentuk lambang.
            --}}
            <div class="logo-item">
                {{-- Logo Kabupaten / Dinas (kiri) --}}
                <svg class="logo-svg" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="30" cy="30" r="29" stroke="#1A1A40" stroke-width="1.5" fill="#f5f5ff"/>
                    <path d="M30 10 L34 22 H46 L36 30 L40 42 L30 34 L20 42 L24 30 L14 22 H26 Z" fill="#1A1A40" opacity="0.15"/>
                    <circle cx="30" cy="30" r="10" fill="#1A1A40" opacity="0.12"/>
                    <text x="30" y="34" text-anchor="middle" font-size="9" font-weight="700" fill="#1A1A40" font-family="Poppins,sans-serif">KAB</text>
                </svg>
            </div>
            <div class="logo-item">
                {{-- Logo Kemendikbud / Sekolah (kanan) --}}
                <svg class="logo-svg" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="30" cy="30" r="29" stroke="#1A1A40" stroke-width="1.5" fill="#f5f5ff"/>
                    <rect x="18" y="20" width="24" height="20" rx="2" fill="#1A1A40" opacity="0.12"/>
                    <rect x="22" y="16" width="16" height="6" rx="1" fill="#1A1A40" opacity="0.20"/>
                    <path d="M24 40 L24 34 Q30 30 36 34 L36 40" fill="#1A1A40" opacity="0.15"/>
                    <text x="30" y="46" text-anchor="middle" font-size="8" font-weight="700" fill="#1A1A40" font-family="Poppins,sans-serif">SDN</text>
                </svg>
            </div>
        </div>

        {{-- ========================
             CARD BODY
        ========================= --}}
        <div class="card-body">

            {{-- ---- LEFT: FORM ---- --}}
            <div class="form-col">

                <h1 class="form-title">LOGIN</h1>
                <p class="form-subtitle">SD Negeri 2 BENGKAK</p>

                {{-- Session error (Laravel) --}}
                @if (session('status'))
                    <div class="alert-error">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                    @csrf

                    {{-- USERNAME --}}
                    <div class="field-group">
                        <label class="field-label" for="username">
                            Username<span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                autocomplete="username"
                                autofocus
                                class="{{ $errors->has('username') ? 'is-invalid' : '' }}"
                                required
                            >
                        </div>
                        @error('username')
                            <div class="field-error" style="display:block;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div class="field-group">
                        <label class="field-label" for="password">
                            Password<span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                                required
                            >
                            <button type="button" class="toggle-pwd" id="togglePwd" aria-label="Tampilkan/Sembunyikan password">
                                {{-- Eye icon (show) --}}
                                <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                {{-- Eye-off icon (hide) --}}
                                <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error" style="display:block;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- REMEMBER + FORGOT --}}
                    <div class="extras-row">
                        <label class="remember-label">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            Ingat Saya
                        </label>
                        @if (Route::has('password.request'))
                            <a class="forgot-link" href="{{ route('password.request') }}">Forget Password?</a>
                        @else
                            <a class="forgot-link" href="#">Forget Password?</a>
                        @endif
                    </div>

                    {{-- SUBMIT --}}
                    <button type="submit" class="btn-login" id="btnLogin">
                        LOGIN
                    </button>

                </form>
            </div><!-- /form-col -->

            {{-- ---- RIGHT: ILLUSTRATION ---- --}}
            <div class="illus-col">
                {{--
                    Ilustrasi karakter perempuan mengetuk pintu/layar.
                    Direproduksi sebagai inline SVG agar tidak butuh file eksternal.
                --}}
                <svg class="illustration" viewBox="0 0 400 340" fill="none" xmlns="http://www.w3.org/2000/svg">

                    <!-- Lingkaran abu background -->
                    <circle cx="230" cy="155" r="115" fill="#EEEEF5"/>

                    <!-- === LAYAR / MONITOR === -->
                    <rect x="285" y="68" width="82" height="106" rx="6" fill="#F5C518"/>
                    <rect x="291" y="75" width="70" height="85" rx="4" fill="#1A1A40"/>
                    <!-- layar konten -->
                    <rect x="297" y="81" width="58" height="12" rx="2" fill="#2e2e6e"/>
                    <rect x="297" y="97" width="40" height="6" rx="2" fill="#2e2e6e"/>
                    <rect x="297" y="107" width="50" height="6" rx="2" fill="#2e2e6e"/>
                    <rect x="297" y="117" width="35" height="6" rx="2" fill="#2e2e6e"/>
                    <rect x="297" y="127" width="58" height="8" rx="2" fill="#F5C518" opacity="0.85"/>
                    <!-- kaki monitor -->
                    <rect x="318" y="174" width="12" height="10" rx="2" fill="#F5C518"/>
                    <rect x="308" y="183" width="32" height="5" rx="2" fill="#F5C518"/>

                    <!-- === KARAKTER PEREMPUAN === -->
                    <!-- Kepala -->
                    <circle cx="190" cy="108" r="20" fill="#FFB8A0"/>
                    <!-- Rambut -->
                    <path d="M170 102 Q175 82 190 85 Q210 80 212 102 Q205 90 190 92 Q175 90 170 102Z" fill="#1A1A40"/>
                    <!-- Badan / baju kuning -->
                    <path d="M168 155 Q168 128 190 126 Q212 128 212 155 L216 200 H164 Z" fill="#F5C518"/>
                    <!-- kerah -->
                    <path d="M183 126 L190 136 L197 126" fill="#FFB8A0"/>
                    <!-- Celana / rok navy -->
                    <rect x="166" y="196" width="48" height="36" rx="4" fill="#1A1A40"/>
                    <!-- kaki kiri -->
                    <rect x="170" y="228" width="16" height="38" rx="6" fill="#FFB8A0"/>
                    <!-- kaki kanan (terangkat, melangkah) -->
                    <path d="M196 232 Q208 220 220 230 L218 266 Q208 262 196 266Z" fill="#FFB8A0"/>
                    <!-- Sepatu kiri -->
                    <ellipse cx="178" cy="267" rx="12" ry="6" fill="#1A1A40"/>
                    <!-- Sepatu kanan -->
                    <ellipse cx="215" cy="268" rx="11" ry="5" fill="#1A1A40"/>

                    <!-- Tangan kiri (menjulur ke monitor/pintu) -->
                    <path d="M212 145 Q245 130 278 118" stroke="#FFB8A0" stroke-width="13" stroke-linecap="round" fill="none"/>
                    <!-- Jari/tangan di layar -->
                    <circle cx="280" cy="117" r="8" fill="#FFB8A0"/>

                    <!-- Tangan kanan (ke bawah/samping) -->
                    <path d="M168 148 Q155 160 148 178" stroke="#FFB8A0" stroke-width="12" stroke-linecap="round" fill="none"/>

                    <!-- === BINTANG / SPARKLE === -->
                    <path d="M150 85 L152 79 L154 85 L160 87 L154 89 L152 95 L150 89 L144 87Z" fill="#F5C518" opacity="0.85"/>
                    <path d="M320 60 L321.5 55 L323 60 L328 61.5 L323 63 L321.5 68 L320 63 L315 61.5Z" fill="#1A1A40" opacity="0.35"/>
                    <circle cx="148" cy="115" r="3" fill="#F5C518" opacity="0.6"/>
                    <circle cx="330" cy="90" r="2.5" fill="#1A1A40" opacity="0.25"/>
                    <circle cx="160" cy="68" r="2" fill="#F5C518" opacity="0.5"/>

                </svg>
            </div><!-- /illus-col -->

        </div><!-- /card-body -->

        {{-- ========================
             WAVE BOTTOM (full width)
        ========================= --}}
        <div class="wave-bottom">
            <svg viewBox="0 0 960 160" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,100 Q160,40 320,90 Q480,140 640,80 Q800,20 960,70 L960,160 L0,160 Z" fill="#1A1A40"/>
            </svg>
        </div>

        {{-- Dekorasi daun kiri --}}
        <div class="leaves-left">
            <svg viewBox="0 0 56 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M28 72 Q10 50 14 30 Q18 10 28 6 Q22 28 28 72Z" fill="#2A5C4E"/>
                <path d="M28 72 Q4 55 8 38 Q12 20 28 16 Q18 38 28 72Z" fill="#1D3D30" opacity="0.7"/>
                <path d="M28 72 Q45 55 40 36 Q35 18 28 14 Q34 36 28 72Z" fill="#2A5C4E" opacity="0.85"/>
                <path d="M28 72 Q50 58 48 42 Q46 26 28 22 Q38 44 28 72Z" fill="#1D3D30" opacity="0.55"/>
            </svg>
        </div>

        {{-- Dekorasi daun kanan --}}
        <div class="leaves-right">
            <svg viewBox="0 0 56 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M28 72 Q46 50 42 30 Q38 10 28 6 Q34 28 28 72Z" fill="#2A5C4E"/>
                <path d="M28 72 Q52 55 48 38 Q44 20 28 16 Q38 38 28 72Z" fill="#1D3D30" opacity="0.7"/>
                <path d="M28 72 Q11 55 16 36 Q21 18 28 14 Q22 36 28 72Z" fill="#2A5C4E" opacity="0.85"/>
                <path d="M28 72 Q6 58 8 42 Q10 26 28 22 Q18 44 28 72Z" fill="#1D3D30" opacity="0.55"/>
            </svg>
        </div>

        {{-- Dekorasi orang kecil di wave --}}
        <div class="deco-person">
            <svg viewBox="0 0 42 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="21" cy="10" r="8" fill="#FFB8A0"/>
                <path d="M12 14 Q14 10 21 11 Q28 10 30 14 Q26 10 21 12 Q16 10 12 14Z" fill="#1A1A40"/>
                <path d="M12 28 Q12 18 21 17 Q30 18 30 28 L32 44 H10 Z" fill="#F5C518"/>
                <rect x="11" y="42" width="20" height="14" rx="3" fill="#1A1A40"/>
            </svg>
        </div>

    </div><!-- /login-card -->
</div><!-- /page-wrapper -->

<script>
    // ========================
    // Toggle show/hide password
    // ========================
    const toggleBtn = document.getElementById('togglePwd');
    const pwdInput  = document.getElementById('password');
    const eyeOpen   = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            const isPassword = pwdInput.type === 'password';
            pwdInput.type    = isPassword ? 'text' : 'password';
            eyeOpen.style.display   = isPassword ? 'none'  : 'block';
            eyeClosed.style.display = isPassword ? 'block' : 'none';
        });
    }

    // ========================
    // Disable button on submit
    // ========================
    const loginForm = document.getElementById('loginForm');
    const btnLogin  = document.getElementById('btnLogin');

    if (loginForm) {
        loginForm.addEventListener('submit', function () {
            btnLogin.disabled    = true;
            btnLogin.textContent = 'Memproses...';
        });
    }
</script>

</body>
</html>