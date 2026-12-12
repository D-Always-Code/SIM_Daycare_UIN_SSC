{{-- Kartu Statistik & Rasio --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <x-ui.stat-card
        title="Total Kelompok"
        :value="$totalKelompok . ' Kelas'"
    />

    <x-ui.stat-card
        title="Kapasitas Keseluruhan"
        :value="$totalAnakAktif . ' / ' . $totalKapasitas . ' Anak'"
    />

    <x-ui.stat-card
        title="Pengasuh Bertugas"
        :value="$pengasuhBertugas . ' / ' . $totalPengasuh . ' Pengasuh'"
    />
</div>
