@php
    $route = \Route::currentRouteName() ?? '';
    $r = fn($patterns) => \Illuminate\Support\Str::is($patterns, $route);
@endphp
<a class="nl{{ $route === 'guru.dashboard' ? ' act' : '' }}" href="{{ route('guru.dashboard') }}">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>Beranda
</a>
<div class="ng">
    <button class="ng-btn{{ $r(['prestasi.*','rapor.*']) ? ' open' : '' }}" onclick="tog(this)">
        <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>Arsip</span>
        <svg class="ch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
    </button>
    <div class="nc{{ $r(['prestasi.*','rapor.*']) ? ' open' : '' }}">
        <a href="{{ route('prestasi.index') }}"@if($r('prestasi.*')) class="act"@endif>Prestasi</a>
        <a href="{{ route('rapor.index') }}"@if($r('rapor.*')) class="act"@endif>Rapor</a>
    </div>
</div>
<div class="ng">
    <button class="ng-btn{{ $r(['nilai-pengetahuan.*','nilai-ekstrakurikuler.*','catatan-wali-kelas.*','rapor-kelas.*','cetak-rapor.*']) ? ' open' : '' }}" onclick="tog(this)">
        <span class="L"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>Akademik</span>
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