{{-- Card profil anak tunggal — $anak disediakan oleh @foreach di index --}}
<x-ui.profile-card
    :title="$anak->nama_lengkap"
>
    <x-slot:avatar>
        <x-ui.avatar :name="$anak->nama_lengkap" :avatar="$anak->foto_url" size="md" />
    </x-slot:avatar>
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
        </div>
    </x-slot:subtitleSlot>

    <x-slot:actions>
        <button
            type="button"
            onclick="showDetailAnak({{ $anak->id }})"
            class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer"
            style="border-color: var(--border-color); color: var(--text-secondary);"
            title="Lihat Detail Profil">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
        </button>

        <button
            type="button"
            onclick="openEditAnak({{ json_encode($anak) }})"
            class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors text-[var(--primary)] cursor-pointer"
            style="border-color: var(--border-color);"
            title="Edit Data">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </button>

        <button
            type="button"
            onclick="confirmDeleteAnak({{ $anak->id }}, '{{ addslashes($anak->nama_lengkap) }}')"
            class="p-1.5 rounded-lg border hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors text-[#D64545] cursor-pointer"
            style="border-color: var(--border-color);"
            title="Hapus Data">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    </x-slot:actions>

    {{-- Info Panel --}}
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
        <span class="font-medium" style="color: var(--text-primary);">{{ $anak->tanggal_lahir ? $anak->tanggal_lahir->translatedFormat('d M Y') : '-' }}</span>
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
               class="font-semibold text-[#2E7D5B] hover:underline flex items-center gap-1">
                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                {{ $anak->orangtua->no_hp }}
            </a>
        </div>
    @endif
    <div class="pt-1.5 border-t space-y-1" style="border-color: var(--border-color);">
        <div class="flex items-center justify-between text-[11px]">
            <span style="color: var(--text-muted);">Riwayat Alergi:</span>
            @if($anak->riwayat_alergi)
                <span class="text-amber-600 dark:text-amber-400 font-medium truncate max-w-[140px]" title="{{ $anak->riwayat_alergi }}">⚠️ {{ $anak->riwayat_alergi }}</span>
            @else
                <span class="text-emerald-600 dark:text-emerald-400 font-medium">✓ Tidak ada</span>
            @endif
        </div>
        <div class="flex items-center justify-between text-[11px]">
            <span style="color: var(--text-muted);">Catatan Medis:</span>
            @if($anak->catatan_medis)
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
        @if($anak->kelompok)
            <a href="{{ route('admin.kelompok.index') }}" class="font-semibold text-[var(--primary)] hover:underline text-[11px]">
                Kelompok &rarr;
            </a>
        @endif
    </x-slot:footer>
</x-ui.profile-card>
