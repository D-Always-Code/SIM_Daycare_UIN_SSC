{{-- Header Halaman Presensi --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
             style="background-color: var(--menu-active-bg); color: var(--primary);">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-base sm:text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                    Presensi & Kehadiran Anak
                </h1>
                <x-ui.badge variant="primary">
                    {{ $kelompok ? $kelompok->nama_kelompok : 'Semua Binaan' }}
                </x-ui.badge>
                @if($kelompok && $kelompok->rentang_usia)
                    <span class="text-[11px] px-2 py-0.5 rounded-md border font-medium hidden sm:inline"
                          style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-secondary);">
                        {{ $kelompok->rentang_usia }}
                    </span>
                @endif
            </div>
            <p class="text-xs mt-0.5" style="color: var(--text-secondary);">
                Check-in kedatangan, waktu pulang (check-out), dan penjemput resmi binaan <strong>{{ $currentPengasuh->name }}</strong>.
            </p>
        </div>
    </div>

    <div class="flex items-center gap-2 shrink-0 self-start sm:self-center">
        <a href="{{ route('pengasuh.dashboard') }}" class="shrink-0">
            <x-ui.button variant="secondary" size="sm" class="whitespace-nowrap">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Dashboard
            </x-ui.button>
        </a>

        @if($totalBelumDatang > 0 && $selectedDate->isToday())
            <x-ui.button variant="primary" size="sm" onclick="openModal('modal-bulk-checkin')" class="whitespace-nowrap shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                Check-in Serentak ({{ $totalBelumDatang }})
            </x-ui.button>
        @endif
    </div>
</div>

{{-- Flash Notifications --}}
@if(session('success'))
    <x-ui.alert type="success" dismissible="true">
        {{ session('success') }}
    </x-ui.alert>
@endif
