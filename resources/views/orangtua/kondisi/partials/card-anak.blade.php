@php
    $kondisi = $anak->kondisi_terkini;
    $detail = $kondisi ? ($kondisi->detail ?? []) : [];
    $kondisiLabel = $detail['kondisi'] ?? $detail['gejala'] ?? null;
    $suhu = $detail['suhu'] ?? null;
    $statusPenanganan = $detail['status_penanganan'] ?? ($kondisi ? 'normal' : null);
    $suhuNum = $suhu ? (float) filter_var($suhu, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) : null;
    $isDemam = $suhuNum && $suhuNum >= 37.5;
    $pengasuhTerkait = $kondisi?->pengasuh ?? $anak->pengasuh;
@endphp

<div class="p-4 rounded-xl border flex flex-col justify-between gap-3.5 transition-all duration-150 hover:shadow-xs {{ $statusPenanganan === 'perlu_dijemput' ? 'border-rose-400 dark:border-rose-800 bg-rose-50/30 dark:bg-rose-950/20' : '' }}"
     style="background-color: var(--bg-surface); border-color: {{ $statusPenanganan === 'perlu_dijemput' ? 'rgba(244,63,94,0.4)' : 'var(--border-color)' }};">

    {{-- 1. Header Card: Profil Ananda & Badge Status Kesehatan --}}
    <div class="space-y-2.5">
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
                    <div class="flex items-center gap-1.5 text-xs mt-0.5 truncate" style="color: var(--text-muted);">
                        <span>{{ $anak->usia }}</span>
                        <span>&bull;</span>
                        <span>{{ $anak->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                        @if($anak->kelompok)
                            <span>&bull;</span>
                            <span class="font-medium text-[var(--primary)]">{{ $anak->kelompok->nama_kelompok }}</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Badge Kondisi Fisik --}}
            <div class="shrink-0">
                @if($kondisi && $kondisiLabel)
                    @if($kondisiLabel === 'Demam')
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300">
                            🌡️ Demam
                        </span>
                    @elseif($kondisiLabel === 'Kurang Sehat')
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                            ⚠️ Kurang Sehat
                        </span>
                    @elseif($kondisiLabel === 'Batuk')
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                            😷 Batuk / Pilek
                        </span>
                    @elseif($kondisiLabel === 'Rewel')
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                            🥺 Rewel
                        </span>
                    @elseif($kondisiLabel === 'Sehat')
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                            ✅ Sehat
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ $kondisiLabel }}
                        </span>
                    @endif
                @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                        ⏳ Belum Dicek
                    </span>
                @endif
            </div>
        </div>

        {{-- Alert Khusus: Perlu Dijemput Segera --}}
        @if($statusPenanganan === 'perlu_dijemput')
            <div class="p-2.5 rounded-lg border border-rose-300 dark:border-rose-800 bg-rose-100/70 dark:bg-rose-950/40 text-rose-800 dark:text-rose-200 text-xs flex items-start gap-2">
                <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div class="leading-tight">
                    <strong class="font-bold block">Pemberitahuan Penjemputan:</strong>
                    <span>Ananda perlu dijemput lebih awal. Tim daycare sedang mendampingi ananda di ruang UKS.</span>
                </div>
            </div>
        @endif
    </div>

    {{-- 2. Detail Pengecekan Suhu, Waktu Cek, Status & Catatan (Read Only) --}}
    <div class="p-3 rounded-lg border space-y-2.5 text-xs"
         style="background-color: var(--bg-app); border-color: var(--border-color);">

        {{-- Grid 2 Kolom: Suhu Tubuh & Waktu Cek --}}
        <div class="grid grid-cols-2 gap-2">
            <div class="p-2 rounded-md border" style="background-color: var(--bg-surface); border-color: var(--border-color);">
                <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">
                    🌡️ Suhu Tubuh
                </span>
                @if($suhu && $suhu !== '-')
                    <span class="text-xs font-mono font-bold block mt-0.5 {{ $isDemam ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                        {{ $suhu }}
                    </span>
                @else
                    <span class="text-[11px] italic block mt-0.5" style="color: var(--text-muted);">Belum dicek</span>
                @endif
            </div>

            <div class="p-2 rounded-md border" style="background-color: var(--bg-surface); border-color: var(--border-color);">
                <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">
                    ⏰ Waktu Cek
                </span>
                @if($kondisi && $kondisi->waktu)
                    <span class="text-xs font-mono font-bold block mt-0.5" style="color: var(--text-primary);">
                        {{ \Carbon\Carbon::parse($kondisi->waktu)->format('H:i') }} WIB
                    </span>
                @else
                    <span class="text-[11px] italic block mt-0.5" style="color: var(--text-muted);">-</span>
                @endif
            </div>
        </div>

        {{-- Status di Daycare --}}
        <div class="flex items-center justify-between gap-2 pt-1 border-t" style="border-color: var(--border-color);">
            <span class="font-medium" style="color: var(--text-secondary);">Status di Daycare:</span>
            @if(!$kondisi)
                <span class="text-[11px]" style="color: var(--text-muted);">-</span>
            @elseif($statusPenanganan === 'perlu_dijemput')
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-600 text-white animate-pulse">
                    🚨 Perlu Dijemput
                </span>
            @elseif($statusPenanganan === 'dalam_observasi')
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-100 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300">
                    🩺 Observasi UKS
                </span>
            @elseif($statusPenanganan === 'sudah_dijemput')
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-100 text-indigo-800 dark:bg-indigo-950/40 dark:text-indigo-300">
                    🏠 Sudah Dijemput
                </span>
            @else
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                    Beraktivitas Normal
                </span>
            @endif
        </div>

        {{-- Catatan Pengasuh --}}
        @if($kondisi && $kondisi->deskripsi)
            <div class="pt-1.5 border-t flex items-start justify-between gap-2" style="border-color: var(--border-color);">
                <p class="text-[11px] leading-snug line-clamp-2" style="color: var(--text-secondary);" title="{{ $kondisi->deskripsi }}">
                    {{ $kondisi->deskripsi }}
                </p>
                <button
                    type="button"
                    onclick="showFullCatatanKondisi('{{ addslashes($anak->nama_lengkap) }}', '{{ addslashes($kondisi->deskripsi) }}', '{{ $suhu ?? '-' }}', '{{ $kondisiLabel ?? 'Sehat' }}', '{{ \Carbon\Carbon::parse($kondisi->waktu)->format('H:i') }} WIB')"
                    class="text-[10px] font-semibold text-[var(--primary)] hover:underline shrink-0 cursor-pointer"
                >
                    Baca
                </button>
            </div>
        @endif

        {{-- Riwayat Tambahan Jika Dicek Lebih dari 1 Kali Hari Ini --}}
        @if($anak->riwayat_kondisi && $anak->riwayat_kondisi->count() > 1)
            <div class="pt-1.5 border-t space-y-1" style="border-color: var(--border-color);">
                <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">
                    Riwayat Pengecekan ({{ $anak->riwayat_kondisi->count() }}x):
                </span>
                <div class="space-y-1">
                    @foreach($anak->riwayat_kondisi as $log)
                        @php
                            $logDetail = is_array($log->detail) ? $log->detail : (json_decode($log->detail, true) ?: []);
                            $logSuhu = $logDetail['suhu'] ?? '-';
                            $logKondisi = $logDetail['kondisi'] ?? 'Sehat';
                        @endphp
                        <div class="flex items-center justify-between text-[10px] px-2 py-0.5 rounded border"
                             style="background-color: var(--bg-surface); border-color: var(--border-color);">
                            <span class="font-mono text-slate-500">
                                ⏰ {{ \Carbon\Carbon::parse($log->waktu)->format('H:i') }} WIB
                            </span>
                            <span class="font-semibold" style="color: var(--text-primary);">
                                {{ $logKondisi }} ({{ $logSuhu }})
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- 3. Footer: Info Pengasuh & Tombol WhatsApp (Read Only) --}}
    <div class="pt-0.5 flex items-center justify-between gap-3 text-xs">
        <div class="min-w-0">
            <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">Pengasuh:</span>
            <span class="font-semibold block truncate" style="color: var(--text-primary);">
                {{ $pengasuhTerkait ? $pengasuhTerkait->name : 'Tim Pengasuh Daycare' }}
            </span>
        </div>

        @if($pengasuhTerkait?->no_hp)
            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $pengasuhTerkait->no_hp);
                if (str_starts_with($cleanPhone, '0')) $cleanPhone = '62' . substr($cleanPhone, 1);
            @endphp
            <a
                href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($pengasuhTerkait->name) }},%20saya%20orang%20tua%20dari%20{{ urlencode($anak->nama_lengkap) }}%20ingin%20menanyakan%20kondisi%20kesehatan%20ananda%20hari%20ini..."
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
