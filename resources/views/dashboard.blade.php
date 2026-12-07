{{-- Memakai layout yang dibuat di atas --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="page-title">DASHBOARD</h1>
    <p class="page-subtitle">Ticket Status Reported by the Hotel IT Department</p>

    {{-- ===== Saklar jenis data. Berpindah tanpa memuat ulang halaman (lihat resources/js/saklar.js) ===== --}}
    <nav class="lap-tab" aria-label="Jenis data" data-saklar>
        <a href="{{ route('dashboard.aktivitas') }}" data-jenis="aktivitas"
           class="lap-tab__item {{ $aktif === 'aktivitas' ? 'is-aktif' : '' }}"
           @if ($aktif === 'aktivitas') aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1s-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
            Activity Data
        </a>
        <a href="{{ route('dashboard.kendala') }}" data-jenis="kendala"
           class="lap-tab__item lap-tab__item--kendala {{ $aktif === 'kendala' ? 'is-aktif' : '' }}"
           @if ($aktif === 'kendala') aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
            Constraint Data
        </a>
    </nav>

    {{-- Dua tampilan dimuat sekaligus. Yang tidak aktif disembunyikan (hidden). --}}
    @foreach ($panel as $jenis => $p)
        <div data-panel="{{ $jenis }}" @if ($jenis !== $aktif) hidden @endif>
            @include('partials.dashboard-panel', ['p' => $p, 'tahun' => $tahun])
        </div>
    @endforeach
@endsection

@push('scripts')
    @vite('resources/js/dashboard.jsx')
@endpush