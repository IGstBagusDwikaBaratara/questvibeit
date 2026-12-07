<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

// Controller = tempat logika yang menangani request dari browser.
// Controller ini mengurus login, registrasi, dan logout.
class AuthController extends Controller
{
    // Menampilkan halaman login (file: resources/views/auth/login.blade.php)
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses form login saat tombol LOGIN ditekan
    public function login(Request $request)
    {
        // validate() memeriksa isian form. Jika tidak lolos, otomatis
        // kembali ke halaman sebelumnya membawa pesan error.
        // Argumen kedua = pesan error dalam bahasa Indonesia.
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username is required.',
            'password.required' => 'Password is required.',
        ]);
        // Batasi tebakan: maksimal 5 percobaan per menit untuk kombinasi username dan alamat IP
        $kunci = Str::lower($credentials['username']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);

            return back()
                ->withErrors(['username' => "Too many attempts. Try again in {$detik} seconds."])
                ->onlyInput('username');
        }

        // Auth::attempt mencocokkan username & password dengan tabel users.
        // Password yang diketik di-hash lalu dibandingkan dengan yang tersimpan.
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Buat ulang ID sesi setelah login (mencegah pembajakan sesi)
            $request->session()->regenerate();
            RateLimiter::clear($kunci); // login berhasil: hitungan dihapus

        // Arahkan ke halaman yang tadinya dituju, atau ke dashboard
        // Layar sambutan dulu. Halaman tujuan (yang tadinya dituju, atau dashboard)
        // dititipkan lewat sesi, lalu layar sambutan meneruskan ke sana.
        $tujuan = redirect()->intended(route('dashboard'))->getTargetUrl();

        return redirect()->route('memuat')->with('tujuan', $tujuan);
        }

        // Login gagal: kembali ke form, tampilkan pesan error,
        // dan isi ulang kolom username (password sengaja tidak diisi ulang)
        RateLimiter::hit($kunci, 60); // catat satu kegagalan, hitungan hilang setelah 60 detik
        return back()
            ->withErrors(['username' => 'Username atau password salah.'])
            ->onlyInput('username');
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses form registrasi saat tombol SAVE ditekan
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            // alpha_dash = hanya huruf, angka, strip (-), dan garis bawah (_)
            // unique:users,username = tidak boleh sama dengan username yang sudah ada
            'username' => ['required', 'alpha_dash', 'min:4', 'max:30', 'unique:users,username'],
            // confirmed = harus sama dengan kolom "password_confirmation"
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required'       => 'Nama wajib diisi.',
            'username.required'   => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'username.min'        => 'Username minimal 4 karakter.',
            'username.unique'     => 'Username sudah dipakai.',
            'password.required'   => 'Password wajib diisi.',
            'password.min'        => 'Password minimal 6 karakter.',
            'password.confirmed'  => 'Konfirmasi password tidak sama.',
        ]);

        // Simpan akun baru ke tabel users.
        // Role otomatis "user" (default di migration), password otomatis di-hash (lihat Model).
        User::create($data);

        // Arahkan ke halaman login sambil membawa pesan sukses
        return redirect()
            ->route('login')
            ->with('status', 'Akun berhasil dibuat. Silakan login.');
    }
    // Layar sambutan setelah login (resources/views/auth/memuat.blade.php)
    public function memuat()
    {
        // Kalau halaman ini dibuka ulang (sesinya sudah habis), langsung ke dashboard
        return view('auth.memuat', ['tujuan' => session('tujuan', route('dashboard'))]);
    }

    // Logout
    public function logout(Request $request)
    {

        Auth::logout();                          // hapus status login
        $request->session()->invalidate();       // hapus semua data sesi
        $request->session()->regenerateToken();  // buat token CSRF baru

        return redirect()->route('login');
    }
}