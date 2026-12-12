{{-- Kartu Pendaftaran Tunggal ($item disediakan oleh loop) --}}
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
    {{-- Subtitle: No Registrasi & Badge Status --}}
    <x-slot:subtitleSlot>
        <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
            <span class="text-xs font-bold text-[var(--primary)]">
                #{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
            </span>
            <span class="text-slate-400">•</span>
            @if($item->status === 'menunggu')
                <x-ui.badge variant="warning" dot>Menunggu</x-ui.badge>
            @elseif($item->status === 'diterima')
                <x-ui.badge variant="success" dot>Diterima</x-ui.badge>
            @elseif($item->status === 'ditolak')
                <x-ui.badge variant="danger" dot>Ditolak</x-ui.badge>
            @else
                <x-ui.badge variant="primary" dot>{{ ucfirst($item->status) }}</x-ui.badge>
            @endif
        </div>
    </x-slot:subtitleSlot>

    {{-- Aksi Atas: Hapus Berkas --}}
    <x-slot:actions>
        <button
            type="button"
            onclick="confirmDeletePendaftaran({{ $item->id }})"
            class="p-1.5 rounded-lg border hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors text-[#D64545] cursor-pointer"
            style="border-color: var(--border-color);"
            title="Hapus Berkas Pendaftaran">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    </x-slot:actions>

    {{-- Panel Data Informasi Tengah --}}
    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Paket Layanan:</span>
        <span class="font-semibold text-xs text-[var(--primary)]">
            {{ $item->paket_layanan }}
        </span>
    </div>

    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Tgl Pengajuan:</span>
        <span class="font-medium text-xs" style="color: var(--text-primary);">
            {{ $item->tanggal_daftar ? $item->tanggal_daftar->translatedFormat('d M Y') : '-' }}
        </span>
    </div>

    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Gender & Usia:</span>
        <span class="font-medium text-xs" style="color: var(--text-primary);">
            {{ $anak?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} ({{ $usiaFormat }})
        </span>
    </div>

    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Orang Tua / Wali:</span>
        <span class="font-semibold text-xs truncate max-w-[150px]" style="color: var(--text-primary);" title="{{ $item->orangtua?->name ?? '-' }}">
            {{ $item->orangtua?->name ?? '-' }}
        </span>
    </div>

    @if($item->orangtua?->no_hp)
        <div class="flex items-center justify-between">
            <span style="color: var(--text-muted);">Kontak WA:</span>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->orangtua->no_hp) }}"
               target="_blank"
               class="font-semibold text-xs text-[#2E7D5B] hover:underline inline-flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                {{ $item->orangtua->no_hp }}
            </a>
        </div>
    @elseif($item->orangtua?->email)
        <div class="flex items-center justify-between">
            <span style="color: var(--text-muted);">Email:</span>
            <span class="text-xs truncate max-w-[150px]" style="color: var(--text-secondary);" title="{{ $item->orangtua->email }}">
                {{ $item->orangtua->email }}
            </span>
        </div>
    @endif

    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Kelompok Usia:</span>
        @if($anak && $anak->kelompok)
            <span class="font-bold text-xs text-emerald-600 dark:text-emerald-400">
                {{ $anak->kelompok->nama_kelompok }}
            </span>
        @else
            <span class="text-xs italic text-[#D99A2B]">Belum diplot</span>
        @endif
    </div>

    {{-- Riwayat Alergi & Catatan Medis --}}
    <div class="pt-1.5 border-t space-y-1" style="border-color: var(--border-color);">
        <div class="flex items-center justify-between text-[11px]">
            <span style="color: var(--text-muted);">Riwayat Alergi:</span>
            @if($anak?->riwayat_alergi)
                <span class="text-amber-600 dark:text-amber-400 font-medium truncate max-w-[140px]" title="{{ $anak->riwayat_alergi }}">⚠️ {{ $anak->riwayat_alergi }}</span>
            @else
                <span class="text-emerald-600 dark:text-emerald-400 font-medium">✓ Tidak ada</span>
            @endif
        </div>
        <div class="flex items-center justify-between text-[11px]">
            <span style="color: var(--text-muted);">Catatan Medis:</span>
            @if($anak?->catatan_medis)
                <span class="text-rose-600 dark:text-rose-400 font-medium truncate max-w-[140px]" title="{{ $anak->catatan_medis }}">🏥 {{ $anak->catatan_medis }}</span>
            @else
                <span class="text-emerald-600 dark:text-emerald-400 font-medium">✓ Normal</span>
            @endif
        </div>
    </div>

    {{-- Dokumen Berkas Persyaratan --}}
    <div class="pt-1.5 border-t flex items-center justify-between" style="border-color: var(--border-color);">
        <span style="color: var(--text-muted);">Dokumen Berkas:</span>
        <div class="flex items-center gap-1.5 flex-wrap justify-end">
            @if(!$item->berkas_akta && !$item->berkas_kk && !$item->bukti_pembayaran && $item->status === 'diterima')
                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                    ✓ Diverifikasi Langsung (Via Admin)
                </span>
            @else
                @if($item->berkas_akta)
                    <a href="{{ asset($item->berkas_akta) }}" target="_blank" class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:underline" title="Buka Akta Kelahiran">
                        📄 Akta
                    </a>
                @else
                    <span class="px-1.5 py-0.5 rounded text-[10px] text-slate-400 bg-black/5 dark:bg-white/5">Akta -</span>
                @endif

                @if($item->berkas_kk)
                    <a href="{{ asset($item->berkas_kk) }}" target="_blank" class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:underline" title="Buka Kartu Keluarga">
                        📄 KK
                    </a>
                @else
                    <span class="px-1.5 py-0.5 rounded text-[10px] text-slate-400 bg-black/5 dark:bg-white/5">KK -</span>
                @endif

                @if($item->bukti_pembayaran)
                    <a href="{{ asset($item->bukti_pembayaran) }}" target="_blank" class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800 hover:underline" title="Buka Bukti Pembayaran">
                        💳 Bayar
                    </a>
                @else
                    <span class="px-1.5 py-0.5 rounded text-[10px] text-slate-400 bg-black/5 dark:bg-white/5">Bayar -</span>
                @endif
            @endif
        </div>
    </div>

    {{-- Catatan Admin / Verifikator (jika ada) --}}
    @if($item->catatan_admin)
        <div class="pt-1.5 border-t text-[11px]" style="border-color: var(--border-color);">
            <span style="color: var(--text-muted);">Catatan Admin:</span>
            <p class="font-medium line-clamp-2 mt-0.5" style="color: var(--text-secondary);" title="{{ $item->catatan_admin }}">
                {{ $item->catatan_admin }}
            </p>
            @if($item->diverifikasiOleh)
                <span class="text-[10px] text-slate-400 block mt-0.5">
                    Verifikator: {{ $item->diverifikasiOleh->name }} ({{ $item->tanggal_diverifikasi ? $item->tanggal_diverifikasi->translatedFormat('d/m/y') : '' }})
                </span>
            @endif
        </div>
    @endif

    {{-- Tombol Utama Verifikasi di Footer Card --}}
    <x-slot:footer>
        <div class="w-full">
            <button
                type="button"
                onclick="openVerifikasiModal({{ json_encode($item) }})"
                class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold shadow-xs transition-opacity hover:opacity-90 cursor-pointer {{ $item->status === 'menunggu' ? 'bg-[var(--primary)] text-white' : 'border hover:bg-black/5 dark:hover:bg-white/5 text-[var(--text-primary)]' }}"
                style="{{ $item->status !== 'menunggu' ? 'border-color: var(--border-color);' : '' }}"
                title="Tinjau & Verifikasi Pendaftaran"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ $item->status === 'menunggu' ? 'Tinjau & Verifikasi' : 'Ubah Status Verifikasi' }}</span>
            </button>
        </div>
    </x-slot:footer>
</x-ui.profile-card>
