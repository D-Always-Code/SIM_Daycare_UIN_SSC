<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card title="Anak Tanggung Jawab" :value="$totalAnak . ' Anak'" />
    <x-ui.stat-card title="Anak Hadir Hari Ini" :value="$totalHadir . ' Anak'" />
    <x-ui.stat-card title="Antrean Menunggu" :value="$totalMenunggu . ' Anak'" />
    <x-ui.stat-card title="Sudah Dijemput" :value="$totalSudahDijemput . ' Anak'" />
</div>
