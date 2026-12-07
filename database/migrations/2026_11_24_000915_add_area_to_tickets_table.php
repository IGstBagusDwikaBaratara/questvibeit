<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            //  nulable = tiket lama yang sudah ada boleh belum punya area
            $table->string('area')->nulllable()->after('tanggal');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('area');
        });
    }
};
