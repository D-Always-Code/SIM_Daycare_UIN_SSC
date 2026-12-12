{{-- ==================== TAB 2: DIREKTORI PENJEMPUT RESMI (VERIFIKASI IDENTITAS) ==================== --}}

{{-- Toolbar Pencarian Direktori --}}
<x-ui.card :padding="true" class="!p-3 sm:!p-4">
    <form method="GET" action="{{ route('pengasuh.penjemputan.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <input type="hidden" name="tab" value="direktori">
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">

        <div class="relative w-full sm:w-80">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama penjemput, hubungan, atau anak..."
                class="w-full h-9 pl-8.5 pr-3 text-xs rounded-lg border outline-none"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            />
            <svg class="w-4 h-4 absolute left-2.5 top-2.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto">
            <x-ui.button variant="primary" size="sm" type="submit" class="!h-9 !px-3.5 text-xs">
                Cari Penjemput
            </x-ui.button>

            @if($search)
                <a href="{{ route('pengasuh.penjemputan.index', ['tab' => 'direktori', 'tanggal' => $selectedDate->format('Y-m-d')]) }}">
                    <x-ui.button variant="secondary" size="sm" type="button" class="!h-9 !px-3 text-xs text-rose-500 hover:text-rose-600">
                        Reset
                    </x-ui.button>
                </a>
            @endif
        </div>
    </form>
</x-ui.card>

{{-- GRID KARTU VERTIKAL PER ANAK (MIRIP PERSIS DENGAN ADMIN PENJEMPUTAN & DATA ANAK) --}}
@if($paginatedPenjemput->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($paginatedPenjemput as $anak)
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
                        @if($anak->usia)
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-medium bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                {{ $anak->usia }}
                            </span>
                        @endif
                    </div>
                </x-slot:subtitleSlot>

                <x-slot:actions>
                    @if($anak->orangtua?->no_hp)
                        @php
                            $cleanOrtuHp = preg_replace('/[^0-9]/', '', $anak->orangtua->no_hp);
                            if (str_starts_with($cleanOrtuHp, '0')) $cleanOrtuHp = '62' . substr($cleanOrtuHp, 1);
                        @endphp
                        <a href="https://wa.me/{{ $cleanOrtuHp }}?text=Halo%20Bapak%2FIbu%20{{ urlencode($anak->orangtua->name) }}%2C%20kami%20pengasuh%20dari%20Daycare%20menginformasikan%20terkait%20ananda%20{{ urlencode($anak->nama_lengkap) }}."
                           target="_blank"
                           class="p-1.5 rounded-lg border hover:bg-emerald-50 dark:hover:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 transition-colors cursor-pointer"
                           style="border-color: var(--border-color);"
                           title="Chat WA Orang Tua ({{ $anak->orangtua->name }})">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </a>
                    @endif
                </x-slot:actions>

                {{-- Info Ringkas Anak --}}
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
                            <span>{{ $anak->orangtua->no_hp }}</span>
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
                                <div class="flex items-center gap-2.5 min-w-0">
                                    @if($fotoUrl)
                                        <button type="button"
                                            onclick="openZoomFotoPenjemput('{{ $fotoUrl }}', '{{ addslashes($p->nama_penjemput) }}', '{{ addslashes($p->hubungan) }}')"
                                            class="shrink-0 cursor-pointer group relative"
                                            title="Klik untuk memperbesar foto penjemput">
                                            <img src="{{ $fotoUrl }}" alt="{{ $p->nama_penjemput }}" class="w-9 h-9 rounded-xl object-cover border border-slate-200 group-hover:ring-2 group-hover:ring-[var(--primary)] transition-all">
                                        </button>
                                    @else
                                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 text-xs font-bold text-white bg-slate-400 dark:bg-slate-600">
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
                                            <span class="text-[10px] block" style="color: var(--text-muted);">
                                                Belum ada foto wajah
                                            </span>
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

                            {{-- Baris Bawah: No. Telepon / WA (Kiri) & Tombol Chat WA (Kanan) --}}
                            <div class="flex items-center justify-between gap-2 pt-1.5 border-t border-dashed" style="border-color: var(--border-color);">
                                <div class="min-w-0">
                                    @if($p->no_telepon && $p->no_telepon !== '-')
                                        @php
                                            $cleanWa = preg_replace('/[^0-9]/', '', $p->no_telepon);
                                            if (str_starts_with($cleanWa, '0')) $cleanWa = '62' . substr($cleanWa, 1);
                                        @endphp
                                        <a href="https://wa.me/{{ $cleanWa }}"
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

                                @if($p->no_telepon && $p->no_telepon !== '-')
                                    @php
                                        $cleanWa = preg_replace('/[^0-9]/', '', $p->no_telepon);
                                        if (str_starts_with($cleanWa, '0')) $cleanWa = '62' . substr($cleanWa, 1);
                                        $waMsg = urlencode("Halo " . $p->nama_penjemput . ", kami pengasuh dari Daycare menginformasikan terkait penjemputan ananda " . $anak->nama_lengkap . ".");
                                    @endphp
                                    <div class="shrink-0">
                                        <a href="https://wa.me/{{ $cleanWa }}?text={{ $waMsg }}"
                                           target="_blank"
                                           class="px-2 py-0.5 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:hover:bg-emerald-900/60 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/40 text-[10px] font-semibold inline-flex items-center gap-1 transition-colors"
                                           title="Chat WhatsApp dengan {{ $p->nama_penjemput }}">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                            </svg>
                                            <span>Chat</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-2 text-center text-[11px] text-slate-400 italic">
                            Belum ada penjemput resmi terdaftar.
                        </div>
                    @endforelse
                </div>
            </x-ui.profile-card>
        @endforeach
    </div>
@else
    <x-ui.card :padding="true">
        <x-ui.empty-state
            title="Belum Ada Direktori Penjemput Resmi"
            description="Belum ada data penjemput resmi yang terdaftar atau diotorisasi untuk anak binaan Anda."
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </x-slot:icon>
        </x-ui.empty-state>
    </x-ui.card>
@endif

{{-- Footer Paginasi Direktori --}}
<x-ui.card :padding="true">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <span class="text-xs font-medium" style="color: var(--text-secondary);">
            Menampilkan <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $paginatedPenjemput->firstItem() ?? 0 }} - {{ $paginatedPenjemput->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $paginatedPenjemput->total() }}</span> anak binaan
        </span>

        <x-ui.pagination
            :current="$paginatedPenjemput->currentPage()"
            :total="$paginatedPenjemput->lastPage()"
            :prevUrl="$paginatedPenjemput->previousPageUrl()"
            :nextUrl="$paginatedPenjemput->nextPageUrl()"
        />
    </div>
</x-ui.card>
