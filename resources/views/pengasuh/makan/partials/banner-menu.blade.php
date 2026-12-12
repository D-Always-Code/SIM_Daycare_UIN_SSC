{{-- BANNER MENU MAKAN MINGGUAN DARI ADMIN & AKSI CEPAT SERENTAK --}}
<div class="p-4 sm:p-5 rounded-2xl border space-y-3.5 transition-all"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pb-3 border-b" style="border-color: var(--border-color);">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold text-sm bg-orange-500/10 text-orange-600 dark:text-orange-400">
                🍱
            </div>
            <div>
                <h2 class="font-bold text-sm leading-none" style="color: var(--text-primary);">
                    Menu Makan Hari {{ $selectedDate->translatedFormat('l') }} (Minggu Ke-{{ \App\Models\MenuMakan::getMingguFromCarbon($selectedDate) }})
                </h2>
                <p class="text-[11px] mt-1" style="color: var(--text-secondary);">
                    Jadwal resmi dari Admin (Siklus 4 Minggu). Cukup 1-klik untuk menerapkan serentak ke seluruh anak binaan.
                </p>
            </div>
        </div>

        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 self-start sm:self-auto">
            ✓ Siklus Terjadwal (Minggu {{ \App\Models\MenuMakan::getMingguFromCarbon($selectedDate) }})
        </span>
    </div>

    {{-- Grid 3 Sesi Menu --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        {{-- Sesi Pagi --}}
        <div class="p-3 rounded-xl border flex flex-col justify-between gap-2.5 transition-colors"
             style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <div class="flex items-center justify-between gap-1 mb-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 flex items-center gap-1">
                        <span>🌅</span> Snack Pagi (09:00)
                    </span>
                    @if($menuPagiAdmin)
                        <span class="w-2 h-2 rounded-full bg-emerald-500" title="Menu Siap"></span>
                    @endif
                </div>

                @if($menuPagiAdmin)
                    <h4 class="font-bold text-xs leading-snug" style="color: var(--text-primary);">
                        {{ $menuPagiAdmin->nama_menu }}
                    </h4>
                @else
                    <p class="text-xs italic" style="color: var(--text-muted);">
                        Belum dijadwalkan Admin
                    </p>
                @endif
            </div>

            <x-ui.button
                variant="secondary"
                size="sm"
                type="button"
                onclick="openBatchMakanModal('pagi', '{{ addslashes($menuPagiAdmin?->nama_menu ?? '') }}')"
                class="!h-8 !text-[11px] w-full justify-center !font-semibold">
                ⚡ Terapkan Snack Pagi Serentak
            </x-ui.button>
        </div>

        {{-- Sesi Siang --}}
        <div class="p-3 rounded-xl border flex flex-col justify-between gap-2.5 transition-colors"
             style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <div class="flex items-center justify-between gap-1 mb-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
                        <span>☀️</span> Makan Siang (11:30)
                    </span>
                    @if($menuSiangAdmin)
                        <span class="w-2 h-2 rounded-full bg-emerald-500" title="Menu Siap"></span>
                    @endif
                </div>

                @if($menuSiangAdmin)
                    <h4 class="font-bold text-xs leading-snug" style="color: var(--text-primary);">
                        {{ $menuSiangAdmin->nama_menu }}
                    </h4>
                @else
                    <p class="text-xs italic" style="color: var(--text-muted);">
                        Belum dijadwalkan Admin
                    </p>
                @endif
            </div>

            <x-ui.button
                variant="primary"
                size="sm"
                type="button"
                onclick="openBatchMakanModal('siang', '{{ addslashes($menuSiangAdmin?->nama_menu ?? '') }}')"
                class="!h-8 !text-[11px] w-full justify-center !font-semibold !bg-emerald-600 hover:!bg-emerald-700">
                ⚡ Terapkan Makan Siang Serentak
            </x-ui.button>
        </div>

        {{-- Sesi Sore --}}
        <div class="p-3 rounded-xl border flex flex-col justify-between gap-2.5 transition-colors"
             style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <div class="flex items-center justify-between gap-1 mb-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-sky-600 dark:text-sky-400 flex items-center gap-1">
                        <span>🌆</span> Snack Sore (14:30)
                    </span>
                    @if($menuSoreAdmin)
                        <span class="w-2 h-2 rounded-full bg-emerald-500" title="Menu Siap"></span>
                    @endif
                </div>

                @if($menuSoreAdmin)
                    <h4 class="font-bold text-xs leading-snug" style="color: var(--text-primary);">
                        {{ $menuSoreAdmin->nama_menu }}
                    </h4>
                @else
                    <p class="text-xs italic" style="color: var(--text-muted);">
                        Belum dijadwalkan Admin
                    </p>
                @endif
            </div>

            <x-ui.button
                variant="secondary"
                size="sm"
                type="button"
                onclick="openBatchMakanModal('sore', '{{ addslashes($menuSoreAdmin?->nama_menu ?? '') }}')"
                class="!h-8 !text-[11px] w-full justify-center !font-semibold">
                ⚡ Terapkan Snack Serentak
            </x-ui.button>
        </div>
    </div>
</div>
