<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();

            // 🔥 SESUAI MODEL KAMU
            $table->unsignedBigInteger('id_pendidik');
            $table->unsignedBigInteger('id_kelas');
            $table->unsignedBigInteger('id_mapel');

            // data meeting
            $table->string('judul');
            $table->text('deskripsi')->nullable();

            // waktu
            $table->dateTime('start_time');
            $table->dateTime('end_time');

            // jitsi room
            $table->string('room_name')->unique();

            // status meeting
            $table->enum('status', ['scheduled', 'ongoing', 'finished'])
                  ->default('scheduled');

            $table->timestamps();

            // 🔥 FOREIGN KEY
            $table->foreign('id_pendidik')
                ->references('id')->on('data_pendidiks')
                ->onDelete('cascade');

            $table->foreign('id_kelas')
                ->references('id_kelas')->on('kelas')
                ->onDelete('cascade');

            $table->foreign('id_mapel')
                ->references('id_mapel')->on('mata_pelajaran')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
