<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration = "cetak biru" tabel database.
// Dijalankan dengan perintah: php artisan migrate
return new class extends Migration
{
    // up() dijalankan saat migrate: membuat tabel
    public function up(): void
    {
        // Tabel users: menyimpan akun yang mendaftar
        Schema::create('users', function (Blueprint $table) {
            $table->id();                            // kolom id (primary key, auto increment)
            $table->string('name');                  // nama lengkap
            $table->string('username')->unique();    // username, unique = tidak boleh kembar
            $table->string('password');              // password (disimpan dalam bentuk hash)
            $table->string('role')->default('user'); // peran: user (pelapor), teknisi, admin
            $table->rememberToken();                 // token untuk fitur "ingat saya"
            $table->timestamps();                    // kolom created_at & updated_at
        });

        // Tabel sessions: menyimpan data sesi login (karena SESSION_DRIVER=database)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();                // id sesi
            $table->foreignId('user_id')->nullable()->index(); // pemilik sesi (kosong jika belum login)
            $table->string('ip_address', 45)->nullable();   // alamat IP pengunjung
            $table->text('user_agent')->nullable();         // info browser pengunjung
            $table->longText('payload');                    // isi data sesi
            $table->integer('last_activity')->index();      // waktu aktivitas terakhir
        });
    }

    // down() dijalankan saat rollback: menghapus tabel
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};