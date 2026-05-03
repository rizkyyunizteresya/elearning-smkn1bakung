<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->dateTime('waktu_submit')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('jawaban_siswa', function (Blueprint $table) {
            $table->dropColumn('waktu_submit');
        });
    }
};