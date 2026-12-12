<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card title="Total Anak Binaan" :value="$totalAnak . ' Anak'" />
    <x-ui.stat-card title="Hadir di Daycare" :value="$totalHadir . ' Anak'" />
    <x-ui.stat-card title="Belum Check-in" :value="$totalBelumDatang . ' Anak'" />
    <x-ui.stat-card title="Sudah Dijemput" :value="$totalPulang . ' / ' . $totalHadir" />
</div>
