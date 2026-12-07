@extends('layouts.plain')

@section('title', 'Edit Akun')
@section('back', route('akun.index'))

@section('content')
<section class="sheet sheet--narrow">
    <h1 class="sheet__title">EDIT AKUN</h1>

    <form method="POST" action="{{ route('akun.update', $user) }}" novalidate>
        @csrf
        @method('PUT')

        <div class="form-field">
            <label for="name">Nama</label>
            <input class="input @error('name') input--error @enderror" type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-field">
            <label for="username">Username</label>
            <input class="input @error('username') input--error @enderror" type="text" id="username" name="username" value="{{ old('username', $user->username) }}" autocomplete="off" required>
            @error('username') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-field">
            <label for="division">Divisi</label>
            <input class="input @error('division') input--error @enderror" type="text" id="division" name="division" value="{{ old('division', $user->division) }}">
            @error('division') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-field">
            <label for="password">Password Baru (opsional)</label>
            <input class="input @error('password') input--error @enderror" type="password" id="password" name="password" autocomplete="new-password">
            <p class="form-hint">Leave blank if you don't wish to change the password.</p>
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-save">UPDATE</button>
    </form>
</section>
@endsection