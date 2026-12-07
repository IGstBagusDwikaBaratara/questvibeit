<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Daftar peran yang sah: kode di database => tulisan yang ditampilkan
    public const PERAN = [
        'admin' => 'Admin',
        'staf'  => 'Staf',
    ];

    // Kolom yang boleh diisi lewat create() / update()
    protected $fillable = ['name', 'username', 'division', 'photo', 'password', 'role'];

    // Kolom yang disembunyikan saat model diubah jadi array/JSON
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // password otomatis di-hash sebelum disimpan
        ];
    }

    // $user->photo_url = alamat foto profil, atau null kalau belum punya foto
    protected function photoUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->photo ? asset('storage/' . $this->photo) : null
        );
    }

    // Apakah akun ini berperan admin?
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}