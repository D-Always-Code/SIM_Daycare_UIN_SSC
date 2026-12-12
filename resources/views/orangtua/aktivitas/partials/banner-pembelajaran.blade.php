@if($topikAktif || $jadwalHariIni)
    @php
        $topikTampil = $jadwalHariIni?->topik ?? $topikAktif;
    @endphp
    <div class="p-4 sm:p-5 rounded-2xl border space-y-3 transition-all"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2.5 border-b" style="border-color: var(--border-color);">
            <div class="flex items-center gap-2">
                <span class="text-base">🎨</span>
                <div>
                    <h3 class="font-bold text-xs uppercase tracking-wider" style="color: var(--text-primary);">
                        Kegiatan Pembelajaran Hari {{ $selectedDate->translatedFormat('l') }}
                    </h3>
                    <p class="text-[11px]" style="color: var(--text-secondary);">
                        Tema dan jadwal belajar harian ananda di daycare.
                    </p>
                </div>
            </div>

            @if($topikTampil)
                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300 self-start sm:self-auto">
                    📚 Smt {{ $topikTampil->semester }}: {{ $topikTampil->nama_topik }}
                </span>
            @endif
        </div>

        @if($jadwalHariIni)
            <div class="p-3 rounded-xl border text-xs space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
                <div class="flex items-center gap-2">
                    <span class="font-bold text-emerald-600 dark:text-emerald-400">⏰ {{ $jadwalHariIni->waktu }} WIB</span>
                    <span class="font-bold" style="color: var(--text-primary);">{{ $jadwalHariIni->nama_kegiatan }}</span>
                </div>
                @if($jadwalHariIni->deskripsi)
                    <p class="text-[11px]" style="color: var(--text-secondary);">{{ $jadwalHariIni->deskripsi }}</p>
                @endif
            </div>
        @endif
    </div>
@endif
