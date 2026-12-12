{{-- Header Halaman Penjemput Resmi --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                Data Penjemput Resmi Anak
            </h1>
            <x-ui.badge variant="success" dot>{{ $totalAktif }} Terotorisasi</x-ui.badge>
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Direktori pihak keluarga dan wali yang berwenang menjemput anak daycare dikelompokkan per ananda.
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
        <x-ui.button variant="primary" size="sm" onclick="openCreatePenjemputModal()">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Penjemput
        </x-ui.button>
    </div>
</div>

{{-- Flash Notifications --}}
@if(session('success'))
    <x-ui.alert type="success" dismissible="true">
        {{ session('success') }}
    </x-ui.alert>
@endif

@if(isset($anakDaruratList) && $anakDaruratList->isNotEmpty())
    <div class="p-4 rounded-xl border border-rose-300 dark:border-rose-900/60 bg-rose-50 dark:bg-rose-950/40 flex items-start gap-3">
        <div class="w-8 h-8 rounded-full bg-rose-500 text-white flex items-center justify-center shrink-0 font-bold text-sm">
            🚨
        </div>
        <div class="flex-1 min-w-0 space-y-1">
            <h3 class="text-xs sm:text-sm font-bold text-rose-800 dark:text-rose-300">
                Peringatan Penjemputan Segera Hari Ini ({{ $anakDaruratList->count() }} Anak Sakit)
            </h3>
            <div class="text-xs text-rose-700 dark:text-rose-400 space-y-0.5">
                @foreach($anakDaruratList as $darurat)
                    @php
                        $dDetail = $darurat->detail ?? [];
                        $dKondisi = ($dDetail['kondisi'] ?? 'Sakit') . (!empty($dDetail['suhu']) && $dDetail['suhu'] !== '-' ? " ({$dDetail['suhu']})" : '');
                        $dPhone = $darurat->anak->orangtua?->no_hp ?? $darurat->anak->penjemputResmis->first()?->no_telepon;
                    @endphp
                    <div>
                        • <strong>{{ $darurat->anak->nama_lengkap }}</strong> — {{ $dKondisi }}
                        @if($dPhone)
                            (<a href="tel:{{ $dPhone }}" class="underline font-semibold">📞 {{ $dPhone }}</a>)
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
