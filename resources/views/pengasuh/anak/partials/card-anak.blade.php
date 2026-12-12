@php
    $penjemputData = $anak->penjemputResmis->map(function($p) {
        return [
            'nama' => $p->nama_penjemput,
            'hubungan' => $p->hubungan,
            'telp' => $p->no_telepon,
        ];
    });
    $penjemputJson = htmlspecialchars(json_encode($penjemputData), ENT_QUOTES, 'UTF-8');
@endphp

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

            @if($anak->status_aktif)
                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">Aktif</span>
            @else
                <span class="px-1.5 py-0.5 rounded text-[9px] font-medium bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">Non-Aktif</span>
            @endif

            @if($scope === 'kelompok')
                @if($anak->pengasuh_id === $currentPengasuh->id)
                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-indigo-100 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300">Binaan Saya</span>
                @endif
            @endif
        </div>
    </x-slot:subtitleSlot>

    <x-slot:actions>
        <button
            type="button"
            data-id="{{ $anak->id }}"
            data-nama="{{ $anak->nama_lengkap }}"
            data-panggilan="{{ $anak->nama_panggilan ?? '-' }}"
            data-nik="{{ $anak->nik ?? '-' }}"
            data-usia="{{ $anak->usia }}"
            data-gender="{{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}"
            data-tempat-lahir="{{ $anak->tempat_lahir ?? '-' }}"
            data-tanggal-lahir="{{ $anak->tanggal_lahir ? $anak->tanggal_lahir->translatedFormat('d F Y') : '-' }}"
            data-kelompok="{{ $anak->kelompok ? $anak->kelompok->nama_kelompok : '-' }}"
            data-pengasuh="{{ $anak->pengasuh ? $anak->pengasuh->name : ($currentPengasuh->name ?? 'Belum Diploting') }}"
            data-ortu-nama="{{ $anak->orangtua ? $anak->orangtua->name : '-' }}"
            data-ortu-hp="{{ $anak->orangtua ? ($anak->orangtua->no_hp ?? '-') : '-' }}"
            data-ortu-alamat="{{ $anak->orangtua ? ($anak->orangtua->alamat ?? '-') : '-' }}"
            data-alergi="{{ $anak->riwayat_alergi ?? '' }}"
            data-medis="{{ $anak->catatan_medis ?? '' }}"
            data-penjemput="{{ $penjemputJson }}"
            onclick="handleOpenDetailAnakModal(this)"
            class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer text-[var(--primary)]"
            style="border-color: var(--border-color);"
            title="Lihat Detail Profil">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
        </button>
    </x-slot:actions>

    {{-- Info Panel (Konsep Profil Anak Admin) --}}
    @if($anak->nama_panggilan)
        <div class="flex items-center justify-between">
            <span style="color: var(--text-muted);">Nama Panggilan:</span>
            <span class="font-medium" style="color: var(--text-primary);">{{ $anak->nama_panggilan }}</span>
        </div>
    @endif
    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Usia:</span>
        <span class="font-semibold" style="color: var(--text-primary);">{{ $anak->usia }}</span>
    </div>
    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">NIK:</span>
        <span class="font-medium" style="color: var(--text-primary);">{{ $anak->nik ?? '-' }}</span>
    </div>
    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Tgl Lahir:</span>
        <span class="font-medium" style="color: var(--text-primary);">
            {{ $anak->tanggal_lahir ? $anak->tanggal_lahir->translatedFormat('d M Y') : '-' }}
        </span>
    </div>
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
               class="font-semibold text-emerald-600 hover:underline flex items-center gap-1">
                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                {{ $anak->orangtua->no_hp }}
            </a>
        </div>
    @endif
    <div class="flex items-center justify-between">
        <span style="color: var(--text-muted);">Penjemput:</span>
        @if($anak->penjemputResmis->isNotEmpty())
            <span class="font-medium truncate max-w-[140px]" style="color: var(--text-primary);" title="{{ $anak->penjemputResmis->pluck('nama_penjemput')->join(', ') }}">
                {{ $anak->penjemputResmis->first()->nama_penjemput }}
                @if($anak->penjemputResmis->count() > 1)
                    <span class="text-[10px] text-[var(--primary)] font-semibold">(+{{ $anak->penjemputResmis->count() - 1 }})</span>
                @endif
            </span>
        @else
            <span class="text-[11px] italic" style="color: var(--text-muted);">Orang Tua</span>
        @endif
    </div>
    <div class="pt-1.5 border-t space-y-1" style="border-color: var(--border-color);">
        <div class="flex items-center justify-between text-[11px]">
            <span style="color: var(--text-muted);">Riwayat Alergi:</span>
            @if(!empty(trim($anak->riwayat_alergi ?? '')))
                <span class="text-amber-600 dark:text-amber-400 font-medium truncate max-w-[140px]" title="{{ $anak->riwayat_alergi }}">⚠️ {{ $anak->riwayat_alergi }}</span>
            @else
                <span class="text-emerald-600 dark:text-emerald-400 font-medium">✓ Tidak ada</span>
            @endif
        </div>
        <div class="flex items-center justify-between text-[11px]">
            <span style="color: var(--text-muted);">Catatan Medis:</span>
            @if(!empty(trim($anak->catatan_medis ?? '')))
                <span class="text-rose-600 dark:text-rose-400 font-medium truncate max-w-[140px]" title="{{ $anak->catatan_medis }}">🏥 {{ $anak->catatan_medis }}</span>
            @else
                <span class="text-emerald-600 dark:text-emerald-400 font-medium">✓ Normal</span>
            @endif
        </div>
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
            data-id="{{ $anak->id }}"
            data-nama="{{ $anak->nama_lengkap }}"
            data-panggilan="{{ $anak->nama_panggilan ?? '-' }}"
            data-nik="{{ $anak->nik ?? '-' }}"
            data-usia="{{ $anak->usia }}"
            data-gender="{{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}"
            data-tempat-lahir="{{ $anak->tempat_lahir ?? '-' }}"
            data-tanggal-lahir="{{ $anak->tanggal_lahir ? $anak->tanggal_lahir->translatedFormat('d F Y') : '-' }}"
            data-kelompok="{{ $anak->kelompok ? $anak->kelompok->nama_kelompok : '-' }}"
            data-pengasuh="{{ $anak->pengasuh ? $anak->pengasuh->name : ($currentPengasuh->name ?? 'Belum Diploting') }}"
            data-ortu-nama="{{ $anak->orangtua ? $anak->orangtua->name : '-' }}"
            data-ortu-hp="{{ $anak->orangtua ? ($anak->orangtua->no_hp ?? '-') : '-' }}"
            data-ortu-alamat="{{ $anak->orangtua ? ($anak->orangtua->alamat ?? '-') : '-' }}"
            data-alergi="{{ $anak->riwayat_alergi ?? '' }}"
            data-medis="{{ $anak->catatan_medis ?? '' }}"
            data-penjemput="{{ $penjemputJson }}"
            onclick="handleOpenDetailAnakModal(this)"
            class="font-semibold text-[var(--primary)] hover:underline text-[11px] cursor-pointer">
            Detail &rarr;
        </button>
    </x-slot:footer>
</x-ui.profile-card>
