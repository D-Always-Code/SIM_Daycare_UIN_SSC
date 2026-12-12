@php
    $isHadir = $anak->status_presensi === 'hadir';
    $isSudahDijemput = !empty($anak->jam_pulang);
    $penjemputResmiList = $anak->penjemputResmis;
@endphp

<x-ui.card :padding="true" class="flex flex-col justify-between hover:shadow-md transition-shadow">
    <div>
        {{-- Card Header: Avatar, Nama, Usia, Badge Status --}}
        <div class="flex items-start justify-between gap-3 pb-3 border-b" style="border-color: var(--border-color);">
            <div class="flex items-center gap-2.5 min-w-0">
                <x-ui.avatar :name="$anak->nama_lengkap" :avatar="$anak->foto_url" size="md" />
                <div class="min-w-0">
                    <h3 class="font-bold text-sm truncate" style="color: var(--text-primary);" title="{{ $anak->nama_lengkap }}">
                        {{ $anak->nama_lengkap }}
                    </h3>
                    <div class="flex items-center gap-1.5 text-xs mt-0.5 truncate" style="color: var(--text-muted);">
                        <span>{{ $anak->usia }}</span>
                        @if($anak->orangtua)
                            <span>•</span>
                            <span class="truncate">Wali: {{ $anak->orangtua->name }}</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Status Badge --}}
            <div class="shrink-0">
                @if(!$isHadir)
                    <x-ui.badge variant="neutral">
                        {{ ucfirst($anak->status_presensi ?? 'Belum Hadir') }}
                    </x-ui.badge>
                @elseif($isSudahDijemput)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800/50">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                        Sudah Dijemput
                    </span>
                @elseif($anak->status_penjemputan === 'menunggu')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800/50">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                        Menunggu Dijemput
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/50">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Sedang di Daycare
                    </span>
                @endif
            </div>
        </div>

        {{-- Card Body: Rincian Waktu & Penjemput --}}
        <div class="py-3 space-y-2.5 text-xs">
            @if(!empty($anak->perlu_dijemput_medis) && !$isSudahDijemput)
                <div class="px-2.5 py-1.5 rounded-lg border border-rose-300 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 text-[11px] font-bold flex items-center justify-between gap-2">
                    <span>🚨 Sakit — Perlu Dijemput Segera</span>
                    <span class="font-semibold">{{ $anak->info_kondisi_darurat }}</span>
                </div>
            @endif

            {{-- Baris Waktu Datang vs Waktu Pulang --}}
            <div class="grid grid-cols-2 gap-2 p-2 rounded-lg" style="background-color: var(--bg-app);">
                <div>
                    <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">Jam Masuk:</span>
                    @if($isHadir)
                        <span class="font-mono font-semibold text-emerald-600 dark:text-emerald-400">
                            {{ $anak->jam_masuk ? \Carbon\Carbon::parse($anak->jam_masuk)->format('H:i') . ' WIB' : '-' }}
                        </span>
                    @else
                        <span class="text-slate-400 italic text-[11px]">-</span>
                    @endif
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">Jam Pulang:</span>
                    @if($isSudahDijemput)
                        <span class="font-mono font-bold text-indigo-700 dark:text-indigo-300">
                            {{ \Carbon\Carbon::parse($anak->jam_pulang)->format('H:i') }} WIB
                        </span>
                    @else
                        <span class="text-slate-400 italic text-[11px]">Belum pulang</span>
                    @endif
                </div>
            </div>

            {{-- Baris Pihak Penjemput --}}
            <div class="space-y-1">
                <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">Dijemput Oleh:</span>
                @if($anak->dijemput_oleh)
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        <span class="font-bold text-xs" style="color: var(--text-primary);">
                            {{ $anak->dijemput_oleh }}
                        </span>
                        @if($isSudahDijemput)
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                                ✓ Serah Terima Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-100 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300">
                                Wali Ditugaskan
                            </span>
                        @endif
                    </div>
                @else
                    <div class="flex items-center justify-between gap-1.5">
                        <span class="italic text-[11px]" style="color: var(--text-muted);">- Belum ditentukan -</span>
                        @if($penjemputResmiList->count() > 0)
                            <button
                                type="button"
                                onclick="showDetailPenjemputSah('{{ addslashes($anak->nama_lengkap) }}', {{ json_encode($penjemputResmiList) }})"
                                class="text-[11px] font-semibold text-[var(--primary)] hover:underline"
                                title="Lihat daftar penjemput sah">
                                ({{ $penjemputResmiList->count() }} Penjemput Sah)
                            </button>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Baris Catatan Serah Terima (Hanya tampil jika anak hadir) --}}
            @if($isHadir && $anak->catatan_presensi)
                <div class="p-2 rounded-lg border text-[11px]" style="background-color: var(--bg-surface); border-color: var(--border-color);">
                    <div class="flex items-center justify-between gap-1 text-[10px] font-semibold mb-0.5" style="color: var(--text-muted);">
                        <span>Catatan Serah Terima:</span>
                        @if(mb_strlen($anak->catatan_presensi) > 28)
                            <button
                                type="button"
                                onclick="showFullCatatan('{{ addslashes($anak->nama_lengkap) }}', '{{ addslashes($anak->catatan_presensi) }}')"
                                class="text-[var(--primary)] hover:underline font-bold"
                            >
                                Baca
                            </button>
                        @endif
                    </div>
                    <p class="truncate" style="color: var(--text-secondary);" title="{{ $anak->catatan_presensi }}">
                        "{{ $anak->catatan_presensi }}"
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- Card Footer: Tombol Aksi Operasional Sesuai Siklus Harian --}}
    <div class="pt-3 border-t mt-1" style="border-color: var(--border-color);">
        @if(!$isHadir)
            <div class="py-1 text-center text-xs italic" style="color: var(--text-muted);">
                Anak tidak hadir / izin di daycare
            </div>
        @elseif($isSudahDijemput)
            {{-- Status 1: Sudah Pulang -> Tombol Batal/Koreksi --}}
            <form method="POST" action="{{ route('pengasuh.penjemputan.batal', $anak->id) }}" onsubmit="return confirm('Batalkan status kepulangan anak ini?')">
                @csrf
                <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">
                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-1.5 h-9 px-3 rounded-lg border hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors text-xs font-semibold text-slate-600 dark:text-slate-300 hover:text-red-600 cursor-pointer"
                    style="border-color: var(--border-color);"
                    title="Batalkan kepulangan dan kembalikan ke antrean"
                >
                    <svg class="w-3.5 h-3.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>Batal Pulang (Koreksi)</span>
                </button>
            </form>
        @elseif($anak->status_penjemputan === 'menunggu')
            {{-- Status 2: Menunggu Dijemput -> Konfirmasi Serah Terima atau Edit Penjemput --}}
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 h-9 px-3 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition-all active:scale-[0.99] cursor-pointer"
                    onclick="openModalKonfirmasiKepulangan('{{ $anak->id }}', '{{ addslashes($anak->nama_lengkap) }}', '{{ addslashes($anak->dijemput_oleh ?? '') }}', {{ json_encode($penjemputResmiList) }}, '{{ addslashes($anak->catatan_presensi ?? '') }}')"
                    title="Konfirmasi Serah Terima Kepulangan"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Sudah Dijemput</span>
                </button>

                <button
                    type="button"
                    class="h-9 px-2.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors text-slate-500 cursor-pointer"
                    style="border-color: var(--border-color);"
                    onclick="openModalCatatPenjemputan('{{ $anak->id }}', '{{ addslashes($anak->nama_lengkap) }}', '{{ $anak->usia }}', '{{ addslashes($anak->orangtua->name ?? '') }}', '{{ addslashes($anak->catatan_presensi ?? '') }}', '{{ addslashes($anak->dijemput_oleh ?? '') }}', 'menunggu')"
                    title="Atur / Ganti Penjemput"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                </button>
            </div>
        @else
            {{-- Status 3: Sedang di Daycare -> Siapkan Penjemput (Menunggu atau Serah Terima Langsung) --}}
            <button
                type="button"
                class="w-full inline-flex items-center justify-center gap-1.5 h-9 px-3 rounded-lg text-xs font-semibold text-white shadow-xs transition-all active:scale-[0.99] cursor-pointer"
                style="background-color: var(--primary);"
                onclick="openModalCatatPenjemputan('{{ $anak->id }}', '{{ addslashes($anak->nama_lengkap) }}', '{{ $anak->usia }}', '{{ addslashes($anak->orangtua->name ?? '') }}', '{{ addslashes($anak->catatan_presensi ?? '') }}')"
                title="Siapkan Antrean Penjemputan atau Serah Terima Langsung"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Siapkan Penjemput</span>
            </button>
        @endif
    </div>
</x-ui.card>
