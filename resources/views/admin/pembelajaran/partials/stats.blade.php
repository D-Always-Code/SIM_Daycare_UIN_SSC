{{-- 4 Stat Cards Pembelajaran --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card
        title="Hari Terjadwal"
        :value="$hariTerjadwalCount . ' / 5 Hari'"
    />

    <x-ui.stat-card
        title="Total Kegiatan"
        :value="$totalJadwalMingguan . ' Kegiatan'"
    />

    <x-ui.stat-card
        title="Topik Semester 1"
        :value="$topikSmt1->count() . ' / 6 Topik'"
    />

    <x-ui.stat-card
        title="Topik Semester 2"
        :value="$topikSmt2->count() . ' / 7 Topik'"
    />
</div>
