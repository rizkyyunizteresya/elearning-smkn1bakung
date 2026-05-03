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
        Schema::create('absensi_meetings', function (Blueprint $table) {
            $table->id();
        
            $table->unsignedBigInteger('meeting_id');
            $table->unsignedBigInteger('id_siswa');
        
            $table->timestamp('waktu_masuk')->nullable();
            $table->timestamp('waktu_keluar')->nullable();
        
            $table->integer('durasi')->nullable(); // menit
        
            $table->enum('status', ['hadir','terlambat','tidak_hadir'])->default('hadir');
        
            $table->timestamps();
        
            // relasi
            $table->foreign('meeting_id')->references('id')->on('meetings')->onDelete('cascade');
            $table->foreign('id_siswa')->references('id')->on('siswa')->onDelete('cascade');
        
            // 🔥 biar tidak double absen
            $table->unique(['meeting_id','id_siswa']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi_meetings');
    }
};
