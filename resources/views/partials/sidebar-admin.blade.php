@php
    $route = \Route::currentRouteName() ?? '';
    $r = fn($patterns) => \Illuminate\Support\Str::is($patterns, $route);
@endphp
<a class="nl{{ $route === 'admin.dashboard' ? ' act' : '' }}" href="{{ route('admin.dashboard') }}">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>Beranda
</a>
<div class="ng">
    <button class="ng-btn{{ $r(['prestasi.*','ijazah.*','rapor.*']) ? ' open' : '' }}" onclick="tog(this)">
        <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>Arsip</span>
        <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
    </button>
    <div class="nc{{ $r(['prestasi.*','ijazah.*','rapor.*']) ? ' open' : '' }}">
        <a href="{{ route('prestasi.index') }}"@if($r('prestasi.*')) class="act"@endif>Prestasi</a>
        <a href="{{ route('ijazah.index') }}"@if($r('ijazah.*')) class="act"@endif>Ijazah</a>
        <a href="{{ route('rapor.index') }}"@if($r('rapor.*')) class="act"@endif>Rapor</a>
    </div>
</div>
<div class="ng">
    <button class="ng-btn{{ $r(['tahun-ajaran.*', 'mata-pelajaran.*', 'ekstrakurikuler.*']) ? ' open' : '' }}" onclick="tog(this)">
        <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>Akademik</span>
        <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
    </button>
    <div class="nc{{ $r(['tahun-ajaran.*', 'mata-pelajaran.*', 'ekstrakurikuler.*']) ? ' open' : '' }}">
        <a href="{{ route('tahun-ajaran.index') }}"@if($r('tahun-ajaran.*')) class="act"@endif>Tahun Pelajaran</a>
        <a href="{{ route('mata-pelajaran.index') }}"@if($r('mata-pelajaran.*')) class="act"@endif>Mapel</a>
        <a href="{{ route('ekstrakurikuler.index') }}"@if($r('ekstrakurikuler.*')) class="act"@endif>Ekstrakurikuler</a>
    </div>
</div>
<div class="ng">
    <button class="ng-btn{{ $r(['nilai-pengetahuan.*','nilai-ekstrakurikuler.*','catatan-wali-kelas.*','rapor-kelas.*','cetak-rapor.*']) ? ' open' : '' }}" onclick="tog(this)">
        <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>Nilai &amp; Rapor</span>
        <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
    </button>
    <div class="nc{{ $r(['nilai-pengetahuan.*','nilai-ekstrakurikuler.*','catatan-wali-kelas.*','rapor-kelas.*','cetak-rapor.*']) ? ' open' : '' }}">
        <a href="{{ route('nilai-pengetahuan.index') }}"@if($r('nilai-pengetahuan.*')) class="act"@endif>Nilai Pengetahuan</a>
        <a href="{{ route('nilai-ekstrakurikuler.index') }}"@if($r('nilai-ekstrakurikuler.*')) class="act"@endif>Nilai Ekstrakurikuler</a>
        <a href="{{ route('catatan-wali-kelas.index') }}"@if($r('catatan-wali-kelas.*')) class="act"@endif>Catatan Wali Kelas</a>
        <a href="{{ route('rapor-kelas.index') }}"@if($r('rapor-kelas.*')) class="act"@endif>Rapor Kelas</a>
        <a href="{{ route('cetak-rapor.index') }}"@if($r('cetak-rapor.*')) class="act"@endif>Cetak Rapor PDF</a>
    </div>
</div>
<div class="ng">
    <button class="ng-btn{{ $r(['users.*']) ? ' open' : '' }}" onclick="tog(this)">
        <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>Akun</span>
        <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
    </button>
    <div class="nc{{ $r(['users.*']) ? ' open' : '' }}">
        <a href="{{ route('users.index',['role'=>'admin']) }}"@if($r('users.*') && request('role')==='admin') class="act"@endif>Admin</a>
        <a href="{{ route('users.index',['role'=>'guru']) }}"@if($r('users.*') && request('role')==='guru') class="act"@endif>Guru</a>
        <a href="{{ route('users.index',['role'=>'siswa']) }}"@if($r('users.*') && request('role')==='siswa') class="act"@endif>Siswa</a>
        <a href="{{ route('users.index',['role'=>'kepsek']) }}"@if($r('users.*') && request('role')==='kepsek') class="act"@endif>Kepala Sekolah</a>
    </div>
</div>
{{-- Link WAF Monitoring disembunyikan (hanya untuk testing, bukan MVP)
<a class="nl{{ $r('waf.*') ? ' act' : '' }}" href="{{ route('waf.index') }}">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.618 5.984A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016zM12 9v2m0 4h.01"/></svg>
    WAF Monitoring
</a>
--}}