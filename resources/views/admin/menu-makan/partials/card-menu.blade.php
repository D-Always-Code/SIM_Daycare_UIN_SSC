{{-- Grid Daftar Menu Makan Hari Aktif (Max 2 Kolom) --}}
@if($menus->isEmpty())
    <x-ui.empty-state
        title="Belum Ada Menu untuk {{ $daftarHari[$activeHari] }} (Minggu Ke-{{ $activeMinggu }})"
        description="Jadwal menu makan Minggu Ke-{{ $activeMinggu }} hari {{ $daftarHari[$activeHari] }} masih kosong. Tambahkan menu Snack Pagi, Makan Siang, atau Snack Sore agar pengasuh bisa menerapkan serentak."
        icon="food"
        actionLabel="+ Tambah Menu (M{{ $activeMinggu }} - {{ $daftarHari[$activeHari] }})"
        actionOnClick="openCreateMenuModal({{ $activeMinggu }}, '{{ $activeHari }}')"
    />
@else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($menus as $menu)
            @php
                $sesiStyle = match($menu->sesi) {
                    'pagi' => ['icon' => '🌅', 'bg' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400', 'badge' => 'Snack Pagi (09:00)'],
                    'siang' => ['icon' => '☀️', 'bg' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400', 'badge' => 'Makan Siang (11:30)'],
                    'sore' => ['icon' => '🌆', 'bg' => 'bg-sky-500/10 text-sky-600 dark:text-sky-400', 'badge' => 'Snack Sore (14:30)'],
                    default => ['icon' => '🍱', 'bg' => 'bg-slate-500/10 text-slate-600', 'badge' => ucfirst($menu->sesi)],
                };
            @endphp

            <div class="p-4 rounded-xl border flex flex-col justify-between gap-3 transition-all duration-150 hover:shadow-xs"
                 style="background-color: var(--bg-surface); border-color: var(--border-color);">
                
                {{-- Header Card --}}
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-base shrink-0 {{ $sesiStyle['bg'] }}">
                            {{ $sesiStyle['icon'] }}
                        </div>
                        <div class="min-w-0">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $sesiStyle['bg'] }}">
                                {{ $sesiStyle['badge'] }}
                            </span>
                            <h3 class="font-bold text-sm leading-snug mt-1 truncate" style="color: var(--text-primary);" title="{{ $menu->nama_menu }}">
                                {{ $menu->nama_menu }}
                            </h3>
                        </div>
                    </div>

                    {{-- Actions (Edit & Delete) --}}
                    <div class="flex items-center gap-1 shrink-0">
                        <button
                            type="button"
                            onclick="openEditMenuModal({{ json_encode($menu) }})"
                            class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors text-[var(--primary)] cursor-pointer"
                            style="border-color: var(--border-color);"
                            title="Edit Menu">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button
                            type="button"
                            onclick="confirmDeleteMenu({{ $menu->id }}, '{{ addslashes($menu->nama_menu) }}')"
                            class="p-1.5 rounded-lg border hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors text-[#D64545] cursor-pointer"
                            style="border-color: var(--border-color);"
                            title="Hapus Menu">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Detail Info Sasaran --}}
                <div class="p-2.5 rounded-lg border flex items-center justify-between text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <span style="color: var(--text-muted);">Kelompok Sasaran:</span>
                    @if($menu->kelompok)
                        <span class="font-semibold text-[var(--primary)]">{{ $menu->kelompok->nama_kelompok }}</span>
                    @else
                        <span class="font-semibold text-emerald-600 dark:text-emerald-400">✓ Semua Kelompok</span>
                    @endif
                </div>

                {{-- Footer Info --}}
                <div class="flex items-center justify-between text-[11px]" style="color: var(--text-muted);">
                    <span>Siklus: <strong>Minggu {{ $menu->minggu_ke }} • {{ $menu->hari_label }}</strong></span>
                    <span class="font-medium text-[var(--primary)]">Siklus 4 Pekan</span>
                </div>
            </div>
        @endforeach
    </div>
@endif
