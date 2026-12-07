<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_names', function (Blueprint $table) {
            // nullable = nama lama yang sudah ada boleh belum punya pembuat
            $table->foreignId('user_id')->nullable()->after('name')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ticket_names', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};