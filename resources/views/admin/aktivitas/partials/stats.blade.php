{{-- 4 Stat Metric Cards Aktivitas Admin --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card
        title="Total Anak Terdaftar"
        :value="$totalAnak . ' Anak'"
    />

    <x-ui.stat-card
        title="Foto Terkumpul Hari Ini"
        :value="$totalFotoHariIni . ' Foto'"
    />

    <x-ui.stat-card
        title="Anak Foto Lengkap (2/2)"
        :value="$anakLengkapFoto . ' / ' . $totalAnak"
    />

    <x-ui.stat-card
        title="Total Catatan Jurnal"
        :value="$totalLogKegiatan . ' Log'"
    />
</div>
