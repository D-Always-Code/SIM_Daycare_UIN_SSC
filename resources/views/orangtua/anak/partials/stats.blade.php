<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card title="Total Anak Terdaftar" :value="$totalAnak . ' Anak'" />
    <x-ui.stat-card title="Penjemput Resmi" :value="$totalPenjemput . ' Orang'" />
    <x-ui.stat-card title="Kelompok Kelas" :value="$totalKelompok . ' Kelompok'" />
    <x-ui.stat-card title="Catatan Medis" :value="$totalAlergi . ' Anak'" />
</div>
