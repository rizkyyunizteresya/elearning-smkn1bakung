<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('siswa', function (Blueprint $table) {
        $table->id();

        // foreign key ke kelas
        $table->unsignedBigInteger('id_kelas');

        $table->string('nis');
        $table->string('nama');
        $table->string('jenis_kelamin')->nullable();

        $table->timestamps();

        $table->foreign('id_kelas')
              ->references('id_kelas')
              ->on('kelas')
              ->onDelete('cascade');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
