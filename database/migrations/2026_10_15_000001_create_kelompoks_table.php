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
        Schema::create('kelompoks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelompok'); // Kelompok A, Kelompok B
            $table->string('rentang_usia'); // misal: "6 Bulan - 2 Tahun", "2 - 4 Tahun"
            $table->foreignId('pengasuh_utama_id')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('kapasitas')->default(15);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelompoks');
    }
};
