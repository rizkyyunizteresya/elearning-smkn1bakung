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
        Schema::create('forum_messages', function (Blueprint $table) {
            $table->id();
        
            $table->unsignedBigInteger('forum_id');
        
            // 🔥 PENGIRIM (SALAH SATU TERISI)
            $table->unsignedBigInteger('id_pendidik')->nullable();
            $table->unsignedBigInteger('id_siswa')->nullable();
        
            $table->text('message');
        
            // 🔁 REPLY
            $table->unsignedBigInteger('reply_to')->nullable();
        
            // 📎 FILE (opsional)
            $table->string('file')->nullable();
            $table->string('image')->nullable();
        
            // ⏰ WAKTU
            $table->timestamps(); 
            // created_at = waktu kirim pesan
            // updated_at = kalau edit (optional ke depan)
        
            // 🔗 FK
            $table->foreign('forum_id')
                ->references('id')
                ->on('forums')
                ->cascadeOnDelete();
        
            $table->foreign('id_pendidik')
                ->references('id')
                ->on('data_pendidiks')
                ->cascadeOnDelete();
        
            $table->foreign('id_siswa')
                ->references('id')
                ->on('siswa')
                ->cascadeOnDelete();
        
            $table->foreign('reply_to')
                ->references('id')
                ->on('forum_messages')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forum_messages');
    }
};
