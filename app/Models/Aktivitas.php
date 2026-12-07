<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aktivitas extends Model
{
    // Nama tabel ditulis langsung, karena kata Indonesia tidak ikut aturan jamak bahasa Inggris
    protected $table = 'aktivitas';

    // Daftar status dan tulisan yang ditampilkan untuk masing-masing
    public const STATUS = [
        'proses'  => 'Dalam Proses',
        'selesai' => 'Selesai',
    ];

    // Kolom yang boleh diisi lewat create() / update()
    protected $fillable = [
        'user_id', 'tanggal', 'area', 'kategori_utama', 'subkategori',
        'deskripsi', 'gambar', 'status', 'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal'         => 'date', // jadi objek tanggal, bisa diformat ->format('d/m/Y')
            'tanggal_selesai' => 'date',
        ];
    }

    // Akun yang mencatat aktivitas (petugas)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // $aktivitas->gambar_url = alamat gambar, atau null kalau tidak ada gambar
    protected function gambarUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->gambar ? asset('storage/' . $this->gambar) : null
        );
    }

    // $aktivitas->status_label = "Dalam Proses", dst.
    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => self::STATUS[$this->status] ?? $this->status);
    }
}