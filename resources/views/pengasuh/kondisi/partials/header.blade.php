{{-- Header Halaman Kondisi Anak --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                Pemantauan Kondisi & Kesehatan Anak
            </h1>
            <x-ui.badge variant="primary">
                {{ $kelompok ? $kelompok->nama_kelompok : 'Semua Binaan' }}
            </x-ui.badge>
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Pencatatan status fisik (Sehat, Kurang Sehat, Demam, Batuk, Rewel), cek suhu berkala, dan penanganan darurat sesuai PRD.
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

        <x-ui.button variant="primary" size="sm" onclick="openCatatKondisiModal()">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            + Catat Kondisi / Cek Suhu
        </x-ui.button>
    </div>
</div>

{{-- Flash Notifications --}}
@if(session('success'))
    <x-ui.alert type="success" dismissible="true">
        {{ session('success') }}
    </x-ui.alert>
@endif

@if(isset($errors) && $errors->any())
    <x-ui.alert type="danger" dismissible="true">
        <p class="font-bold">Gagal menyimpan data:</p>
        <ul class="list-disc list-inside mt-1 space-y-0.5 text-xs">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-ui.alert>
@endif

{{-- BANNER ALERT DARURAT JIKA ADA ANAK PERLU DIJEMPUT --}}
@if($anakPerluDijemput > 0 && $selectedDate->isToday())
    <div class="p-4 rounded-xl border border-rose-300 dark:border-rose-900/60 bg-rose-50 dark:bg-rose-950/40 flex items-start gap-3">
        <div class="w-8 h-8 rounded-full bg-rose-500 text-white flex items-center justify-center shrink-0 font-bold text-sm">
            ⚠️
        </div>
        <div class="flex-1">
            <h3 class="text-xs sm:text-sm font-bold text-rose-800 dark:text-rose-300">
                Peringatan Tanggap Darurat: {{ $anakPerluDijemput }} Anak Memerlukan Penjemputan Cepat
            </h3>
            <p class="text-xs text-rose-700 dark:text-rose-400 mt-0.5">
                Anak mengalami kondisi sakit/demam tinggi yang memerlukan istirahat di rumah. Pastikan orang tua anak telah dihubungi via telepon atau WhatsApp.
            </p>
        </div>
    </div>
@endif
