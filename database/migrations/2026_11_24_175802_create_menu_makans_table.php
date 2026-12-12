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
        Schema::create('menu_makans', function (Blueprint $table) {
            $table->id();
            $table->string('hari', 20)->index(); // senin, selasa, rabu, kamis, jumat, sabtu
            $table->enum('sesi', ['pagi', 'siang', 'sore'])->index();
            $table->foreignId('kelompok_id')->nullable()->constrained('kelompoks')->onDelete('cascade');
            $table->string('nama_menu');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Index gabungan untuk pencarian cepat
            $table->index(['hari', 'sesi', 'kelompok_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_makans');
    }
};
