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
    Schema::create('materi', function (Blueprint $table) {
        $table->id('id_materi');
        $table->unsignedBigInteger('id_pendidik');
        $table->unsignedBigInteger('id_kelas');
        $table->unsignedBigInteger('id_mapel');

        $table->string('judul');
        $table->text('deskripsi')->nullable();
        $table->string('file')->nullable();

        $table->date('tanggal_upload');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materi');
    }
};
