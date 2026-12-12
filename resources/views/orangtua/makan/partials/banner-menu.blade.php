@if(isset($menuHariIni) && $menuHariIni->isNotEmpty())
    {{-- BANNER MENU RESMI DARI DAYCARE (UNTUK ORANG TUA) --}}
    <div class="p-4 sm:p-5 rounded-2xl border space-y-3 transition-all"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        <div class="flex items-center justify-between pb-2.5 border-b" style="border-color: var(--border-color);">
            <div class="flex items-center gap-2">
                <span class="text-base">🍱</span>
                <div>
                    <h3 class="font-bold text-xs uppercase tracking-wider" style="color: var(--text-primary);">
                        Menu Sajian Daycare Hari {{ $selectedDate->translatedFormat('l') }} (Minggu Ke-{{ \App\Models\MenuMakan::getMingguFromCarbon($selectedDate) }})
                    </h3>
                    <p class="text-[11px]" style="color: var(--text-secondary);">
                        Jadwal menu bergizi yang disajikan pengasuh untuk ananda.
                    </p>
                </div>
            </div>
            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                Menu Terjadwal
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @php
                $pagiMenu = $menuHariIni->firstWhere('sesi', 'pagi');
                $siangMenu = $menuHariIni->firstWhere('sesi', 'siang');
                $soreMenu = $menuHariIni->firstWhere('sesi', 'sore');
            @endphp

            {{-- Sarapan Pagi --}}
            <div class="p-3 rounded-xl border text-xs space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
                <div class="flex items-center gap-1 font-bold text-amber-600 dark:text-amber-400 text-[11px]">
                    <span>🌅</span> Snack Pagi (09:00)
                </div>
                @if($pagiMenu)
                    <p class="font-bold text-xs" style="color: var(--text-primary);">{{ $pagiMenu->nama_menu }}</p>
                @else
                    <p class="text-slate-400 italic">Menu reguler</p>
                @endif
            </div>

            {{-- Makan Siang --}}
            <div class="p-3 rounded-xl border text-xs space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
                <div class="flex items-center gap-1 font-bold text-emerald-600 dark:text-emerald-400 text-[11px]">
                    <span>☀️</span> Makan Siang (11:30)
                </div>
                @if($siangMenu)
                    <p class="font-bold text-xs" style="color: var(--text-primary);">{{ $siangMenu->nama_menu }}</p>
                @else
                    <p class="text-slate-400 italic">Menu reguler</p>
                @endif
            </div>

            {{-- Snack Sore --}}
            <div class="p-3 rounded-xl border text-xs space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
                <div class="flex items-center gap-1 font-bold text-sky-600 dark:text-sky-400 text-[11px]">
                    <span>🌆</span> Snack Sore (14:30)
                </div>
                @if($soreMenu)
                    <p class="font-bold text-xs" style="color: var(--text-primary);">{{ $soreMenu->nama_menu }}</p>
                @else
                    <p class="text-slate-400 italic">Menu reguler</p>
                @endif
            </div>
        </div>
    </div>
@endif
