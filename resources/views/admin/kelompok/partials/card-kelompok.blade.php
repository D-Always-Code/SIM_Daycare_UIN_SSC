{{-- Kartu Kelompok Tunggal --}}
@php
    $persentase = $kelompok->kapasitas > 0 ? round(($kelompok->total_anak_aktif / $kelompok->kapasitas) * 100) : 0;
    $isFull = $kelompok->total_anak_aktif >= $kelompok->kapasitas;
    $isAlmostFull = $persentase >= 80 && !$isFull;
    $teamPengasuh = $kelompok->pengasuhs;
    if ($teamPengasuh->isEmpty() && $kelompok->pengasuhUtama) {
        $teamPengasuh = collect([$kelompok->pengasuhUtama]);
    }
@endphp

<div class="rounded-xl border transition-all duration-200 hover:shadow-md overflow-hidden"
     style="background-color: var(--bg-surface); border-color: var(--border-color);"
     id="kelompok-card-{{ $kelompok->id }}">

    {{-- Grid Horizontal di Laptop (lg:grid-cols-12), Vertikal di Mobile --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-[var(--border-color)]">

        {{-- KOLOM KIRI (lg:col-span-5): Info Kelompok, Tim Pengasuh & Kapasitas --}}
        <div class="lg:col-span-5 p-5 flex flex-col justify-between space-y-4 min-w-0">
            <div class="space-y-4">
                {{-- Header Kelompok --}}
                <div class="flex items-start justify-between gap-3 pb-3 border-b" style="border-color: var(--border-color);">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-bold text-base tracking-tight" style="color: var(--text-primary);">
                                {{ $kelompok->nama_kelompok }}
                            </h3>
                            @if($isFull)
                                <x-ui.badge variant="danger">Penuh</x-ui.badge>
                            @elseif($isAlmostFull)
                                <x-ui.badge variant="warning">Hampir Penuh</x-ui.badge>
                            @else
                                <x-ui.badge variant="success">Tersedia</x-ui.badge>
                            @endif
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold mt-1 text-[var(--primary)]">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Rentang Usia: {{ $kelompok->rentang_usia }}
                        </span>
                    </div>

                    {{-- Menu Aksi Kelompok --}}
                    <div class="flex items-center gap-1 shrink-0">
                        <button
                            type="button"
                            onclick="openEditKelompokModal({{ json_encode([
                                'id' => $kelompok->id,
                                'nama_kelompok' => $kelompok->nama_kelompok,
                                'rentang_usia' => $kelompok->rentang_usia,
                                'kapasitas' => $kelompok->kapasitas,
                                'pengasuh_utama_id' => $kelompok->pengasuh_utama_id,
                                'deskripsi' => $kelompok->deskripsi,
                                'pengasuh_ids' => $kelompok->pengasuhs->pluck('id')->toArray(),
                            ]) }})"
                            class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors text-[var(--primary)] cursor-pointer"
                            style="border-color: var(--border-color);"
                            title="Edit Kelompok & Ploting Pengasuh">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button
                            type="button"
                            onclick="confirmDeleteKelompok({{ $kelompok->id }}, '{{ addslashes($kelompok->nama_kelompok) }}', {{ $kelompok->total_anak_aktif }})"
                            class="p-1.5 rounded-lg border hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors text-[#D64545] cursor-pointer"
                            style="border-color: var(--border-color);"
                            title="Hapus Kelompok">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                @if($kelompok->deskripsi)
                    <p class="text-xs leading-relaxed" style="color: var(--text-secondary);">
                        {{ $kelompok->deskripsi }}
                    </p>
                @endif

                {{-- Tim Pengasuh Bertugas --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] uppercase font-bold tracking-wider" style="color: var(--text-muted);">
                            Tim Pengasuh Bertugas ({{ $teamPengasuh->count() }})
                        </span>
                        <span class="text-xs font-medium" style="color: var(--text-secondary);">
                            Multi-Pengasuh
                        </span>
                    </div>

                    {{-- List Pengasuh (Maksimal 5 baris terlihat, selebihnya scroll ke bawah) --}}
                    <div class="space-y-1.5 max-h-[280px] overflow-y-auto pr-1.5 custom-scrollbar">
                        @forelse($teamPengasuh as $p)
                            @php
                                $isUtama = $kelompok->pengasuh_utama_id === $p->id;
                                $anakCount = $kelompok->anaks->where('pengasuh_id', $p->id)->count();
                            @endphp
                            <div class="p-2.5 rounded-lg border flex items-center justify-between gap-2 transition-colors hover:bg-black/[0.02] dark:hover:bg-white/[0.02]"
                                 style="background-color: var(--bg-app); border-color: var(--border-color);">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <x-ui.avatar :name="$p->name" :avatar="$p->foto_url" size="sm" />
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <h5 class="font-semibold text-xs truncate" style="color: var(--text-primary);">
                                                {{ $p->name }}
                                            </h5>
                                            @if($isUtama)
                                                <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                                    Koordinator
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] mt-0.5" style="color: var(--text-secondary);">
                                            Membina: <strong class="text-[var(--primary)]">{{ $anakCount }} Anak</strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1 shrink-0">
                                    @if($p->no_hp)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $p->no_hp) }}"
                                           target="_blank"
                                           class="p-1 rounded hover:bg-black/5 dark:hover:bg-white/5 text-[#2E7D5B]"
                                           title="Hubungi {{ $p->name }} via WhatsApp">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                        </a>
                                    @endif

                                    {{-- Tombol Copot Pengasuh dari Kelompok --}}
                                    <form action="{{ route('admin.kelompok.copot-pengasuh', ['kelompokId' => $kelompok->id, 'pengasuhId' => $p->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Copot pengasuh {{ addslashes($p->name) }} dari kelompok {{ addslashes($kelompok->nama_kelompok) }}?')"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-1 rounded hover:bg-red-50 dark:hover:bg-red-950/40 text-red-500 transition-colors cursor-pointer"
                                                title="Copot {{ $p->name }} dari kelompok ini">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="p-3 rounded-lg border text-xs text-amber-600 bg-amber-50 dark:bg-amber-950/30 border-amber-200 dark:border-amber-900/50">
                                ⚠️ Belum ada pengasuh yang ditugaskan di kelompok ini.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Kapasitas & Progress Bar --}}
            <div class="space-y-1.5 pt-3 border-t" style="border-color: var(--border-color);">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-medium" style="color: var(--text-secondary);">Kapasitas Terisi:</span>
                    <span class="font-bold" style="color: var(--text-primary);">
                        {{ $kelompok->total_anak_aktif }} / {{ $kelompok->kapasitas }} Anak
                        <span class="text-[11px] font-normal" style="color: var(--text-muted);">({{ $persentase }}%)</span>
                    </span>
                </div>
                <div class="w-full h-2.5 rounded-full overflow-hidden bg-black/10 dark:bg-white/10">
                    <div class="h-full rounded-full transition-all duration-300 {{ $isFull ? 'bg-[#D64545]' : ($isAlmostFull ? 'bg-[#D99A2B]' : 'bg-[#2E7D5B]') }}"
                         style="width: {{ min($persentase, 100) }}%;"></div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN (lg:col-span-7): Anak Binaan & Quick Dropdown Pengasuh --}}
        <div class="lg:col-span-7 p-5 flex flex-col justify-between space-y-4 min-w-0" style="background-color: var(--bg-surface);">
            <div class="space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b" style="border-color: var(--border-color);">
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider" style="color: var(--text-primary);">
                            Daftar Anak Binaan ({{ $kelompok->anaks->count() }} Anak)
                        </h4>
                        <p class="text-[11px] mt-2" style="color: var(--text-secondary);">
                            Pilih pengasuh langsung lewat dropdown pada tiap baris anak di bawah.
                        </p>
                    </div>

                    {{-- Dropdown Pilihan Filter Pengasuh --}}
                    <div class="flex items-center gap-2">
                        <label for="filter-pengasuh-select-{{ $kelompok->id }}" class="text-[11px] font-medium shrink-0" style="color: var(--text-muted);">
                            Filter:
                        </label>
                        <div class="relative">
                            <select
                                id="filter-pengasuh-select-{{ $kelompok->id }}"
                                onchange="filterAnakKelompokDropdown({{ $kelompok->id }}, this.value)"
                                class="h-7.5 px-2.5 pr-7 text-xs font-semibold rounded-lg border outline-none appearance-none cursor-pointer bg-[var(--bg-app)] text-[var(--text-primary)] border-[var(--border-color)] hover:border-[var(--primary)] transition-all"
                            >
                                <option value="all">Semua Pengasuh ({{ $kelompok->anaks->count() }})</option>
                                @foreach($teamPengasuh as $p)
                                    @php
                                        $countP = $kelompok->anaks->where('pengasuh_id', $p->id)->count();
                                    @endphp
                                    <option value="{{ $p->id }}">
                                        {{ $p->name }}{{ $kelompok->pengasuh_utama_id === $p->id ? ' (Koordinator)' : '' }} ({{ $countP }})
                                    </option>
                                @endforeach
                                @if($kelompok->anaks->whereNull('pengasuh_id')->count() > 0)
                                    <option value="none">
                                        Belum Diplot ({{ $kelompok->anaks->whereNull('pengasuh_id')->count() }})
                                    </option>
                                @endif
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Daftar Anak Terfilter dengan Dropdown Pengasuh Langsung (Maksimal 5 baris terlihat, selebihnya scroll ke bawah) --}}
                <div class="space-y-2 max-h-[290px] overflow-y-auto pr-1.5 custom-scrollbar" id="list-anak-kelompok-{{ $kelompok->id }}">
                    @forelse($kelompok->anaks as $anak)
                        @php
                            $pId = $anak->pengasuh_id ?? 'none';
                        @endphp
                        <div class="anak-item-{{ $kelompok->id }} p-2.5 rounded-lg border flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs transition-all hover:bg-black/[0.01] dark:hover:bg-white/[0.01]"
                             style="background-color: var(--bg-app); border-color: var(--border-color);"
                             data-pengasuh="{{ $pId }}"
                             id="anak-row-{{ $anak->id }}">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <x-ui.avatar :name="$anak->nama_lengkap" :avatar="$anak->foto_url" size="sm" />
                                <div class="min-w-0">
                                    <span class="font-bold block truncate text-xs" style="color: var(--text-primary);">
                                        {{ $anak->nama_lengkap }}
                                    </span>
                                    <span class="text-[10px] block" style="color: var(--text-muted);">
                                        {{ $anak->jenis_kelamin }} • {{ $anak->usia }} • Ortu: {{ $anak->orangtua?->name ?? '-' }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0 self-end sm:self-auto">
                                {{-- DROPDOWN PENGASUH LANGSUNG --}}
                                <div class="relative">
                                    <select
                                        onchange="quickUpdatePengasuhAnak(this, {{ $anak->id }}, {{ $kelompok->id }})"
                                        class="h-7.5 px-2.5 pr-7 text-xs font-semibold rounded-lg border outline-none appearance-none cursor-pointer transition-all {{ $anak->pengasuh_id ? 'bg-[var(--bg-surface)] text-[var(--text-primary)] border-[var(--border-color)]' : 'bg-amber-50 text-amber-800 border-amber-300 dark:bg-amber-950/40 dark:text-amber-300' }}"
                                        title="Pilih Pengasuh untuk {{ $anak->nama_lengkap }}"
                                    >
                                        <option value="">-- Pilih Pengasuh --</option>
                                        @foreach($teamPengasuh as $tp)
                                            <option value="{{ $tp->id }}" {{ $anak->pengasuh_id === $tp->id ? 'selected' : '' }}>
                                                👩‍🏫 {{ $tp->name }}{{ $kelompok->pengasuh_utama_id === $tp->id ? ' (Koor)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>

                                {{-- Tombol Pindah ke Kelompok Lain (Modal) --}}
                                <button
                                    type="button"
                                    onclick="openModalPindahAnak({{ $anak->id }}, {{ $kelompok->id }}, '{{ addslashes($anak->nama_lengkap) }}', {{ $anak->pengasuh_id ? $anak->pengasuh_id : 'null' }})"
                                    class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 text-slate-400 hover:text-[var(--primary)] transition-colors cursor-pointer"
                                    style="border-color: var(--border-color);"
                                    title="Pindahkan anak ini ke kelompok usia lain">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center rounded-xl border border-dashed text-xs"
                             style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-muted);">
                            Belum ada anak yang terdaftar di kelompok ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="pt-2 flex items-center justify-between text-[11px] text-slate-400">
                <span>💡 <em>Perubahan dropdown pengasuh otomatis tersimpan secara real-time.</em></span>
                <span class="font-medium text-[var(--primary)]">{{ $kelompok->anaks->count() }} Terdaftar</span>
            </div>
        </div>

    </div>

    {{-- Footer Kartu --}}
    <div class="px-5 py-3 border-t flex items-center justify-between text-xs"
         style="background-color: var(--bg-app); border-color: var(--border-color);">
        <span style="color: var(--text-secondary);">
            {{ $teamPengasuh->count() }} Pengasuh Bertugas • {{ $kelompok->total_anak_aktif }} Anak Terdaftar • {{ $persentase }}% Kapasitas Terisi
        </span>
        <button
            type="button"
            onclick="openEditKelompokModal({{ json_encode([
                'id' => $kelompok->id,
                'nama_kelompok' => $kelompok->nama_kelompok,
                'rentang_usia' => $kelompok->rentang_usia,
                'kapasitas' => $kelompok->kapasitas,
                'pengasuh_utama_id' => $kelompok->pengasuh_utama_id,
                'deskripsi' => $kelompok->deskripsi,
                'pengasuh_ids' => $kelompok->pengasuhs->pluck('id')->toArray(),
            ]) }})"
            class="text-xs font-semibold text-[var(--primary)] hover:underline cursor-pointer">
            Kelola Ploting Kelompok &rarr;
        </button>
    </div>
</div>
