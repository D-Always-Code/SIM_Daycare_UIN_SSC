{{-- Header Halaman Pemantauan Makan Orang Tua --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                Pemantauan Makan & Asupan Gizi Ananda
            </h1>
            <x-ui.badge variant="primary">{{ $totalCatatanMakan }} Catatan Sesi</x-ui.badge>
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Pantau asupan gizi harian ananda dalam 3 sesi makan (Pagi, Siang, Sore) dengan status porsi <strong>Habis, Setengah, atau Tidak Makan</strong> yang dicatat oleh pengasuh.
        </p>
    </div>

    <div class="flex items-center gap-2">
        <a href="{{ route('orangtua.dashboard') }}">
            <x-ui.button variant="secondary" size="sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Dashboard
            </x-ui.button>
        </a>
        <a href="{{ route('orangtua.aktivitas.index', ['tanggal' => $selectedDate->format('Y-m-d')]) }}">
            <x-ui.button variant="secondary" size="sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Log Aktivitas
            </x-ui.button>
        </a>
    </div>
</div>

{{-- Flash Notifications --}}
@if(session('success'))
    <x-ui.alert type="success" dismissible="true">
        {{ session('success') }}
    </x-ui.alert>
@endif
