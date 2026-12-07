<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.tema-awal')
    <title>Memuat | {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Tanpa JavaScript: langsung diteruskan ke halaman tujuan --}}
    <noscript><meta http-equiv="refresh" content="0;url={{ $tujuan }}"></noscript>

    {{-- CSS ditulis di sini (bukan lewat Vite) supaya layar langsung tampil tanpa menunggu --}}
    <style>
        :root {
            --tunda: .8s;    /* jeda sebelum bilah progres mulai */
            --durasi: 2.2s;  /* lama bilah progres terisi penuh */

            --bg1: #f0fdfa;
            --bg2: #cdf3ee;
            --teks: #134e4a;
            --redup: #4b6f6a;
            --aksen: #14b8a6;   /* toska */
            --aksen2: #f97316;  /* oranye */
            --kartu: rgba(255, 255, 255, .55);
            --garis: rgba(15, 118, 110, .18);
        }
        html[data-theme="dark"] {
            --bg1: #0f1520;
            --bg2: #131822;
            --teks: #e7eaf1;
            --redup: #9aa3b5;
            --kartu: rgba(28, 35, 49, .6);
            --garis: rgba(255, 255, 255, .1);
        }

        * { box-sizing: border-box; margin: 0; }
        html, body { height: 100%; }
        body {
            overflow: hidden;
            font-family: 'Poppins', system-ui, sans-serif;
            color: var(--teks);
            background: linear-gradient(135deg, var(--bg1), var(--bg2));
        }

        /* Perpindahan ke halaman berikutnya memudar halus (Chrome dan Edge) */
        @view-transition { navigation: auto; }

        .sambut {
            position: relative;
            display: grid;
            place-items: center;
            min-height: 100vh;
            padding: 24px;
            transition: opacity .45s ease, transform .45s ease, filter .45s ease;
        }
        /* Saat selesai: layar membesar sedikit lalu memudar */
        .sambut.selesai { 
            opacity: 0; 
            transform: scale(1.06); 
            filter: blur(6px); 
        }

        /* ---------- Latar: gumpalan warna dan ikon melayang ---------- */
        .latar { 
            position: absolute;
            inset: 0; 
            overflow: clip; 
            pointer-events: none; 
            }

        .blob { 
            position: absolute; 
            border-radius: 50%; 
            filter: blur(60px); 
            opacity: .55; 
            animation: melayang 12s ease-in-out infinite; 
        }
        .b1 { 
            top: -120px; 
            left: -100px; 
            width: 420px; 
            height: 420px; 
            background: var(--aksen); 
        }
        .b2 { 
            right: -80px; 
            bottom: -120px; 
            width: 360px; 
            height: 360px; 
            background: var(--aksen2); 
            opacity: .4; 
            animation-delay: -4s; 
        }
        .b3 { 
            top: 40%; 
            left: 55%; 
            width: 280px; 
            height: 280px; 
            background: #3b82f6; 
            opacity: .3; 
            animation-delay: -8s; 
        }
        html[data-theme="dark"] .blob { 
            opacity: .25; 
        }

        @keyframes melayang {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%      { transform: translate(40px, -30px) scale(1.08); }
            66%      { transform: translate(-30px, 30px) scale(.94); }
        }

        .ikon { position: absolute; bottom: -50px; width: 34px; height: 34px; fill: var(--aksen); opacity: 0; animation: naik 9s ease-in infinite; }
        .i1 { left: 10%; animation-delay: 0s; }
        .i2 { left: 28%; animation-delay: 2.5s; width: 28px; height: 28px; }
        .i3 { left: 52%; animation-delay: 1.2s; }
        .i4 { left: 72%; animation-delay: 3.8s; width: 30px; height: 30px; }
        .i5 { left: 90%; animation-delay: 5.5s; }

        @keyframes naik {
            0%   { transform: translateY(0) rotate(0); opacity: 0; }
            15%  { opacity: .35; }
            85%  { opacity: .22; }
            100% { transform: translateY(-110vh) rotate(40deg); opacity: 0; }
        }

        /* ---------- Kartu tengah ---------- */
        .kartu {
            position: relative;
            z-index: 1;
            width: min(420px, 100%);
            padding: 40px 32px 34px;
            text-align: center;
            border: 1px solid var(--garis);
            border-radius: 28px;
            background: var(--kartu);
            backdrop-filter: blur(14px);
            box-shadow: 0 24px 60px rgba(0, 0, 0, .12);
            animation: kartu-masuk .8s cubic-bezier(.2, .9, .3, 1.1) backwards;
        }
        @keyframes kartu-masuk { from { opacity: 0; transform: translateY(30px) scale(.94); } }

        /* Logo + gelombang + titik yang mengorbit */
        .logo-wrap { position: relative; display: grid; place-items: center; width: 128px; height: 128px; margin: 0 auto 26px; }

        .logo {
            position: relative;
            z-index: 2;
            display: grid;
            place-items: center;
            width: 84px;
            height: 84px;
            border-radius: 24px;
            background: linear-gradient(135deg, var(--aksen), #0f766e);
            box-shadow: 0 10px 30px rgba(20, 184, 166, .5);
            animation: logo-pop .9s cubic-bezier(.2, .9, .3, 1.4) .15s backwards, napas 2.6s ease-in-out 1.1s infinite;
        }
        .logo svg { width: 46px; height: 46px; fill: #fff; }

        @keyframes logo-pop {
            0%   { transform: scale(0) rotate(-30deg); opacity: 0; }
            70%  { transform: scale(1.12) rotate(6deg); }
            100% { transform: scale(1) rotate(0); opacity: 1; }
        }
        @keyframes napas { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.06); } }

        .cincin { position: absolute; inset: 22px; border: 2px solid var(--aksen); border-radius: 50%; opacity: 0; animation: gelombang 2.4s ease-out infinite; }
        .c2 { animation-delay: 1.2s; }
        @keyframes gelombang { 0% { transform: scale(.7); opacity: .6; } 100% { transform: scale(1.55); opacity: 0; } }

        .orbit { position: absolute; inset: 0; animation: putar 3s linear infinite; }
        .orbit i { position: absolute; top: 0; left: 50%; width: 10px; height: 10px; margin-left: -5px; border-radius: 50%; background: var(--aksen2); box-shadow: 0 0 12px var(--aksen2); }
        .orbit i:last-child { top: auto; bottom: 0; width: 8px; height: 8px; margin-left: -4px; background: var(--aksen); box-shadow: 0 0 12px var(--aksen); }
        @keyframes putar { to { transform: rotate(360deg); } }

        /* Tulisan muncul bergantian */
        @keyframes teks-masuk { from { opacity: 0; transform: translateY(14px); filter: blur(6px); } }

        .salam { font-size: .95rem; color: var(--redup); animation: teks-masuk .7s ease .5s backwards; }
        .nama {
            display: -webkit-box;
            margin: 4px 0 2px;
            overflow: hidden;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.25;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            animation: teks-masuk .8s ease .7s backwards;
        }
        .sub { font-size: .8rem; color: var(--redup); animation: teks-masuk .8s ease .9s backwards; }

        /* Bilah progres */
        .progres { position: relative; height: 8px; margin: 28px 8px 10px; overflow: hidden; border-radius: 999px; background: var(--garis); animation: teks-masuk .6s ease .7s backwards; }
        .progres__isi {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--aksen), var(--aksen2));
            transform: scaleX(0);
            transform-origin: left;
            animation: isi var(--durasi) cubic-bezier(.4, 0, .2, 1) var(--tunda) forwards;
        }
        .progres__isi::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .55), transparent);
            transform: translateX(-100%);
            animation: kilau 1.2s linear var(--tunda) infinite;
        }
        @keyframes isi { to { transform: scaleX(1); } }
        @keyframes kilau { to { transform: translateX(100%); } }

        .status { min-height: 1.4em; font-size: .8rem; color: var(--redup); transition: opacity .2s ease; }
        .status.ganti { opacity: 0; }

        /* Tombol lewati */
        .lewati {
            position: fixed;
            bottom: 22px;
            left: 50%;
            z-index: 2;
            padding: 8px 18px;
            border: 1px solid var(--garis);
            border-radius: 999px;
            background: var(--kartu);
            backdrop-filter: blur(8px);
            color: var(--redup);
            font-size: .8rem;
            text-decoration: none;
            transform: translateX(-50%);
            animation: teks-masuk .6s ease 1.2s backwards;
        }
        .lewati:hover { color: var(--teks); }

        /* Pengguna yang mematikan animasi: semua diam, bilah langsung penuh */
        @media (prefers-reduced-motion: reduce) {
            * { animation: none !important; transition: none !important; }
            .progres__isi { transform: scaleX(1); }
            .blob, .ikon, .cincin, .orbit { display: none; }
        }
    </style>
</head>
<body>

<main class="sambut" id="sambut">

    {{-- Latar: gumpalan warna dan ikon IT yang naik pelan --}}
    <div class="latar" aria-hidden="true">
        <span class="blob b1"></span>
        <span class="blob b2"></span>
        <span class="blob b3"></span>

        {{-- wifi --}}
        <svg class="ikon i1" viewBox="0 0 24 24"><path d="M1 9l2 2c4.97-4.97 13.03-4.97 18 0l2-2C16.93 2.93 7.08 2.93 1 9zm8 8l3 3 3-3c-1.65-1.66-4.34-1.66-6 0zm-4-4l2 2c2.76-2.76 7.24-2.76 10 0l2-2C15.14 9.14 8.87 9.14 5 13z"/></svg>
        {{-- kunci inggris --}}
        <svg class="ikon i2" viewBox="0 0 24 24"><path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/></svg>
        {{-- monitor --}}
        <svg class="ikon i3" viewBox="0 0 24 24"><path d="M21 2H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h7v2H8v2h8v-2h-2v-2h7c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H3V4h18v12z"/></svg>
        {{-- perisai --}}
        <svg class="ikon i4" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
        {{-- gerigi --}}
        <svg class="ikon i5" viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58a.49.49 0 00.12-.61l-1.92-3.32a.488.488 0 00-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54a.484.484 0 00-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58a.49.49 0 00-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/></svg>
    </div>

    <section class="kartu">
        <div class="logo-wrap" aria-hidden="true">
            <span class="cincin c1"></span>
            <span class="cincin c2"></span>
            <span class="orbit"><i></i><i></i></span>
            <div class="logo">
                {{-- monitor dengan tanda centang --}}
                <svg viewBox="0 0 24 24"><path d="M21 2H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h7v2H8v2h8v-2h-2v-2h7c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H3V4h18v12z"/><path d="M10.4 14.4L6.8 10.8l1.4-1.4 2.2 2.2 5.4-5.4 1.4 1.4z"/></svg>
            </div>
        </div>

        {{-- Sapaan diisi JavaScript sesuai jam di perangkat --}}
        <p class="salam" id="salam">WELCOME,</p>
        <h1 class="nama">{{ auth()->user()->name }}</h1>
        <p class="sub">{{ config('app.name') }}</p>

        <div class="progres" role="progressbar" aria-label="Memuat halaman">
            <span class="progres__isi"></span>
        </div>
        <p class="status" id="status" aria-live="polite">Setting up a dashboard...</p>
    </section>
</main>

<script>
    (function () {
        const tujuan = @json($tujuan);
        const sambut = document.getElementById('sambut');
        const salam  = document.getElementById('salam');
        const status = document.getElementById('status');

        // Lama layar ini tampil (milidetik). Samakan dengan --tunda + --durasi di CSS (0,8 + 2,1 = sekitar 3 detik).
        const kurangGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const TOTAL = kurangGerak ? 700 : 3000;

        // Sapaan sesuai jam di perangkat pengguna
        const jam = new Date().getHours();
        const waktu = jam >= 4 && jam < 11 ? 'pagi' : jam < 15 ? 'siang' : jam < 18 ? 'sore' : 'malam';
        salam.textContent = 'Selamat ' + waktu + ',';

        // Pesan status berganti sesuai kemajuan bilah
        const pesan = [
            [800,  'Memuat data aktivitas...'],
            [1500, 'Memuat data kendala...'],
            [2200, 'Hampir selesai...'],
        ];
        if (!kurangGerak) {
            pesan.forEach(([waktuTampil, teks]) => {
                setTimeout(() => {
                    status.classList.add('ganti');
                    setTimeout(() => { status.textContent = teks; status.classList.remove('ganti'); }, 200);
                }, waktuTampil);
            });
        }

        // Selesai: layar memudar, lalu pindah ke halaman tujuan.
        // replace() = layar ini tidak tersimpan di riwayat, jadi tombol Back tidak kembali ke sini.
        setTimeout(() => {
            sambut.classList.add('selesai');
            setTimeout(() => location.replace(tujuan), kurangGerak ? 0 : 450);
        }, TOTAL);
    })();
</script>
</body>
</html>