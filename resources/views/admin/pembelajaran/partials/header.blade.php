{{-- Header & Tab Utama (Jadwal Senin–Jumat vs Topik 2 Semester) --}}
<div class="space-y-4 pb-4 border-b" style="border-color: var(--border-color);">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <h1 class="text-xl font-bold tracking-tight" style="color: var(--text-primary);">
                    Jadwal &amp; Topik Pembelajaran
                </h1>
                <x-ui.badge variant="primary">
                    Senin – Jumat &bull; 2 Semester
                </x-ui.badge>
            </div>
            <p class="text-xs mt-1" style="color: var(--text-secondary);">
                Kelola topik pembelajaran Semester 1 (6 topik) &amp; Semester 2 (7 topik) serta 1 kegiatan harian (Senin–Jumat) untuk pengasuh.
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @if($activeTab === 'topik')
                <x-ui.button variant="primary" size="sm" onclick="openCreateTopikModal(1)">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    + Tambah Topik
                </x-ui.button>
            @else
                <x-ui.button variant="primary" size="sm" onclick="openCreateJadwalModal('{{ $activeHari }}')">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    + Tambah Kegiatan
                </x-ui.button>
            @endif
        </div>
    </div>

    {{-- Tab Switcher + Info Topik Aktif --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="inline-flex p-1 rounded-xl border self-start" style="background-color: var(--bg-surface); border-color: var(--border-color);">
            <a href="{{ route('admin.pembelajaran.index', ['tab' => 'jadwal']) }}"
               class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 {{ $activeTab === 'jadwal' ? 'bg-[var(--primary)] text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5' }}"
               style="{{ $activeTab !== 'jadwal' ? 'color: var(--text-secondary);' : '' }}">
                <span>📅 Jadwal Mingguan (Senin–Jumat)</span>
            </a>

            <a href="{{ route('admin.pembelajaran.index', ['tab' => 'topik']) }}"
               class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 {{ $activeTab === 'topik' ? 'bg-[var(--primary)] text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5' }}"
               style="{{ $activeTab !== 'topik' ? 'color: var(--text-secondary);' : '' }}">
                <span>📚 Topik 2 Semester ({{ $topikSmt1->count() + $topikSmt2->count() }}/13)</span>
            </a>
        </div>

        @if($topikAktif)
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border text-xs bg-emerald-50/80 border-emerald-200 text-emerald-800 dark:bg-emerald-950/30 dark:border-emerald-900/50 dark:text-emerald-300 self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                <span>Topik Aktif: <strong>Smt {{ $topikAktif->semester }} &bull; {{ $topikAktif->nama_topik }}</strong></span>
            </div>
        @else
            <a href="{{ route('admin.pembelajaran.index', ['tab' => 'topik']) }}"
               class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border text-xs bg-amber-50/80 border-amber-200 text-amber-800 dark:bg-amber-950/30 dark:border-amber-900/50 dark:text-amber-300 self-start sm:self-auto hover:underline">
                <span>⚠️ Belum ada topik aktif — klik untuk atur</span>
            </a>
        @endif
    </div>
</div>

{{-- Flash Messages --}}
@if(session('success'))
    <x-ui.alert type="success" dismissible="true">
        {{ session('success') }}
    </x-ui.alert>
@endif

@if($errors->any())
    <x-ui.alert type="danger" dismissible="true">
        <p class="font-bold">Gagal menyimpan data:</p>
        <ul class="list-disc list-inside mt-1 space-y-0.5 text-xs">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-ui.alert>
@endif
