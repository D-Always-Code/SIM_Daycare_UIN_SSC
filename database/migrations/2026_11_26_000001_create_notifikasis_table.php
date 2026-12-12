<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul');
            $table->text('pesan');
            $table->string('tipe', 40)->default('info')->index(); // pendaftaran, kehadiran, penjemputan, kondisi, darurat, anak
            $table->string('level', 20)->default('info'); // info, success, warning, danger
            $table->string('tautan')->nullable();
            $table->timestamp('dibaca_pada')->nullable()->index();
            $table->timestamps();

            $table->index(['user_id', 'dibaca_pada']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasis');
    }
};
