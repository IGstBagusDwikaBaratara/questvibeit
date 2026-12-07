<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/auth.css')
</head>
{{-- class page-register memberi latar abu-abu muda (diatur di CSS) --}}
<body class="page-register">
<main class="register">

    {{-- Form registrasi: dikirim ke POST /register --}}
    <form method="POST" action="{{ route('register.process') }}" class="card" novalidate>
        @csrf {{-- token keamanan --}}
        <h1 class="card__title">FORM NEW ACCOUNT</h1>

        {{-- Nama lengkap --}}
        <div class="field">
            <label for="name">Your Name</label>
            {{-- for="name" pada label terhubung dengan id="name" pada input --}}
            <input class="pill pill--input @error('name') pill--error @enderror" type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" autofocus required>
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Username --}}
        <div class="field">
            <label for="username">Username</label>
            <input class="pill pill--input @error('username') pill--error @enderror" type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" required>
            @error('username') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Password --}}
        <div class="field">
            <label for="password">Password</label>
            <input class="pill pill--input @error('password') pill--error @enderror" type="password" id="password" name="password" autocomplete="new-password" required>
            @error('password') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Konfirmasi password.
             Nama "password_confirmation" wajib persis begini agar aturan
             "confirmed" di controller bisa membandingkannya dengan "password". --}}
        <div class="field">
            <label for="password_confirmation">Confirm Password</label>
            <input class="pill pill--input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
        </div>

        <button type="submit" class="btn">SAVE</button>

        <p class="switch">Already Have an Account? <a href="{{ route('login') }}">Login</a></p>
    </form>
</main>
</body>
</html>