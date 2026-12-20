<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Tambah Admin - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .header{display:flex;align-items:center;gap:16px;margin-bottom:24px;}
        .header a{background:var(--gold);color:var(--navy);width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;text-decoration:none;box-shadow:0 2px 6px rgba(8,10,60,.15);transition:transform .2s;}
        .header a:hover{transform:scale(1.05);}
        .header a svg{width:18px;height:18px;}
        .card-form{background:var(--w);border-radius:12px;padding:32px;box-shadow:var(--sh);max-width:650px;}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;}
        .form-input,.form-select{background:#F8FAFC;}
        .form-select{appearance:none;background:#F8FAFC url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23080A3C'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") no-repeat right 14px center;background-size:16px;cursor:pointer;}
        .form-actions{margin-top:28px;}
        .btn-submit{background:#1D4ED8;}
        .roles-group{grid-column:span 2;}
        .roles-check{display:flex;flex-wrap:wrap;gap:10px 18px;}
        .roles-check-item{display:inline-flex;align-items:center;gap:6px;font-size:14px;color:var(--navy);cursor:pointer;}
        .form-hint{font-size:12.5px;color:var(--sub);margin-top:6px;}
        @media(max-width:900px){
            .form-grid{grid-template-columns:1fr;}
        }
    </style>
</head>
    <body>
        <div class="overlay" id="ov">

        </div>
        @include('partials.sidebar-dispatcher')
        <div class="main">
            <header class="tb">
                <div class="tb-L">
                    <button class="hbg" id="hbg" aria-label="Menu">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <img src="{{ asset('images/logo-sd.png') }}" alt="">
                    <span class="tb-sem">
                        Tambah Admin
                    </span>
                </div>
                <div class="tb-av">
                    {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
                </div>
            </header>

            <main class="pc">
                <div class="header">
                    <a href="{{ route('users.index', ['role' => 'admin']) }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <h1>
                        Tambah Admin
                    </h1>
                </div>

                <div class="card-form">
                    <div class="form-title">
                        Data Akun Admin
                    </div>
                    <div class="form-desc">
                        Lengkapi data identitas admin operator sistem.
                    </div>

                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="role" value="admin">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">
                                    Username
                                </label>
                                <input type="text" name="nomor_identitas" class="form-input" value="{{ old('nomor_identitas') }}" required>
                                @error('nomor_identitas')
                                <span class="form-error">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Nama Lengkap
                                </label>
                                <input type="text" name="nama" class="form-input" value="{{ old('nama') }}" required>
                                @error('nama')
                                <span class="form-error">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>
            
                            <div class="form-group">
                                <label class="form-label">
                                    Email
                                </label>
                                <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
                                @error('email')
                                <span class="form-error">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Password
                                </label>
                                <input type="password" name="password" class="form-input" required>
                                @error('password')
                                <span class="form-error">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Tempat Lahir
                                </label>
                                <input type="text" name="tempat_lahir" class="form-input" value="{{ old('tempat_lahir') }}" required>
                                @error('tempat_lahir')
                                <span class="form-error">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Tanggal Lahir
                                </label>
                                <input type="date" name="tanggal_lahir" class="form-input" value="{{ old('tanggal_lahir') }}" required>
                                @error('tanggal_lahir')
                                <span class="form-error">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Agama
                                </label>
                                <select name="agama" class="form-select" required>
                                    <option value="">
                                        -- Pilih --
                                    </option>
                                    @foreach(['Islam','Kristen','Katolik','Hindu','Budha','Konghucu'] as $a)
                                    <option value="{{ $a }}" {{ old('agama') == $a ? 'selected' : '' }}>
                                        {{ $a }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('agama')
                                <span class="form-error">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Jenis Kelamin
                                </label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="">
                                        -- Pilih --
                                    </option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                                        Laki-laki
                                    </option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                                        Perempuan
                                    </option>
                                </select>
                                @error('jenis_kelamin')
                                <span class="form-error">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <a href="{{ route('users.index', ['role' => 'admin']) }}" class="btn-cancel">
                                Batal
                            </a>
                            <button type="submit" class="btn-submit">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </body>
</html>
