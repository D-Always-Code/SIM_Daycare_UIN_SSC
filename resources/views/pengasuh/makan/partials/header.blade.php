{{-- Header Halaman Pemantauan Makan --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                Pemantauan & Riwayat Makan Anak
            </h1>
            <x-ui.badge variant="primary">
                {{ $kelompok ? $kelompok->nama_kelompok : 'Semua Binaan' }}
            </x-ui.badge>
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Pantau riwayat 3 sesi makan harian (Pagi, Siang, Sore) seluruh anak binaan. Gunakan <strong>Terapkan Serentak</strong> dari banner menu di bawah.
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
