@php
    $kondisi = $anak->kondisi_terkini;
    $detail = $kondisi ? ($kondisi->detail ?? []) : [];
    $kondisiLabel = $detail['kondisi'] ?? $detail['gejala'] ?? null;
    $suhu = $detail['suhu'] ?? null;
    $statusPenanganan = $detail['status_penanganan'] ?? 'normal';
    $suhuNum = $suhu ? (float) filter_var($suhu, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) : null;
    $isDemam = $suhuNum && $suhuNum >= 37.5;
@endphp

<div class="p-4 rounded-xl border flex flex-col justify-between gap-3.5 transition-all duration-150 hover:shadow-xs {{ $statusPenanganan === 'perlu_dijemput' ? 'border-rose-400 dark:border-rose-800 bg-rose-50/30 dark:bg-rose-950/20' : '' }}"
     style="background-color: var(--bg-surface); border-color: {{ $statusPenanganan === 'perlu_dijemput' ? 'rgba(244,63,94,0.4)' : 'var(--border-color)' }};">

    {{-- 1. Header Card: Profil Anak & Badge Kondisi --}}
    <div class="space-y-2.5">
        <div class="flex items-start justify-between gap-2.5">
            <div class="flex items-center gap-2.5 min-w-0">
                <x-ui.avatar :name="$anak->nama_lengkap" :avatar="$anak->foto_url" size="md" class="shrink-0 !rounded-xl" />
                <div class="min-w-0">
                    <h3 class="font-bold text-sm leading-snug truncate" style="color: var(--text-primary);" title="{{ $anak->nama_lengkap }}">
                        {{ $anak->nama_lengkap }}
                    </h3>
                    <div class="flex items-center gap-1.5 text-xs mt-0.5 truncate" style="color: var(--text-muted);">
                        <span>{{ $anak->usia }}</span>
                        <span>&bull;</span>
                        <span>{{ $anak->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    </div>
                </div>
            </div>

            {{-- Badge Status Kondisi --}}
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

        {{-- Info Orang Tua Ringkas --}}
        @if($anak->orangtua)
            <div class="flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg border text-[11px]"
                 style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-secondary);">
                <span class="truncate">Wali: <strong style="color: var(--text-primary);">{{ $anak->orangtua->name }}</strong></span>
                @if(!empty($anak->orangtua->no_hp))
                    <a href="tel:{{ $anak->orangtua->no_hp }}" class="font-mono text-[10px] font-semibold text-[var(--primary)] hover:underline shrink-0">
                        📞 {{ $anak->orangtua->no_hp }}
                    </a>
                @endif
            </div>
        @endif
    </div>

    {{-- 2. Detail Suhu, Waktu Cek, Penanganan & Catatan --}}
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

        {{-- Status Penanganan --}}
        <div class="flex items-center justify-between gap-2 pt-1 border-t" style="border-color: var(--border-color);">
            <span class="font-medium" style="color: var(--text-secondary);">Penanganan:</span>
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
                    Aktivitas Normal
                </span>
            @endif
        </div>

        {{-- Catatan Observasi --}}
        @if($kondisi && $kondisi->deskripsi)
            <div class="pt-1.5 border-t flex items-start justify-between gap-2" style="border-color: var(--border-color);">
                <p class="text-[11px] leading-snug line-clamp-2" style="color: var(--text-secondary);" title="{{ $kondisi->deskripsi }}">
                    {{ $kondisi->deskripsi }}
                </p>
                <button
                    type="button"
                    onclick="showFullCatatanKondisi('{{ addslashes($anak->nama_lengkap) }}', '{{ addslashes($kondisi->deskripsi) }}')"
                    class="text-[10px] font-semibold text-[var(--primary)] hover:underline shrink-0 cursor-pointer"
                >
                    Baca
                </button>
            </div>
        @endif
    </div>

    {{-- 3. Aksi Operasional --}}
    <div class="pt-0.5 flex items-center gap-2">
        @if(in_array($anak->status_presensi ?? 'hadir', ['alpa', 'izin', 'sakit']))
            <div class="w-full py-2 text-center text-xs italic rounded-lg border" style="border-color: var(--border-color); color: var(--text-muted);">
                Anak berstatus {{ ucfirst($anak->status_presensi) }} — operasional kondisi ditutup
            </div>
        @elseif($kondisi)
            <button
                type="button"
                onclick="openEditKondisiModal('{{ $kondisi->id }}', '{{ addslashes($anak->nama_lengkap) }}', '{{ $kondisi->waktu }}', '{{ $kondisi->suhu_angka ?? '' }}', '{{ addslashes($kondisiLabel ?? 'Sehat') }}', '{{ $statusPenanganan }}', '{{ addslashes($kondisi->deskripsi ?? '') }}')"
                class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 px-3 text-xs font-semibold rounded-lg border text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-950/30 transition-colors cursor-pointer"
                style="border-color: var(--border-color);"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                <span>Edit Kondisi &amp; Suhu</span>
            </button>
        @else
            <button
                type="button"
                onclick="openCatatKondisiModal('{{ $anak->id }}', '{{ addslashes($anak->nama_lengkap) }}')"
                class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 text-xs font-semibold rounded-lg text-white bg-[var(--primary)] hover:opacity-95 transition-all shadow-xs cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Catat Kondisi &amp; Suhu</span>
            </button>
        @endif
    </div>

</div>
