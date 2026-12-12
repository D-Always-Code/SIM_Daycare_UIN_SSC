<div class="p-4 rounded-xl border flex flex-col justify-between gap-3.5 transition-all duration-150 hover:shadow-xs"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    
    {{-- 1. Header Card: Profil Anak & Badge Status Tidur --}}
    <div class="flex items-start justify-between gap-2.5">
        <div class="flex items-center gap-2.5 min-w-0">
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
                    <span>{{ $anak->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    @if($anak->kelompok)
                        <span>•</span>
                        <span class="font-medium text-[var(--primary)]">{{ $anak->kelompok->nama_kelompok }}</span>
                    @endif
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

    {{-- 2. Detail Waktu Tidur, Bangun & Durasi (Read Only) --}}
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

        {{-- Durasi Otomatis --}}
        <div class="flex items-center justify-between gap-2 pt-1 border-t" style="border-color: var(--border-color);">
            <span class="font-medium" style="color: var(--text-secondary);">Durasi Istirahat:</span>
            @if($anak->durasi)
                <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-900/40">
                    ⏱️ {{ $anak->durasi }}
                </span>
            @elseif($anak->status_tidur === 'sedang_tidur')
                <span class="text-[11px] text-indigo-500 font-mono italic">Dihitung saat ananda bangun</span>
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

    {{-- 3. Footer: Info Pengasuh & Kontak WhatsApp (Read Only) --}}
    <div class="pt-1 flex items-center justify-between gap-3 text-xs">
        <div class="min-w-0">
            <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">Pengasuh:</span>
            <span class="font-semibold block truncate" style="color: var(--text-primary);">
                {{ $anak->pengasuh ? $anak->pengasuh->name : 'Tim Pengasuh Daycare' }}
            </span>
        </div>

        @if($anak->pengasuh?->no_hp)
            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $anak->pengasuh->no_hp);
                if (str_starts_with($cleanPhone, '0')) $cleanPhone = '62' . substr($cleanPhone, 1);
            @endphp
            <a
                href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($anak->pengasuh->name) }},%20saya%20orang%20tua%20dari%20{{ urlencode($anak->nama_lengkap) }}..."
                target="_blank"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 transition-colors font-semibold shrink-0"
                style="border-color: var(--border-color);"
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
