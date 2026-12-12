{{-- Header Halaman Pemantauan Kondisi Admin --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                Pemantauan Kondisi Kesehatan & Insiden Anak
            </h1>
            @if($anakPerluPerhatian > 0)
                <x-ui.badge variant="danger" dot>{{ $anakPerluPerhatian }} Perlu Perhatian</x-ui.badge>
            @else
                <x-ui.badge variant="success" dot>Semua Sehat Normal</x-ui.badge>
            @endif
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Monitoring suhu tubuh harian, pemeriksaan fisik, penanganan anak sakit, dan koordinasi penjemputan darurat orang tua.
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
        <x-ui.button variant="primary" size="sm" onclick="openCatatKondisiModal()">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            + Catat Pemeriksaan Baru
        </x-ui.button>
    </div>
</div>

{{-- Flash Notifications --}}
@if(session('success'))
    <x-ui.alert type="success" dismissible="true">
        {{ session('success') }}
    </x-ui.alert>
@endif

{{-- Alert Khusus jika ada anak perlu perhatian / demam di atas 37.5°C --}}
@if($anakPerluPerhatian > 0)
    <div class="p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-red-50 dark:bg-red-950/40 border-red-300 dark:border-red-900/60 text-[#D64545]">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg flex items-center justify-center bg-red-100 dark:bg-red-900/50 text-red-600 shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div>
                <h4 class="font-bold text-xs uppercase tracking-wider">Perhatian Operasional Kesehatan Daycare</h4>
                <p class="text-xs mt-0.5 text-red-700 dark:text-red-300">
                    Ada <strong>{{ $anakPerluPerhatian }} anak</strong> dengan suhu &ge; 37.5°C atau gejala sakit yang memerlukan observasi UKS / penjemputan darurat orang tua.
                </p>
            </div>
        </div>
        <a href="{{ route('admin.kondisi.index', ['tanggal' => $selectedDate->format('Y-m-d'), 'status' => 'perhatian', 'kelompok_id' => $kelompokFilter]) }}">
            <x-ui.button variant="danger" size="sm">
                Lihat Anak Terdampak
            </x-ui.button>
        </a>
    </div>
@endif
