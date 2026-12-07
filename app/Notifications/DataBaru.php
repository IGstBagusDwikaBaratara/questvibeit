<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class DataBaru extends Notification
{
    // $nama  = siapa yang menambahkan (tampil di depan pesan)
    // $pesan = isi pesan
    // $url   = halaman yang dibuka saat notifikasi diklik (alamat relatif, misalnya /kendala)
    // $jenis = 'aktivitas' atau 'kendala'
    public function __construct(
        public string $nama,
        public string $pesan = 'Baru menambahkan data terbaru.',
        public ?string $url = null,
        public string $jenis = 'aktivitas',
    ) {
    }

    // Jalur pengiriman: 'database' = disimpan di tabel notifications, tampil di halaman notifikasi
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    // Data yang disimpan (JSON di kolom "data"), dibaca oleh halaman notifikasi
    public function toArray(object $notifiable): array
    {
        return [
            'nama'  => $this->nama,
            'pesan' => $this->pesan,
            'url'   => $this->url,
            'jenis' => $this->jenis,
        ];
    }
}