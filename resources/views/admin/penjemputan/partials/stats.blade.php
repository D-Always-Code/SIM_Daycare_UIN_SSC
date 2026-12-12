{{-- Stat Cards Penjemput Resmi --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <x-ui.stat-card
        title="Total Anak Terdaftar"
        :value="$totalAnak . ' Anak'"
    />

    <x-ui.stat-card
        title="Total Penjemput Terdaftar"
        :value="$totalPenjemput . ' Orang'"
    />

    <x-ui.stat-card
        title="Penjemput Aktif"
        :value="$totalAktif . ' Orang'"
    />
</div>
