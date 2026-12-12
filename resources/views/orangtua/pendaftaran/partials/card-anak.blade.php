@php
    $anak = $item->anak;
    $usiaBulan = $anak && $anak->tanggal_lahir ? $anak->tanggal_lahir->diffInMonths(now()) : 0;
    $usiaTahun = floor($usiaBulan / 12);
    $sisaBulan = $usiaBulan % 12;
    $usiaFormat = $usiaTahun > 0 ? "{$usiaTahun} th {$sisaBulan} bln" : "{$sisaBulan} bln";
@endphp

<x-ui.profile-card
    :title="$anak?->nama_lengkap ?? 'Calon Anak'"
    :avatarName="$anak?->nama_lengkap ?? 'Calon Anak'"
    :avatarUrl="$anak?->foto_url"
>
    {{-- Subtitle: No Pendaftaran & Badge Status --}}
    <x-slot:subtitleSlot>
        <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
            <span class="text-xs font-bold text-[var(--primary)]">
                #{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
            </span>
            <span class="text-slate-400">•</span>
            @if($item->status === 'menunggu' || $item->status === 'diverifikasi')
                <x-ui.badge variant="warning" dot>Menunggu</x-ui.badge>
            @elseif($item->status === 'diterima')
                <x-ui.badge variant="success" dot>Diterima</x-ui.badge>
            @elseif($item->status === 'ditolak')
                <x-ui.badge variant="danger" dot>Ditolak</x-ui.badge>
            @endif
        </div>
    </x-slot:subtitleSlot>

    {{-- Action Buttons --}}
    <x-slot:actions>
        <button
            type="button"
            onclick="openDetailPendaftaranModal({{ json_encode([
                'id' => $item->id,
                'nomor' => '#' . str_pad($item->id, 4, '0', STR_PAD_LEFT),
                'tanggal_daftar' => $item->tanggal_daftar ? $item->tanggal_daftar->translatedFormat('d F Y') : '-',
                'paket_layanan' => $item->paket_layanan,
                'status' => $item->status,
                'catatan_admin' => $item->catatan_admin ?? 'Belum ada catatan dari admin.',
                'tanggal_verifikasi' => $item->tanggal_verifikasi ? \Carbon\Carbon::parse($item->tanggal_verifikasi)->translatedFormat('d F Y H:i') : '-',
                'diverifikasi_oleh' => $item->diverifikasiOleh?->name ?? 'Admin Daycare',
                'kelompok' => $anak?->kelompok?->nama_kelompok ?? 'Belum ditentukan',
                'nama_lengkap' => $anak?->nama_lengkap ?? '-',
                'nama_panggilan' => $anak?->nama_panggilan ?? '-',
                'nik' => $anak?->nik ?? '-',
                'jenis_kelamin' => $anak?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                'tempat_lahir' => $anak?->tempat_lahir ?? '-',
                'tanggal_lahir' => $anak?->tanggal_lahir ? $anak->tanggal_lahir->translatedFormat('d F Y') : '-',
                'usia' => $usiaFormat,
                'riwayat_alergi' => $anak?->riwayat_alergi,
                'catatan_medis' => $anak?->catatan_medis,
                'foto_url' => $anak?->foto_url,
                'berkas_akta_url' => $item->berkas_akta ? asset($item->berkas_akta) : null,
                'berkas_kk_url' => $item->berkas_kk ? asset($item->berkas_kk) : null,
                'bukti_pembayaran_url' => $item->bukti_pembayaran ? asset($item->bukti_pembayaran) : null,
            ]) }})"
            class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer"
            style="border-color: var(--border-color); color: var(--text-secondary);"
            title="Lihat Detail Berkas"
        >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
        </button>

        @if(in_array($item->status, ['menunggu', 'ditolak']))
            <button
                type="button"
                onclick="openEditPendaftaranModal({{ json_encode([
                    'id'                => $item->id,
                    'nama_lengkap'      => $anak?->nama_lengkap ?? '',
                    'nama_panggilan'    => $anak?->nama_panggilan ?? '',
                    'jenis_kelamin_raw' => $anak?->jenis_kelamin ?? '',
                    'nik'               => $anak?->nik ?? '',
                    'tempat_lahir'      => $anak?->tempat_lahir ?? '',
                    'tanggal_lahir_raw' => $anak?->tanggal_lahir ? $anak->tanggal_lahir->format('Y-m-d') : '',
                    'riwayat_alergi'    => $anak?->riwayat_alergi ?? '',
                    'catatan_medis'     => $anak?->catatan_medis ?? '',
                    'paket_layanan'     => $item->paket_layanan,
                ]) }})"
                class="p-1.5 rounded-lg border hover:bg-amber-50 dark:hover:bg-amber-950/30 transition-colors text-amber-600 dark:text-amber-400 cursor-pointer"
                style="border-color: var(--border-color);"
                title="{{ $item->status === 'ditolak' ? 'Edit & Ajukan Ulang' : 'Edit Pendaftaran' }}"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </button>
        @endif

        @if($item->status === 'menunggu')
            <button
                type="button"
                onclick="openBatalPendaftaranModal('{{ $item->id }}', '{{ addslashes($anak?->nama_lengkap ?? 'Calon Anak') }}')"
                class="p-1.5 rounded-lg border hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors text-rose-500 cursor-pointer"
                style="border-color: var(--border-color);"
                title="Batalkan Pengajuan Ini"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </button>
        @endif
    </x-slot:actions>

    {{-- Panel Data Informasi --}}
    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Paket Layanan:</span>
        <span class="font-semibold text-xs text-[var(--primary)]">
            {{ $item->paket_layanan }}
        </span>
    </div>

    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Gender & Usia:</span>
        <span class="font-medium text-xs" style="color: var(--text-primary);">
            {{ $anak?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} ({{ $usiaFormat }})
        </span>
    </div>

    @if($anak?->nama_panggilan)
        <div class="flex items-center justify-between">
            <span style="color: var(--text-muted);">Nama Panggilan:</span>
            <span class="font-medium text-xs" style="color: var(--text-primary);">
                {{ $anak->nama_panggilan }}
            </span>
        </div>
    @endif

    @if($anak && $anak->kelompok)
        <div class="flex items-center justify-between">
            <span style="color: var(--text-muted);">Kelas Kelompok:</span>
            <span class="font-bold text-xs text-emerald-600 dark:text-emerald-400">
                {{ $anak->kelompok->nama_kelompok }}
            </span>
        </div>
    @endif

    {{-- Berkas Dokumen --}}
    <div class="pt-1.5 border-t flex items-center justify-between" style="border-color: var(--border-color);">
        <span style="color: var(--text-muted);">Dokumen Berkas:</span>
        <div class="flex items-center gap-1.5 flex-wrap justify-end">
            @if(!$item->berkas_akta && !$item->berkas_kk && !$item->bukti_pembayaran && $item->status === 'diterima')
                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                    ✓ Diverifikasi Langsung (Via Admin)
                </span>
            @else
                @if($item->berkas_akta)
                    <a href="{{ asset($item->berkas_akta) }}" target="_blank" class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:underline">
                        📄 Akta
                    </a>
                @else
                    <span class="px-1.5 py-0.5 rounded text-[10px] text-slate-400 bg-black/5 dark:bg-white/5">Akta -</span>
                @endif

                @if($item->berkas_kk)
                    <a href="{{ asset($item->berkas_kk) }}" target="_blank" class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:underline">
                        📄 KK
                    </a>
                @else
                    <span class="px-1.5 py-0.5 rounded text-[10px] text-slate-400 bg-black/5 dark:bg-white/5">KK -</span>
                @endif

                @if($item->bukti_pembayaran)
                    <a href="{{ asset($item->bukti_pembayaran) }}" target="_blank" class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300 border border-blue-200 dark:border-blue-800 hover:underline">
                        💳 Bayar
                    </a>
                @else
                    <span class="px-1.5 py-0.5 rounded text-[10px] text-slate-400 bg-black/5 dark:bg-white/5">Bayar -</span>
                @endif
            @endif
        </div>
    </div>

    {{-- Catatan Admin jika ada --}}
    @if($item->catatan_admin)
        <div class="pt-1.5 border-t" style="border-color: var(--border-color);">
            <span class="block text-[11px] font-medium" style="color: var(--text-muted);">Catatan Admin:</span>
            <p class="mt-0.5 text-[11px] line-clamp-2 {{ $item->status === 'ditolak' ? 'text-rose-600' : 'text-slate-600 dark:text-slate-300' }}" title="{{ $item->catatan_admin }}">
                {{ $item->catatan_admin }}
            </p>
        </div>
    @endif

    {{-- Footer Card --}}
    <x-slot:footer>
        <span class="text-[11px]" style="color: var(--text-muted);">
            Didaftar: {{ $item->tanggal_daftar ? $item->tanggal_daftar->translatedFormat('d M Y') : '-' }}
        </span>
        @if($item->status === 'diterima')
            <a href="{{ route('orangtua.anak.index') }}" class="font-semibold text-emerald-600 hover:underline text-[11px] flex items-center gap-1">
                <span>Buka Profil Anak</span>
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        @elseif($item->status === 'menunggu' || $item->status === 'diverifikasi')
            <span class="text-[11px] text-amber-600 dark:text-amber-400 font-semibold">
                Sedang Ditinjau
            </span>
        @elseif($item->status === 'ditolak')
            <span class="text-[11px] text-rose-600 dark:text-rose-400 font-semibold">
                Ditolak
            </span>
        @endif
    </x-slot:footer>
</x-ui.profile-card>
