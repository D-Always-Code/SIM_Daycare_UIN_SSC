{{-- Card Riwayat Makan Per Anak — 1 Card = 3 Sesi (Pagi/Siang/Sore) --}}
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

    {{-- 2. 3 Sesi Makan dalam 1 Card --}}
    @php
        $sesiItems = [
            ['key' => 'pagi',  'icon' => '🌅', 'label' => 'Pagi',  'log' => $anak->makan_pagi],
            ['key' => 'siang', 'icon' => '☀️', 'label' => 'Siang', 'log' => $anak->makan_siang],
            ['key' => 'sore',  'icon' => '🌆', 'label' => 'Sore',  'log' => $anak->makan_sore],
        ];
    @endphp

    <div class="rounded-lg border overflow-hidden divide-y" style="border-color: var(--border-color); --tw-divide-opacity: 1;">
        @foreach($sesiItems as $sesiItem)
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

                            {{-- Tombol Edit --}}
                            <button type="button"
                                onclick="openEditMakanModal('{{ $log->id }}', '{{ addslashes($anak->nama_lengkap) }}', '{{ $detail['sesi'] ?? $sesiItem['key'] }}', '{{ \Carbon\Carbon::parse($log->waktu)->format('H:i') }}', '{{ $porsi }}', '{{ addslashes($detail['menu'] ?? $log->judul) }}', '{{ !empty($detail['mandiri']) ? '1' : '0' }}', '{{ addslashes($detail['catatan'] ?? '') }}')"
                                class="p-1 rounded hover:bg-amber-100 dark:hover:bg-amber-950/30 text-amber-500 shrink-0 cursor-pointer"
                                title="Edit">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                            </button>

                            {{-- Tombol Hapus --}}
                            <button type="button"
                                onclick="confirmDeleteMakan('{{ $log->id }}', '{{ addslashes($anak->nama_lengkap) }}', '{{ $sesiItem['label'] }}')"
                                class="p-1 rounded hover:bg-rose-100 dark:hover:bg-rose-950/30 text-rose-500 shrink-0 cursor-pointer"
                                title="Hapus">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    @else
                        <span class="text-[11px] italic" style="color: var(--text-muted);">— Belum dicatat</span>
                    @endif
                </div>

                {{-- Detail: Catatan & Cara Makan --}}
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
        @endforeach
    </div>

    {{-- 3. Footer: Tombol Catat Makan Cepat --}}
    <div class="pt-1 flex items-center justify-between gap-3 text-xs">
        <div class="min-w-0">
            <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">Kelompok:</span>
            <span class="font-semibold block truncate" style="color: var(--text-primary);">
                {{ $anak->kelompok ? $anak->kelompok->nama_kelompok : 'Belum ada kelompok' }}
            </span>
        </div>

        @if(in_array($anak->status_presensi ?? 'hadir', ['alpa', 'izin', 'sakit']))
            <span class="text-[11px] font-medium italic" style="color: var(--text-muted);">
                Tidak Hadir ({{ ucfirst($anak->status_presensi) }})
            </span>
        @elseif($anak->total_sesi_tercatat < 3)
            <button type="button"
                onclick="openCatatMakanForAnak('{{ $anak->id }}', '{{ addslashes($anak->nama_lengkap) }}')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-[var(--primary)] hover:bg-[var(--primary)]/5 transition-colors font-semibold shrink-0 cursor-pointer"
                style="border-color: var(--border-color);">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Catat Makan</span>
            </button>
        @endif
    </div>

</div>

{{-- Hidden Delete Form --}}
<form id="form-delete-makan-{{ $anak->id }}" method="POST" action="" class="hidden">
    @csrf
    @method('DELETE')
</form>
