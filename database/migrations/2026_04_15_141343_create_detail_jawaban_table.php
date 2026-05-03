<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('detail_jawaban', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_jawaban');
            $table->unsignedBigInteger('id_soal');

            $table->text('jawaban_siswa')->nullable();
            $table->boolean('is_benar')->nullable();

            $table->timestamps();

            $table->foreign('id_jawaban')->references('id_jawaban')->on('jawaban_siswa')->onDelete('cascade');
            $table->foreign('id_soal')->references('id_soal')->on('soal')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_jawaban');
    }
};
