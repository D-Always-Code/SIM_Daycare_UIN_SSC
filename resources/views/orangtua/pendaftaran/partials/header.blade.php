{{-- Header Halaman Pendaftaran Calon Anak Baru --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight" style="color: var(--text-primary);">
                Pendaftaran Calon Anak Baru
            </h1>
            <x-ui.badge variant="primary">{{ $totalSemua }} Pengajuan</x-ui.badge>
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Daftarkan ananda ke Daycare, pilih paket layanan, dan pantau status verifikasi berkas oleh admin secara real-time.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
        {{-- Tombol Buka Modal Pendaftaran --}}
        <x-ui.button
            variant="primary"
            size="sm"
            id="btn-tambah-pendaftaran"
            onclick="openTambahPendaftaranModal()"
        >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Daftarkan Calon Anak</span>
        </x-ui.button>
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

@if($errors->any())
    <x-ui.alert type="danger" dismissible="true" title="Terdapat Kesalahan Pengisian Formulir">
        <ul class="list-disc pl-4 space-y-0.5 text-xs">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-ui.alert>
@endif
