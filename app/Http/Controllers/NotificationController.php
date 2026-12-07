<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Menampilkan daftar notifikasi milik akun yang sedang login
    public function index(Request $request)
    {
        // Akun yang sedang login. Baris inilah yang mendefinisikan $user.
        $user = $request->user();

        // Ambil 50 notifikasi terbaru (yang paling baru di atas)
        $notifications = $user->notifications()->latest()->take(50)->get();

        // Catat dulu mana yang belum dibaca, supaya tetap bisa diberi warna
        // pembeda di halaman ini walaupun sebentar lagi ditandai "sudah dibaca"
        $baruIds = $notifications->whereNull('read_at')->pluck('id')->all();

        // Tandai semua notifikasi sebagai sudah dibaca (angka merah di lonceng hilang)
        $user->unreadNotifications()->update(['read_at' => now()]);

        return view('notifikasi', compact('notifications', 'baruIds'));
    }
        // Dipanggil JavaScript tiap beberapa detik untuk memperbarui angka merah di lonceng
    public function jumlah(Request $request)
    {
        return response()->json([
            'jumlah' => $request->user()->unreadNotifications()->count(),
        ]);
    }
}