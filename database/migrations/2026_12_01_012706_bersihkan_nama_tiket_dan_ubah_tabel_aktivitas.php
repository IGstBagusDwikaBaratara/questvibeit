<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Lepas kaitan aktivitas dengan "nama tiket"
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['ticket_name_id']);
            $table->dropColumn('ticket_name_id');
        });

        // 2. Hapus tabel nama tiket (sudah tidak dipakai)
        Schema::dropIfExists('ticket_names');

        // 3. Ganti nama tabel: tickets menjadi aktivitas
        Schema::rename('tickets', 'aktivitas');
    }

    // Membalikkan (hanya kerangkanya, isi nama tiket yang lama tidak bisa dipulihkan)
    public function down(): void
    {
        Schema::rename('aktivitas', 'tickets');

        Schema::create('ticket_names', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('ticket_name_id')->nullable()->constrained('ticket_names')->nullOnDelete();
        });
    }
};