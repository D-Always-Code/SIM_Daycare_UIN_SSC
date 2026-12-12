{{-- Stat Cards Data Anak --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <x-ui.stat-card
        title="Total Keseluruhan"
        :value="$totalSemua . ' Anak'"
    />

    <x-ui.stat-card
        title="Status Aktif"
        :value="$totalAktif . ' Anak'"
    />

    <x-ui.stat-card
        title="Status Non-Aktif / Lulus"
        :value="$totalNonaktif . ' Anak'"
    />
</div>
