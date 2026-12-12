<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card title="Ananda Terdaftar" :value="$totalAnak . ' Anak'" />
    <x-ui.stat-card title="Foto Dokumentasi Hari Ini" :value="$totalFotoHariIni . ' Foto'" />
    <x-ui.stat-card title="Foto Lengkap (2/2)" :value="$anakLengkapFoto . ' / ' . $totalAnak" />
    <x-ui.stat-card title="Catatan Jurnal Harian" :value="$totalLogKegiatan . ' Log'" />
</div>
