<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card title="Total Anak Binaan" :value="$totalAnak . ' Anak'" />
    <x-ui.stat-card title="Laki-laki" :value="$totalLaki . ' Anak'" />
    <x-ui.stat-card title="Perempuan" :value="$totalPerempuan . ' Anak'" />
    <x-ui.stat-card title="Catatan Medis & Alergi" :value="$totalPunyaCatatanMedis . ' Anak'" />
</div>
