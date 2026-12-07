@extends('layouts.app')

@section('title', 'Laporan')

{{-- Kolom cari di bilah atas. data-aksi-jenis = tujuannya ikut berganti saat saklar berpindah. --}}
@section('topbar_center')
    <form method="GET" action="{{ route('laporan.' . $aktif) }}" class="search" role="search" data-aksi-jenis>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
        <input type="hidden" name="dari" value="{{ $dari->format('Y-m-d') }}">
        <input type="hidden" name="sampai" value="{{ $sampai->format('Y-m-d') }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari di laporan" aria-label="Cari di laporan">
    </form>
@endsection

@section('content')
    {{-- ===== Judul (kiri) + Periode (kanan) ===== --}}
    <div class="lap-head">
        <div>
            <h1 class="page-title">Report</h1>
            <p class="page-subtitle">See Report <span data-nama-jenis>{{ $panel[$aktif]['satuan'] }}</span> IT</p>
        </div>

        <form method="GET" action="{{ route('laporan.' . $aktif) }}" class="periode" data-aksi-jenis>
            {{-- Kata kunci pencarian ikut terbawa saat periode diganti --}}
            @if ($q !== '') <input type="hidden" name="q" value="{{ $q }}"> @endif

            <span class="periode__label">Periode</span>
            <input type="date" name="dari" value="{{ $dari->format('Y-m-d') }}" aria-label="Tanggal mulai" required>
            <span aria-hidden="true">–</span>
            <input type="date" name="sampai" value="{{ $sampai->format('Y-m-d') }}" aria-label="Tanggal akhir" required>
            <button type="submit" class="btn-add">Show</button>
        </form>
    </div>

    {{-- ===== Saklar jenis laporan. Berpindah tanpa memuat ulang halaman (lihat resources/js/saklar.js) ===== --}}
    <nav class="lap-tab" aria-label="Jenis laporan" data-saklar>
        <a href="{{ route('laporan.aktivitas', $query) }}" data-jenis="aktivitas"
           data-aksi="{{ route('laporan.aktivitas') }}" data-satuan="aktivitas"
           class="lap-tab__item {{ $aktif === 'aktivitas' ? 'is-aktif' : '' }}"
           @if ($aktif === 'aktivitas') aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1s-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
            Activity Data
        </a>
        <a href="{{ route('laporan.kendala', $query) }}" data-jenis="kendala"
           data-aksi="{{ route('laporan.kendala') }}" data-satuan="kendala"
           class="lap-tab__item lap-tab__item--kendala {{ $aktif === 'kendala' ? 'is-aktif' : '' }}"
           @if ($aktif === 'kendala') aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
            Constraint Data
        </a>
    </nav>

    {{-- Pengingat kalau angka sedang dibatasi pencarian --}}
    @if ($q !== '')
        <p class="lap-filter">
            Search results limited “{{ $q }}”.
            <a href="{{ route('laporan.' . $aktif, collect($query)->except('q')->all()) }}" data-hapus-q>Delete Source</a>
        </p>
    @endif

    {{-- Dua laporan dimuat sekaligus. Yang tidak aktif disembunyikan (hidden). --}}
    @foreach ($panel as $jenis => $p)
        <div data-panel="{{ $jenis }}" @if ($jenis !== $aktif) hidden @endif>
            @include('laporan.panel', ['p' => $p, 'tahun' => $tahun, 'namaBulan' => $namaBulan, 'query' => $query])
        </div>
    @endforeach
@endsection

@push('scripts')
    {{-- @viteReactRefresh sudah ada di layout app --}}
    @vite('resources/js/laporan.jsx')
@endpush