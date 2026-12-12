{{-- 5 Stat Metric Cards Presensi Kehadiran Admin --}}
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
    <x-ui.stat-card
        title="Total Terdaftar"
        :value="$totalAnak . ' Anak'"
    />

    <x-ui.stat-card
        title="Hadir di Daycare"
        :value="$totalHadir . ' Anak'"
    />

    <x-ui.stat-card
        title="Sakit / Izin"
        :value="($totalSakit + $totalIzin) . ' Anak'"
    />

    <x-ui.stat-card
        title="Alpa (Tanpa Kabar)"
        :value="$totalAlpa . ' Anak'"
    />

    <x-ui.stat-card
        title="Belum Dicatat"
        :value="$totalBelum . ' Anak'"
    />
</div>
