<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pembelajarans', function (Blueprint $table) {
            $table->id();
            $table->string('hari', 20)->index(); // senin .. sabtu
            $table->foreignId('topik_pembelajaran_id')->nullable()->constrained('topik_pembelajarans')->nullOnDelete();
            $table->foreignId('kelompok_id')->nullable()->constrained('kelompoks')->nullOnDelete();
            $table->string('waktu', 10)->default('09:00');
            $table->string('nama_kegiatan');
            $table->text('deskripsi')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['hari', 'kelompok_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pembelajarans');
    }
};
