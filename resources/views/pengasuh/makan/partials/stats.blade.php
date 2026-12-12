<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card title="Anak Tanggung Jawab" :value="$totalAnak . ' Anak'" />
    <x-ui.stat-card title="Makan Siang Selesai" :value="$makanSiangSelesai . ' / ' . $totalAnak" />
    <x-ui.stat-card title="Tingkat Nafsu Makan" :value="$persenMakanHabis . '%'" />
    <x-ui.stat-card title="Perlu Perhatian" :value="$anakPerluPerhatian . ' Anak'" />
</div>
