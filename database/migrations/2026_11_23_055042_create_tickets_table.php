<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel tiket: satu baris = satu tiket kendala milik sebuah "nama tiket".
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // Milik nama tiket yang mana. cascadeOnDelete = kalau nama tiket
            // dihapus, semua tiket di dalamnya ikut terhapus.
            $table->foreignId('ticket_name_id')->constrained('ticket_names')->cascadeOnDelete();

            // Akun yang membuat tiket (tampil di kolom "Nama").
            // nullOnDelete = kalau akunnya dihapus, tiket tetap ada (kolom jadi kosong).
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->date('tanggal');
            $table->string('kategori_utama');
            $table->string('subkategori');
            $table->text('deskripsi');                // tampil di kolom "Kendala"
            $table->string('gambar')->nullable();     // lokasi file gambar (opsional)
            $table->string('status')->default('baru'); // baru, proses, selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};