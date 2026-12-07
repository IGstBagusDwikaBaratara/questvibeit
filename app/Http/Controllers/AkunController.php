<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AkunController extends Controller
{
    // Daftar akun (menu Kelola Akun). Bisa dicari lewat kolom cari di bilah atas.
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $akun = User::query()
            ->when($q !== '', function ($query) use ($q) {
                // Dikelompokkan dalam satu kurung supaya OR tidak merusak syarat lain
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('username', 'like', "%{$q}%")
                      ->orWhere('division', 'like', "%{$q}%")
                      ->orWhere('role', 'like', "%{$q}%");
                });
            })
            ->orderBy('name') // urut abjad
            ->get();

        return view('akun.daftar-akun', compact('akun', 'q'));
    }

    // Form Edit Akun (ikon pensil). $user diisi otomatis dari id di alamat.
    public function edit(User $user)
    {
        return view('akun.ubah-akun', compact('user'));
    }

    // Menyimpan perubahan dari form Edit Akun (tombol UPDATE)
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            // ignore = username milik akun ini sendiri tidak dianggap "sudah dipakai"
            'username' => ['required', 'alpha_dash', 'min:4', 'max:30',
                           Rule::unique('users', 'username')->ignore($user->id)],
            'division' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'name.required'       => 'Name is required.',
            'username.required'   => 'Username is required.',
            'username.alpha_dash' => 'Username only letters, numbers, dashes and underscores.',
            'username.min'        => 'Username minimum 4 character.',
            'username.unique'     => 'Username already used.',
            'password.min'        => 'New Password minimum 6 character.',
        ]);

        // Password diisi = diganti. Kosong = tidak diubah (jangan sampai tersimpan kosong).
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data); // peran tidak ikut diubah di sini

        return redirect()
            ->route('akun.index')
            ->with('status', 'Account successfully updated.');
    }

    // Mengubah peran lewat dropdown di tabel
    public function ubahPeran(Request $request, User $user)
    {
        $request->validate([
            // Hanya kode peran yang ada di daftar User::PERAN yang diterima
            'role' => ['required', Rule::in(array_keys(User::PERAN))],
        ], [
            'role.required' => 'Choose role.',
            'role.in'       => 'Role invalid.',
        ]);

        // Keamanan: admin tidak boleh mengubah perannya sendiri,
        // supaya tidak pernah terjadi kondisi tanpa admin.
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot change your own account role.');
        }

        $user->update(['role' => $request->role]);

        return back()->with('status', "Role {$user->name} turned into " . User::PERAN[$request->role] . '.');
    }

    // Menghapus akun (ikon tong sampah, setelah konfirmasi layar gelap)
    public function destroy(Request $request, User $user)
    {
        // Keamanan: akun yang sedang dipakai tidak boleh dihapus
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot delete an account that is currently in use.');
        }

        // Foto profil dihapus dari storage supaya tidak menumpuk
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        // Notifikasi milik akun ini ikut dibersihkan
        $user->notifications()->delete();

        // Sesi login akun ini dihapus, jadi kalau sedang login langsung keluar
        DB::table('sessions')->where('user_id', $user->id)->delete();

        $nama = $user->name;

        // Tiket buatan akun ini tetap ada (kolom user_id otomatis menjadi kosong)
        $user->delete();

        return redirect()
            ->route('akun.index')
            ->with('status', "{$nama} Account successfully deleted.");
    }
}