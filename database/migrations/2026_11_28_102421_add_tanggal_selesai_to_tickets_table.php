<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->date('tanggal_selesai')->nullable()->after('status');
        });

        // Aktivitas lama yang sudah berstatus selesai: tanggal selesainya diisi dari tanggal terakhir diubah
        DB::table('tickets')
            ->where('status', 'selesai')
            ->whereNull('tanggal_selesai')
            ->update(['tanggal_selesai' => DB::raw('DATE(updated_at)')]);
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('tanggal_selesai');
        });
    }
};