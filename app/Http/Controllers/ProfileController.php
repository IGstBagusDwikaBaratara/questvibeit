<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Menampilkan halaman profil milik akun yang sedang login
    public function show()
    {
        return view('profile', ['user' => auth()->user()]);
    }

    // Menyimpan perubahan profil saat tombol SAVE ditekan
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'username' => ['required', 'alpha_dash', 'min:4', 'max:30',
                           Rule::unique('users', 'username')->ignore($user->id)],
            'division' => ['nullable', 'string', 'max:50'],
            // Aturan foto: boleh kosong (nullable), harus gambar,
            // hanya jpg/jpeg/png/webp, ukuran maksimal 2048 KB (2 MB)
            'photo'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required'       => 'Nama wajib diisi.',
            'username.required'   => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'username.min'        => 'Username minimal 4 karakter.',
            'username.unique'     => 'Username sudah dipakai.',
            'photo.image'         => 'File harus berupa gambar.',
            'photo.mimes'         => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'photo.max'           => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Buang "photo" dari data teks dulu. Foto diproses terpisah di bawah,
        // supaya kalau tidak ada foto baru, foto lama tidak ikut terhapus.
        unset($data['photo']);

        // Ada foto baru yang dipilih?
        if ($request->hasFile('photo')) {
            // Hapus foto lama dari storage (kalau ada) agar tidak menumpuk
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }

            // Simpan foto baru ke storage/app/public/avatars dengan nama acak,
            // lalu catat lokasinya untuk disimpan di database
            $data['photo'] = $request->file('photo')->store('avatars', 'public');
        }

        $user->update($data);

        return back()->with('status', 'Profile already updated.');
    }
}