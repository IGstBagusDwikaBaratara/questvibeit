{{-- Isi satu tampilan dashboard (aktivitas atau kendala). Dipanggil dari dashboard.blade.php --}}
@php
    $jenis   = $p['jenis'];
    $kendala = $jenis === 'kendala';
    $teks = $kendala
        ? [
            'total'  => 'Total Issues',
            'hari'   => "Today's Issue",
            'baru'   => 'New Issue',
            'grafik' => 'Issue Result Graphic',
            'kosong' => 'There are no issues yet this year.',
            'nihil'  => 'No new issues yet.',
            'nama'   => 'Reporter',
            'semua'  => route('kendala.index'),
            'warna'  => '#f97316',
            'satuan' => 'kendala',
        ]
        : [
            'total'  => 'Total Activities',
            'hari'   => "Today's Activity",
            'baru'   => 'New Activity',
            'grafik' => 'Activity Result Graphic',
            'kosong' => 'There are no activities yet this year.',
            'nihil'  => 'No new activities yet.',
            'nama'   => 'Name',
            'semua'  => route('aktivitas.index'),
            'warna'  => '#14b8a6',
            'satuan' => 'aktivitas',
        ];
@endphp

{{-- ===== 4 kartu ringkasan ===== --}}
<section class="stats" aria-label="Ringkasan {{ $teks['satuan'] }}">

    <div class="stat">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 2H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h7v2H8v2h8v-2h-2v-2h7c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H3V4h18v12z"/></svg>
        <span class="stat__label">{{ $teks['total'] }}</span>
        <strong class="stat__value">{{ $p['stats']['total'] }}</strong>
    </div>

    <div class="stat">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/></svg>
        <span class="stat__label">{{ $teks['hari'] }}</span>
        <strong class="stat__value">{{ $p['stats']['hari_ini'] }}</strong>
    </div>

    <div class="stat">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.11 0 2-.9 2-2V5c0-1.1-.89-2-2-2zm-9 14l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        <span class="stat__label">Done</span>
        <strong class="stat__value">{{ $p['stats']['selesai'] }}</strong>
    </div>

    <div class="stat">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
        <span class="stat__label">On Progress</span>
        <strong class="stat__value">{{ $p['stats']['proses'] }}</strong>
    </div>
</section>

{{-- ===== Grafik (kiri, digambar React) + data terbaru (kanan) ===== --}}
<section class="dash-grid">

    <article class="panel" id="grafik-{{ $jenis }}"
             data-props="{{ json_encode([
                 'bulan'  => $p['bulan'],
                 'tahun'  => $tahun,
                 'judul'  => $teks['grafik'],
                 'kosong' => $teks['kosong'],
                 'warna'  => $teks['warna'],
                 'satuan' => $teks['satuan'],
             ]) }}"></article>

    <article class="panel">
        <header class="panel__head">
            <h2 class="panel__title">{{ $teks['baru'] }}</h2>
            <a href="{{ $teks['semua'] }}" class="panel__link">
                See All
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
            </a>
        </header>

        @if ($p['terbaru']->isEmpty())
            <p class="panel__empty">{{ $teks['nihil'] }}</p>
        @else
            <table class="baru-tbl">
                <thead>
                    <tr><th>Date</th><th>{{ $teks['nama'] }}</th><th>Main Category</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach ($p['terbaru'] as $t)
                        <tr>
                            <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $kendala ? $t->nama_pelapor : ($t->user->name ?? '-') }}</td>
                            <td>{{ $t->kategori_utama }}</td>
                            <td><span class="status status--{{ $t->status }}">{{ $t->status_label }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </article>
</section>