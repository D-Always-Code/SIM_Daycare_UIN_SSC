<div class="p-4 rounded-xl border flex flex-col justify-between gap-3.5 transition-all duration-150 hover:shadow-xs"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    
    {{-- 1. Header Card: Profil Anak & Badge Status Tidur --}}
    <div class="flex items-start justify-between gap-2.5">
        <div class="flex items-center gap-2.5 min-w-0">
            <x-ui.avatar :name="$anak->nama_lengkap" :avatar="$anak->foto_url" size="md" class="shrink-0 !rounded-xl" />
            <div class="min-w-0">
                <h3 class="font-bold text-sm leading-snug truncate" style="color: var(--text-primary);" title="{{ $anak->nama_lengkap }}">
                    {{ $anak->nama_lengkap }}
                </h3>
                <div class="flex items-center gap-1.5 text-xs mt-0.5" style="color: var(--text-muted);">
                    <span>{{ $anak->usia }}</span>
                    <span>•</span>
                    <span>{{ $anak->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
            </div>
        </div>

        {{-- Badge Status Tidur --}}
        <div class="shrink-0">
            @if($anak->status_tidur === 'sedang_tidur')
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                    Sedang Tidur 💤
                </span>
            @elseif($anak->status_tidur === 'selesai')
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                    ✅ Selesai Bangun
                </span>
            @else
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                    ⏳ Belum Tidur
                </span>
            @endif
        </div>
    </div>

    {{-- 2. Detail Waktu Tidur, Bangun & Durasi Otomatis --}}
    <div class="p-3 rounded-lg border space-y-2 text-xs"
         style="background-color: var(--bg-app); border-color: var(--border-color);">
        
        {{-- Jam Mulai & Jam Bangun --}}
        <div class="grid grid-cols-2 gap-2">
            <div class="p-2 rounded-md border" style="background-color: var(--bg-surface); border-color: var(--border-color);">
                <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">
                    🌙 Jam Mulai
                </span>
                @if($anak->jam_mulai)
                    <span class="text-xs font-mono font-bold block mt-0.5" style="color: var(--text-primary);">
                        {{ $anak->jam_mulai }} WIB
                    </span>
                @else
                    <span class="text-[11px] italic block mt-0.5" style="color: var(--text-muted);">- Belum mulai -</span>
                @endif
            </div>

            <div class="p-2 rounded-md border" style="background-color: var(--bg-surface); border-color: var(--border-color);">
                <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">
                    ☀️ Jam Bangun
                </span>
                @if($anak->jam_bangun)
                    <span class="text-xs font-mono font-bold text-emerald-600 dark:text-emerald-400 block mt-0.5">
                        {{ $anak->jam_bangun }} WIB
                    </span>
                @elseif($anak->status_tidur === 'sedang_tidur')
                    <span class="text-[11px] font-semibold text-indigo-500 animate-pulse block mt-0.5">
                        Istirahat...
                    </span>
                @else
                    <span class="text-[11px] italic block mt-0.5" style="color: var(--text-muted);">-</span>
                @endif
            </div>
        </div>

        {{-- Durasi Otomatis & Kualitas Tidur --}}
        <div class="flex items-center justify-between gap-2 pt-1 border-t" style="border-color: var(--border-color);">
            <span class="font-medium" style="color: var(--text-secondary);">Durasi Istirahat:</span>
            @if($anak->durasi)
                <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-900/40">
                    ⏱️ {{ $anak->durasi }}
                </span>
            @elseif($anak->status_tidur === 'sedang_tidur')
                <span class="text-[11px] text-indigo-500 font-mono italic">Dihitung saat bangun</span>
            @else
                <span class="text-[11px]" style="color: var(--text-muted);">-</span>
            @endif
        </div>

        {{-- Kualitas & Catatan Observasi Jika Ada --}}
        @if($anak->kualitas || $anak->catatan_tidur)
            <div class="pt-1.5 border-t space-y-0.5" style="border-color: var(--border-color);">
                @if($anak->kualitas)
                    <span class="font-semibold text-[11px] block text-[var(--primary)]">
                        Kualitas: {{ $anak->kualitas }}
                    </span>
                @endif
                @if($anak->catatan_tidur)
                    <p class="text-[11px] leading-relaxed line-clamp-2" style="color: var(--text-secondary);">
                        {{ $anak->catatan_tidur }}
                    </p>
                @endif
            </div>
        @endif
    </div>

    {{-- 3. Aksi Operasional --}}
    <div class="pt-1 flex items-center gap-2">
        @if(in_array($anak->status_presensi ?? 'hadir', ['alpa', 'izin', 'sakit']))
            <div class="w-full py-2 text-center text-xs italic rounded-lg border" style="border-color: var(--border-color); color: var(--text-muted);">
                Anak berstatus {{ ucfirst($anak->status_presensi) }} — operasional tidur ditutup
            </div>
        @elseif($anak->status_tidur === 'belum')
            {{-- Tombol Mulai Tidur --}}
            <button
                type="button"
                onclick="openMulaiTidurModal('{{ $anak->id }}', '{{ addslashes($anak->nama_lengkap) }}')"
                class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 text-xs font-semibold rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 transition-colors shadow-xs cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
                <span>Mulai Tidur Siang</span>
            </button>
        @elseif($anak->status_tidur === 'sedang_tidur')
            {{-- Tombol Catat Bangun --}}
            <button
                type="button"
                onclick="openCatatBangunModal('{{ $anak->id }}', '{{ addslashes($anak->nama_lengkap) }}', '{{ $anak->jam_mulai }}')"
                class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 text-xs font-semibold rounded-lg text-white bg-emerald-600 hover:bg-emerald-700 transition-colors shadow-xs cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span>Catat Anak Bangun</span>
            </button>
        @else
            {{-- Tombol Koreksi / Edit Catatan Tidur --}}
            <button
                type="button"
                onclick="openCatatBangunModal('{{ $anak->id }}', '{{ addslashes($anak->nama_lengkap) }}', '{{ $anak->jam_mulai }}', '{{ $anak->jam_bangun }}', '{{ $anak->kualitas }}', '{{ addslashes($anak->catatan_tidur ?? '') }}')"
                class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg border text-xs font-semibold hover:bg-amber-50 dark:hover:bg-amber-950/30 transition-colors text-amber-600 dark:text-amber-400 cursor-pointer"
                style="border-color: var(--border-color);"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                <span>Koreksi Jam Tidur</span>
            </button>

            @if(isset($anak->record_tidur))
                <form method="POST" action="{{ route('pengasuh.tidur.destroy', $anak->record_tidur->id) }}" onsubmit="return confirm('Hapus catatan tidur anak ini?')">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="p-2 rounded-lg border hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors text-rose-500 cursor-pointer"
                        style="border-color: var(--border-color);"
                        title="Hapus Catatan Tidur"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
            @endif
        @endif
    </div>

</div>
