<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manajemen_akademik', function (Blueprint $table) {
            $table->id('id_manajemen');

            // relasi
            $table->unsignedBigInteger('id_pendidik');
            $table->unsignedBigInteger('id_mapel');
            $table->unsignedBigInteger('id_kelas');

            // tambahan
            $table->string('jadwal');
            $table->string('tahun_ajaran');
            $table->enum('semester', ['Ganjil','Genap']);

            $table->timestamps();

            // FOREIGN KEY
            $table->foreign('id_pendidik')
                  ->references('id')
                  ->on('data_pendidiks')
                  ->onDelete('cascade');

            $table->foreign('id_mapel')
                  ->references('id_mapel')
                  ->on('mata_pelajaran')
                  ->onDelete('cascade');

            $table->foreign('id_kelas')
                  ->references('id_kelas')
                  ->on('kelas')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manajemen_akademik');
    }
};