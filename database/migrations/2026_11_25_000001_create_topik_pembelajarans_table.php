<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topik_pembelajarans', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('semester'); // 1 (6 topik) atau 2 (7 topik)
            $table->unsignedTinyInteger('urutan')->default(1);
            $table->string('nama_topik');
            $table->boolean('is_aktif')->default(false)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['semester', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topik_pembelajarans');
    }
};
