@php
    $anakActivities = $aktivitasPerAnak->get($anak->id, collect());
    $activityCount = $anakActivities->count();
@endphp

<div class="rounded-xl border flex flex-col transition-shadow duration-200 hover:shadow-md overflow-hidden"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">

    {{-- Header Profil Anak --}}
    <div class="p-4 pb-3 flex items-center justify-between gap-3 border-b" style="border-color: var(--border-color);">
        <div class="flex items-center gap-3 min-w-0">
            <x-ui.avatar :name="$anak->nama_lengkap" :avatar="$anak->foto_url" size="md" class="!rounded-lg shrink-0" />
            <div class="min-w-0">
                <h3 class="font-semibold text-sm leading-tight truncate" style="color: var(--text-primary);" title="{{ $anak->nama_lengkap }}">
                    {{ $anak->nama_lengkap }}
                </h3>
                <p class="text-xs mt-0.5 truncate" style="color: var(--text-muted);">
                    {{ $anak->usia }} &bull; {{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                </p>
            </div>
        </div>

        <div class="shrink-0">
            @if(in_array($anak->status_presensi ?? 'hadir', ['alpa', 'izin', 'sakit']))
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800/40">
                    {{ ucfirst($anak->status_presensi) }}
                </span>
            @else
                <button type="button"
                    onclick="openCreateAktivitasForAnak('{{ $anak->id }}', '{{ addslashes($anak->nama_lengkap) }}')"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-semibold bg-[var(--primary)] text-white hover:opacity-90 transition-opacity cursor-pointer"
                    title="Tambah Aktivitas untuk {{ $anak->nama_lengkap }}">
                    <span>+ Aktivitas</span>
                </button>
            @endif
        </div>
    </div>

    {{-- Body: Vertical Timeline Aktivitas --}}
    <div class="flex-1 overflow-y-auto p-4 sm:p-5" style="max-height: 380px;">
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

                        // Bersihkan judul dari teks duplikat dalam kurung seperti (Habis), (36.5°C), (Setengah)
                        $cleanJudul = preg_replace('/\s*\([^)]*\)\s*$/', '', $item->judul);

                        // Status pill tunggal yang presisi dan relevan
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
                            {{-- Baris Meta: Waktu, Kategori & Aksi --}}
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-mono text-xs font-semibold text-slate-500 dark:text-slate-400">
                                        {{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }}
                                    </span>

                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-medium border {{ $badgeClass }}">
                                        {{ $kategoriLabel }}
                                    </span>
                                </div>

                                {{-- Aksi Cepat --}}
                                <div class="flex items-center gap-0.5 shrink-0">
                                    <button type="button"
                                        onclick="openDetailAktivitasModal('{{ addslashes($anak->nama_lengkap) }}', '{{ addslashes($item->judul) }}', '{{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }}', '{{ ucfirst($item->kategori) }}', {{ json_encode($item->deskripsi) }}, '{{ $fotoPath }}')"
                                        class="p-1 rounded text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                                        title="Lihat Detail">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    @if($item->kategori === 'aktivitas')
                                        <button type="button"
                                            onclick="openEditAktivitasModal('{{ $item->id }}', '{{ addslashes($anak->nama_lengkap) }}', '{{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }}', '{{ addslashes($item->judul) }}', {{ json_encode($item->deskripsi) }})"
                                            class="p-1 rounded text-slate-400 hover:text-amber-600 dark:hover:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-950/30 transition-colors"
                                            title="Edit">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                    @endif

                                    @if(empty($item->is_virtual_kehadiran))
                                        <form method="POST" action="{{ route('pengasuh.aktivitas.destroy', $item->id) }}" onsubmit="return confirm('Hapus catatan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1 rounded text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors"
                                                title="Hapus">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            {{-- Baris Judul Bersih + Status Badge Tunggal (Tanpa Redundansi) --}}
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

                            {{-- Deskripsi Terstruktur Tanpa Duplikasi Porsi/Suhu --}}
                            @if($item->kategori === 'makan' && !empty($item->detail['menu']))
                                <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                                    Menu: <span class="font-medium text-slate-700 dark:text-slate-300">{{ $item->detail['menu'] }}</span>
                                    @if(isset($item->detail['mandiri']))
                                        &bull; {{ $item->detail['mandiri'] ? 'Makan Mandiri' : 'Disuapi' }}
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
                                    <span class="text-[11px]" style="color: var(--text-muted);">Lampiran foto kegiatan</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-10 text-center">
                <div class="w-9 h-9 mx-auto rounded-full flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-slate-400 mb-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-xs font-medium" style="color: var(--text-secondary);">Belum ada aktivitas</p>
                <p class="text-[11px] mt-0.5" style="color: var(--text-muted);">Gunakan tombol Terapkan Serentak di banner atas.</p>
            </div>
        @endif
    </div>
</div>
