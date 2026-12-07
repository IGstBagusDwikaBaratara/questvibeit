@extends('layouts.plain')

@section('title', 'Profile')

@section('content')
<section class="sheet sheet--narrow">
    <h1 class="sheet__title">PROFILE ACCOUNT</h1>

    @if (session('status'))
        <div class="notice" role="status">{{ session('status') }}</div>
    @endif

    {{-- enctype="multipart/form-data" WAJIB ada agar form bisa mengirim file.
         Tanpa ini, foto tidak akan terkirim ke server. --}}
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        {{-- ===== Lingkaran foto =====
             Memakai <label for="photo">: menekan lingkaran sama dengan menekan input file,
             sehingga jendela "pilih gambar" langsung terbuka. --}}
        <label class="avatar avatar--edit" for="photo" title="Klik untuk mengganti foto">
            {{-- Gambar foto. Atribut "hidden" dipasang kalau belum ada foto --}}
            <img id="avatarPreview" src="{{ $user->photo_url }}" alt="Foto profil" @unless ($user->photo_url) hidden @endunless>

            {{-- Huruf pertama nama, tampil kalau belum ada foto.
                 mb_ = aman untuk huruf non-Latin --}}
            <span id="avatarInitial" @if ($user->photo_url) hidden @endif>{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>

            {{-- Ikon kamera di pojok sebagai petunjuk bahwa lingkaran ini bisa diklik --}}
            <span class="avatar__cam" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 15.2a3.2 3.2 0 1 0 0-6.4 3.2 3.2 0 0 0 0 6.4zM9 2 7.17 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2h-3.17L15 2H9zm3 15c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z"/></svg>
            </span>
        </label>

        {{-- Input file asli. Disembunyikan secara visual (class sr-only), tetapi tetap
             bisa dijangkau keyboard dan pembaca layar. accept = batasi jenis file di dialog --}}
        <input type="file" id="photo" name="photo" class="sr-only" accept="image/png,image/jpeg,image/webp">

        <p class="avatar-hint" id="avatarHint"> Click Circle for change Your Photo (JPG, PNG, WEBP, maks. 2 MB).</p>
        @error('photo') <p class="form-error form-error--center">{{ $message }}</p> @enderror

        <div class="form-field">
            <label for="name">Your Name</label>
            <input class="input @error('name') input--error @enderror" type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-field">
            <label for="username">Username</label>
            <input class="input @error('username') input--error @enderror" type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required>
            @error('username') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-field">
            <label for="division">Division</label>
            <input class="input @error('division') input--error @enderror" type="text" id="division" name="division" value="{{ old('division', $user->division) }}">
            @error('division') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-field">
            <label for="password">Password</label>
            <input class="input" type="password" id="password" value="********" disabled>
       <p class="form-hint">Want to Change Password? <a href="{{ route('password.edit') }}">Change Password</a></p>
        </div>

        <button type="submit" class="btn-save">UPDATE</button>
    </form>
</section>
@endsection

@push('scripts')
<script>
    const input   = document.getElementById('photo');
    const preview = document.getElementById('avatarPreview');
    const initial = document.getElementById('avatarInitial');
    const hint    = document.getElementById('avatarHint');
    const teksAwal = hint.textContent;

    // Dijalankan setiap kali pengguna memilih file
    input.addEventListener('change', () => {
        const file = input.files[0];
        if (!file) return; // dialog ditutup tanpa memilih

        // Cek ukuran di sisi browser (maks. 2 MB). Server tetap memeriksa lagi.
        if (file.size > 2 * 1024 * 1024) {
            input.value = '';                       // batalkan pilihan
            hint.textContent = 'Ukuran foto melebihi 2 MB. Pilih foto yang lebih kecil.';
            hint.classList.add('avatar-hint--error');
            return;
        }

        // Tampilkan pratinjau foto langsung di lingkaran (belum disimpan ke server)
        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
        initial.hidden = true;

        hint.textContent = 'Foto dipilih. Tekan UPDATE untuk menyimpan.';
        hint.classList.remove('avatar-hint--error');
    });
</script>
@endpush