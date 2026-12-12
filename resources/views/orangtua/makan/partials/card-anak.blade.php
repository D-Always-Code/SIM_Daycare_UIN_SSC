{{-- Card Riwayat Makan Ananda (Read Only) — 1 Card = 3 Sesi (Pagi/Siang/Sore) --}}
<div class="p-4 rounded-xl border flex flex-col justify-between gap-3 transition-all duration-150 hover:shadow-xs"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">

    {{-- 1. Header Card: Profil Anak & Progress Badge --}}
    <div class="space-y-2">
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
                        <span>{{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                        @if($anak->kelompok)
                            <span>•</span>
                            <span class="font-medium text-[var(--primary)]">{{ $anak->kelompok->nama_kelompok }}</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Total Sesi Tercatat Badge --}}
            <div class="shrink-0">
                @if($anak->total_sesi_tercatat >= 3)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                        ✅ 3/3 Lengkap
                    </span>
                @elseif($anak->total_sesi_tercatat > 0)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                        {{ $anak->total_sesi_tercatat }}/3 Sesi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                        Belum Dicatat
                    </span>
                @endif
            </div>
        </div>

        {{-- Catatan Alergi / Medis --}}
        @if(!empty($anak->riwayat_alergi) || !empty($anak->catatan_medis))
            <div class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-900/40"
                 title="{{ $anak->riwayat_alergi ?: $anak->catatan_medis }}">
                <span class="shrink-0">⚠️</span>
                <span class="truncate">{{ $anak->riwayat_alergi ?: $anak->catatan_medis }}</span>
            </div>
        @endif
    </div>

    {{-- 2. 3 Sesi Makan dalam 1 Card (Read Only) --}}
    @php
        $sesiItems = [
            ['key' => 'pagi',  'icon' => '🌅', 'label' => 'Pagi',  'log' => $anak->makan_pagi],
            ['key' => 'siang', 'icon' => '☀️', 'label' => 'Siang', 'log' => $anak->makan_siang],
            ['key' => 'sore',  'icon' => '🌆', 'label' => 'Sore',  'log' => $anak->makan_sore],
        ];
    @endphp

    <div class="rounded-lg border overflow-hidden divide-y" style="border-color: var(--border-color); --tw-divide-opacity: 1;">
        @foreach($sesiItems as $sesiItem)
            @if(empty($sesiFilter) || $sesiFilter === 'semua' || $sesiFilter === $sesiItem['key'])
                @php $log = $sesiItem['log']; @endphp
                <div class="px-3 py-2.5 text-xs space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 font-medium shrink-0" style="color: var(--text-secondary);">
                            <span>{{ $sesiItem['icon'] }}</span>
                            <span>{{ $sesiItem['label'] }}</span>
                            @if($log)
                                <span class="text-[10px]" style="color: var(--text-muted);">
                                    ({{ \Carbon\Carbon::parse($log->waktu)->format('H:i') }})
                                </span>
                            @endif
                        </div>

                        @if($log)
                            @php
                                $detail = is_array($log->detail) ? $log->detail : (json_decode($log->detail, true) ?: []);
                                $porsi = $detail['porsi'] ?? 'Habis';
                            @endphp
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold shrink-0 {{ $porsi === 'Habis' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300' : ($porsi === 'Setengah' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/40 dark:text-rose-300') }}">
                                    {{ $porsi }}
                                </span>
                                <span class="font-medium text-[11px] truncate" style="color: var(--text-primary);" title="{{ $detail['menu'] ?? $log->judul }}">
                                    {{ $detail['menu'] ?? $log->judul }}
                                </span>
                            </div>
                        @else
                            <span class="text-[11px] italic" style="color: var(--text-muted);">— Belum dicatat</span>
                        @endif
                    </div>

                    @if($log)
                        @php
                            $detail = is_array($log->detail) ? $log->detail : (json_decode($log->detail, true) ?: []);
                        @endphp
                        @if(!empty($detail['catatan']) || isset($detail['mandiri']))
                            <div class="flex items-center justify-between gap-2 text-[10px] pl-5" style="color: var(--text-muted);">
                                <span class="truncate">{{ $detail['catatan'] ?? '' }}</span>
                                @if(isset($detail['mandiri']))
                                    <span class="shrink-0 font-medium">
                                        {{ $detail['mandiri'] ? '🥣 Mandiri' : '🥄 Disuapi' }}
                                    </span>
                                @endif
                            </div>
                        @endif
                    @endif
                </div>
            @endif
        @endforeach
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
