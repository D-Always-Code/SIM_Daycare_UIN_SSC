{{-- Tabs Status Pendaftaran --}}
<div class="flex items-center gap-2 overflow-x-auto pb-1 border-b" style="border-color: var(--border-color);">
    <a href="{{ route('orangtua.pendaftaran.index', array_merge(request()->query(), ['status' => 'semua'])) }}"
       class="px-3.5 py-2 text-xs font-semibold rounded-lg transition-all duration-150 flex items-center gap-2 {{ $statusFilter === 'semua' ? 'text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5' }}"
       style="{{ $statusFilter === 'semua' ? 'background-color: var(--primary);' : 'color: var(--text-secondary);' }}">
        <span>Semua Pengajuan</span>
        <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $statusFilter === 'semua' ? 'bg-white/20 text-white' : 'bg-black/10 dark:bg-white/10' }}">
            {{ $totalSemua }}
        </span>
    </a>

    <a href="{{ route('orangtua.pendaftaran.index', array_merge(request()->query(), ['status' => 'menunggu'])) }}"
       class="px-3.5 py-2 text-xs font-semibold rounded-lg transition-all duration-150 flex items-center gap-2 {{ $statusFilter === 'menunggu' ? 'bg-amber-600 text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5 text-[var(--text-secondary)]' }}">
        <span>Menunggu Verifikasi</span>
        <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $statusFilter === 'menunggu' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300 font-bold' }}">
            {{ $totalMenunggu }}
        </span>
    </a>

    <a href="{{ route('orangtua.pendaftaran.index', array_merge(request()->query(), ['status' => 'diterima'])) }}"
       class="px-3.5 py-2 text-xs font-semibold rounded-lg transition-all duration-150 flex items-center gap-2 {{ $statusFilter === 'diterima' ? 'bg-emerald-600 text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5 text-[var(--text-secondary)]' }}">
        <span>Diterima</span>
        <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $statusFilter === 'diterima' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300 font-bold' }}">
            {{ $totalDiterima }}
        </span>
    </a>

    <a href="{{ route('orangtua.pendaftaran.index', array_merge(request()->query(), ['status' => 'ditolak'])) }}"
       class="px-3.5 py-2 text-xs font-semibold rounded-lg transition-all duration-150 flex items-center gap-2 {{ $statusFilter === 'ditolak' ? 'bg-rose-600 text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5 text-[var(--text-secondary)]' }}">
        <span>Ditolak</span>
        <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $statusFilter === 'ditolak' ? 'bg-white/20 text-white' : 'bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-300 font-bold' }}">
            {{ $totalDitolak }}
        </span>
    </a>
</div>
