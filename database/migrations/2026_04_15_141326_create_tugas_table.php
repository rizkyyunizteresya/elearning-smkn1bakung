<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id('id_tugas');

            $table->unsignedBigInteger('id_pendidik');
            $table->unsignedBigInteger('id_kelas');
            $table->unsignedBigInteger('id_mapel');

            $table->string('judul');
            $table->text('deskripsi')->nullable();

            $table->enum('jenis', ['pg', 'essay']);
            $table->integer('jumlah_soal')->default(0);
            $table->integer('jumlah_pilihan')->nullable();
            $table->integer('nilai_per_soal')->nullable();

            $table->date('tanggal_upload');
            $table->date('deadline');

            $table->timestamps();

            // RELASI
            $table->foreign('id_pendidik')->references('id')->on('data_pendidiks')->onDelete('cascade');
            $table->foreign('id_kelas')->references('id_kelas')->on('kelas')->onDelete('cascade');
            $table->foreign('id_mapel')->references('id_mapel')->on('mata_pelajaran')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
