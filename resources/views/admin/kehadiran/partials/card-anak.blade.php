@php
    $presensi = $anak->presensi;
    $status = $anak->status_kehadiran;
@endphp

<div class="p-4 rounded-xl border flex flex-col justify-between gap-3.5 transition-all duration-150 hover:shadow-xs"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    
    {{-- 1. Bagian Atas Card: Profil Anak & Badge Status Presensi --}}
    <div class="flex items-start justify-between gap-2.5">
        <div class="flex items-center gap-3 min-w-0">
            <x-ui.avatar
                :name="$anak->nama_lengkap"
                :avatar="$anak->foto_url"
                size="md"
                class="shrink-0 !rounded-xl"
            />
            <div class="min-w-0">
                <h3 class="font-bold text-sm leading-snug truncate" style="color: var(--text-primary);" title="{{ $anak->nama_lengkap }}">
                    {{ $anak->nama_lengkap }}
                </h3>
                <div class="flex items-center gap-1.5 text-xs mt-0.5" style="color: var(--text-muted);">
                    <span>{{ $anak->usia }}</span>
                    <span>•</span>
                    <span>{{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    @if($anak->kelompok)
                        <span>•</span>
                        <span class="font-medium text-[var(--primary)]">{{ $anak->kelompok->nama_kelompok }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Badge Status Presensi --}}
        <div class="shrink-0">
            @if($status === 'hadir')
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
            @elseif($status === 'sakit')
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300">
                    🩺 Sakit
                </span>
            @elseif($status === 'izin')
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                    📋 Izin
                </span>
            @elseif($status === 'alpa')
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 dark:bg-red-950/40 dark:text-red-300">
                    ❌ Alpa
                </span>
            @else
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                    ⏳ Belum Dicatat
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
            @elseif($status === 'hadir')
                <span class="text-[11px] font-medium text-amber-600 dark:text-amber-400">
                    Masih di Daycare
                </span>
            @else
                <span class="text-[11px]" style="color: var(--text-muted);">-</span>
            @endif
        </div>

        {{-- Catatan Presensi Jika Ada --}}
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
            </div>
        @endif
    </div>

    {{-- 3. Bagian Bawah Card: Info Wali / Orang Tua & Tombol Aksi Admin --}}
    <div class="pt-1 flex items-center justify-between gap-2 text-xs">
        <div class="min-w-0">
            <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">Wali / Ortu:</span>
            <span class="font-semibold block truncate" style="color: var(--text-primary);">
                {{ $anak->orangtua ? $anak->orangtua->name : '-' }}
            </span>
        </div>

        <div class="shrink-0 flex items-center gap-1.5">
            @if($anak->orangtua?->no_hp)
                @php
                    $cleanPhone = preg_replace('/[^0-9]/', '', $anak->orangtua->no_hp);
                    if (str_starts_with($cleanPhone, '0')) $cleanPhone = '62' . substr($cleanPhone, 1);
                @endphp
                <a
                    href="https://wa.me/{{ $cleanPhone }}"
                    target="_blank"
                    class="p-1.5 rounded-lg border text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 transition-colors"
                    style="border-color: var(--border-color);"
                    title="Chat WA Ortu"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </a>
            @endif

            <button
                type="button"
                onclick="openEditPresensiModal({{ $anak->id }}, '{{ addslashes($anak->nama_lengkap) }}', {{ json_encode($presensi) }})"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border hover:bg-black/5 dark:hover:bg-white/5 transition-colors text-[var(--primary)] cursor-pointer"
                style="border-color: var(--border-color);"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>{{ $presensi ? 'Ubah Presensi' : 'Catat Presensi' }}</span>
            </button>
        </div>
    </div>

</div>
