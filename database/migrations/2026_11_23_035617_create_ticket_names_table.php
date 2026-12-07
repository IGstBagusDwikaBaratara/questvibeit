<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel daftar "nama tiket" (jenis kendala), misalnya: Jaringan Internet, Printer, CCTV.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_names', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // unique = tidak boleh ada nama yang sama
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_names');
    }
};