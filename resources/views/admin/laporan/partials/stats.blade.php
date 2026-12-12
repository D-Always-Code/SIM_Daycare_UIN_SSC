{{-- 1. Stat Cards Ringkasan Periode --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-ui.stat-card
        title="Presensi Hadir"
        :value="$rekapHadir . ' Hari'"
        :subtitle="'Total ' . $totalPresensi . ' catatan presensi'"
    />

    <x-ui.stat-card
        title="Sakit & Izin"
        :value="($rekapSakit + $rekapIzin) . ' Hari'"
        :subtitle="$rekapSakit . ' Sakit • ' . $rekapIzin . ' Izin'"
    />

    <x-ui.stat-card
        title="Alpa & Terlambat Jemput"
        :value="$rekapAlpa . ' Alpa'"
        :subtitle="$rekapTerlambatJemput . 'x jemput > 18:00'"
    />

    <x-ui.stat-card
        title="Pendaftaran Periode Ini"
        :value="$pendaftaranTotal . ' Calon'"
        :subtitle="$pendaftaranDiterima . ' Diterima • ' . $pendaftaranMenunggu . ' Menunggu'"
    />
</div>
