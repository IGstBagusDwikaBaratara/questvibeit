@extends('layouts.plain')

@section('title', 'Change Password')

{{-- Tombol kembali menuju halaman Profil, bukan Dashboard --}}
@section('back', route('profile'))

@section('content')
@section('content')

<section class="sheet sheet--narrow">
    <h1 class="sheet__title">FORM CHANGE PASSWORD</h1>

    {{-- Pesan sukses setelah password berhasil diganti --}}
    @if (session('status'))
        <div class="notice" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf
        {{-- Form HTML hanya mengenal GET/POST, jadi @method('PUT') memberi tahu
             Laravel bahwa ini request PUT (sesuai Route::put di web.php) --}}
        @method('PUT')

        {{-- Username: dipakai untuk memastikan yang mengganti memang pemilik akun --}}
        <div class="form-field">
            <label for="username">Username</label>
            <input class="input @error('username') input--error @enderror" type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" required>
            @error('username') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        {{-- Password lama --}}
        <div class="form-field">
            <label for="password">Password</label>
            <input class="input @error('password') input--error @enderror" type="password" id="password" name="password" autocomplete="current-password" required>
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        {{-- password baru --}}
        <div class="form-field">
            <label for="new_password">New Password</label>
            <input class="input @error('new_password') input--error @enderror" type="password" id="new_password" name="new_password" autocomplete="new-password" required>
            @error('new_password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        {{-- konfirmasi password baru. Nama "new_password_confirmation" wajib persis begini
             agar aturan "confirmed" di controller bisa membandingkannya dengan "new_password" --}}
        <div class="form-field">
            <label for="new_password_confirmation">Confirm Password</label>
            <input class="input" type="password" id="new_password_confirmation" name="new_password_confirmation" autocomplete="new-password" required>
        </div>

        <button type="submit" class="btn-save">UPDATE</button>
    </form>
</section>
@endsection