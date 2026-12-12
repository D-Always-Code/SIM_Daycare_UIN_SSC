{{-- Header Halaman Manajemen Data Anak (Admin) --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                Manajemen Data Anak
            </h1>
            <x-ui.badge variant="primary">{{ $totalSemua }} Terdaftar</x-ui.badge>
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Kelola data identitas anak, penempatan kelompok usia, kontak orang tua, dan riwayat medis.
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
        <x-ui.button variant="primary" size="sm" onclick="openModal('modal-create-anak')">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Anak Baru
        </x-ui.button>
    </div>
</div>

{{-- Flash Notifications --}}
@if(session('success'))
    <x-ui.alert type="success" dismissible="true">
        {{ session('success') }}
    </x-ui.alert>
@endif

@if($errors->any())
    <x-ui.alert type="danger" dismissible="true" title="Terjadi Kesalahan">
        <ul class="list-disc list-inside space-y-0.5 text-xs">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-ui.alert>
@endif
