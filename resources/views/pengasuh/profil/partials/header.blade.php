{{-- Header Banner Profil Pengasuh --}}
<x-ui.card>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <x-ui.avatar :name="$user->name" :avatar="$user->foto_url" size="lg" class="shadow-xs shrink-0 !rounded-xl" />
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight" style="color: var(--text-primary);">
                        {{ $user->name }}
                    </h1>
                    <x-ui.badge variant="primary">
                        Pengasuh Daycare
                    </x-ui.badge>
                    @if($isKoordinator)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                            👑 Koordinator Kelompok
                        </span>
                    @endif
                </div>
                <p class="text-xs mt-1" style="color: var(--text-secondary);">
                    Terdaftar sejak <strong>{{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}</strong> •
                    @if($kelompok)
                        Bertugas di <strong>{{ $kelompok->nama_kelompok }}</strong> ({{ $kelompok->rentang_usia }})
                    @else
                        <span class="text-amber-600 dark:text-amber-400">Belum ditugaskan ke kelompok</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('pengasuh.anak.index') }}">
                <x-ui.button variant="secondary" size="sm" class="whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 text-[var(--primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Lihat Anak Binaan</span>
                </x-ui.button>
            </a>
        </div>
    </div>
</x-ui.card>

{{-- Flash Notifications --}}
@if(session('success'))
    <x-ui.alert type="success" dismissible="true">
        {{ session('success') }}
    </x-ui.alert>
@endif

@if(session('error'))
    <x-ui.alert type="danger" dismissible="true">
        {{ session('error') }}
    </x-ui.alert>
@endif
