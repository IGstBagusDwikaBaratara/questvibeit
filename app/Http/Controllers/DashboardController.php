<?php

namespace App\Http\Controllers;

use App\Models\Kendala;
use App\Models\Aktivitas;

class DashboardController extends Controller
{
    public function aktivitas()
    {
        return $this->tampil('aktivitas');
    }

    public function kendala()
    {
        return $this->tampil('kendala');
    }

    // $aktif = tampilan yang terlihat saat halaman dibuka
    private function tampil(string $aktif)
    {
        $tahun = now()->year;

        // Dua tampilan sekaligus dihitung, supaya saklar bisa berpindah tanpa memuat ulang halaman
        $panel = [
            'aktivitas' => $this->ringkasan('aktivitas', $tahun),
            'kendala'   => $this->ringkasan('kendala', $tahun),
        ];

        return view('dashboard', compact('aktif', 'panel', 'tahun'));
    }

    // Isi satu tampilan: kartu angka, jumlah per bulan, dan 5 data terbaru
    private function ringkasan(string $jenis, int $tahun): array
    {
        // Ticket = data aktivitas, Kendala = data kendala
        $model = $jenis === 'kendala' ? Kendala::class : Aktivitas::class;

        $stats = [
            'total'    => $model::count(),
            'hari_ini' => $model::whereDate('tanggal', today())->count(),
            'selesai'  => $model::where('status', 'selesai')->count(),
            'proses'   => $model::where('status', 'proses')->count(),
        ];

        // Jumlah per bulan, tahun berjalan (otomatis nol saat tahun baru)
        $perBulan = $model::whereYear('tanggal', $tahun)
            ->selectRaw('MONTH(tanggal) as bulan, COUNT(*) as jumlah')
            ->groupBy('bulan')
            ->pluck('jumlah', 'bulan');

        $bulan = [];
        for ($i = 1; $i <= 12; $i++) {
            $bulan[] = (int) ($perBulan[$i] ?? 0);
        }

        $terbaru = $model::query()
            ->when($jenis === 'aktivitas', fn ($q) => $q->with('user'))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return compact('jenis', 'stats', 'bulan', 'terbaru');
    }
}