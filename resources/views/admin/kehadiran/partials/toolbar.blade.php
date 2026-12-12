{{-- Toolbar Filter & Navigasi Tanggal Presensi Admin --}}
<x-ui.card :padding="true" class="!p-3 sm:!p-4">
    <form method="GET" action="{{ route('admin.kehadiran.index') }}" class="space-y-2.5">
        {{-- Baris 1: Navigasi Tanggal & Filter Dropdown (Kelompok & Status) --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
            {{-- Navigasi Tanggal Kompak --}}
            <div class="flex items-center gap-1.5 flex-wrap sm:flex-nowrap">
                <div class="inline-flex items-center rounded-lg border p-0.5"
                     style="background-color: var(--bg-surface); border-color: var(--border-color);">
                    <a href="{{ route('admin.kehadiran.index', ['tanggal' => $selectedDate->copy()->subDay()->format('Y-m-d'), 'kelompok_id' => $kelompokFilter, 'status' => $statusFilter, 'search' => $search]) }}"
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
                        title="Pilih Tanggal Presensi"
                    >

                    <a href="{{ route('admin.kehadiran.index', ['tanggal' => $selectedDate->copy()->addDay()->format('Y-m-d'), 'kelompok_id' => $kelompokFilter, 'status' => $statusFilter, 'search' => $search]) }}"
                       class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/5 transition-colors shrink-0"
                       style="color: var(--text-secondary);"
                       title="Hari Berikutnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                @if(!$selectedDate->isToday())
                    <a href="{{ route('admin.kehadiran.index', ['kelompok_id' => $kelompokFilter, 'status' => $statusFilter, 'search' => $search]) }}"
                       class="px-2.5 py-1.5 text-xs font-semibold rounded-lg border text-[var(--primary)] hover:bg-[var(--primary)]/5 transition-colors shrink-0"
                       style="border-color: var(--border-color);"
                       title="Kembali ke Hari Ini">
                        Hari Ini
                    </a>
                @endif

                <span class="text-xs font-semibold hidden sm:inline ml-1" style="color: var(--text-secondary);">
                    {{ $selectedDate->translatedFormat('l, d F Y') }}
                </span>
            </div>

            {{-- Filter Dropdown: Kelompok & Status --}}
            <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
                {{-- Filter Kelompok --}}
                <select
                    name="kelompok_id"
                    onchange="this.form.submit()"
                    class="h-9 px-3 text-xs font-semibold rounded-lg border outline-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                >
                    <option value="">Semua Kelompok</option>
                    @foreach($kelompoks as $kelompok)
                        <option value="{{ $kelompok->id }}" {{ $kelompokFilter == $kelompok->id ? 'selected' : '' }}>
                            {{ $kelompok->nama_kelompok }}
                        </option>
                    @endforeach
                </select>

                {{-- Filter Status --}}
                <select
                    name="status"
                    onchange="this.form.submit()"
                    class="h-9 px-3 text-xs font-semibold rounded-lg border outline-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                >
                    <option value="semua" {{ empty($statusFilter) || $statusFilter === 'semua' ? 'selected' : '' }}>Semua Status</option>
                    <option value="hadir" {{ $statusFilter === 'hadir' ? 'selected' : '' }}>🟢 Hadir di Daycare</option>
                    <option value="sakit" {{ $statusFilter === 'sakit' ? 'selected' : '' }}>🩺 Sakit</option>
                    <option value="izin" {{ $statusFilter === 'izin' ? 'selected' : '' }}>📋 Izin</option>
                    <option value="alpa" {{ $statusFilter === 'alpa' ? 'selected' : '' }}>❌ Alpa</option>
                    <option value="pulang" {{ $statusFilter === 'pulang' ? 'selected' : '' }}>🏠 Sudah Pulang</option>
                    <option value="belum_dicatat" {{ $statusFilter === 'belum_dicatat' ? 'selected' : '' }}>⏳ Belum Dicatat</option>
                </select>
            </div>
        </div>

        {{-- Baris 2: Pencarian Nama Anak --}}
        <div class="pt-2 border-t flex items-center gap-2" style="border-color: var(--border-color);">
            <div class="relative flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Cari nama anak binaan atau panggilan..."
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

            @if(($search ?? '') || $kelompokFilter || ($statusFilter && $statusFilter !== 'semua') || !$selectedDate->isToday())
                <a href="{{ route('admin.kehadiran.index') }}" title="Reset Semua Filter" class="shrink-0">
                    <x-ui.button variant="secondary" size="sm" type="button" class="!h-9 !px-3 text-xs text-rose-500 hover:text-rose-600">
                        Reset
                    </x-ui.button>
                </a>
            @endif
        </div>
    </form>
</x-ui.card>
