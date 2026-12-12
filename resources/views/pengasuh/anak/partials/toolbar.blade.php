{{-- Toolbar Filter & Pencarian Anak Binaan --}}
<x-ui.card :padding="true">
    <form method="GET" action="{{ route('pengasuh.anak.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        {{-- Search Bar --}}
        <div class="relative flex-1 sm:max-w-xs">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama anak, panggilan, NIK..."
                class="w-full h-8.5 pl-8 pr-3 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            />
            <svg class="w-3.5 h-3.5 absolute left-2.5 top-2.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            {{-- Filter Scope Tanggung Jawab --}}
            <select
                name="scope"
                onchange="this.form.submit()"
                class="h-8.5 px-3 text-xs font-semibold rounded-lg border outline-none cursor-pointer"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            >
                <option value="saya" {{ ($scope ?? 'saya') === 'saya' ? 'selected' : '' }}>
                    🎯 Tanggung Jawab Saya
                </option>
                <option value="kelompok" {{ ($scope ?? 'saya') === 'kelompok' ? 'selected' : '' }}>
                    👥 Seluruh Anak di Kelompok
                </option>
            </select>

            {{-- Filter Gender --}}
            <select
                name="gender"
                onchange="this.form.submit()"
                class="h-8.5 px-3 text-xs font-semibold rounded-lg border outline-none cursor-pointer"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            >
                <option value="">Semua Gender</option>
                <option value="L" {{ $gender === 'L' ? 'selected' : '' }}>👦 Laki-laki</option>
                <option value="P" {{ $gender === 'P' ? 'selected' : '' }}>👧 Perempuan</option>
            </select>

            <x-ui.button variant="secondary" size="sm" type="submit" class="!h-8.5 !px-3 text-xs">
                Cari
            </x-ui.button>

            @if($search || $gender || ($scope && $scope !== 'saya'))
                <a href="{{ route('pengasuh.anak.index') }}" title="Reset Filter">
                    <x-ui.button variant="secondary" size="sm" type="button" class="!h-8.5 !px-2.5 text-xs">
                        Reset
                    </x-ui.button>
                </a>
            @endif
        </div>
    </form>
</x-ui.card>
