<aside class="sb" id="sb">
    <div class="sb-logo">
        <img src="{{ asset('images/logo-sd.png') }}" alt="Logo">
        <div class="sb-logo-txt">SIMAPIS<small>SD NEGERI 2 BENGKAK</small></div>
    </div>
    <nav class="sb-nav">
        @php $role = Auth::user()->role; @endphp

        @if($role === 'admin')
            @include('partials.sidebar-admin')
        @elseif($role === 'guru')
            @include('partials.sidebar-guru')
        @elseif($role === 'siswa')
            @include('partials.sidebar-siswa')
        @elseif($role === 'kepala sekolah')
            @include('partials.sidebar-kepsek')
        @endif

        <form method="POST" action="{{ route('logout') }}">@csrf
            <button type="submit" class="nl out">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>Keluar
            </button>
        </form>
    </nav>
    <div class="sb-user">
        <div class="av">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>
        <div class="info">
            <div class="un">{{ Auth::user()->nama }}</div>
            <div class="ue">{{ Auth::user()->email }}</div>
        </div>
        <button class="dt"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg></button>
    </div>
</aside>