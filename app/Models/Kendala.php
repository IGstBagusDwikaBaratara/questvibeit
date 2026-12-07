<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Kendala extends Model
{
    protected $table = 'kendalas';

    public const STATUS = [
        'proses'  => 'Dalam Proses',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'tanggal', 'nama_pelapor', 'area', 'kategori_utama', 'subkategori', 'kendala', 'gambar',
        'status', 'tanggal_selesai', 'petugas_id', 'solusi', 'user_id',
    ];

    // $kendala->gambar_url = alamat gambar, atau null kalau tidak ada gambar
    protected function gambarUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->gambar ? asset('storage/' . $this->gambar) : null
        );
    }

    // $kendala->status_label = "dalam proses" atau "selesai"
    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => self::STATUS[$this->status] ?? $this->status);
    }

    protected function casts(): array
    {
        return [
            'tanggal'         => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    // Petugas yang menangani kendala
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    // Akun yang mencatat kendala
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}