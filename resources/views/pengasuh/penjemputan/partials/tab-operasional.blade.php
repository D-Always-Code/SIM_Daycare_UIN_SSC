{{-- ==================== TAB 1: OPERASIONAL PENJEMPUTAN HARI INI ==================== --}}

{{-- TOOLBAR FILTER & PENCARIAN PENJEMPUTAN (RESPONSIF MOBILE-FRIENDLY) --}}
<x-ui.card :padding="true" class="!p-3 sm:!p-4">
    <form method="GET" action="{{ route('pengasuh.penjemputan.index') }}" class="space-y-2.5">
        <input type="hidden" name="tab" value="operasional">

        {{-- Baris 1: Navigasi Tanggal & Dropdown Status (Mobile: Bersanding Rapi, Desktop: Sejajar) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
            {{-- Navigasi Tanggal Kompak --}}
            <div class="flex items-center gap-1.5 flex-wrap sm:flex-nowrap">
                <div class="inline-flex items-center rounded-lg border p-0.5"
                     style="background-color: var(--bg-surface); border-color: var(--border-color);">
                    <a href="{{ route('pengasuh.penjemputan.index', ['tab' => 'operasional', 'tanggal' => $selectedDate->copy()->subDay()->format('Y-m-d'), 'search' => $search, 'status' => $statusFilter]) }}"
                       class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/5 transition-colors shrink-0"
                       style="color: var(--text-secondary);"
                       title="Hari Sebelumnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ $selectedDate->format('Y-m-d') }}"
                        onchange="this.form.submit()"
                        class="h-7.5 px-2 text-xs font-bold rounded-md bg-transparent border-0 outline-none cursor-pointer"
                        style="color: var(--text-primary);"
                        title="Pilih Tanggal Penjemputan"
                    >

                    <a href="{{ route('pengasuh.penjemputan.index', ['tab' => 'operasional', 'tanggal' => $selectedDate->copy()->addDay()->format('Y-m-d'), 'search' => $search, 'status' => $statusFilter]) }}"
                       class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/5 transition-colors shrink-0"
                       style="color: var(--text-secondary);"
                       title="Hari Berikutnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                @if(!$selectedDate->isToday())
                    <a href="{{ route('pengasuh.penjemputan.index', ['tab' => 'operasional', 'status' => $statusFilter, 'search' => $search]) }}"
                       class="px-2.5 py-1.5 text-xs font-semibold rounded-lg border text-[var(--primary)] hover:bg-[var(--primary)]/5 transition-colors shrink-0"
                       style="border-color: var(--border-color);"
                       title="Kembali ke Hari Ini">
                        Hari Ini
                    </a>
                @endif

                <span class="text-xs font-semibold hidden md:inline ml-1" style="color: var(--text-secondary);">
                    {{ $selectedDate->translatedFormat('l, d F Y') }}
                </span>
            </div>

            {{-- Dropdown Status Penjemputan --}}
            <div class="w-full sm:w-auto">
                <select
                    name="status"
                    onchange="this.form.submit()"
                    class="w-full sm:w-56 h-9 px-3 text-xs font-semibold rounded-lg border outline-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                >
                    <option value="semua" {{ empty($statusFilter) || $statusFilter === 'semua' ? 'selected' : '' }}>
                        Semua Status ({{ $totalAnak }})
                    </option>
                    <option value="di_daycare" {{ $statusFilter === 'di_daycare' ? 'selected' : '' }}>
                        🏫 Sedang di Daycare ({{ $totalDiDaycare }})
                    </option>
                    <option value="menunggu" {{ $statusFilter === 'menunggu' ? 'selected' : '' }}>
                        ⏳ Antrean Menunggu ({{ $totalMenunggu }})
                    </option>
                    <option value="sudah_dijemput" {{ $statusFilter === 'sudah_dijemput' ? 'selected' : '' }}>
                        🏠 Sudah Dijemput ({{ $totalSudahDijemput }})
                    </option>
                    <option value="tidak_hadir" {{ $statusFilter === 'tidak_hadir' ? 'selected' : '' }}>
                        ⚪ Tidak Hadir / Izin ({{ $totalTidakHadir }})
                    </option>
                </select>
            </div>
        </div>

        {{-- Baris 2: Pencarian Nama Anak --}}
        <div class="pt-2 border-t flex items-center gap-2" style="border-color: var(--border-color);">
            <div class="relative flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama anak binaan..."
                    class="w-full h-9 pl-8.5 pr-3 text-xs rounded-lg border outline-none transition-colors"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                />
                <svg class="w-4 h-4 absolute left-2.5 top-2.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <x-ui.button variant="primary" size="sm" type="submit" class="!h-9 !px-3.5 text-xs shrink-0">
                Cari
            </x-ui.button>

            @if($search || ($statusFilter && $statusFilter !== 'semua') || !$selectedDate->isToday())
                <a href="{{ route('pengasuh.penjemputan.index', ['tab' => 'operasional']) }}" title="Reset Semua Filter" class="shrink-0">
                    <x-ui.button variant="secondary" size="sm" type="button" class="!h-9 !px-3 text-xs text-rose-500 hover:text-rose-600">
                        Reset
                    </x-ui.button>
                </a>
            @endif
        </div>
    </form>
</x-ui.card>

{{-- GRID KARTU OPERASIONAL PENJEMPUTAN (Maksimal 2 Kolom) --}}
@if($paginatedData->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($paginatedData as $index => $anak)
            @include('pengasuh.penjemputan.partials.card-anak', ['anak' => $anak])
        @endforeach
    </div>
@else
    <x-ui.card :padding="true">
        <x-ui.empty-state
            title="Belum Ada Agenda Penjemputan Hari Ini"
            description="Belum ada proses kepulangan atau serah terima anak ke penjemput resmi yang dicatat hari ini."
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </x-slot:icon>
        </x-ui.empty-state>
    </x-ui.card>
@endif

{{-- FOOTER INFO COUNT & PAGINATION OPERASIONAL --}}
<x-ui.card :padding="true">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <span class="text-xs font-medium" style="color: var(--text-secondary);">
            Menampilkan <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $paginatedData->firstItem() ?? 0 }} - {{ $paginatedData->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $paginatedData->total() }}</span> anak binaan
        </span>

        <x-ui.pagination
            :current="$paginatedData->currentPage()"
            :total="$paginatedData->lastPage()"
            :prevUrl="$paginatedData->previousPageUrl()"
            :nextUrl="$paginatedData->nextPageUrl()"
        />
    </div>
</x-ui.card>
