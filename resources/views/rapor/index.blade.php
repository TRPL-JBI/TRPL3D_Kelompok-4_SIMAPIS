<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Arsip Rapor Siswa – SIMAPIS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
.toast-container{position:fixed;top:20px;left:50%;transform:translateX(-50%);z-index:9999;display:flex;justify-content:center;width:100%;pointer-events:none;}
.toast-box{background-color:#1F2937;color:#fff;border-radius:12px;padding:16px 20px 16px 16px;display:flex;align-items:flex-start;gap:14px;box-shadow:0 10px 25px rgba(0,0,0,0.2);width:90%;max-width:400px;pointer-events:auto;animation:slideDown .4s cubic-bezier(0.175,0.885,0.32,1.275) forwards;}
.toast-icon{background-color:#10B981;color:#fff;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.toast-icon svg{width:16px;height:16px;}
.toast-content{flex:1;}
.toast-title{font-size:13.5px;font-weight:600;margin-bottom:2px;}
.toast-desc{font-size:11px;color:#9CA3AF;margin-bottom:12px;}
.toast-btn{background:transparent;color:#fff;border:none;font-size:13px;font-weight:600;cursor:pointer;float:right;padding:4px 8px;}
.toast-btn:hover{text-decoration:underline;}
@keyframes slideDown{from{transform:translateY(-50px);opacity:0;}to{transform:translateY(0);opacity:1;}}
.tb-rapor{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:24px;align-items:center;justify-content:space-between;}
.tb-rapor-left{display:flex;gap:10px;flex:1;min-width:250px;}
.search-box{display:flex;flex:1;max-width:100%;background:var(--w);border:1px solid var(--bd);border-radius:8px;overflow:hidden;}
.search-box input{flex:1;border:none;padding:10px 14px;outline:none;font-family:var(--font);font-size:13px;}
.search-box button{background:#1D4ED8;color:var(--w);border:none;padding:0 14px;cursor:pointer;}
.rapor-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:20px;}
.rcard{background:var(--w);border-radius:12px;padding:20px;box-shadow:var(--sh);display:flex;flex-direction:column;}
.rcard-top{display:flex;align-items:center;gap:14px;padding-bottom:16px;border-bottom:1px dashed var(--bd);margin-bottom:16px;}
.rcard-num{background:#EEF2FF;color:var(--navy);font-size:14px;font-weight:700;width:36px;height:36px;display:flex;align-items:center;justify-content:center;border-radius:8px;flex-shrink:0;}
.rcard-name{font-size:15px;font-weight:700;color:var(--navy);line-height:1.3;}
.rcard-nisn{font-size:11.5px;color:var(--sub);margin-top:2px;}
.rcard-body{display:grid;grid-template-columns:1fr 1fr;gap:16px 10px;margin-bottom:20px;}
.rb-item{display:flex;flex-direction:column;gap:4px;}
.rb-item span{font-size:10px;font-weight:600;color:var(--sub);text-transform:uppercase;letter-spacing:.5px;}
.rb-item strong{font-size:13px;font-weight:600;color:var(--navy);}
.rcard-actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:auto;}
.btn-baca{background:#0EA5E9;color:var(--w);justify-content:center;}
.btn-update{background:#1D4ED8;color:var(--w);justify-content:center;}
</style>
</head>
<body>
<div class="overlay" id="ov"></div>

@include('partials.sidebar-dispatcher')

<div class="main">
    <header class="tb">
        <div class="tb-L">
            <button class="hbg" id="hbg" aria-label="Menu"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <img src="{{ asset('images/logo-sd.png') }}" alt="">
            <span class="tb-sem">2025/2026 Semester Genap</span>
        </div>
        <div class="tb-av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>
    </header>

    <main class="pc">

        @if(session('success'))
            <div class="toast-container" id="notifToast">
                <div class="toast-box">
                    <div class="toast-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="toast-content">
                        <div class="toast-title">Arsip telah berhasil ditambahkan!</div>
                        <div class="toast-desc">Silahkan klik Oke untuk menutup notifikasi</div>
                        <button class="toast-btn" onclick="document.getElementById('notifToast').style.display='none'">Oke</button>
                    </div>
                </div>
            </div>
        @endif

        <h1 class="pg-title">Arsip Rapor</h1>

        <div class="tb-rapor">
            <div class="tb-rapor-left">
                <form action="{{ route('rapor.index') }}" method="GET" class="search-box">
                    <input type="text" name="search" placeholder="Cari Nama/NISN/Tahun" value="{{ request('search') }}">
                    <button type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg></button>
                </form>
                <a href="{{ route('rapor.index') }}" class="btn btn-reset">Reset</a>
            </div>
            
            @if(auth()->user()->hasRole(['admin', 'guru']))
            <a href="{{ route('rapor.create') }}" class="btn btn-add">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                Tambah Arsip
            </a>
            @endif
        </div>

        <div class="rapor-grid">
            @forelse($rapor as $item)
            <div class="rcard">
                <div class="rcard-top">
                    <div class="rcard-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                    <div>
                        <div class="rcard-name">{{ $item->getNama() }}</div>
                        <div class="rcard-nisn">NISN: {{ $item->getNisn() }}</div>
                    </div>
                </div>
                
                <div class="rcard-body">
                    <div class="rb-item"><span>Semester</span><strong>{{ ucfirst($item->semester) }}</strong></div>
                    <div class="rb-item"><span>Th. Pelajaran</span><strong>{{ $item->tahun_ajaran }}</strong></div>
                    <div class="rb-item"><span>Kelas</span><strong>{{ $item->kelas }}</strong></div>
                    <div class="rb-item"><span>Dibuat Oleh</span><strong>{{ $item->getCreatedBy() }}</strong></div>
                </div>

                <div class="rcard-actions">
                    <a href="{{ route('rapor.show', $item->id) }}" class="btn btn-baca">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.156 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.596 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/></svg>
                        Baca
                    </a>
                    
                    @if(auth()->user()->hasRole(['admin', 'guru']))
                    <a href="{{ route('rapor.edit', $item->id) }}" class="btn btn-update">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/></svg>
                        Update
                    </a>
                    @endif
                </div>
            </div>
            @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: var(--w); border-radius: 12px;">
                Belum ada data rapor yang diarsipkan.
            </div>
            @endforelse
        </div>

    </main>
</div>


</body>
</html>