<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   //menambah kolom "photo" untuk menyimpan lokasi file foto profil user. Kolom ini boleh kosong (nullable).
    // yang disimpan di database hanya teks lokasinya (misalnya avatars/abc123.jpg),
    // file gambarnya sendiri disimpan di folder storage.
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('division'); //boleh kosong
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
    }
};
