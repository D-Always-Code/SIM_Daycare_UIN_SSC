{{-- Header Halaman Pemantauan Kondisi Ananda (Orang Tua) --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                Pemantauan Kondisi Kesehatan Ananda
            </h1>
            <x-ui.badge variant="primary">{{ $totalAnak }} Ananda Terpantau</x-ui.badge>
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Pantau kondisi fisik, suhu tubuh, catatan observasi pengasuh, dan status penanganan kesehatan ananda tercinta secara real-time.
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
        <a href="{{ route('orangtua.tidur.index', ['tanggal' => $selectedDate->format('Y-m-d')]) }}">
            <x-ui.button variant="secondary" size="sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
                Tidur Siang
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
