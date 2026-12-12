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
        Schema::table('kehadirans', function (Blueprint $table) {
            $table->foreignId('penjemput_resmi_id')
                ->nullable()
                ->after('dijemput_oleh')
                ->constrained('penjemput_resmis')
                ->nullOnDelete();
            $table->index('tanggal');
        });

        Schema::table('aktivitas_harians', function (Blueprint $table) {
            $table->index(['anak_id', 'tanggal']);
            $table->index(['tanggal', 'kategori']);
        });

        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
        });

        Schema::table('anaks', function (Blueprint $table) {
            $table->index('status_aktif');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('anaks', function (Blueprint $table) {
            $table->dropIndex(['status_aktif']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
        });

        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('aktivitas_harians', function (Blueprint $table) {
            $table->dropIndex(['anak_id', 'tanggal']);
            $table->dropIndex(['tanggal', 'kategori']);
        });

        Schema::table('kehadirans', function (Blueprint $table) {
            $table->dropIndex(['tanggal']);
            $table->dropForeign(['penjemput_resmi_id']);
            $table->dropColumn('penjemput_resmi_id');
        });
    }
};

