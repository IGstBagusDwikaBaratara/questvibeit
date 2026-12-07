{{-- Isi satu laporan (aktivitas atau kendala). Dipanggil dari laporan/tampil.blade.php --}}
@php
    $jenis  = $p['jenis'];
    $nama   = $p['nama'];
    $satuan = $p['satuan'];
    $stat   = $p['stat'];
    $bulan  = $p['bulan'];

    // Data untuk komponen React. array_values = daftar bulan dijadikan array biasa.
    $diagram = [
        'bulan'          => array_values($bulan),
        'namaBulan'      => $namaBulan,
        'tahun'          => $tahun,
        'legenda'        => $p['legenda'],
        'total'          => $stat['total'],
        'satuan'         => $satuan,
        'warna'          => $p['warna'],
        'judulBatang'    => 'Diagram Hasil ' . $nama,
        'judulLingkaran' => $nama . ' per Kategori',
    ];
@endphp

{{-- ===== 3 kartu angka (periode terpilih) ===== --}}
<section class="lap-stats" aria-label="Ringkasan {{ $satuan }} pada periode terpilih">
    <div class="stat">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 2H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h7v2H8v2h8v-2h-2v-2h7c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H3V4h18v12z"/></svg>
        <span class="stat__label">Total {{ $nama }}</span>
        <strong class="stat__value">{{ $stat['total'] }}</strong>
    </div>
    <div class="stat">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.11 0 2-.9 2-2V5c0-1.1-.89-2-2-2zm-9 14l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        <span class="stat__label">Done</span>
        <strong class="stat__value">{{ $stat['selesai'] }}</strong>
    </div>
    <div class="stat">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
        <span class="stat__label">On Progress</span>
        <strong class="stat__value">{{ $stat['proses'] }}</strong>
    </div>
</section>

{{-- ===== 2 diagram =====
     Isi section ini adalah diagram versi Blade, sebagai CADANGAN.
     Kalau React termuat, React menggantinya dengan versi interaktif.
     Kalau React gagal, yang tampil tetap diagram ini (halaman tidak kosong). --}}
<section class="lap-charts" id="laporan-diagram-{{ $jenis }}" data-props="{{ json_encode($diagram) }}">

    {{-- Diagram batang: Januari-Desember tahun berjalan --}}
    <article class="panel">
        <header class="panel__head">
            <h2 class="panel__title">Results Diagram {{ $nama }}</h2>
            <span class="panel__note">Jan – Dec {{ $tahun }}</span>
        </header>

        <ul class="bars" aria-label="Jumlah {{ $satuan }} per bulan, tahun {{ $tahun }}">
            @foreach ($bulan as $no => $jumlah)
                <li class="bars__row">
                    <span class="bars__label">{{ $namaBulan[$no - 1] }}</span>
                    <span class="bars__track">
                        <span class="bars__fill" style="width: {{ $jumlah ? max(3, round($jumlah / $p['maks'] * 100)) : 0 }}%; background: {{ $p['warna'] }}"></span>
                    </span>
                    <span class="bars__num">{{ $jumlah }}</span>
                </li>
            @endforeach
        </ul>
    </article>

    {{-- Diagram lingkaran: per Kategori Utama pada periode terpilih --}}
    <article class="panel">
        <header class="panel__head">
            <h2 class="panel__title">{{ $nama }} per Kategori</h2>
        </header>

        @if ($stat['total'] > 0)
            <div class="pie-wrap">
                <div class="pie" role="img" aria-label="Diagram lingkaran {{ $satuan }} per kategori"
                     style="background: conic-gradient({{ $p['gradient'] }})"></div>

                <ul class="legend">
                    @foreach ($p['legenda'] as $l)
                        <li>
                            <span class="legend__dot" style="background: {{ $l['warna'] }}"></span>
                            {{ $l['nama'] }}
                            <span class="legend__num">{{ $l['jumlah'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @else
            <p class="panel__empty">There are no {{ $satuan }} for this period yet.</p>
        @endif
    </article>
</section>

{{-- ===== Tombol unduh ===== --}}
<div class="lap-dl">
    <a href="{{ route('laporan.' . $jenis . '.pdf', $query) }}" class="btn-dl btn-dl--pdf" aria-label="Unduh laporan {{ $satuan }} PDF">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
        .pdf
    </a>
    <a href="{{ route('laporan.' . $jenis . '.excel', $query) }}" class="btn-dl btn-dl--csv" aria-label="Unduh laporan {{ $satuan }} Excel">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
        .xlsx
    </a>
</div>