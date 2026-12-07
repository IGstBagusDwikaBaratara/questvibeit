<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Aktivitas baru tidak lagi memakai nama tiket, jadi kolomnya boleh kosong.
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['ticket_name_id']);
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->unsignedBigInteger('ticket_name_id')->nullable()->change();
            // Nama tiket dihapus: aktivitasnya tetap ada (tidak ikut terhapus)
            $table->foreign('ticket_name_id')->references('id')->on('ticket_names')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['ticket_name_id']);
            $table->foreign('ticket_name_id')->references('id')->on('ticket_names')->cascadeOnDelete();
        });
    }
};