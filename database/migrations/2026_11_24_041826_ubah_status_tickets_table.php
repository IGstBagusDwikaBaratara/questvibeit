<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Status disederhanakan menjadi dua: "proses" (Dalam Proses) dan "selesai".
return new class extends Migration
{
    public function up(): void
    {
        // Tiket lama yang berstatus "baru" dijadikan "proses"
        DB::table('tickets')->where('status', 'baru')->update(['status' => 'proses']);

        // Nilai bawaan tiket baru sekarang "proses"
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('status')->default('proses')->change();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('status')->default('baru')->change();
        });
    }
};