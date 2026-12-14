<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Tahun Ajaran - SIMAPIS</title>
    <link rel="icon" href="{{ asset('images/logo-sd.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
    /* page-specific: table display on mobile */
    </style>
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
            <span class="tb-sem">Kelola Tahun Ajaran</span>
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
                <h1>Data Tahun Ajaran</h1>
            </div>
            <a href="{{ route('tahun-ajaran.create') }}" class="btn btn-add">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>Tambah Tahun Ajaran
            </a>
        </div>
        <div class="card-table"><table><thead><tr><th>No</th><th>Tahun Ajaran</th><th>Semester</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>@forelse($tahunAjarans as $i => $ta)<tr><td>{{ $i + 1 }}</td><td><strong>{{ $ta->tahun_awal }}/{{ $ta->tahun_akhir }}</strong></td><td>{{ $ta->semester }}</td><td>@if($ta->is_active)<span class="badge badge-active">Aktif</span>@else<span class="badge badge-inactive">Tidak Aktif</span>@endif</td>
        <td><div class="actions"><a href="{{ route('tahun-ajaran.wali-kelas', $ta->id) }}" class="btn-sm btn-wali"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>Wali Kelas</a><a href="{{ route('tahun-ajaran.edit', $ta->id) }}" class="btn-sm btn-edit"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</a><form action="{{ route('tahun-ajaran.destroy', $ta->id) }}" method="POST" class="form-delete" style="display:inline;">@csrf @method('DELETE')<input type="hidden" class="delete-label" value="Hapus tahun ajaran {{ $ta->tahun_awal }}/{{ $ta->tahun_akhir }}?"><button type="submit" class="btn-sm btn-delete"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Hapus</button></form></div></td></tr>
        @empty<tr><td colspan="5" class="empty">Belum ada data tahun ajaran.</td></tr>@endforelse</tbody></table></div>
    </main>
</div>

<script>document.querySelectorAll('.form-delete').forEach(function(f){f.addEventListener('submit',function(e){if(!confirm(this.querySelector('.delete-label').value))e.preventDefault()})})</script>
</body>
</html>