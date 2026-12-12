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
        Schema::create('aktivitas_harians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anak_id')->constrained('anaks')->cascadeOnDelete();
            $table->foreignId('pengasuh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal');
            $table->time('waktu');
            $table->enum('kategori', ['aktivitas', 'makan', 'tidur', 'kesehatan']);
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('foto_url')->nullable(); // Mendukung 2 foto/hari (PRD BR-07)
            $table->json('detail')->nullable(); // Untuk data spesifik (porsi makan, suhu tubuh, durasi tidur)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aktivitas_harians');
    }
};
