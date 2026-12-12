{{-- Header Halaman Kelompok & Ploting Pengasuh --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
     style="border-color: var(--border-color);">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                Manajemen Kelompok Usia & Ploting Pengasuh
            </h1>
            <x-ui.badge variant="primary">{{ $totalKelompok }} Kelompok Aktif</x-ui.badge>
        </div>
        <p class="text-xs mt-1" style="color: var(--text-secondary);">
            Atur penugasan multi-pengasuh, pilih koordinator secara mandiri, dan kelola ploting anak asuh.
        </p>
    </div>

    <div class="flex items-center gap-2">
        <a href="{{ route('admin.dashboard') }}">
            <x-ui.button variant="secondary" size="sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Dashboard</span>
            </x-ui.button>
        </a>
        <x-ui.button variant="primary" size="sm" onclick="openCreateKelompokModal()">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Kelompok Baru</span>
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

{{-- Peringatan Anak Belum Memiliki Kelompok --}}
@if($anakTanpaKelompok->count() > 0)
    <div class="p-3.5 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-[#FEF6E7] border-[#D99A2B]/30 text-[#9E6E1A]">
        <div class="flex items-center gap-2.5">
            <svg class="w-5 h-5 shrink-0 text-[#D99A2B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
                <h4 class="font-semibold text-xs text-[#9E6E1A]">Ada {{ $anakTanpaKelompok->count() }} Anak Aktif Belum Diplot ke Kelompok</h4>
                <p class="text-[11px] text-[#9E6E1A]/80 mt-0.5">
                    {{ $anakTanpaKelompok->pluck('nama_lengkap')->join(', ') }}
                </p>
            </div>
        </div>
        <x-ui.button variant="secondary" size="sm" onclick="openModalPindahAnak('{{ $anakTanpaKelompok->first()->id }}', null, '{{ addslashes($anakTanpaKelompok->first()->nama_lengkap) }}', null)">
            Ploting Sekarang
        </x-ui.button>
    </div>
@endif
