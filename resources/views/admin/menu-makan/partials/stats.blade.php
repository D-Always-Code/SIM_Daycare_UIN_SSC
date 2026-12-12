{{-- Statistik Ringkasan Menu Terencana Hari Ini --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card
        title="Snack Pagi (09:00)"
        :value="$menuPagiCount > 0 ? $menuPagiCount . ' Menu' : 'Belum Diisi'"
        :subtitle="'M' . $activeMinggu . ' • ' . $daftarHari[$activeHari]"
    />

    <x-ui.stat-card
        title="Makan Siang (11:30)"
        :value="$menuSiangCount > 0 ? $menuSiangCount . ' Menu' : 'Belum Diisi'"
        :subtitle="'M' . $activeMinggu . ' • ' . $daftarHari[$activeHari]"
    />

    <x-ui.stat-card
        title="Snack Sore (14:30)"  
        :value="$menuSoreCount > 0 ? $menuSoreCount . ' Menu' : 'Belum Diisi'"
        :subtitle="'M' . $activeMinggu . ' • ' . $daftarHari[$activeHari]"
    />

    <x-ui.stat-card
        title="Total Minggu Ke-{{ $activeMinggu }}"
        :value="$totalMenuMingguAktif . ' Menu'"
        :subtitle="'Semua Siklus: ' . $totalSemuaMenu . ' Menu'"
    />
</div>
