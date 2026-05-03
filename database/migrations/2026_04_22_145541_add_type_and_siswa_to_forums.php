<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('forums', function (Blueprint $table) {

            // 🔥 TYPE (GURU / SISWA)
            $table->enum('type', ['guru','siswa'])
                  ->default('guru')
                  ->after('deskripsi');

            // 🔥 SISWA (OPTIONAL)
            $table->unsignedBigInteger('id_siswa')->nullable()->after('id_pendidik');

            // 🔗 FOREIGN KEY
            $table->foreign('id_siswa')
                  ->references('id')
                  ->on('siswa')
                  ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::table('forums', function (Blueprint $table) {
            $table->dropForeign(['id_siswa']);
            $table->dropColumn(['type','id_siswa']);
        });
    }
};