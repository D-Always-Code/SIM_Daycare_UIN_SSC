{{-- Switcher Tab Navigasi: Operasional Hari Ini VS Direktori Penjemput Sah --}}
<div class="flex items-center gap-2 p-1 rounded-xl border" style="background-color: var(--bg-surface); border-color: var(--border-color);">
    <a href="{{ route('pengasuh.penjemputan.index', ['tab' => 'operasional', 'tanggal' => $selectedDate->format('Y-m-d')]) }}"
       class="flex-1 flex items-center justify-center gap-2 py-2 px-3 rounded-lg text-xs font-bold transition-colors
              {{ $activeTab === 'operasional' ? 'bg-[var(--primary)] text-white shadow-2xs' : 'text-slate-600 dark:text-slate-400 hover:text-[var(--text-primary)]' }}">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
        </svg>
        <span>Antrean Penjemputan Hari Ini</span>
        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-extrabold {{ $activeTab === 'operasional' ? 'bg-white/20' : 'bg-slate-200 dark:bg-slate-800' }}">
            {{ $totalHadir }}
        </span>
    </a>

    <a href="{{ route('pengasuh.penjemputan.index', ['tab' => 'direktori', 'tanggal' => $selectedDate->format('Y-m-d')]) }}"
       class="flex-1 flex items-center justify-center gap-2 py-2 px-3 rounded-lg text-xs font-bold transition-colors
              {{ $activeTab === 'direktori' ? 'bg-[var(--primary)] text-white shadow-2xs' : 'text-slate-600 dark:text-slate-400 hover:text-[var(--text-primary)]' }}">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
        </svg>
        <span>Direktori Penjemput Resmi (Verifikasi)</span>
        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-extrabold {{ $activeTab === 'direktori' ? 'bg-white/20' : 'bg-slate-200 dark:bg-slate-800' }}">
            {{ $totalPenjemputTerotorisasi }} Sah
        </span>
    </a>
</div>
