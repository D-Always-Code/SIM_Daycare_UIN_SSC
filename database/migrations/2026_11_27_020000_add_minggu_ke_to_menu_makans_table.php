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
        Schema::table('menu_makans', function (Blueprint $table) {
            $table->unsignedTinyInteger('minggu_ke')->default(1)->after('id')->index();
            $table->index(['minggu_ke', 'hari', 'sesi', 'kelompok_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_makans', function (Blueprint $table) {
            $table->dropIndex(['minggu_ke', 'hari', 'sesi', 'kelompok_id']);
            $table->dropColumn('minggu_ke');
        });
    }
};
