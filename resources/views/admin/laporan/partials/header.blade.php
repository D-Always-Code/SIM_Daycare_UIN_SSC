{{-- Header Halaman & Filter Periode (Sembunyi saat cetak) --}}
<div class="space-y-4 pb-4 border-b print:hidden" style="border-color: var(--border-color);">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                    Laporan Rekapitulasi Operasional
                </h1>
                <x-ui.badge variant="primary">{{ $periodeLabel }}</x-ui.badge>
            </div>
            <p class="text-xs mt-1" style="color: var(--text-secondary);">
                Rekap kehadiran &amp; ketepatan waktu, pendaftaran &amp; okupansi kelas, aktivitas pengasuhan, serta penjemput resmi.
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.dashboard') }}">
                <x-ui.button variant="secondary" size="sm">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Dashboard
                </x-ui.button>
            </a>
            <x-ui.button variant="primary" size="sm" onclick="window.print()">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak / PDF
            </x-ui.button>
        </div>
    </div>

    {{-- Bar Filter Periode Global --}}
    <form method="GET" action="{{ route('admin.laporan.index') }}"
          class="flex flex-wrap items-center gap-2.5 p-3 rounded-xl border"
          style="background-color: var(--bg-surface); border-color: var(--border-color);">
        <input type="hidden" name="kelompok_id" value="{{ $kelompokId }}">

        <span class="text-xs font-semibold mr-1" style="color: var(--text-secondary);">Rentang Waktu:</span>

        <select
            name="periode"
            onchange="this.form.submit()"
            class="h-8.5 px-2.5 text-xs font-medium rounded-lg border outline-none cursor-pointer"
            style="background-color: var(--bg-base); border-color: var(--border-color); color: var(--text-primary);"
        >
            <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>Per Bulan</option>
            <option value="semester" {{ $periode === 'semester' ? 'selected' : '' }}>Per Semester (Gasal / Genap)</option>
        </select>

        @if($periode === 'semester')
            <select
                name="semester"
                onchange="this.form.submit()"
                class="h-8.5 px-2.5 text-xs rounded-lg border outline-none cursor-pointer"
                style="background-color: var(--bg-base); border-color: var(--border-color); color: var(--text-primary);"
            >
                <option value="genap" {{ $semester === 'genap' ? 'selected' : '' }}>Semester Genap (Jan – Jun)</option>
                <option value="gasal" {{ $semester === 'gasal' ? 'selected' : '' }}>Semester Gasal (Jul – Des)</option>
            </select>
        @else
            <select
                name="bulan"
                onchange="this.form.submit()"
                class="h-8.5 px-2.5 text-xs rounded-lg border outline-none cursor-pointer"
                style="background-color: var(--bg-base); border-color: var(--border-color); color: var(--text-primary);"
            >
                @for($m = 1; $m <= 12; $m++)
                    @php $mStr = str_pad($m, 2, '0', STR_PAD_LEFT); @endphp
                    <option value="{{ $mStr }}" {{ $bulan == $mStr ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
        @endif

        <select
            name="tahun"
            onchange="this.form.submit()"
            class="h-8.5 px-2.5 text-xs rounded-lg border outline-none cursor-pointer"
            style="background-color: var(--bg-base); border-color: var(--border-color); color: var(--text-primary);"
        >
            @foreach($tahunOptions as $y)
                <option value="{{ $y }}" {{ (int)$tahun === (int)$y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>

        <span class="text-[11px] ml-auto" style="color: var(--text-muted);">
            Rentang: {{ $startDate->translatedFormat('d M Y') }} – {{ $endDate->translatedFormat('d M Y') }}
        </span>
    </form>
</div>
