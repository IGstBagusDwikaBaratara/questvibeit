<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    {{-- Agar tampilan menyesuaikan lebar layar HP --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.tema-awal')
    {{-- {{ }} menampilkan nilai PHP; config('app.name') mengambil APP_NAME dari .env --}}
    <title>Login | {{ config('app.name') }}</title>
    {{-- Font Poppins dari Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Memuat CSS lewat Vite (file: resources/css/auth.css) --}}
    @vite('resources/css/auth.css')
</head>
<body>
<main class="login">

    {{-- ===== Sisi kiri: gambar hotel ===== --}}
    <aside class="login__hero">
        {{-- Gambar hotel berupa SVG (gambar vektor yang ditulis dengan kode).
             Bisa diganti dengan <img src="..."> berisi foto hotel Anda. --}}
        <svg viewBox="0 0 600 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <defs>
                {{-- Warna langit: gradasi dari teal tua ke teal muda --}}
                <linearGradient id="sky" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#1f6a72"/>
                    <stop offset="1" stop-color="#bfe6e3"/>
                </linearGradient>
                {{-- Pola jendela yang diulang-ulang agar tidak perlu menggambar satu per satu --}}
                <pattern id="win" x="182" y="270" width="48" height="47" patternUnits="userSpaceOnUse">
                    <rect x="9" y="8" width="30" height="30" rx="2" fill="#2b6a99"/>
                </pattern>
            </defs>
            <rect width="600" height="900" fill="url(#sky)"/>                       {{-- langit --}}
            <circle cx="470" cy="150" r="46" fill="#fff6d8" opacity=".9"/>          {{-- matahari --}}
            <rect x="50" y="520" width="130" height="260" fill="#e6dfcc"/>          {{-- sayap kiri --}}
            <rect x="420" y="520" width="130" height="260" fill="#e6dfcc"/>         {{-- sayap kanan --}}
            <rect x="170" y="260" width="260" height="520" fill="#e6dfcc"/>         {{-- gedung utama --}}
            <rect x="182" y="270" width="240" height="423" fill="url(#win)"/>       {{-- jendela --}}
            <rect x="160" y="248" width="280" height="16" fill="#2b6a99"/>          {{-- atap --}}
            <rect x="225" y="205" width="150" height="38" rx="4" fill="#2b6a99"/>   {{-- papan nama --}}
            <text x="300" y="232" text-anchor="middle" font-family="Poppins,Arial,sans-serif"
                  font-weight="700" font-size="22" letter-spacing="6" fill="#fff">HOTEL</text>
            <rect x="225" y="722" width="150" height="14" fill="#2b6a99"/>          {{-- kanopi pintu masuk --}}
            <rect x="245" y="736" width="110" height="44" fill="#1c4a6e"/>          {{-- pintu --}}
            <rect y="780" width="600" height="120" fill="#17555c"/>                 {{-- tanah --}}
            <rect x="40" y="820" width="170" height="50" rx="22" fill="#6fd0d6"/>   {{-- kolam renang --}}
        </svg>

        {{-- Teks di atas gambar --}}
        <div class="login__hero-text">
            <h2>{{ config('app.name') }}</h2>
            <p>Report, monitor, and resolve IT issues in one place. </p>
        </div>
    </aside>

    {{-- ===== Sisi kanan: form login ===== --}}
    <section class="login__panel">
        {{-- route('login.process') = alamat tujuan form (POST /login) --}}
        <form method="POST" action="{{ route('login.process') }}" class="login__form" novalidate>
            {{-- @csrf = token keamanan, wajib ada di setiap form POST Laravel --}}
            @csrf
            <h1 class="title">LOGIN ACCOUNT</h1>
            <p class="subtitle">Please Enter Your Username and Password</p>

            {{-- Pesan sukses dari registrasi (dikirim lewat ->with('status', ...)) --}}
            @if (session('status'))
                <div class="alert alert--ok" role="status">{{ session('status') }}</div>
            @endif

            {{-- Kolom username --}}
            <div class="field">
                {{-- @error('username') = bagian ini hanya aktif jika kolom username ada error --}}
                <label class="pill @error('username') pill--error @enderror">
                    {{-- Ikon orang --}}
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-4.4 0-8 2.2-8 5v3h16v-3c0-2.8-3.6-5-8-5Z"/></svg>
                    {{-- old('username') = mengisi ulang username yang tadi diketik jika login gagal --}}
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="username" autocomplete="username" autofocus required>
                </label>
                {{-- Menampilkan pesan error milik kolom username --}}
                @error('username') <p class="error">{{ $message }}</p> @enderror
            </div>

            {{-- Kolom password --}}
            <div class="field">
                <label class="pill @error('password') pill--error @enderror">
                    {{-- Ikon gembok --}}
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M17 9V7a5 5 0 0 0-10 0v2H5v13h14V9h-2Zm-8-2a3 3 0 0 1 6 0v2H9V7Z"/></svg>
                    <input type="password" name="password" placeholder="password" autocomplete="current-password" required>
                </label>
                @error('password') <p class="error">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn">LOGIN</button>

            {{-- Tautan ke halaman registrasi --}}
            <p class="switch">Didn’t have an account? <a href="{{ route('register') }}">Register</a></p>
        </form>
    </section>
</main>
</body>
</html>