{{-- Header Halaman Presensi Kehadiran Admin --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                Rekap Presensi & Kehadiran Anak
            </h1>
            <x-ui.badge variant="success" dot>Real-time</x-ui.badge>
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Pantau daftar hadir anak harian, jam kedatangan, waktu kepulangan, dan penjemput resmi secara komprehensif.
        </p>
    </div>

    <div class="flex items-center gap-2">
        <a href="{{ route('admin.dashboard') }}">
            <x-ui.button variant="secondary" size="sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Dashboard
            </x-ui.button>
        </a>
        <a href="{{ route('admin.aktivitas.index', ['tanggal' => $selectedDate->format('Y-m-d')]) }}">
            <x-ui.button variant="primary" size="sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Lihat Log Aktivitas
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

@if(session('error'))
    <x-ui.alert type="danger" dismissible="true">
        {{ session('error') }}
    </x-ui.alert>
@endif
