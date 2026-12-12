{{-- TAB 2: TOPIK PEMBELAJARAN 2 SEMESTER (SMT 1 = 6 TOPIK, SMT 2 = 7 TOPIK) --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @foreach([1 => ['label' => 'Semester 1', 'target' => 6, 'items' => $topikSmt1, 'accent' => 'bg-amber-500'], 2 => ['label' => 'Semester 2', 'target' => 7, 'items' => $topikSmt2, 'accent' => 'bg-sky-500']] as $smt => $data)
        @php
            $pct = $data['target'] > 0 ? min(100, round(($data['items']->count() / $data['target']) * 100)) : 0;
        @endphp
        <div class="rounded-2xl border flex flex-col overflow-hidden"
             style="background-color: var(--bg-surface); border-color: var(--border-color);">

            <div class="p-4 border-b space-y-2.5" style="background-color: var(--bg-app); border-color: var(--border-color);">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="font-bold text-sm" style="color: var(--text-primary);">{{ $data['label'] }}</h2>
                        <p class="text-[11px]" style="color: var(--text-secondary);">
                            {{ $data['items']->count() }} dari {{ $data['target'] }} topik terjadwal
                        </p>
                    </div>
                    <x-ui.button variant="secondary" size="sm" onclick="openCreateTopikModal({{ $smt }}, {{ $data['items']->count() + 1 }})">
                        + Tambah
                    </x-ui.button>
                </div>
                <div class="w-full h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                    <div class="h-full rounded-full {{ $data['accent'] }} transition-all" style="width: {{ $pct }}%"></div>
                </div>
            </div>

            <div class="p-4 flex-1">
                @if($data['items']->isEmpty())
                    <div class="py-10 text-center space-y-2">
                        <p class="text-xs italic" style="color: var(--text-muted);">
                            Belum ada topik untuk {{ $data['label'] }}.
                        </p>
                        <button type="button"
                            onclick="openCreateTopikModal({{ $smt }}, 1)"
                            class="text-xs font-semibold text-[var(--primary)] hover:underline cursor-pointer">
                            + Tambah Topik Pertama
                        </button>
                    </div>
                @else
                    <div class="space-y-2">
                        @foreach($data['items'] as $topik)
                            <div class="p-3 rounded-xl border flex items-center justify-between gap-2.5 transition-colors {{ $topik->is_aktif ? 'border-emerald-300 dark:border-emerald-800 bg-emerald-50/40 dark:bg-emerald-950/20' : '' }}"
                                 style="{{ !$topik->is_aktif ? 'background-color: var(--bg-app); border-color: var(--border-color);' : '' }}">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-6 h-6 rounded-lg flex items-center justify-center text-[11px] font-bold shrink-0 {{ $topik->is_aktif ? 'bg-emerald-500 text-white' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                                        {{ $topik->urutan }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-bold text-xs truncate" style="color: var(--text-primary);" title="{{ $topik->nama_topik }}">
                                            {{ $topik->nama_topik }}
                                        </p>
                                        @if($topik->is_aktif)
                                            <span class="inline-block text-[10px] font-bold text-emerald-600 dark:text-emerald-400">
                                                ✓ Topik Aktif Saat Ini
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center gap-1 shrink-0">
                                    <form method="POST" action="{{ route('admin.pembelajaran.topik.aktifkan', $topik->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        @if($topik->is_aktif)
                                            <button type="submit"
                                                class="px-2 py-1 rounded-md text-[10px] font-bold bg-slate-200 text-slate-700 hover:bg-slate-300 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 cursor-pointer"
                                                title="Nonaktifkan Topik">
                                                Nonaktifkan
                                            </button>
                                        @else
                                            <button type="submit"
                                                class="px-2 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-300 cursor-pointer"
                                                title="Jadikan Topik Aktif">
                                                Aktifkan
                                            </button>
                                        @endif
                                    </form>

                                    <button type="button"
                                        onclick="openEditTopikModal({{ json_encode($topik) }})"
                                        class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 text-[var(--primary)] cursor-pointer"
                                        style="border-color: var(--border-color); background-color: var(--bg-surface);"
                                        title="Edit Topik">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    <form method="POST" action="{{ route('admin.pembelajaran.topik.destroy', $topik->id) }}" onsubmit="return confirm('Hapus topik {{ addslashes($topik->nama_topik) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-1.5 rounded-lg border hover:bg-red-50 dark:hover:bg-red-950/30 text-[#D64545] cursor-pointer"
                                            style="border-color: var(--border-color); background-color: var(--bg-surface);"
                                            title="Hapus Topik">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>
