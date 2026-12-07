<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.tema-awal')
    <title>Notifikasi | {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .nb-bar {
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 56px;
            padding: 0 16px;
            background: #cdf3ee;
            border-bottom: 1px solid rgba(15, 118, 110, .2);
        }
        .nb-kembali { display: grid; place-items: center; padding: 6px; border-radius: 10px; }
        .nb-kembali:hover { background: rgba(15, 118, 110, .18); }
        .nb-kembali svg { display: block; width: 34px; height: 34px; fill: #111; }

        html[data-theme="dark"] .nb-bar { background: #1a2130; border-bottom-color: #36405a; }
        html[data-theme="dark"] .nb-kembali:hover { background: rgba(255, 255, 255, .1); }
        html[data-theme="dark"] .nb-kembali svg { fill: #e7eaf1; }
    </style>
    @vite('resources/css/dashboard.css')
</head>
<body class="notif-page">

{{-- Bilah abu-abu: tombol kembali di kiri, ikon lonceng di kanan --}}
<nav class="nb-bar" aria-label="Navigasi notifikasi">
    <a href="{{ route('dashboard') }}" class="nb-kembali" aria-label="Kembali ke dashboard">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 3H7c-.69 0-1.23.35-1.59.88L0 12l5.41 8.11c.36.53.9.89 1.59.89h15c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-3 12.59L17.59 17 14 13.41 10.41 17 9 15.59 12.59 12 9 8.41 10.41 7 14 10.59 17.59 7 19 8.41 15.41 12 19 15.59z"/></svg>
    </a>
</nav>

<main>
    {{-- judul untuk pembaca layar (tidak terlihat, sesuai mockup) --}}
    <h1 class="sr-only">Notification</h1>

    @if ($notifications->isEmpty())
        {{-- Tampilan saat belum ada notifikasi --}}
        <p class="notif-empty">No notification yet.</p>
    @else
        <ul class="notif-list">
            {{-- @foreach = ulangi untuk setiap notifikasi. $n = satu notifikasi. --}}
            @foreach ($notifications as $n)
                {{-- Kelas "is-new" memberi warna pembeda untuk yang belum dibaca --}}
                <li class="notif-item {{ in_array($n->id, $baruIds) ? 'is-new' : '' }}">

                    {{-- Seluruh kotak bisa diklik dan membuka halaman terkait --}}
                    @if (! empty($n->data['url']))
                        <a class="notif-item__tautan" href="{{ $n->data['url'] }}"
                           aria-label="Buka {{ $n->data['jenis'] ?? 'data' }} terkait"></a>
                    @endif

                    {{-- Tanggal, format 01/10/2026 --}}
                    <time class="notif-item__date" datetime="{{ $n->created_at->toIso8601String() }}">
                        {{ $n->created_at->format('d/m/Y') }}
                    </time>

                    {{-- Isi pesan: "Nama: pesan". Data diambil dari kolom JSON "data".
                         Tanda ?? = nilai cadangan jika datanya tidak ada. --}}
                    <span class="notif-item__text">
                        @if (in_array($n->id, $baruIds)) <span class="sr-only">Belum dibaca. </span> @endif
                        {{ $n->data['nama'] ?? 'Sistem' }}: {{ $n->data['pesan'] ?? '' }}
                    </span>

                    {{-- Waktu relatif, misalnya "1 menit yang lalu" --}}
                    <span class="notif-item__time">{{ $n->created_at->diffForHumans() }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</main>
</body>
</html>