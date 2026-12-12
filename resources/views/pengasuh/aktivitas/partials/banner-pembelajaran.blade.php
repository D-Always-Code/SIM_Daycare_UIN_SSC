{{-- BANNER JADWAL & TOPIK PEMBELAJARAN DARI ADMIN + AKSI SERENTAK --}}
@php
    $topikTampil = $jadwalHariIni?->topik ?? $topikAktif;
@endphp

<div class="p-4 sm:p-5 rounded-2xl border space-y-3.5 transition-all"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pb-3 border-b" style="border-color: var(--border-color);">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold text-sm bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                🎨
            </div>
            <div>
                <h2 class="font-bold text-sm leading-none" style="color: var(--text-primary);">
                    Jadwal Pembelajaran Hari {{ $selectedDate->translatedFormat('l') }}
                </h2>
                <p class="text-[11px] mt-1" style="color: var(--text-secondary);">
                    Kegiatan belajar mingguan resmi dari Admin. Terapkan serentak lalu edit di masing-masing card anak jika ada catatan khusus.
                </p>
            </div>
        </div>

        @if($topikTampil)
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 self-start sm:self-auto">
                📚 Smt {{ $topikTampil->semester }}: {{ $topikTampil->nama_topik }}
            </span>
        @else
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 self-start sm:self-auto">
                Topik Semester Belum Diatur
            </span>
        @endif
    </div>

    <div class="p-3.5 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3"
         style="background-color: var(--bg-app); border-color: var(--border-color);">
        <div class="space-y-1 min-w-0">
            @if($jadwalHariIni)
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                        ⏰ {{ $jadwalHariIni->waktu }} WIB
                    </span>
                    <h3 class="font-bold text-sm truncate" style="color: var(--text-primary);">
                        {{ $jadwalHariIni->nama_kegiatan }}
                    </h3>
                </div>
                @if($jadwalHariIni->deskripsi)
                    <p class="text-xs" style="color: var(--text-secondary);">
                        {{ $jadwalHariIni->deskripsi }}
                    </p>
                @endif
            @else
                <p class="text-xs italic" style="color: var(--text-muted);">
                    Belum ada kegiatan pembelajaran dijadwalkan Admin untuk hari {{ $selectedDate->translatedFormat('l') }}. Anda tetap bisa menerapkan kegiatan secara serentak.
                </p>
            @endif
        </div>

        <x-ui.button
            variant="primary"
            size="sm"
            type="button"
            onclick="openBatchAktivitasModal()"
            class="!bg-emerald-600 hover:!bg-emerald-700 shrink-0 justify-center">
            ⚡ Terapkan Serentak
        </x-ui.button>
    </div>
</div>
