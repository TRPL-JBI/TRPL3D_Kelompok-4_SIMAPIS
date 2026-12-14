<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Template Rapor - SIMAPIS</title>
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
            <span class="tb-sem">Kelola Template Rapor</span>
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
                <h1>Data Template Rapor</h1>
            </div>
            <a href="{{ route('template-rapor.create') }}" class="btn btn-add">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah Template
            </a>
        </div>
        <div class="card-table">
            <table>
                <thead><tr><th>No</th><th>Nama Sekolah</th><th>Logo</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($templates as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $t->nama_sekolah }}</td>
                    <td>
                        @if($t->logo_path || $t->logo_tut_wuri_path)
                            <div style="display:flex;align-items:center;gap:6px;">
                                @if($t->logo_tut_wuri_path)
                                    <img src="{{ asset('storage/' . $t->logo_tut_wuri_path) }}" alt="Logo Tut Wuri" style="width:40px;height:40px;border-radius:50%;object-fit:cover;" title="Logo Tut Wuri Handayani">
                                @else
                                    <img src="{{ asset('images/tut-wuri-handayani.png') }}" alt="Logo Tut Wuri" style="width:40px;height:40px;border-radius:50%;object-fit:cover;" title="Logo Tut Wuri Handayani (bawaan)">
                                @endif
                                @if($t->logo_path)
                                    <img src="{{ asset('storage/' . $t->logo_path) }}" alt="Logo {{ $t->nama_sekolah }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;" title="Logo Sekolah">
                                @endif
                            </div>
                        @else
                            <span style="color:var(--sub);font-size:12px;">-</span>
                        @endif
                    </td>
<td>
                        @if($t->is_aktif)
                            <span style="display:inline-block;padding:3px 10px;border-radius:999px;background:#DCFCE7;color:#166534;font-size:12px;font-weight:600;">Dipakai</span>
                        @else
                            <span style="display:inline-block;padding:3px 10px;border-radius:999px;background:#F1F5F9;color:#475569;font-size:12px;font-weight:600;">Cadangan</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            @unless($t->is_aktif)
                                <form action="{{ route('template-rapor.aktifkan', $t->id) }}" method="POST" style="display:inline;">@csrf<button type="submit" class="btn-sm btn-edit">Jadikan Aktif</button></form>
                            @endunless
                            <a href="{{ route('template-rapor.edit', $t->id) }}" class="btn-sm btn-edit"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</a>
                            <form action="{{ route('template-rapor.destroy', $t->id) }}" method="POST" class="form-delete" style="display:inline;">@csrf @method('DELETE')<input type="hidden" class="delete-label" value="Hapus template rapor {{ $t->nama_sekolah }}?"><button type="submit" class="btn-sm btn-delete"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a2 2 0 00-1-1h-4a2 2 0 00-1 1v3M4 7h16"/></svg>Hapus</button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="empty">Belum ada template rapor. Tambahkan template untuk dipakai semua kelas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>document.querySelectorAll('.form-delete').forEach(function(f){f.addEventListener('submit',function(e){if(!confirm(this.querySelector('.delete-label').value))e.preventDefault()})})</script>
</body>
</html>