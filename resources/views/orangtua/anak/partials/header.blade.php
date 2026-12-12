{{-- Header Halaman Profil Anak Saya --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight" style="color: var(--text-primary);">
                Anak Saya & Penjemput Resmi
            </h1>
            <x-ui.badge variant="primary">{{ $totalAnak }} Anak Terdaftar</x-ui.badge>
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Kelola data profil ananda, pantau kelompok kelas & pengasuh utama, serta daftarkan penjemput resmi demi keamanan kepulangan ananda.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
        @if($anaks->isNotEmpty())
            <x-ui.button variant="primary" size="sm" onclick="openTambahPenjemputModal()">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>+ Tambah Penjemput Resmi</span>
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

@if(isset($errors) && $errors->any())
    <x-ui.alert type="danger" dismissible="true">
        <ul class="list-disc pl-4 space-y-0.5 text-xs">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-ui.alert>
@endif
