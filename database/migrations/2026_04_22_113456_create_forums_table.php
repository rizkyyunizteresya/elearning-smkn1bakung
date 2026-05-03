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
        Schema::create('forums', function (Blueprint $table) {
            $table->id();
        
            $table->string('judul');
            $table->text('deskripsi')->nullable();
        
            // 🔗 RELASI UTAMA
            $table->unsignedBigInteger('id_kelas');
            $table->unsignedBigInteger('id_pendidik');
            $table->unsignedBigInteger('id_mapel');
        
            $table->timestamps(); // created_at = waktu forum dibuat
        
            // 🔗 FK
            $table->foreign('id_kelas')
                ->references('id_kelas')
                ->on('kelas')
                ->cascadeOnDelete();
        
            $table->foreign('id_pendidik')
                ->references('id')
                ->on('data_pendidiks')
                ->cascadeOnDelete();
        
            $table->foreign('id_mapel')
                ->references('id_mapel')
                ->on('mata_pelajaran')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forums');
    }
};
