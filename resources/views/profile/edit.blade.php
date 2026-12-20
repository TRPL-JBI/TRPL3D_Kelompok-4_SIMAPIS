<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Profil - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .profil-wrap{display:flex;flex-direction:column;gap:24px;}
        .pcard{background:var(--w);border-radius:var(--r);box-shadow:var(--sh);overflow:hidden;}
        .pcard-body{display:flex;align-items:flex-start;gap:32px;padding:32px;}
        .p-ava-box{width:80px;height:80px;border-radius:50%;background:var(--navy);display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;color:var(--gold);flex-shrink:0;}
        .info-list{flex:1;display:flex;flex-direction:column;gap:0;}
        .info-row{display:flex;align-items:baseline;padding:8px 0;border-bottom:1px solid var(--pbg);}
        .info-row:last-child{border-bottom:none;}
        .info-key{font-size:13px;font-weight:700;color:var(--label-c);min-width:150px;flex-shrink:0;}
        .info-sep{font-size:13px;font-weight:700;color:var(--label-c);margin:0 8px;flex-shrink:0;}
        .info-val{font-size:13px;font-weight:500;color:var(--label-c);}
        .form-card{background:var(--w);border-radius:var(--r);box-shadow:var(--sh);padding:28px;max-width:640px;}
        .form-card-title{font-size:15px;font-weight:700;color:var(--navy);margin-bottom:4px;}
        .form-card-desc{font-size:12px;color:var(--sub);margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--tb-c);}
        .form-card .form-group{margin-bottom:16px;}
        .form-card .form-actions{margin-top:20px;padding-top:16px;border-top:1px solid var(--tb-c);}
        .form-card.form-card--danger .form-card-title{color:var(--red);}
        .alert-success{background:#D1FAE5;color:#065F46;padding:12px 16px;border-radius:8px;font-size:13px;font-weight:600;margin-bottom:20px;}
        @media(max-width:900px){
            .pcard-body{flex-direction:column;align-items:center;gap:20px;padding:24px;}
            .info-key{min-width:120px;}
            .form-card{padding:20px;}
        }
    </style>
</head>
<body>

@php
    $user    = Auth::user();
    $role    = $user->role;
    $inisial = strtoupper(substr($user->nama,0,1));
    $dashRoute = match($role) {
        'admin'          => route('admin.dashboard'),
        'guru'           => route('guru.dashboard'),
        'siswa'          => route('siswa.dashboard'),
        'kepala sekolah' => route('kepsek.dashboard'),
        default          => '#',
    };
@endphp

<div class="overlay" id="ov"></div>

@include('partials.sidebar-dispatcher')

<div class="main">
    <header class="tb">
        <div class="tb-L">
            <button class="hbg" id="hbg" aria-label="Menu"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <img src="{{ asset('images/logo-sd.png') }}" alt="">
            <span class="tb-sem">{{ $headerTahunAjaran }}</span>
        </div>
        <div class="tb-av">{{ strtoupper(substr($user->nama,0,1)) }}</div>
    </header>

    <main class="pc">
        <h1 class="pg-title">Profil Saya</h1>

        @if(session('status') === 'profile-updated' || session('status') === 'password-updated')
            <div class="alert-success">Data berhasil disimpan.</div>
        @endif

        {{-- ── INFO CARD (read-only) ── --}}
        <div class="profil-wrap">
            <div class="pcard">
                <div class="pcard-body">
                    <div class="p-ava-box">{{ $inisial }}</div>
                    <div class="info-list">
                        <div class="info-row">
                            <span class="info-key">{{ $role === 'guru' || $role === 'kepala sekolah' ? 'NIP' : ($role === 'siswa' ? 'NISN' : 'Nomor Identitas') }}</span>
                            <span class="info-sep">:</span>
                            <span class="info-val">{{ $user->nomor_identitas }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">Nama</span>
                            <span class="info-sep">:</span>
                            <span class="info-val">{{ $user->nama }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">Email</span>
                            <span class="info-sep">:</span>
                            <span class="info-val">{{ $user->email }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">Role</span>
                            <span class="info-sep">:</span>
                            <span class="info-val">{{ ucfirst($role) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">Status</span>
                            <span class="info-sep">:</span>
                            <span class="info-val" style="color:var(--green);font-weight:700;">Aktif</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">No. Telepon</span>
                            <span class="info-sep">:</span>
                            <span class="info-val">{{ $user->no_telepon ?? '-' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">Alamat</span>
                            <span class="info-sep">:</span>
                            <span class="info-val">{{ $user->alamat ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── FORM: UPDATE INFORMASI PROFIL ── --}}
            <div class="form-card">
                <div class="form-card-title">Informasi Profil</div>
                <div class="form-card-desc">Perbarui data diri akun Anda (agama, no. telepon, alamat).</div>

                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="form-group">
                        <label class="form-label" for="agama">Agama</label>
                        <select class="form-select" id="agama" name="agama">
                            <option value="">— Pilih —</option>
                            <option value="Islam" @if(old('agama', $user->agama) === 'Islam') selected @endif>Islam</option>
                            <option value="Kristen" @if(old('agama', $user->agama) === 'Kristen') selected @endif>Kristen</option>
                            <option value="Katolik" @if(old('agama', $user->agama) === 'Katolik') selected @endif>Katolik</option>
                            <option value="Hindu" @if(old('agama', $user->agama) === 'Hindu') selected @endif>Hindu</option>
                            <option value="Buddha" @if(old('agama', $user->agama) === 'Buddha') selected @endif>Buddha</option>
                            <option value="Konghucu" @if(old('agama', $user->agama) === 'Konghucu') selected @endif>Konghucu</option>
                        </select>
                        @error('agama')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="no_telepon">No. Telepon/HP</label>
                        <input type="text" class="form-input" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}" placeholder="08xxxxxxxxxx">
                        @error('no_telepon')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="alamat">Alamat</label>
                        <textarea class="form-input" id="alamat" name="alamat" rows="3" placeholder="Jl. ...">{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save">Simpan</button>
                    </div>
                </form>
            </div>

            {{-- ── FORM: UPDATE PASSWORD ── --}}
            <div class="form-card">
                <div class="form-card-title">Ubah Password</div>
                <div class="form-card-desc">Pastikan akun Anda menggunakan password yang kuat.</div>

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="form-group">
                        <label class="form-label" for="current_password">Password Saat Ini</label>
                        <input type="password" class="form-input" id="current_password" name="current_password" required autocomplete="current-password">
                        @error('current_password', 'updatePassword')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password Baru</label>
                        <input type="password" class="form-input" id="password" name="password" required autocomplete="new-password">
                        @error('password', 'updatePassword')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" class="form-input" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                        @error('password_confirmation', 'updatePassword')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save">Simpan</button>
                    </div>
                </form>
            </div>


        </div>
    </main>
</div>


</body>
</html>
