<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_pendidiks', function (Blueprint $table) {

            // 🔥 TAMBAHAN DI SINI
            $table->foreignId('user_id')->nullable()->after('id')
                  ->constrained('users')
                  ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::table('data_pendidiks', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
