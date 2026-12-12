{{-- Header Dokumen Khusus Print --}}
<div class="hidden print:block text-center pb-4 border-b border-black">
    <h2 class="text-xl font-bold uppercase tracking-wider">Daycare UIN Siber Syekh Nurjati Cirebon</h2>
    <p class="text-sm font-semibold mt-0.5">Laporan Rekapitulasi Operasional &amp; Presensi</p>
    <p class="text-xs mt-1">
        Periode: <strong>{{ $periodeLabel }}</strong>
        ({{ $startDate->translatedFormat('d M Y') }} – {{ $endDate->translatedFormat('d M Y') }})
    </p>
</div>
