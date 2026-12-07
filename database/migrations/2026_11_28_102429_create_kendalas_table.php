<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendalas', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('nama_pelapor', 100);
            $table->string('kategori_utama', 50);
            $table->string('subkategori', 50);
            $table->text('kendala');
            $table->string('status', 20)->default('proses');
            $table->date('tanggal_selesai')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('solusi')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // akun yang mencatat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendalas');
    }
};