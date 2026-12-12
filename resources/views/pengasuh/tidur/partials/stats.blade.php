<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card title="Anak Tanggung Jawab" :value="$totalAnak . ' Anak'" />
    <x-ui.stat-card title="Sedang Tidur Siang" :value="$anakSedangTidur . ' Anak'" />
    <x-ui.stat-card title="Selesai Tidur (Bangun)" :value="$anakSelesaiTidur . ' / ' . $totalAnak" />
    <x-ui.stat-card title="Belum Tidur Siang" :value="$anakBelumTidur . ' Anak'" />
</div>
