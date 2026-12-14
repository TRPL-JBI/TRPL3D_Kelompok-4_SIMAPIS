<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Mata Pelajaran - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="overlay" id="ov"></div>
@include('partials.sidebar-dispatcher')
<div class="main">
    <header class="tb">
        <div class="tb-L">
            <button class="hbg" id="hbg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <img src="{{ asset('images/logo-sd.webp') }}" alt="">
            <span class="tb-sem">Kelola Mapel</span>
        </div>
        <div class="tb-av">
            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
        </div>
    </header>

    <main class="pc">
        @if(session('status'))
        <div class="status-toast">{{ session('status') }}</div>
        @endif
        <div class="header">
            <div class="header-left">
                <h1>Data Mata Pelajaran</h1>
            </div>
            <a href="{{ route('mata-pelajaran.create') }}" class="btn btn-add">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah Mapel
            </a>
        </div>

        <form method="GET" action="{{ route('mata-pelajaran.index') }}" class="form-search" style="margin-bottom:16px;">
            <select name="kelas" class="form-select" style="max-width:250px;" onchange="this.form.submit()">
                <option value="">-- Semua Kelas --</option>
                @foreach($kelasList as $k)
                    <option value="{{ $k }}" {{ request('kelas') == $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </form>

        @if(! request('kelas'))
            <div class="status-toast" style="background:#FEF3C7;color:#92400E;margin-bottom:16px;">
                Mapel yang dipakai bersama semua kelas bisa disesuaikan per kelas (pada pilihan dropdown diatas), lalu hapus mapel itu hanya pada kelas yang berbeda. Menghapus mapel juga menghapus nilai siswa untuk mapel tersebut di kelas itu.
            </div>
        @endif

        <div class="card-table">
            <table>
                <thead><tr><th>No</th><th>Kode</th><th>Nama Mapel</th><th>Kelas</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($mapels as $i => $m)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $m->kode ?? '-' }}</td>
                    <td><strong>{{ $m->nama_mapel }}</strong></td>
                    <td>{{ $m->kelas }}</td>
                    <td>
                        @if($m->is_aktif)
                            <span class="badge badge-active">Aktif</span>
                        @else
                            <span class="badge badge-inactive">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('mata-pelajaran.toggle', $m->id) }}" class="btn-sm {{ $m->is_aktif ? 'btn-wali' : 'btn-edit' }}">{{ $m->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}</a>
                            <a href="{{ route('mata-pelajaran.edit', $m->id) }}" class="btn-sm btn-edit"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</a>
                            <form action="{{ route('mata-pelajaran.destroy', $m->id) }}" method="POST" class="form-delete" style="display:inline;">@csrf @method('DELETE')<input type="hidden" class="delete-label" value="Hapus mapel {{ $m->nama_mapel }} kelas {{ $m->kelas }}? Semua nilai siswa untuk mapel ini di kelas {{ $m->kelas }} juga akan terhapus."><button type="submit" class="btn-sm btn-delete"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Hapus</button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="empty">Belum ada mata pelajaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>document.querySelectorAll('.form-delete').forEach(function(f){f.addEventListener('submit',function(e){if(!confirm(this.querySelector('.delete-label').value))e.preventDefault()})})</script>
</body>
</html>