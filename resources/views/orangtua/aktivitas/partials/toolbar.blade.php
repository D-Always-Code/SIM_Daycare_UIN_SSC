{{-- TOOLBAR FILTER & NAVIGASI TANGGAL AKTIVITAS ORANG TUA --}}
<x-ui.card :padding="true" class="!p-3 sm:!p-4">
    <form method="GET" action="{{ route('orangtua.aktivitas.index') }}" class="space-y-2.5">
        {{-- Baris 1: Navigasi Tanggal & Dropdown Kategori + Anak --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
            {{-- Navigasi Tanggal Kompak --}}
            <div class="flex items-center gap-1.5 flex-wrap sm:flex-nowrap">
                <div class="inline-flex items-center rounded-lg border p-0.5"
                     style="background-color: var(--bg-surface); border-color: var(--border-color);">
                    <a href="{{ route('orangtua.aktivitas.index', ['tanggal' => $selectedDate->copy()->subDay()->format('Y-m-d'), 'search' => $search, 'kategori' => $kategoriFilter, 'anak_id' => $anakFilter]) }}"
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
                        class="h-8 px-2 text-xs font-semibold rounded-md border-0 bg-transparent outline-none cursor-pointer"
                        style="color: var(--text-primary);"
                        title="Pilih Tanggal Aktivitas"
                    >

                    <a href="{{ route('orangtua.aktivitas.index', ['tanggal' => $selectedDate->copy()->addDay()->format('Y-m-d'), 'search' => $search, 'kategori' => $kategoriFilter, 'anak_id' => $anakFilter]) }}"
                       class="p-1.5 rounded-md hover:bg-black/5 dark:hover:bg-white/5 transition-colors shrink-0"
                       style="color: var(--text-secondary);"
                       title="Hari Berikutnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                @if(!$selectedDate->isToday())
                    <a href="{{ route('orangtua.aktivitas.index', ['kategori' => $kategoriFilter, 'anak_id' => $anakFilter, 'search' => $search]) }}"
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

            {{-- Filter Kategori & Filter Anak --}}
            <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
                {{-- Dropdown Kategori --}}
                <select
                    name="kategori"
                    onchange="this.form.submit()"
                    class="w-full sm:w-auto h-9 px-3 text-xs font-semibold rounded-lg border outline-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                >
                    <option value="semua" {{ empty($kategoriFilter) || $kategoriFilter === 'semua' ? 'selected' : '' }}>
                        Semua Kategori ({{ $countSemua }})
                    </option>
                    <option value="kehadiran" {{ $kategoriFilter === 'kehadiran' ? 'selected' : '' }}>
                        📍 Kehadiran ({{ $countKehadiran }})
                    </option>
                    <option value="aktivitas" {{ $kategoriFilter === 'aktivitas' ? 'selected' : '' }}>
                        🎨 Edukasi ({{ $countAktivitas }})
                    </option>
                    <option value="makan" {{ $kategoriFilter === 'makan' ? 'selected' : '' }}>
                        🍱 Makan ({{ $countMakan }})
                    </option>
                    <option value="tidur" {{ $kategoriFilter === 'tidur' ? 'selected' : '' }}>
                        💤 Tidur ({{ $countTidur }})
                    </option>
                    <option value="kesehatan" {{ $kategoriFilter === 'kesehatan' ? 'selected' : '' }}>
                        🩺 Kesehatan ({{ $countKesehatan }})
                    </option>
                </select>

                {{-- Dropdown Pilihan Ananda (Jika memiliki lebih dari 1 anak) --}}
                @if($anakList->count() > 1)
                    <select
                        name="anak_id"
                        onchange="this.form.submit()"
                        class="w-full sm:w-auto lg:w-48 h-9 px-3 text-xs font-semibold rounded-lg border outline-none cursor-pointer"
                        style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                    >
                        <option value="">Semua Ananda</option>
                        @foreach($anakList as $a)
                            <option value="{{ $a->id }}" {{ $anakFilter == $a->id ? 'selected' : '' }}>
                                {{ $a->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>
        </div>

        {{-- Baris 2: Pencarian Judul Kegiatan --}}
        <div class="pt-2 border-t flex items-center gap-2" style="border-color: var(--border-color);">
            <div class="relative flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari judul kegiatan, deskripsi, atau menu makan ananda..."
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

            @if($search || ($kategoriFilter && $kategoriFilter !== 'semua') || !empty($anakFilter) || !$selectedDate->isToday())
                <a href="{{ route('orangtua.aktivitas.index') }}" title="Reset Semua Filter" class="shrink-0">
                    <x-ui.button variant="secondary" size="sm" type="button" class="!h-9 !px-3 text-xs text-rose-500 hover:text-rose-600">
                        Reset
                    </x-ui.button>
                </a>
            @endif
        </div>
    </form>
</x-ui.card>
