<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasswordController extends Controller
{
    // menampilkan form ganti password
    public function edit()
    {
        return view('password');
    }

    // memproses form saat tombol UPDATE ditekan
    public function update(Request $request)
    {
$user = $request->user(); // akun yang sedang login

        $request->validate([
            // Verifikasi: username yang diketik harus sama dengan username akun ini
            'username'     => ['required', Rule::in([$user->username])],
            // current_password = aturan bawaan Laravel yang mencocokkan isian
            // dengan password akun yang sedang login
            'password'     => ['required', 'current_password'],
            // confirmed = harus sama dengan kolom "new_password_confirmation"
            // different:password = tidak boleh sama dengan password lama
            'new_password' => ['required', 'string', 'min:6', 'confirmed', 'different:password'],
        ], [
            'username.required'            => 'Username wajib diisi.',
            'username.in'                  => 'Username tidak sesuai dengan akun yang sedang login.',
            'password.required'            => 'Password lama wajib diisi.',
            'password.current_password'    => 'Password lama salah.',
            'new_password.required'        => 'Password baru wajib diisi.',
            'new_password.min'             => 'Password baru minimal 6 karakter.',
            'new_password.confirmed'       => 'Konfirmasi password tidak sama.',
            'new_password.different'       => 'Password baru tidak boleh sama dengan password lama.',
        ]);

        // Simpan password baru. Otomatis di-hash oleh Model User (cast 'hashed').
        $user->update(['password' => $request->new_password]);

        return back()->with('status', 'Password berhasil diperbaharui.');
    }
}