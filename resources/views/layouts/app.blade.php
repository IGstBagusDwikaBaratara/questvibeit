<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   @include('partials.tema-awal')
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @viteReactRefresh
    @vite(['resources/css/dashboard.css', 'resources/js/tema.jsx'])
</head>
<body>

{{-- Pembungkus seluruh halaman. Kelas "sidebar-open" = menu samping terbuka. --}}
<div class="app @yield('app_class')" id="app">

    <script>
        // Halaman dibuka dengan keadaan menu samping yang sama seperti sebelumnya.
        // Skrip ini ada di atas menu supaya keadaannya terpasang sebelum halaman tampil (tidak berkedip).
        (function () {
            const app = document.getElementById('app');

            // Di layar HP menu tidak dibuka otomatis (menu menimpa isi halaman)
            if (window.matchMedia('(max-width: 800px)').matches) {
                app.classList.remove('sidebar-open');
                return;
            }

            try {
                if (localStorage.getItem('menuSamping') === 'buka') {
                    app.classList.add('sidebar-open');
                }
            } catch (e) {
                // penyimpanan diblokir browser: menu mengikuti keadaan bawaan
            }
        })();
    </script>

    {{-- ===== MENU SAMPING ===== --}}
        <aside class="sidebar" id="sidebar" aria-label="Menu utama">
        {{-- Kartu profil singkat --}}
        <a href="{{ route('profile') }}" class="side-user" title="Buka profil">
            @if (auth()->user()->photo_url)
                <img class="side-user__foto" src="{{ auth()->user()->photo_url }}" alt="">
            @else
                <span class="side-user__foto side-user__foto--kosong">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            @endif
            <span class="side-user__teks">
                <strong class="side-user__nama">{{ auth()->user()->name }}</strong>
                <span class="side-user__peran">{{ \App\Models\User::PERAN[auth()->user()->role] ?? auth()->user()->role }}</span>
            </span>
        </a>

        <nav class="menu">

            <a href="{{ route('dashboard') }}" class="menu__item {{ request()->routeIs('dashboard*') ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                 Dashboard
        </a>

    <a href="{{ route('aktivitas.index') }}" ...>

            <a href="{{ route('aktivitas.index') }}" class="menu__item {{ request()->routeIs('aktivitas.*') ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                Activity Data
            </a>

            <a href="{{ route('kendala.index') }}" class="menu__item {{ request()->routeIs('kendala.*') ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
                Constraint Data
            </a>

            <a href="{{ route('laporan.index') }}" class="menu__item {{ request()->routeIs('laporan.*') ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                Report
            </a>

            {{-- Menu ini hanya tampil untuk admin --}}
            @can('kelola-akun')
            <a href="{{ route('akun.index') }}" class="menu__item {{ request()->routeIs('akun.*') ? 'is-active' : '' }}">
                 <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                Manage Account
             </a>
            @endcan

            <a href="{{ route('petunjuk') }}" class="menu__item {{ request()->routeIs('petunjuk') ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/></svg>
                Instruction
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" data-logout>
                     @csrf
            <button type="submit" class="menu__item menu__item--logout">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    Logout
            </button>
        </form>
    </aside>

    {{-- ===== AREA UTAMA ===== --}}
    <div class="main">

        <header class="topbar">
            <button type="button" class="icon-btn" id="menuToggle" aria-label="Buka atau tutup menu" aria-expanded="false" aria-controls="sidebar">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v2.5H3zM3 10.75h18v2.5H3zM3 15.5h18V18H3z"/></svg>
            </button>

            {{-- Bagian tengah bilah atas (kolom cari), hanya tampil jika halaman mengisinya --}}
            @hasSection('topbar_center')
                <div class="topbar__center">
                    @yield('topbar_center')
                </div>
            @endif

            <div class="topbar__right">
                @php $belumDibaca = auth()->user()->unreadNotifications()->count(); @endphp

                <a href="{{ route('notifikasi') }}" class="icon-btn icon-btn--bell" data-jumlah="{{ $belumDibaca }}"
                   aria-label="Notifikasi{{ $belumDibaca ? ', ' . $belumDibaca . ' belum dibaca' : '' }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/></svg>
                    @if ($belumDibaca)
                        <span class="badge">{{ $belumDibaca > 99 ? '99+' : $belumDibaca }}</span>
                    @endif
                </a>

                <span class="topbar__divider" aria-hidden="true"></span>

                @php
                    // Pesan WhatsApp terisi otomatis: nama pelapor, halaman, dan alamatnya
                    $halaman = trim($__env->yieldContent('title')) ?: 'aplikasi';
                    $pesanWa = 'Halo Admin, saya ' . auth()->user()->name
                             . ' mengalami kendala pada halaman "' . $halaman . '" ('
                             . url()->current() . '). Kendalanya: ';
                @endphp

                <div class="menu-titik" id="menuTitik">
                    <button type="button" class="icon-btn menu-titik__tombol" id="menuTitikTombol"
                            aria-label="Menu akun" aria-haspopup="true" aria-expanded="false" aria-controls="menuTitikIsi">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg>
                    </button>

                    <div class="menu-titik__isi" id="menuTitikIsi">
                        {{-- 1. Foto dan nama (klik: buka profil) --}}
                        <a href="{{ route('profile') }}" class="menu-titik__kepala" title="Buka profil">
                            @if (auth()->user()->photo_url)
                                <img class="menu-titik__foto" src="{{ auth()->user()->photo_url }}" alt="">
                            @else
                                <span class="menu-titik__foto">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                            @endif
                            <span class="menu-titik__nama">{{ auth()->user()->name }}</span>
                        </a>

                        {{-- 2. Ganti password --}}
                        <a href="{{ route('password.edit') }}" class="menu-titik__item">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                            Change Password
                        </a>

                        {{-- 3. Mode gelap (saklar React dipasang di #toggle-tema) --}}
                        <div class="menu-titik__item menu-titik__item--tema">
                            <span class="menu-titik__label">
                                {{-- Mode terang: matahari --}}
                                <svg class="tema-terang" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5zM2 13h2c.55 0 1-.45 1-1s-.45-1-1-1H2c-.55 0-1 .45-1 1s.45 1 1 1zm18 0h2c.55 0 1-.45 1-1s-.45-1-1-1h-2c-.55 0-1 .45-1 1s.45 1 1 1zM11 2v2c0 .55.45 1 1 1s1-.45 1-1V2c0-.55-.45-1-1-1s-1 .45-1 1zm0 18v2c0 .55.45 1 1 1s1-.45 1-1v-2c0-.55-.45-1-1-1s-1 .45-1 1zM5.99 4.58a.996.996 0 0 0-1.41 0 .996.996 0 0 0 0 1.41l1.06 1.06c.39.39 1.03.39 1.41 0s.39-1.03 0-1.41L5.99 4.58zm12.37 12.37a.996.996 0 0 0-1.41 0 .996.996 0 0 0 0 1.41l1.06 1.06c.39.39 1.03.39 1.41 0a.996.996 0 0 0 0-1.41l-1.06-1.06zm1.06-10.96a.996.996 0 0 0 0-1.41.996.996 0 0 0-1.41 0l-1.06 1.06c-.39.39-.39 1.03 0 1.41s1.03.39 1.41 0l1.06-1.06zM7.05 18.36a.996.996 0 0 0 0-1.41.996.996 0 0 0-1.41 0l-1.06 1.06c-.39.39-.39 1.03 0 1.41s1.03.39 1.41 0l1.06-1.06z"/></svg>
                                {{-- Mode gelap: bulan --}}
                                <svg class="tema-gelap" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 1 0 9 9c0-.46-.04-.92-.1-1.36a5.389 5.389 0 0 1-4.4 2.26 5.403 5.403 0 0 1-3.14-9.8c-.44-.06-.9-.1-1.36-.1z"/></svg>
                                <span class="tema-terang">Light Mode</span>
                                <span class="tema-gelap">Dark Mode</span>
                            </span>
                            <div id="toggle-tema"></div>
                        </div>

                        {{-- 4. Hubungi admin lewat WhatsApp --}}
                        <a href="https://wa.me/{{ config('kontak.wa_admin') }}?text={{ rawurlencode($pesanWa) }}"
                           target="_blank" rel="noopener noreferrer" class="menu-titik__item">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z"/></svg>
                            Call Owner
                        </a>

                        {{-- 5. Tentang --}}
                        <button type="button" class="menu-titik__item" id="tentangBuka">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 7h2v2h-2zm0 4h2v6h-2zm1-9C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                            About
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>
</div>

<script>
    const app = document.getElementById('app');
    const toggle = document.getElementById('menuToggle');

    // Samakan info untuk pembaca layar dengan keadaan menu saat halaman dibuka
    toggle.setAttribute('aria-expanded', app.classList.contains('sidebar-open'));

    // Tombol ☰: buka/tutup menu samping
    // Tombol ☰: buka/tutup menu samping
    toggle.addEventListener('click', () => {
        const terbuka = app.classList.toggle('sidebar-open');
        toggle.setAttribute('aria-expanded', terbuka);

        // Simpan pilihan (khusus layar lebar) supaya halaman berikutnya tidak berubah
        if (!window.matchMedia('(max-width: 800px)').matches) {
            try {
                localStorage.setItem('menuSamping', terbuka ? 'buka' : 'tutup');
            } catch (e) {}
        }
    });
</script>

{{-- Kotak "Tentang" --}}
<dialog class="tentang" id="tentangDlg" aria-labelledby="tentangJudul">
    <div class="tentang__box">
        <div class="tentang__logo">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 2H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h7v2H8v2h8v-2h-2v-2h7c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H3V4h18v12z"/></svg>
        </div>
        <h2 class="tentang__judul" id="tentangJudul">{{ config('app.name') }}</h2>
        <p class="tentang__sub">Hotel IT Department</p>
        <p class="tentang__isi">An application for recording and monitoring IT issues in hotels: tickets, work status, and reports.</p>
        <dl class="tentang__info">
            <div><dt>Versi</dt><dd>1.0</dd></div>
            <div><dt>Tahun</dt><dd>{{ date('Y') }}</dd></div>
        </dl>
        <button type="button" class="btn-save" id="tentangTutup">Tutup</button>
    </div>
</dialog>

<script>
    (function () {
        const menu   = document.getElementById('menuTitik');
        const tombol = document.getElementById('menuTitikTombol');
        const dlg    = document.getElementById('tentangDlg');

        function buka(ya) {
            menu.classList.toggle('is-buka', ya);
            tombol.setAttribute('aria-expanded', ya);
        }

        // Klik titik tiga: buka atau tutup menu
        tombol.addEventListener('click', () => buka(!menu.classList.contains('is-buka')));

        // Klik di luar menu: tutup. Klik di dalam (misalnya saklar tema) tidak menutup.
        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target)) buka(false);
        });

        // Tombol Esc: tutup menu dan kembalikan fokus ke titik tiga
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && menu.classList.contains('is-buka')) {
                buka(false);
                tombol.focus();
            }
        });

        // Tentang: buka kotak, tutup lewat tombol atau klik di area gelap
        document.getElementById('tentangBuka').addEventListener('click', () => {
            buka(false);
            dlg.showModal();
        });
        document.getElementById('tentangTutup').addEventListener('click', () => dlg.close());
        dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
    })();
</script>

<script>
    // Lonceng ikut menyala sendiri: cek notifikasi baru tiap 30 detik
    (function () {
        const lonceng = document.querySelector('.icon-btn--bell');
        if (!lonceng) return;

        let terakhir = parseInt(lonceng.dataset.jumlah || '0', 10);

        // Pasang angka merah (dibuat kalau belum ada, dihapus kalau jumlahnya 0)
        function tampil(n) {
            let badge = lonceng.querySelector('.badge');
            if (n > 0) {
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'badge';
                    lonceng.appendChild(badge);
                }
                badge.textContent = n > 99 ? '99+' : n;
            } else if (badge) {
                badge.remove();
            }
        }

        // Lonceng berayun sekali
        function berayun() {
            const svg = lonceng.querySelector('svg');
            if (!svg || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            svg.animate(
                [
                    { transform: 'rotate(0)' }, { transform: 'rotate(16deg)' }, { transform: 'rotate(-14deg)' },
                    { transform: 'rotate(11deg)' }, { transform: 'rotate(-9deg)' }, { transform: 'rotate(0)' },
                ],
                { duration: 900, easing: 'ease-in-out' }
            );
        }

        async function cek() {
            if (document.hidden) return; // tab sedang tidak dilihat: tidak perlu cek
            try {
                const res = await fetch(@json(route('notifikasi.jumlah')), {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                });
                if (!res.ok) return;

                const { jumlah } = await res.json();
                tampil(jumlah);
                if (jumlah > terakhir) berayun();
                terakhir = jumlah;
            } catch (e) {
                // jaringan putus: abaikan, coba lagi di putaran berikutnya
            }
        }

        setInterval(cek, 30000);
        document.addEventListener('visibilitychange', () => { if (!document.hidden) cek(); });
    })();
</script>
{{-- Layar konfirmasi (hapus dan logout) --}}
@include('partials.konfirmasi-hapus')
@include('partials.konfirmasi-logout')
{{-- Tempat halaman menyisipkan JavaScript miliknya sendiri (lewat @push('scripts')) --}}
@stack('scripts')
</body>
</html>