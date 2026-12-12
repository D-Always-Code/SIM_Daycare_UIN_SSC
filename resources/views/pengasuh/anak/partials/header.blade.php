{{-- Header Halaman Profil Anak Binaan --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                Anak Tanggung Jawab
            </h1>
            <x-ui.badge variant="primary">
                {{ $kelompok ? $kelompok->nama_kelompok : 'Semua Binaan' }}
            </x-ui.badge>
            @if($kelompok && $kelompok->rentang_usia)
                <span class="text-xs px-2 py-0.5 rounded-md border font-medium" style="border-color: var(--border-color); color: var(--text-secondary);">
                    {{ $kelompok->rentang_usia }}
                </span>
            @endif
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Data profil lengkap anak binaan, kontak orang tua darurat, catatan alergi/medis khusus, dan daftar penjemput resmi <strong>{{ $currentPengasuh->name }}</strong>.
        </p>
    </div>

    <div class="flex items-center gap-2 shrink-0">
        <a href="{{ route('pengasuh.dashboard') }}" class="shrink-0">
            <x-ui.button variant="secondary" size="sm" class="whitespace-nowrap">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Dashboard
            </x-ui.button>
        </a>
    </div>
</div>
