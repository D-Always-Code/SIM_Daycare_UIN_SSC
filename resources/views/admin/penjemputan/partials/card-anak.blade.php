{{-- Kartu Profil Anak & Daftar Penjemput Resmi ($anak disediakan oleh loop) --}}
<x-ui.profile-card
    :title="$anak->nama_lengkap"
    :avatarName="$anak->nama_lengkap"
    :avatarUrl="$anak->foto_url"
>
    <x-slot:subtitleSlot>
        <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
            @if($anak->jenis_kelamin === 'L')
                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">L</span>
            @else
                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-pink-100 text-pink-700 dark:bg-pink-950/60 dark:text-pink-300">P</span>
            @endif
            <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                {{ $anak->penjemputResmis->count() }} Penjemput
            </span>
        </div>
    </x-slot:subtitleSlot>

    <x-slot:actions>
        <button
            type="button"
            onclick="openCreatePenjemputModal({{ $anak->id }})"
            class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors text-[var(--primary)] cursor-pointer"
            style="border-color: var(--border-color);"
            title="Tambah Penjemput">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
        </button>
    </x-slot:actions>

    {{-- Info Ringkas Anak (Sama dengan Data Anak) --}}
    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Kelompok:</span>
        @if($anak->kelompok)
            <span class="font-semibold text-[var(--primary)]">{{ $anak->kelompok->nama_kelompok }}</span>
        @else
            <span class="text-amber-600 dark:text-amber-400 font-medium">Belum diplot</span>
        @endif
    </div>

    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Orang Tua:</span>
        @if($anak->orangtua)
            <span class="font-medium" style="color: var(--text-primary);">{{ $anak->orangtua->name }}</span>
        @else
            <span style="color: var(--text-muted);">-</span>
        @endif
    </div>

    @if($anak->orangtua?->no_hp)
        <div class="flex items-center justify-between">
            <span style="color: var(--text-muted);">WA Ortu:</span>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $anak->orangtua->no_hp) }}"
               target="_blank"
               class="font-semibold text-[#2E7D5B] hover:underline flex items-center gap-1">
                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                {{ $anak->orangtua->no_hp }}
            </a>
        </div>
    @endif

    {{-- Daftar Penjemput Resmi Terdaftar --}}
    <div class="pt-2 border-t space-y-1.5" style="border-color: var(--border-color);">
        <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider" style="color: var(--text-muted);">
            <span>Daftar Penjemput:</span>
            <span class="text-[10px] text-[var(--primary)] font-semibold">{{ $anak->penjemputResmis->count() }} orang</span>
        </div>

        @forelse($anak->penjemputResmis as $p)
            @php $fotoUrl = $p->foto_url; @endphp
            <div class="p-2.5 rounded-xl border text-xs space-y-2 transition-all hover:border-[var(--primary)]/40"
                 style="background-color: var(--bg-surface); border-color: var(--border-color);">
                {{-- Baris Atas: Nama Penjemput (Kiri) & Badge Hubungan (Kanan) --}}
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        @if($fotoUrl)
                            <button type="button"
                                onclick="openZoomFotoPenjemput('{{ $fotoUrl }}', '{{ addslashes($p->nama_penjemput) }}', '{{ addslashes($p->hubungan) }}')"
                                class="shrink-0 cursor-pointer group"
                                title="Klik untuk memperbesar foto penjemput">
                                <img src="{{ $fotoUrl }}" alt="{{ $p->nama_penjemput }}" class="w-8 h-8 rounded-xl object-cover border border-slate-200 group-hover:ring-2 group-hover:ring-[var(--primary)] transition-all">
                            </button>
                        @else
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 text-xs font-bold text-white bg-slate-400 dark:bg-slate-600">
                                {{ strtoupper(substr($p->nama_penjemput, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <span class="font-bold text-xs block truncate" style="color: var(--text-primary);" title="{{ $p->nama_penjemput }}">
                                {{ $p->nama_penjemput }}
                            </span>
                            @if($fotoUrl)
                                <button type="button"
                                    onclick="openZoomFotoPenjemput('{{ $fotoUrl }}', '{{ addslashes($p->nama_penjemput) }}', '{{ addslashes($p->hubungan) }}')"
                                    class="text-[10px] text-[var(--primary)] font-semibold hover:underline cursor-pointer">
                                    Lihat / Perbesar Foto
                                </button>
                            @else
                                <span class="text-[10px] block" style="color: var(--text-muted);">Belum ada foto</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-100 dark:bg-blue-950/50 dark:text-blue-300 dark:border-blue-900/50">
                            {{ $p->hubungan }}
                        </span>
                        @if(!$p->status_aktif)
                            <span class="px-1.5 py-0.5 rounded-md text-[9px] font-bold bg-rose-50 text-rose-600 border border-rose-200 dark:bg-rose-950/50 dark:text-rose-400 dark:border-rose-900/50">
                                Non-Aktif
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Baris Bawah: No. Telepon / WA (Kiri) & Tombol Aksi (Kanan) --}}
                <div class="flex items-center justify-between gap-2 pt-1.5 border-t border-dashed" style="border-color: var(--border-color);">
                    <div class="min-w-0">
                        @if($p->no_telepon && $p->no_telepon !== '-')
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $p->no_telepon) }}"
                               target="_blank"
                               class="text-[11px] font-medium text-[#2E7D5B] hover:text-[#236348] hover:underline inline-flex items-center gap-1 truncate"
                               title="Hubungi via WhatsApp">
                                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span>{{ $p->no_telepon }}</span>
                            </a>
                        @else
                            <span class="text-[11px] text-slate-400 italic">Tanpa no. telepon</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-1 shrink-0">
                        <button
                            type="button"
                            onclick="openEditPenjemputModal({{ json_encode($p) }})"
                            class="p-1 rounded-md border hover:bg-black/5 dark:hover:bg-white/5 transition-colors text-[var(--primary)] cursor-pointer"
                            style="border-color: var(--border-color);"
                            title="Edit Data Penjemput">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            onclick="confirmDeletePenjemput({{ $p->id }}, '{{ addslashes($p->nama_penjemput) }}')"
                            class="p-1 rounded-md border hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors text-rose-600 cursor-pointer"
                            style="border-color: var(--border-color);"
                            title="Hapus Penjemput">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="py-2 text-center text-[11px] text-slate-400 italic">
                Belum ada penjemput resmi terdaftar.
            </div>
        @endforelse
    </div>

    <x-slot:footer>
        <span class="text-[11px]" style="color: var(--text-muted);">
            Pengasuh: 
            @if($anak->pengasuh)
                <strong style="color: var(--text-primary);">{{ $anak->pengasuh->name }}</strong>
            @else
                <span class="text-amber-600 dark:text-amber-400 font-medium">Belum Diploting</span>
            @endif
        </span>

        <button
            type="button"
            onclick="openCreatePenjemputModal({{ $anak->id }})"
            class="font-semibold text-[var(--primary)] hover:underline text-[11px] cursor-pointer inline-flex items-center gap-1">
            <span>+ Tambah</span>
        </button>
    </x-slot:footer>
</x-ui.profile-card>
