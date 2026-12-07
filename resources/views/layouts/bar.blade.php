<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.tema-awal')
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- CSS bilah ditulis langsung di sini. Nama class sengaja "gbar" (bukan "notif-..."),
         supaya tidak ikut disembunyikan oleh ekstensi pemblokir iklan. --}}
    <style>
        body.halaman-bar { margin: 0; min-height: 100vh; }

        .gbar {
            position: sticky; top: 0; z-index: 50;
            display: flex; align-items: center; gap: 16px;
            height: 56px; padding: 0 16px;
            background: #d9d9d9; border-bottom: 1px solid #b5b5b5;
        }
        .gbar .back-btn {
            position: static; flex: none;
            display: grid; place-items: center;
            padding: 6px; border-radius: 10px;
        }
        .gbar .back-btn:hover { background: rgba(0, 0, 0, .08); }
        .gbar .back-btn svg { width: 34px; height: 34px; fill: #111; }
        .gbar .gbar__center { flex: 1; min-width: 0; }
        .gbar .search {
            display: flex; align-items: center; gap: 8px;
            height: 34px; padding: 0 14px;
            border: 1.5px solid #777; border-radius: 999px; background: #fff;
        }
        .gbar .search svg { width: 18px; height: 18px; fill: #111; flex: none; }
        .gbar .search input {
            flex: 1; min-width: 0; border: 0; outline: 0;
            background: transparent; font: inherit; font-size: .85rem;
        }
    </style>

    @vite('resources/css/dashboard.css')
</head>
<body class="halaman-bar">

<header class="gbar">
    <a href="@yield('back', route('dashboard'))" class="back-btn" aria-label="Kembali">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 3H7c-.69 0-1.23.35-1.59.88L0 12l5.41 8.11c.36.53.9.89 1.59.89h15c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-3 12.59L17.59 17 14 13.41 10.41 17 9 15.59 12.59 12 9 8.41 10.41 7 14 10.59 17.59 7 19 8.41 15.41 12 19 15.59z"/></svg>
    </a>

    @hasSection('topbar_center')
        <div class="gbar__center">
            @yield('topbar_center')
        </div>
    @endif
</header>

<main class="bar-content">
    @yield('content')
</main>

@include('partials.konfirmasi-hapus')
@stack('scripts')
</body>
</html>