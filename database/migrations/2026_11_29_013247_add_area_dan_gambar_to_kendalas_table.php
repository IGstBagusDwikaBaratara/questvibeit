<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kendalas', function (Blueprint $table) {
            $table->string('area', 100)->nullable()->after('nama_pelapor');
            $table->string('gambar')->nullable()->after('kendala');
        });
    }

    public function down(): void
    {
        Schema::table('kendalas', function (Blueprint $table) {
            $table->dropColumn(['area', 'gambar']);
        });
    }
};