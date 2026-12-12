@php
    $anakActivities = $aktivitasPerAnak->get($anak->id, collect());
    $activityCount = $anakActivities->count();
@endphp

<div class="rounded-xl border flex flex-col transition-shadow duration-200 hover:shadow-md overflow-hidden"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">

    {{-- Header Profil Anak --}}
    <div class="p-4 pb-3 flex items-center justify-between gap-3 border-b" style="border-color: var(--border-color);">
        <div class="flex items-center gap-3 min-w-0">
            <x-ui.avatar
                :name="$anak->nama_lengkap"
                :avatar="$anak->foto_url"
                size="md"
                class="!rounded-lg shrink-0"
            />
            <div class="min-w-0">
                <h3 class="font-semibold text-sm leading-tight truncate" style="color: var(--text-primary);" title="{{ $anak->nama_lengkap }}">
                    {{ $anak->nama_lengkap }}
                </h3>
                <p class="text-xs mt-0.5 truncate" style="color: var(--text-muted);">
                    {{ $anak->usia }} &bull; {{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    @if($anak->kelompok)
                        &bull; <span class="font-medium text-[var(--primary)]">{{ $anak->kelompok->nama_kelompok }}</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="shrink-0 flex items-center gap-1.5">
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border
                {{ $activityCount > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800/40' : 'bg-slate-100 text-slate-500 border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700' }}">
                {{ $activityCount }} Kegiatan
            </span>
        </div>
    </div>

    {{-- Body: Vertical Timeline Aktivitas Ananda --}}
    <div class="flex-1 overflow-y-auto p-4 sm:p-5" style="max-height: 420px;">
        @if($activityCount > 0)
            <div class="relative pl-1">
                @foreach($anakActivities as $item)
                    @php
                        $hasFoto = !empty($item->foto_url);
                        $fotoPath = $hasFoto ? asset($item->foto_url) : '';

                        $dotColor = match($item->kategori) {
                            'kehadiran' => 'bg-sky-500',
                            'makan' => 'bg-amber-500',
                            'tidur' => 'bg-indigo-500',
                            'kesehatan' => 'bg-rose-500',
                            default => 'bg-emerald-500',
                        };

                        $badgeClass = match($item->kategori) {
                            'kehadiran' => 'bg-sky-50 text-sky-700 dark:bg-sky-950/40 dark:text-sky-300 border-sky-200/60 dark:border-sky-800/40',
                            'makan' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200/60 dark:border-amber-800/40',
                            'tidur' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300 border-indigo-200/60 dark:border-indigo-800/40',
                            'kesehatan' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border-rose-200/60 dark:border-rose-800/40',
                            default => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border-emerald-200/60 dark:border-emerald-800/40',
                        };

                        $kategoriLabel = match($item->kategori) {
                            'kehadiran' => 'Kehadiran',
                            'makan' => 'Makan',
                            'tidur' => 'Tidur',
                            'kesehatan' => 'Kesehatan',
                            default => 'Edukasi',
                        };

                        $cleanJudul = preg_replace('/\s*\([^)]*\)\s*$/', '', $item->judul);

                        // Status pill ringkas
                        $statusPillText = null;
                        $statusPillClass = '';

                        if ($item->kategori === 'makan') {
                            $porsi = $item->detail['porsi'] ?? null;
                            if ($porsi) {
                                $statusPillText = $porsi;
                                $statusPillClass = $porsi === 'Habis'
                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border-emerald-200/60 dark:border-emerald-800/40'
                                    : 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200/60 dark:border-amber-800/40';
                            }
                        } elseif ($item->kategori === 'kesehatan') {
                            $suhu = $item->detail['suhu'] ?? null;
                            if ($suhu && $suhu !== '-') {
                                $suhuVal = str_replace('°C', '', $suhu);
                                $statusPillText = $suhuVal . '°C';
                                $statusPillClass = (float)$suhuVal >= 37.5
                                    ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border-rose-200/60 dark:border-rose-800/40'
                                    : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border-slate-200/60 dark:border-slate-700/40';
                            }
                        } elseif ($item->kategori === 'tidur') {
                            $durasi = $item->detail['durasi'] ?? null;
                            $kualitas = $item->detail['kualitas'] ?? null;
                            if ($durasi) {
                                $statusPillText = $durasi;
                                $statusPillClass = 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300 border-indigo-200/60 dark:border-indigo-800/40';
                            } elseif ($kualitas === 'Sedang Berlangsung') {
                                $statusPillText = 'Sedang Tidur';
                                $statusPillClass = 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300 border-indigo-200/60 dark:border-indigo-800/40';
                            }
                        } elseif ($item->kategori === 'kehadiran') {
                            $statusKehadiran = $item->detail['status'] ?? null;
                            if ($statusKehadiran) {
                                $statusPillText = $statusKehadiran;
                                $statusPillClass = match($statusKehadiran) {
                                    'Hadir' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border-emerald-200/60 dark:border-emerald-800/40',
                                    'Pulang' => 'bg-sky-50 text-sky-700 dark:bg-sky-950/40 dark:text-sky-300 border-sky-200/60 dark:border-sky-800/40',
                                    default => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200/60 dark:border-amber-800/40',
                                };
                            }
                        }
                    @endphp

                    <div class="relative pl-6 pb-5 {{ $loop->last ? 'pb-1' : '' }} border-l border-slate-200 dark:border-slate-800">
                        {{-- Node Circle --}}
                        <div class="absolute -left-[5px] top-1.5 w-2.5 h-2.5 rounded-full {{ $dotColor }} ring-4 ring-white dark:ring-slate-900"></div>

                        {{-- Konten Event --}}
                        <div class="space-y-1">
                            {{-- Baris Meta: Waktu, Kategori & Aksi Read-Only --}}
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="font-mono text-xs font-semibold text-slate-500 dark:text-slate-400">
                                        {{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }}
                                    </span>

                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-medium border {{ $badgeClass }}">
                                        {{ $kategoriLabel }}
                                    </span>

                                    @if($item->pengasuh)
                                        <span class="text-[10px] italic hidden sm:inline" style="color: var(--text-muted);">
                                            — {{ $item->pengasuh->name }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Aksi Cepat: Read Only (Detail Modal) --}}
                                <div class="shrink-0">
                                    <button type="button"
                                        onclick="openDetailAktivitasModal('{{ addslashes($anak->nama_lengkap) }}', '{{ addslashes($item->judul) }}', '{{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }}', '{{ ucfirst($item->kategori) }}', {{ json_encode($item->deskripsi) }}, '{{ $fotoPath }}')"
                                        class="p-1 rounded text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                                        title="Lihat Detail Kegiatan">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Judul & Status Pill --}}
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <h4 class="text-xs font-semibold leading-snug" style="color: var(--text-primary);">
                                    {{ $cleanJudul }}
                                </h4>

                                @if($statusPillText)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium border {{ $statusPillClass }}">
                                        {{ $statusPillText }}
                                    </span>
                                @endif
                            </div>

                            {{-- Deskripsi Terstruktur --}}
                            @if($item->kategori === 'makan' && !empty($item->detail['menu']))
                                <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                                    Menu: <span class="font-medium text-slate-700 dark:text-slate-300">{{ $item->detail['menu'] }}</span>
                                    @if(isset($item->detail['mandiri']))
                                        &bull; {{ $item->detail['mandiri'] ? 'Makan Mandiri' : 'Disuapi Pengasuh' }}
                                    @endif
                                    @if(!empty($item->detail['catatan']))
                                        &bull; <span class="italic">{{ $item->detail['catatan'] }}</span>
                                    @endif
                                </p>
                            @elseif($item->deskripsi)
                                <p class="text-xs leading-relaxed line-clamp-2 text-slate-600 dark:text-slate-400" title="{{ $item->deskripsi }}">
                                    {{ $item->deskripsi }}
                                </p>
                            @endif

                            {{-- Lampiran Foto Edukasi --}}
                            @if($hasFoto)
                                <div class="pt-1.5 flex items-center gap-2">
                                    <button type="button"
                                        onclick="openDetailAktivitasModal('{{ addslashes($anak->nama_lengkap) }}', '{{ addslashes($item->judul) }}', '{{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }}', '{{ ucfirst($item->kategori) }}', {{ json_encode($item->deskripsi) }}, '{{ $fotoPath }}')"
                                        class="group relative w-11 h-11 rounded-lg overflow-hidden border border-slate-200 dark:border-slate-800 shrink-0">
                                        <img src="{{ $fotoPath }}" alt="Foto" class="w-full h-full object-cover group-hover:scale-105 transition-transform" />
                                    </button>
                                    <span class="text-[11px]" style="color: var(--text-muted);">Foto kegiatan ananda</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-12 text-center">
                <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-slate-400 mb-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-xs font-semibold" style="color: var(--text-secondary);">Belum ada catatan aktivitas hari ini</p>
                <p class="text-[11px] mt-0.5" style="color: var(--text-muted);">Pengasuh akan mencatat jurnal rutinitas dan stimulasi ananda secara berkala.</p>
            </div>
        @endif
    </div>

    {{-- Footer: Info Pengasuh & Kontak WhatsApp (Read-Only) --}}
    <div class="p-3 border-t bg-slate-50/50 dark:bg-slate-900/30 flex items-center justify-between gap-3 text-xs" style="border-color: var(--border-color);">
        <div class="min-w-0">
            <span class="text-[10px] uppercase font-bold tracking-wider block" style="color: var(--text-muted);">Pengasuh Penanggung Jawab:</span>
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
