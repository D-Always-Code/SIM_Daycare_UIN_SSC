<x-ui.card>
    <div class="space-y-5">

        {{-- Bagian 1: Header Profil Anak & Action Monitoring (Clean Minimalist) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b"
             style="border-color: var(--border-color);">
            <div class="flex items-center gap-3.5">
                <x-ui.avatar
                    :name="$anak->nama_lengkap"
                    :avatar="$anak->foto_url"
                    size="lg"
                    class="!rounded-2xl shadow-xs shrink-0"
                />
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="text-base font-bold truncate" style="color: var(--text-primary);" title="{{ $anak->nama_lengkap }}">
                            {{ $anak->nama_lengkap }}
                        </h3>
                        @if($anak->status_aktif)
                            <x-ui.badge variant="success" dot>Aktif di Daycare</x-ui.badge>
                        @else
                            <x-ui.badge variant="neutral" dot>Nonaktif</x-ui.badge>
                        @endif
                    </div>
                    <p class="text-xs mt-0.5 truncate" style="color: var(--text-muted);">
                        {{ $anak->kelompok ? 'Kelompok ' . $anak->kelompok->nama_kelompok : 'Belum Ditugaskan ke Kelompok' }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <form action="{{ route('orangtua.anak.foto', $anak->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border text-xs font-medium cursor-pointer hover:bg-black/5 dark:hover:bg-white/5 transition-colors"
                           style="border-color: var(--border-color); color: var(--text-secondary);">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $anak->foto_url ? 'Ganti Foto' : 'Upload Foto' }}</span>
                        <input type="file"
                               name="foto"
                               accept="image/jpeg,image/png,image/webp"
                               class="hidden"
                               onchange="this.form.submit()">
                    </label>
                </form>

                {{-- Tombol Menuju Monitoring Dashboard --}}
                <a href="{{ route('orangtua.dashboard', ['anak_id' => $anak->id]) }}">
                    <x-ui.button variant="primary" size="sm" class="whitespace-nowrap">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <span>Lihat Monitoring</span>
                    </x-ui.button>
                </a>

                {{-- Tombol Detail Biodata Lengkap --}}
                <button
                    type="button"
                    data-nama="{{ $anak->nama_lengkap }}"
                    data-panggilan="{{ $anak->nama_panggilan ?? '-' }}"
                    data-nik="{{ $anak->nik ?? '-' }}"
                    data-usia="{{ $anak->usia }}"
                    data-gender="{{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}"
                    data-tempat-lahir="{{ $anak->tempat_lahir ?? '-' }}"
                    data-tanggal-lahir="{{ $anak->tanggal_lahir ? $anak->tanggal_lahir->translatedFormat('d F Y') : '-' }}"
                    data-kelompok="{{ $anak->kelompok ? $anak->kelompok->nama_kelompok : '-' }}"
                    data-alergi="{{ $anak->riwayat_alergi ?? '' }}"
                    data-medis="{{ $anak->catatan_medis ?? '' }}"
                    onclick="openBiodataModal(this)"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer whitespace-nowrap"
                    style="border-color: var(--border-color); color: var(--text-primary);"
                >
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                    </svg>
                    <span>Biodata Lengkap</span>
                </button>
            </div>
        </div>

        {{-- Bagian 2: 3 Kolom Info Konten (Identitas, Kelompok & Pengasuh, Catatan Medis) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
            {{-- Card 1: Identitas & Usia Ananda --}}
            <div class="p-3.5 rounded-xl border flex flex-col justify-between space-y-2.5 transition-all"
                 style="background-color: var(--bg-app); border-color: var(--border-color);">
                <div class="flex items-center justify-between pb-1.5 border-b" style="border-color: var(--border-color);">
                    <span class="text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5" style="color: var(--text-muted);">
                        <svg class="w-3.5 h-3.5 text-[var(--primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Identitas Ananda</span>
                    </span>
                    @if($anak->nama_panggilan)
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-[var(--primary)]/10 text-[var(--primary)]">
                            "{{ $anak->nama_panggilan }}"
                        </span>
                    @endif
                </div>

                <div class="space-y-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span style="color: var(--text-muted);">Usia Saat Ini:</span>
                        <span class="font-bold text-[var(--primary)]">{{ $anak->usia }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span style="color: var(--text-muted);">Jenis Kelamin:</span>
                        <span class="font-medium" style="color: var(--text-primary);">
                            {{ $anak->jenis_kelamin === 'L' ? '👦 Laki-laki' : '👧 Perempuan' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span style="color: var(--text-muted);">NIK Ananda:</span>
                        <span class="font-mono text-[11px] font-medium" style="color: var(--text-primary);">
                            {{ $anak->nik ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Card 2: Kelompok Kelas & Pengasuh Utama --}}
            <div class="p-3.5 rounded-xl border flex flex-col justify-between space-y-2.5 transition-all"
                 style="background-color: var(--bg-app); border-color: var(--border-color);">
                <div class="flex items-center justify-between pb-1.5 border-b" style="border-color: var(--border-color);">
                    <span class="text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5" style="color: var(--text-muted);">
                        <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Kelas & Pengasuh</span>
                    </span>
                    @if($anak->kelompok)
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                            {{ $anak->kelompok->nama_kelompok }}
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                            Belum Ditugaskan
                        </span>
                    @endif
                </div>

                <div class="space-y-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span style="color: var(--text-muted);">Rentang Usia:</span>
                        <span class="font-medium" style="color: var(--text-primary);">
                            {{ $anak->kelompok ? $anak->kelompok->rentang_usia : '-' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span style="color: var(--text-muted);">Pengasuh Ananda:</span>
                        @if($anak->pengasuh)
                            <span class="font-semibold" style="color: var(--text-primary);">
                                {{ $anak->pengasuh->name }}
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40">
                                Belum Diploting
                            </span>
                        @endif
                    </div>
                    @if($anak->pengasuh && $anak->pengasuh->no_hp)
                        @php
                            $cleanHp = preg_replace('/[^0-9]/', '', $anak->pengasuh->no_hp);
                            if (str_starts_with($cleanHp, '0')) $cleanHp = '62' . substr($cleanHp, 1);
                        @endphp
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-muted);">Kontak WA:</span>
                            <a href="https://wa.me/{{ $cleanHp }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] text-emerald-600 font-semibold hover:underline">
                                <svg class="w-3 h-3 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <span>{{ $anak->pengasuh->no_hp }}</span>
                            </a>
                        </div>
                    @elseif(!$anak->pengasuh)
                        <div class="flex items-center justify-between text-[11px] text-slate-400 italic">
                            <span>Status Ploting:</span>
                            <span>Menunggu penugasan admin</span>
                        </div>
                    @endif
                </div>
            </div>

            @php
                $hasAlergi = !empty(trim($anak->riwayat_alergi ?? ''));
                $hasMedis = !empty(trim($anak->catatan_medis ?? ''));
                $hasPerhatian = $hasAlergi || $hasMedis;
            @endphp
            {{-- Card 3: Catatan Medis & Alergi Khusus --}}
            <div class="p-3.5 rounded-xl border flex flex-col justify-between space-y-2.5 transition-all"
                 style="background-color: var(--bg-app); border-color: var(--border-color);">
                <div class="flex items-center justify-between pb-1.5 border-b" style="border-color: var(--border-color);">
                    <span class="text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5 {{ $hasPerhatian ? 'text-amber-600 dark:text-amber-400' : 'text-slate-500' }}">
                        <svg class="w-3.5 h-3.5 {{ $hasPerhatian ? 'text-amber-500' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <span>Kesehatan & Alergi</span>
                    </span>
                    @if($hasPerhatian)
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300">
                            Perhatian
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                            Sehat
                        </span>
                    @endif
                </div>

                <div class="space-y-1.5 text-xs">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Riwayat Alergi:</span>
                        @if($hasAlergi)
                            <p class="mt-0.5 text-amber-800 dark:text-amber-300 font-medium line-clamp-2" title="{{ $anak->riwayat_alergi }}">
                                ⚠️ {{ $anak->riwayat_alergi }}
                            </p>
                        @else
                            <p class="mt-0.5 text-emerald-600 dark:text-emerald-400 font-medium text-[11px]">✓ Tidak ada riwayat alergi</p>
                        @endif
                    </div>
                    <div class="pt-1 border-t" style="border-color: var(--border-color);">
                        <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Catatan Medis:</span>
                        @if($hasMedis)
                            <p class="mt-0.5 text-rose-800 dark:text-rose-300 font-medium line-clamp-2" title="{{ $anak->catatan_medis }}">
                                🏥 {{ $anak->catatan_medis }}
                            </p>
                        @else
                            <p class="mt-0.5 text-emerald-600 dark:text-emerald-400 font-medium text-[11px]">✓ Kondisi fisik sehat (Normal)</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Bagian 3: Manajemen Penjemput Resmi untuk Anak Ini --}}
        <div class="pt-2">
            <div class="flex items-center justify-between pb-2 mb-3 border-b" style="border-color: var(--border-color);">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <h4 class="text-xs font-bold uppercase tracking-wider" style="color: var(--text-primary);">
                        Daftar Penjemput Resmi Terverifikasi ({{ $anak->penjemputResmis->count() }})
                    </h4>
                </div>
                <button
                    type="button"
                    onclick="openTambahPenjemputModal('{{ $anak->id }}', '{{ addslashes($anak->nama_lengkap) }}')"
                    class="text-xs font-semibold text-[var(--primary)] hover:underline inline-flex items-center gap-1 cursor-pointer"
                >
                    <span>+ Tambah Penjemput</span>
                </button>
            </div>

            @if($anak->penjemputResmis->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($anak->penjemputResmis as $penjemput)
                        <div class="p-3 rounded-xl border flex items-center justify-between gap-3 transition-all hover:shadow-xs"
                             style="background-color: var(--bg-surface); border-color: var(--border-color);">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <x-ui.avatar :name="$penjemput->nama_penjemput" :avatar="$penjemput->foto_url" size="md" />
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold block truncate" style="color: var(--text-primary);">
                                            {{ $penjemput->nama_penjemput }}
                                        </span>
                                        @if(!$penjemput->status_aktif)
                                            <x-ui.badge variant="neutral" size="sm">Nonaktif</x-ui.badge>
                                        @endif
                                    </div>
                                    <span class="text-[10px] block" style="color: var(--text-muted);">
                                        Hubungan: <strong>{{ $penjemput->hubungan }}</strong>
                                    </span>
                                    <span class="text-[11px] font-mono font-semibold block text-emerald-600 dark:text-emerald-400">
                                        {{ $penjemput->no_telepon }}
                                    </span>
                                </div>
                            </div>

                            {{-- Aksi Edit & Hapus Penjemput --}}
                            <div class="flex items-center gap-1 shrink-0">
                                <button
                                    type="button"
                                    data-id="{{ $penjemput->id }}"
                                    data-nama="{{ $penjemput->nama_penjemput }}"
                                    data-hubungan="{{ $penjemput->hubungan }}"
                                    data-telepon="{{ $penjemput->no_telepon }}"
                                    data-status="{{ $penjemput->status_aktif ? '1' : '0' }}"
                                    onclick="openEditPenjemputModal(this)"
                                    class="p-1 rounded-md hover:bg-black/5 dark:hover:bg-white/5 text-amber-600 dark:text-amber-400 transition-colors cursor-pointer"
                                    title="Edit Data Penjemput"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>

                                <form action="{{ route('orangtua.penjemput.destroy', $penjemput->id) }}" method="POST" onsubmit="return confirm('Hapus penjemput resmi {{ $penjemput->nama_penjemput }} dari daftar otorisasi?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="p-1 rounded-md hover:bg-rose-50 dark:hover:bg-rose-950/30 text-rose-500 transition-colors cursor-pointer"
                                        title="Hapus Penjemput"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-3.5 text-center rounded-xl border border-dashed text-xs"
                     style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-muted);">
                    Belum ada penjemput resmi tambahan yang didaftarkan. Secara default, hanya orang tua kandung yang berhak menjemput.
                </div>
            @endif
        </div>

    </div>
</x-ui.card>
