<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Kepala Sekolah – SIMAPIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --navy:   #080A3C;
            --gold:   #F5C518;
            --white:  #ffffff;
            --gray:   #F2F2F7;
            --label:  #1A1A40;
            --sub:    #6B7280;
            --font:   'Poppins', sans-serif;
            --accent: #F59E0B;
        }
        html, body { font-family: var(--font); background: var(--gray); min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: 240px; height: 100vh;
            background: var(--navy);
            display: flex; flex-direction: column;
            z-index: 100;
            box-shadow: 4px 0 20px rgba(8,10,60,0.15);
        }
        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-brand img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        .sidebar-brand span { font-size: 13px; font-weight: 700; color: var(--white); line-height: 1.3; }

        .sidebar-user {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 10px;
        }
        .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--gold); color: var(--navy);
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; flex-shrink: 0;
        }
        .user-info .name { font-size: 12.5px; font-weight: 600; color: var(--white); }
        .user-info .role-badge {
            display: inline-block; font-size: 10px; font-weight: 600;
            background: rgba(245,158,11,0.2); color: #F59E0B;
            padding: 1px 8px; border-radius: 20px; margin-top: 2px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-label { font-size: 10px; font-weight: 600; color: rgba(255,255,255,0.35); text-transform: uppercase; letter-spacing: 1px; padding: 8px 8px 4px; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 8px; margin-bottom: 2px;
            color: rgba(255,255,255,0.65); font-size: 13px; font-weight: 500;
            text-decoration: none; cursor: pointer; border: none; background: none;
            width: 100%; text-align: left;
            transition: background 0.2s, color 0.2s;
        }
        .nav-item:hover { background: rgba(255,255,255,0.08); color: var(--white); }
        .nav-item.active { background: var(--gold); color: var(--navy); font-weight: 600; }
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }

        .sidebar-footer { padding: 16px 12px; border-top: 1px solid rgba(255,255,255,0.08); }
        .logout-btn {
            display: flex; align-items: center; gap: 10px;
            width: 100%; padding: 10px 12px; border-radius: 8px;
            color: rgba(255,255,255,0.65); font-size: 13px; font-weight: 500;
            background: none; border: none; cursor: pointer;
            font-family: var(--font);
            transition: background 0.2s, color 0.2s;
        }
        .logout-btn:hover { background: rgba(239,68,68,0.15); color: #fca5a5; }
        .logout-btn svg { width: 18px; height: 18px; flex-shrink: 0; }

        /* MAIN */
        .main-area { margin-left: 240px; min-height: 100vh; }

        /* TOPBAR */
        .topbar {
            background: var(--white); padding: 16px 32px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 1px 8px rgba(8,10,60,0.07);
            position: sticky; top: 0; z-index: 50;
        }
        .topbar h1 { font-size: 18px; font-weight: 700; color: var(--label); }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-date { font-size: 12px; color: var(--sub); }

        /* CONTENT */
        .content { padding: 32px; }

        /* WELCOME CARD */
        .welcome-card {
            background: linear-gradient(135deg, var(--navy) 0%, #1a1d6e 100%);
            border-radius: 16px; padding: 32px;
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 32px; position: relative; overflow: hidden;
        }
        .welcome-card::before {
            content: ''; position: absolute; top: -40px; right: -40px;
            width: 200px; height: 200px; border-radius: 50%;
            background: rgba(245,197,24,0.08);
        }
        .welcome-card::after {
            content: ''; position: absolute; bottom: -60px; right: 80px;
            width: 150px; height: 150px; border-radius: 50%;
            background: rgba(245,197,24,0.05);
        }
        .welcome-text h2 { font-size: 22px; font-weight: 700; color: var(--white); margin-bottom: 8px; }
        .welcome-text p  { font-size: 13.5px; color: rgba(255,255,255,0.65); line-height: 1.6; }
        .welcome-badge {
            background: var(--gold); color: var(--navy);
            font-size: 11px; font-weight: 700; letter-spacing: 0.8px;
            text-transform: uppercase; padding: 4px 14px; border-radius: 20px;
            display: inline-block; margin-bottom: 12px;
        }
        .welcome-icon {
            font-size: 64px; opacity: 0.85;
            position: relative; z-index: 1; flex-shrink: 0;
        }

        /* STATS GRID */
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px; margin-bottom: 32px;
        }
        .stat-card {
            background: var(--white); border-radius: 12px;
            padding: 24px; display: flex; align-items: center; gap: 16px;
            box-shadow: 0 2px 12px rgba(8,10,60,0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(8,10,60,0.1); }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; flex-shrink: 0;
        }
        .stat-info .value { font-size: 24px; font-weight: 800; color: var(--label); line-height: 1; }
        .stat-info .label { font-size: 12px; font-weight: 500; color: var(--sub); margin-top: 4px; }

        /* INFO BOX */
        .info-box {
            background: var(--white); border-radius: 12px; padding: 24px;
            box-shadow: 0 2px 12px rgba(8,10,60,0.06); margin-bottom: 24px;
        }
        .info-box h3 { font-size: 15px; font-weight: 700; color: var(--label); margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1.5px solid var(--gray); }

        .info-row { display: flex; padding: 10px 0; border-bottom: 1px solid var(--gray); gap: 16px; }
        .info-row:last-child { border-bottom: none; }
        .info-key { font-size: 12.5px; color: var(--sub); font-weight: 500; width: 140px; flex-shrink: 0; }
        .info-val { font-size: 12.5px; color: var(--label); font-weight: 600; }

        /* TEST BADGE */
        .test-notice {
            background: #fff7ed; border: 1.5px solid #fed7aa; border-radius: 10px;
            padding: 16px 20px; display: flex; align-items: center; gap: 12px; margin-bottom: 24px;
        }
        .test-notice svg { width: 20px; height: 20px; color: #f59e0b; flex-shrink: 0; }
        .test-notice p { font-size: 12.5px; color: #92400e; font-weight: 500; line-height: 1.5; }

        /* MOBILE */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-area { margin-left: 0; }
            .topbar { padding: 12px 20px; }
            .content { padding: 20px; }
            .welcome-icon { display: none; }
        }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<div class="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('images/logo-sd.png') }}" alt="Logo">
        <span>SIMAPIS<br><small style="font-weight:400;opacity:.7">SD Negeri 2 Bengkak</small></span>
    </div>

    <div class="sidebar-user">
        <div class="avatar">{{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}</div>
        <div class="user-info">
            <div class="name">{{ Auth::user()->nama }}</div>
            <span class="role-badge">{{ ucfirst(Auth::user()->role) }}</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Menu</div>

        <a class="nav-item active" href="#">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Beranda
        </a>

        @if(Auth::user()->role === 'admin')
        <a class="nav-item" href="{{ route('users.index') }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Kelola Akun
        </a>
        @endif

        <a class="nav-item" href="{{ route('prestasi.index') }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
            Prestasi
        </a>

        <a class="nav-item" href="{{ route('ijazah.index') }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Ijazah
        </a>

        <a class="nav-item" href="{{ route('rapor.index') }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Rapor
        </a>

        @if(Auth::user()->role === 'kepala sekolah')
        <div class="nav-label" style="margin-top:8px;">Monitoring</div>
        <a class="nav-item" href="{{ route('monitoring.prestasi') }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
            Grafik Prestasi
        </a>
        <a class="nav-item" href="{{ route('monitoring.nilai') }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            Grafik Nilai
        </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Logout
            </button>
        </form>
    </div>
</div>

{{-- MAIN AREA --}}
<div class="main-area">

    {{-- TOPBAR --}}
    <div class="topbar">
        <h1>Beranda Kepala Sekolah</h1>
        <div class="topbar-right">
            <span class="topbar-date" id="currentDate"></span>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="content">

        {{-- Test notice --}}
        <div class="test-notice">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p>Halaman ini adalah <strong>halaman uji autentikasi & otorisasi</strong>. Anda berhasil login sebagai <strong>{{ Auth::user()->role }}</strong> dan diarahkan ke beranda yang sesuai. Pengembangan fitur lebih lanjut dapat dilakukan setelah autentikasi dikonfirmasi berjalan.</p>
        </div>

        {{-- Welcome card --}}
        <div class="welcome-card">
            <div class="welcome-text">
                <span class="welcome-badge">Kepala Sekolah</span>
                <h2>Selamat Datang, {{ Auth::user()->nama }}! 👋</h2>
                <p>Anda berhasil masuk ke <strong>SIMAPIS</strong> — Sistem Informasi Manajemen<br>Arsip Prestasi dan Ijazah Siswa SD Negeri 2 Bengkak.</p>
            </div>
            <div class="welcome-icon">🏫</div>
        </div>

        {{-- Stats --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background:#EEF2FF;">📋</div>
                <div class="stat-info">
                    <div class="value">—</div>
                    <div class="label">Total Prestasi</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#FFF7ED;">📄</div>
                <div class="stat-info">
                    <div class="value">—</div>
                    <div class="label">Total Ijazah</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#F0FDF4;">📊</div>
                <div class="stat-info">
                    <div class="value">—</div>
                    <div class="label">Total Rapor</div>
                </div>
            </div>
            @if(Auth::user()->role === 'admin')
            <div class="stat-card">
                <div class="stat-icon" style="background:#FEF9C3;">👥</div>
                <div class="stat-info">
                    <div class="value">—</div>
                    <div class="label">Total Pengguna</div>
                </div>
            </div>
            @endif
        </div>

        {{-- Info akun --}}
        <div class="info-box">
            <h3>Informasi Akun Anda</h3>
            <div class="info-row">
                <span class="info-key">Nama Lengkap</span>
                <span class="info-val">{{ Auth::user()->nama }}</span>
            </div>
            <div class="info-row">
                <span class="info-key">Nomor Identitas</span>
                <span class="info-val">{{ Auth::user()->nomor_identitas }}</span>
            </div>
            <div class="info-row">
                <span class="info-key">Email</span>
                <span class="info-val">{{ Auth::user()->email }}</span>
            </div>
            <div class="info-row">
                <span class="info-key">Role</span>
                <span class="info-val">{{ ucfirst(Auth::user()->role) }}</span>
            </div>
            <div class="info-row">
                <span class="info-key">Jenis Kelamin</span>
                <span class="info-val">{{ Auth::user()->jenis_kelamin }}</span>
            </div>
            <div class="info-row">
                <span class="info-key">Login terakhir</span>
                <span class="info-val">{{ now()->format('d M Y, H:i') }} WIB</span>
            </div>
        </div>

    </div>
</div>

<script>
    // Tampilkan tanggal hari ini di topbar
    const dateEl = document.getElementById('currentDate');
    if (dateEl) {
        const now = new Date();
        dateEl.textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
        });
    }
</script>
</body>
</html>