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

        {{-- Catatan / Pesan Pengasuh Jika Ada --}}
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
                    class="text-[10px] font-semibold text-[var(--primary)] hover:underline shrink-0 cursor-pointer"
                >
                    Baca
                </button>
            </div>
        @endif
    </div>

    {{-- 3. Bagian Bawah Card: Info Pengasuh & Tombol Kontak WhatsApp --}}
    <div class="pt-1 flex items-center justify-between gap-2 text-xs">
        <div class="min-w-0">
            <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">Pengasuh Ananda:</span>
            @if($anak->pengasuh)
                <span class="font-semibold block truncate" style="color: var(--text-primary);">
                    {{ $anak->pengasuh->name }}
                </span>
            @else
                <span class="text-[11px] text-amber-600 dark:text-amber-400 italic">Belum Diploting</span>
            @endif
        </div>

        @if($anak->pengasuh && $anak->pengasuh->no_hp)
            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $anak->pengasuh->no_hp);
                if (str_starts_with($cleanPhone, '0')) $cleanPhone = '62' . substr($cleanPhone, 1);
            @endphp
            <a
                href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($anak->pengasuh->name) }},%20saya%20orang%20tua%20dari%20{{ urlencode($anak->nama_lengkap) }}%20ingin%20menanyakan%20terkait%20presensi%20ananda."
                target="_blank"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/40 transition-colors shrink-0"
                title="Hubungi Pengasuh via WhatsApp"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                <span>Chat Pengasuh</span>
            </a>
        @endif
    </div>

</div>
