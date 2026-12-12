<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card title="Total Pendaftaran" :value="$totalSemua . ' Berkas'" />
    <x-ui.stat-card title="Menunggu Verifikasi" :value="$totalMenunggu . ' Berkas'" />
    <x-ui.stat-card title="Pendaftaran Diterima" :value="$totalDiterima . ' Anak'" />
    <x-ui.stat-card title="Pendaftaran Ditolak" :value="$totalDitolak . ' Berkas'" />
</div>
