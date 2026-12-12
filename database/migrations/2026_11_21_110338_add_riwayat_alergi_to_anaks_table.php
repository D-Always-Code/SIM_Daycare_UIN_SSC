<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anaks', function (Blueprint $table) {
            // Kolom baru khusus riwayat alergi (makanan, obat, dsb.)
            $table->text('riwayat_alergi')->nullable()->after('catatan_medis');
        });

        // Migrasi data lama: pindahkan isi catatan_medis ke riwayat_alergi,
        // lalu kosongkan catatan_medis agar tidak dobel.
        // Asumsi: semua data lama adalah data alergi (sesuai label form sebelumnya).
        DB::statement('UPDATE anaks SET riwayat_alergi = catatan_medis, catatan_medis = NULL WHERE catatan_medis IS NOT NULL AND catatan_medis != \'\'');
    }

    public function down(): void
    {
        // Kembalikan data dari riwayat_alergi ke catatan_medis sebelum drop kolom
        DB::statement('UPDATE anaks SET catatan_medis = COALESCE(catatan_medis, \'\') || CASE WHEN catatan_medis IS NOT NULL AND catatan_medis != \'\' AND riwayat_alergi IS NOT NULL THEN \' | \' || riwayat_alergi WHEN riwayat_alergi IS NOT NULL THEN riwayat_alergi ELSE \'\' END WHERE riwayat_alergi IS NOT NULL');

        Schema::table('anaks', function (Blueprint $table) {
            $table->dropColumn('riwayat_alergi');
        });
    }
};
