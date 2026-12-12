<div class="p-4 rounded-xl border flex flex-col justify-between gap-3.5 transition-all duration-150 hover:shadow-xs"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    
    {{-- 1. Bagian Atas Card: Profil Anak & Badge Status Presensi --}}
    <div class="flex items-start justify-between gap-2.5">
        <div class="flex items-center gap-3 min-w-0">
            <x-ui.avatar :name="$anak->nama_lengkap" :avatar="$anak->foto_url" size="md" class="shrink-0 !rounded-xl" />
            <div class="min-w-0">
                <h3 class="font-bold text-sm leading-snug truncate" style="color: var(--text-primary);" title="{{ $anak->nama_lengkap }}">
                    {{ $anak->nama_lengkap }}
                </h3>
                <div class="flex items-center gap-1.5 text-xs mt-0.5" style="color: var(--text-muted);">
                    <span>{{ $anak->usia }}</span>
                    <span>•</span>
                    <span>{{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
            </div>
        </div>

        {{-- Badge Status Presensi --}}
        <div class="shrink-0">
            @if($anak->status_presensi === 'hadir')
                @if($anak->jam_pulang)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300">
                        🏠 Sudah Pulang
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Di Daycare
                    </span>
                @endif
            @elseif($anak->status_presensi === 'sakit')
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300">
                    🩺 Sakit
                </span>
            @elseif($anak->status_presensi === 'izin')
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                    📋 Izin
                </span>
            @elseif($anak->status_presensi === 'alpa')
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 dark:bg-red-950/40 dark:text-red-300">
                    ❌ Alpa
                </span>
            @else
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                    ⏳ Belum Datang
                </span>
            @endif
        </div>
    </div>

    {{-- 2. Bagian Tengah Card: Info Detail Waktu Datang, Pulang, & Catatan --}}
    <div class="p-3 rounded-lg border space-y-2 text-xs"
         style="background-color: var(--bg-app); border-color: var(--border-color);">
        
        {{-- Baris Kedatangan --}}
        <div class="flex items-center justify-between gap-2">
            <span class="flex items-center gap-1.5 font-medium" style="color: var(--text-secondary);">
                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                Waktu Datang:
            </span>
            @if($anak->jam_masuk)
                <span class="font-mono font-bold text-emerald-600 dark:text-emerald-400">
                    {{ \Carbon\Carbon::parse($anak->jam_masuk)->format('H:i') }} WIB
                </span>
            @else
                <span class="italic text-[11px]" style="color: var(--text-muted);">- Belum check-in -</span>
            @endif
        </div>

        {{-- Baris Kepulangan / Penjemput --}}
        <div class="flex items-center justify-between gap-2 pt-1.5 border-t" style="border-color: var(--border-color);">
            <span class="flex items-center gap-1.5 font-medium" style="color: var(--text-secondary);">
                <svg class="w-3.5 h-3.5 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Kepulangan:
            </span>
            @if($anak->jam_pulang)
                <div class="text-right">
                    <span class="font-mono font-bold text-indigo-600 dark:text-indigo-400 block">
                        {{ \Carbon\Carbon::parse($anak->jam_pulang)->format('H:i') }} WIB
                    </span>
                    <span class="text-[10px] block truncate max-w-[150px]" style="color: var(--text-muted);" title="{{ $anak->dijemput_oleh }}">
                        Oleh: {{ $anak->dijemput_oleh ?? 'Orang Tua' }}
                    </span>
                </div>
            @elseif($anak->status_presensi === 'hadir')
                <span class="text-[11px] font-medium text-amber-600 dark:text-amber-400">
                    Masih di Daycare
                </span>
            @else
                <span class="text-[11px]" style="color: var(--text-muted);">-</span>
            @endif
        </div>

        {{-- Catatan / Pesan Orang Tua Jika Ada --}}
        @if($anak->catatan_presensi)
            <div class="pt-1.5 border-t flex items-start justify-between gap-2" style="border-color: var(--border-color);">
                <div class="flex items-start gap-1.5 min-w-0">
                    <svg class="w-3.5 h-3.5 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <p class="text-[11px] leading-tight truncate" style="color: var(--text-secondary);" title="{{ $anak->catatan_presensi }}">
                        {{ $anak->catatan_presensi }}
                    </p>
                </div>
                <button
                    type="button"
                    data-nama="{{ $anak->nama_lengkap }}"
                    data-catatan="{{ $anak->catatan_presensi }}"
                    onclick="handleOpenDetailCatatanModal(this)"
                    class="text-[10px] font-semibold text-[var(--primary)] hover:underline shrink-0"
                >
                    Baca
                </button>
            </div>
        @endif
    </div>

    {{-- 3. Bagian Bawah Card: Aksi Operasional Pengasuh --}}
    <div class="pt-1 flex items-center gap-2">
        @if($anak->status_presensi === 'belum_hadir')
            {{-- Tombol Presensi Tunggal (Check-in Masuk / Status) --}}
            <button
                type="button"
                data-anak-id="{{ $anak->id }}"
                data-nama="{{ $anak->nama_lengkap }}"
                data-jam=""
                data-status="hadir"
                data-catatan=""
                onclick="handleOpenCheckinModal(this)"
                class="w-full inline-flex items-center justify-center gap-2 h-9 px-4 text-xs font-semibold rounded-lg text-white bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] transition-all shadow-xs cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>Check-in Presensi</span>
            </button>
        @elseif($anak->status_presensi === 'hadir')
            @if(!$anak->jam_pulang)
                {{-- Tombol Check-out Kepulangan (Arahkan ke Modul Penjemputan) --}}
                <a
                    href="{{ route('pengasuh.penjemputan.index', ['tanggal' => $selectedDate->format('Y-m-d')]) }}"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 h-9 px-3 text-xs font-semibold rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] transition-all shadow-xs"
                    title="Buka Halaman Penjemputan Anak"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Check-out Pulang</span>
                </a>
            @endif

            {{-- Tombol Edit Presensi --}}
            <button
                type="button"
                data-anak-id="{{ $anak->id }}"
                data-nama="{{ $anak->nama_lengkap }}"
                data-jam="{{ $anak->jam_masuk ? \Carbon\Carbon::parse($anak->jam_masuk)->format('H:i') : '' }}"
                data-status="{{ $anak->status_presensi }}"
                data-catatan="{{ $anak->catatan_presensi ?? '' }}"
                onclick="handleOpenCheckinModal(this)"
                class="{{ $anak->jam_pulang ? 'w-full justify-center' : '' }} inline-flex items-center gap-1 h-9 px-3 rounded-lg border text-xs font-semibold hover:bg-amber-50 dark:hover:bg-amber-950/30 transition-colors text-amber-600 dark:text-amber-400 cursor-pointer"
                style="border-color: var(--border-color);"
                title="Edit Data Presensi"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                <span>{{ $anak->jam_pulang ? 'Koreksi Presensi' : 'Edit' }}</span>
            </button>
        @else
            {{-- Tombol Ubah Status (Untuk Alpa/Sakit/Izin: bebas ubah ke Hadir/Sakit/Izin/Alpa) --}}
            <button
                type="button"
                data-anak-id="{{ $anak->id }}"
                data-nama="{{ $anak->nama_lengkap }}"
                data-jam=""
                data-status="{{ $anak->status_presensi }}"
                data-only-hadir="0"
                data-catatan="{{ $anak->catatan_presensi ?? '' }}"
                onclick="handleOpenCheckinModal(this)"
                class="w-full inline-flex items-center justify-center gap-1.5 h-9 px-3 text-xs font-semibold rounded-lg border text-amber-700 border-amber-300 bg-amber-50/50 hover:bg-amber-100 dark:text-amber-300 dark:border-amber-700/60 dark:bg-amber-950/30 transition-colors cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                <span>Ubah Status Presensi</span>
            </button>
        @endif
    </div>

</div>
