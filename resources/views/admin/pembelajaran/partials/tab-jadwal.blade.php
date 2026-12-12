{{-- TAB 1: RINGKASAN JADWAL MINGGUAN SENIN - JUMAT (MAX 2 KOLOM) --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @foreach($daftarHari as $keyHari => $labelHari)
        @php
            $items = $jadwalsByHari->get($keyHari, collect());
            $isToday = $activeHari === $keyHari;
        @endphp

        <div class="rounded-2xl border flex flex-col overflow-hidden transition-all duration-150 hover:shadow-xs {{ $isToday ? 'ring-1 ring-[var(--primary)]/30' : '' }}"
             style="background-color: var(--bg-surface); border-color: var(--border-color);">

            {{-- Header Hari --}}
            <div class="px-4 py-3 border-b flex items-center justify-between gap-2"
                 style="background-color: var(--bg-app); border-color: var(--border-color);">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold {{ $items->isNotEmpty() ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400' : 'bg-slate-200/70 dark:bg-slate-800 text-slate-500' }}">
                        {{ substr($labelHari, 0, 2) }}
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-bold text-sm" style="color: var(--text-primary);">{{ $labelHari }}</h2>
                            @if($isToday)
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-[var(--primary)]/10 text-[var(--primary)]">
                                    Hari Ini
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <button type="button"
                    onclick="openCreateJadwalModal('{{ $keyHari }}')"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border text-[11px] font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer"
                    style="border-color: var(--border-color); color: var(--text-primary);">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah
                </button>
            </div>

            {{-- Isi Kegiatan Hari --}}
            <div class="p-4 flex-1 flex flex-col justify-center">
                @if($items->isEmpty())
                    <div class="py-5 text-center space-y-2">
                        <p class="text-xs italic" style="color: var(--text-muted);">
                            Belum ada kegiatan pembelajaran untuk hari {{ $labelHari }}.
                        </p>
                        <button type="button"
                            onclick="openCreateJadwalModal('{{ $keyHari }}')"
                            class="text-xs font-semibold text-[var(--primary)] hover:underline cursor-pointer">
                            + Atur Kegiatan {{ $labelHari }}
                        </button>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($items as $jadwal)
                            <div class="p-3 rounded-xl border space-y-2.5"
                                 style="background-color: var(--bg-app); border-color: var(--border-color);">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0 space-y-1">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                                ⏰ {{ $jadwal->waktu }} WIB
                                            </span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $jadwal->kelompok ? 'bg-[var(--primary)]/10 text-[var(--primary)]' : 'bg-slate-200/70 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                                                {{ $jadwal->kelompok ? $jadwal->kelompok->nama_kelompok : 'Semua Kelompok' }}
                                            </span>
                                        </div>
                                        <h3 class="font-bold text-sm leading-snug" style="color: var(--text-primary);">
                                            {{ $jadwal->nama_kegiatan }}
                                        </h3>
                                    </div>

                                    <div class="flex items-center gap-1 shrink-0">
                                        <button type="button"
                                            onclick="openEditJadwalModal({{ json_encode($jadwal) }})"
                                            class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors text-[var(--primary)] cursor-pointer"
                                            style="border-color: var(--border-color); background-color: var(--bg-surface);"
                                            title="Edit Kegiatan">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <form method="POST" action="{{ route('admin.pembelajaran.jadwal.destroy', $jadwal->id) }}" onsubmit="return confirm('Hapus kegiatan {{ addslashes($jadwal->nama_kegiatan) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1.5 rounded-lg border hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors text-[#D64545] cursor-pointer"
                                                style="border-color: var(--border-color); background-color: var(--bg-surface);"
                                                title="Hapus Kegiatan">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                @if($jadwal->deskripsi)
                                    <p class="text-xs leading-relaxed" style="color: var(--text-secondary);">
                                        {{ $jadwal->deskripsi }}
                                    </p>
                                @endif

                                <div class="pt-1.5 border-t flex items-center justify-between text-[11px]" style="border-color: var(--border-color); color: var(--text-muted);">
                                    <span>Topik:</span>
                                    <span class="font-semibold truncate max-w-[220px]" style="color: var(--text-primary);">
                                        {{ $jadwal->topik ? "Smt {$jadwal->topik->semester}: {$jadwal->topik->nama_topik}" : 'Mengikuti Topik Aktif' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>
