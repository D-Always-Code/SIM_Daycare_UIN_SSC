{{-- Tabs Status Pendaftaran (4 Tombol Sejajar & Responsif) --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 p-1.5 rounded-xl border"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    <a href="{{ route('admin.pendaftaran.index', array_merge(request()->query(), ['status' => 'semua'])) }}"
       class="px-3.5 py-2.5 text-xs font-semibold rounded-lg transition-all duration-150 flex items-center justify-between gap-2 {{ $activeStatus === 'semua' ? 'bg-[var(--primary)] text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5 text-[var(--text-secondary)]' }}">
        <span class="truncate">Semua Pengajuan</span>
        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold shrink-0 {{ $activeStatus === 'semua' ? 'bg-white/20 text-white' : 'bg-black/10 dark:bg-white/10' }}">
            {{ $totalSemua }}
        </span>
    </a>

    <a href="{{ route('admin.pendaftaran.index', array_merge(request()->query(), ['status' => 'menunggu'])) }}"
       class="px-3.5 py-2.5 text-xs font-semibold rounded-lg transition-all duration-150 flex items-center justify-between gap-2 {{ $activeStatus === 'menunggu' ? 'bg-[#D99A2B] text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5 text-[var(--text-secondary)]' }}">
        <span class="truncate">Menunggu Verifikasi</span>
        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold shrink-0 {{ $activeStatus === 'menunggu' ? 'bg-white/20 text-white' : 'bg-[#FEF6E7] text-[#D99A2B]' }}">
            {{ $totalMenunggu }}
        </span>
    </a>

    <a href="{{ route('admin.pendaftaran.index', array_merge(request()->query(), ['status' => 'diterima'])) }}"
       class="px-3.5 py-2.5 text-xs font-semibold rounded-lg transition-all duration-150 flex items-center justify-between gap-2 {{ $activeStatus === 'diterima' ? 'bg-[#2E7D5B] text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5 text-[var(--text-secondary)]' }}">
        <span class="truncate">Diterima</span>
        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold shrink-0 {{ $activeStatus === 'diterima' ? 'bg-white/20 text-white' : 'bg-[#E8F5EE] text-[#2E7D5B]' }}">
            {{ $totalDiterima }}
        </span>
    </a>

    <a href="{{ route('admin.pendaftaran.index', array_merge(request()->query(), ['status' => 'ditolak'])) }}"
       class="px-3.5 py-2.5 text-xs font-semibold rounded-lg transition-all duration-150 flex items-center justify-between gap-2 {{ $activeStatus === 'ditolak' ? 'bg-[#D64545] text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5 text-[var(--text-secondary)]' }}">
        <span class="truncate">Ditolak</span>
        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold shrink-0 {{ $activeStatus === 'ditolak' ? 'bg-white/20 text-white' : 'bg-[#FDE8E8] text-[#D64545]' }}">
            {{ $totalDitolak }}
        </span>
    </a>
</div>
