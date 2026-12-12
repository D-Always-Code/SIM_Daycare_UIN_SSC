{{-- Header & Navigasi Siklus Minggu & Hari Perencanaan Menu Makan --}}
<div class="space-y-4 pb-4 border-b" style="border-color: var(--border-color);">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-xl font-bold tracking-tight" style="color: var(--text-primary);">
                    Jadwal Menu Makan
                </h1>
                <x-ui.badge variant="primary">
                    Siklus 4 Pekan • Senin – Jumat
                </x-ui.badge>
            </div>
            <p class="text-xs mt-1" style="color: var(--text-secondary);">
                Atur jadwal menu per minggu (Minggu 1 s/d 4) dan per hari (Senin s/d Jumat). Jadwal ini otomatis diterapkan pengasuh ke anak binaan.
            </p>
        </div>

        {{-- Tombol Tambah Menu --}}
        <x-ui.button variant="primary" size="sm" onclick="openCreateMenuModal({{ $activeMinggu }}, '{{ $activeHari }}')">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            + Tambah Menu (M{{ $activeMinggu }} - {{ $daftarHari[$activeHari] }})
        </x-ui.button>
    </div>

    {{-- Dropdown Berdampingan: Pilihan Minggu & Hari --}}
    <form method="GET" action="{{ route('admin.menu-makan.index') }}" class="p-3.5 rounded-xl border flex flex-col sm:flex-row items-stretch sm:items-end gap-3.5" style="background-color: var(--bg-surface); border-color: var(--border-color);">
        {{-- Dropdown Pilihan Minggu --}}
        <div class="flex-1 min-w-[170px]">
            <label for="filter_minggu" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                Pilihan Siklus Minggu
            </label>
            <div class="relative">
                <select name="minggu" id="filter_minggu" onchange="this.form.submit()" class="w-full h-10 pl-3.5 pr-10 text-xs sm:text-sm font-medium rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer border-[var(--border-color)] hover:border-[var(--text-muted)] focus:border-[var(--primary)] focus:ring-2 focus:ring-[var(--primary)]/20" style="background-color: var(--bg-app); color: var(--text-primary);">
                    @foreach($daftarMinggu as $keyMinggu => $labelMinggu)
                        <option value="{{ $keyMinggu }}" {{ $activeMinggu == $keyMinggu ? 'selected' : '' }}>
                            {{ $labelMinggu }} (Pekan {{ $keyMinggu }})
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-[#667085]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Dropdown Pilihan Hari --}}
        <div class="flex-1 min-w-[170px]">
            <label for="filter_hari" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                Pilihan Hari (Senin – Jumat)
            </label>
            <div class="relative">
                <select name="hari" id="filter_hari" onchange="this.form.submit()" class="w-full h-10 pl-3.5 pr-10 text-xs sm:text-sm font-medium rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer border-[var(--border-color)] hover:border-[var(--text-muted)] focus:border-[var(--primary)] focus:ring-2 focus:ring-[var(--primary)]/20" style="background-color: var(--bg-app); color: var(--text-primary);">
                    @foreach($daftarHari as $keyHari => $labelHari)
                        <option value="{{ $keyHari }}" {{ $activeHari === $keyHari ? 'selected' : '' }}>
                            Hari {{ $labelHari }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-[#667085]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Dropdown Kelompok Sasaran --}}
        @if(isset($kelompoks) && $kelompoks->count() > 0)
        <div class="flex-1 min-w-[170px]">
            <label for="filter_kelompok" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                Kelompok Sasaran
            </label>
            <div class="relative">
                <select name="kelompok_id" id="filter_kelompok" onchange="this.form.submit()" class="w-full h-10 pl-3.5 pr-10 text-xs sm:text-sm font-medium rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer border-[var(--border-color)] hover:border-[var(--text-muted)] focus:border-[var(--primary)] focus:ring-2 focus:ring-[var(--primary)]/20" style="background-color: var(--bg-app); color: var(--text-primary);">
                    <option value="">Semua Kelompok Usia</option>
                    @foreach($kelompoks as $kel)
                        <option value="{{ $kel->id }}" {{ $kelompokFilter == $kel->id ? 'selected' : '' }}>
                            {{ $kel->nama_kelompok }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-[#667085]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>
        @endif
    </form>
</div>

{{-- Flash Messages --}}
@if(session('success'))
    <x-ui.alert type="success" dismissible="true">
        {{ session('success') }}
    </x-ui.alert>
@endif

@if($errors->any())
    <x-ui.alert type="danger" dismissible="true">
        <p class="font-bold">Gagal menyimpan menu makan:</p>
        <ul class="list-disc list-inside mt-1 space-y-0.5 text-xs">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-ui.alert>
@endif
