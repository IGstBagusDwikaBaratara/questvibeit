<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Peran sekarang hanya dua: "admin" dan "staf".
return new class extends Migration
{
    public function up(): void
    {
        // Akun lama berperan "user" dijadikan "staf"
        DB::table('users')->where('role', 'user')->update(['role' => 'staf']);

        // Akun baru (misalnya dari halaman Register) otomatis berperan "staf"
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('staf')->change();
        });
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'staf')->update(['role' => 'user']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->change();
        });
    }
};