<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Kelola Guru – SIMAPIS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
.role-tabs{display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap;}
.role-tab{background:var(--w);border:1px solid var(--bd);padding:8px 18px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:600;color:var(--sub);transition:all .2s;}
.role-tab:hover{border-color:var(--navy);color:var(--navy);}
.role-tab.act{background:var(--navy);border-color:var(--navy);color:var(--w);}
</style>
</head>
<body>
<div class="overlay" id="ov"></div>

@include('partials.sidebar-dispatcher')

<div class="main">
    <header class="tb">
        <div class="tb-L">
            <button class="hbg" id="hbg" aria-label="Menu"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <img src="{{ asset('images/logo-sd.png') }}" alt="">
            <span class="tb-sem">Kelola Akun</span>
        </div>
        <div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>
    </header>

    <main class="pc">
        @if(session('status'))
        <div class="status-toast">{{ session('status') }}</div>
        @endif

        <div class="header">
            <div class="header-left"><h1>Data Guru</h1></div>
            <a href="{{ route('users.create', ['role' => 'guru']) }}" class="btn-add">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Tambah Guru
            </a>
        </div>

        <div class="role-tabs">
            <a href="{{ route('users.index', ['role' => 'admin']) }}" class="role-tab">Admin</a>
            <a href="{{ route('users.index', ['role' => 'guru']) }}" class="role-tab act">Guru</a>
            <a href="{{ route('users.index', ['role' => 'siswa']) }}" class="role-tab">Siswa</a>
            <a href="{{ route('users.index', ['role' => 'kepsek']) }}" class="role-tab">Kepala Sekolah</a>
        </div>

        <div class="card-table">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $user)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $user->nomor_identitas }}</strong></td>
                        <td>{{ $user->nama }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akun guru {{ $user->nama }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="empty">Belum ada data guru</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>


</body>
</html>