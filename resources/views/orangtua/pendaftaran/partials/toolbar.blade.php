{{-- Filter & Search Toolbar --}}
<div class="p-3 rounded-xl border" style="background-color: var(--bg-surface); border-color: var(--border-color);">
    <form method="GET" action="{{ route('orangtua.pendaftaran.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <input type="hidden" name="status" value="{{ $statusFilter }}">

        <div class="relative flex-1 max-w-md">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama calon anak, panggilan, NIK, atau paket..."
                class="w-full pl-9 pr-4 py-1.5 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            >
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="submit"
                class="px-3 py-1.5 rounded-lg border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer"
                style="border-color: var(--border-color); color: var(--text-primary);"
            >
                Cari
            </button>
            @if($search)
                <a href="{{ route('orangtua.pendaftaran.index', array_merge(request()->query(), ['q' => null])) }}"
                   class="px-3 py-1.5 rounded-lg border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition-colors"
                   style="border-color: var(--border-color); color: var(--text-secondary);"
                   title="Reset pencarian">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>
