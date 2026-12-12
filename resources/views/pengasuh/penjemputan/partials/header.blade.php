{{-- Header Halaman Penjemputan --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                Operasional Penjemputan & Serah Terima Anak
            </h1>
            <x-ui.badge variant="primary">
                {{ $kelompok ? $kelompok->nama_kelompok : 'Semua Binaan' }}
            </x-ui.badge>
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Pencatatan waktu kepulangan, verifikasi penjemput resmi terotorisasi, dan serah terima anak sesuai PRD (BR-11).
        </p>
    </div>

    <div class="flex items-center gap-2">
        <a href="{{ route('pengasuh.dashboard') }}">
            <x-ui.button variant="secondary" size="sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Dashboard
            </x-ui.button>
        </a>

        <x-ui.button variant="primary" size="sm" onclick="openModalCatatPenjemputan()">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            + Siapkan Antrean Penjemput
        </x-ui.button>
    </div>
</div>

{{-- Flash Notifications & Errors --}}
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

@if(isset($errors) && $errors->any())
    <x-ui.alert type="danger" dismissible="true">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-ui.alert>
@endif

@if(isset($anakDaruratList) && $anakDaruratList->isNotEmpty())
    <div class="p-4 rounded-xl border border-rose-300 dark:border-rose-900/60 bg-rose-50 dark:bg-rose-950/40 flex items-start gap-3">
        <div class="w-8 h-8 rounded-full bg-rose-500 text-white flex items-center justify-center shrink-0 font-bold text-sm">
            🚨
        </div>
        <div class="flex-1 min-w-0">
            <h3 class="text-xs sm:text-sm font-bold text-rose-800 dark:text-rose-300">
                Prioritas Penjemputan Segera ({{ $anakDaruratList->count() }} Anak Sakit)
            </h3>
            <p class="text-xs text-rose-700 dark:text-rose-400 mt-0.5">
                @foreach($anakDaruratList as $darurat)
                    <strong>{{ $darurat->nama_lengkap }}</strong> ({{ $darurat->info_kondisi_darurat }}){{ !$loop->last ? ' • ' : '' }}
                @endforeach
                — mohon segera siapkan serah terima saat orang tua/wali tiba.
            </p>
        </div>
    </div>
@endif
