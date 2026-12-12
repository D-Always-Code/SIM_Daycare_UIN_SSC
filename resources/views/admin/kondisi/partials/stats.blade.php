{{-- 4 Stat Metric Cards Pemantauan Kondisi Admin --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card
        title="Total Anak Terdaftar"
        :value="$totalAnak . ' Anak'"
    />

    <x-ui.stat-card
        title="Kondisi Sehat Ceria"
        :value="$anakSehatNormal . ' Anak'"
    />

    <x-ui.stat-card
        title="Perlu Perhatian"
        :value="$anakPerluPerhatian . ' Anak'"
    />

    <x-ui.stat-card
        title="Perlu Dijemput"
        :value="$anakPerluDijemput . ' Anak'"
    />
</div>
