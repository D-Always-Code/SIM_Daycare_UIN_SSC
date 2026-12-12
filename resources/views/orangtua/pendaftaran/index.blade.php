@extends('layouts.orangtua')

@section('title', 'Pendaftaran Calon Anak Baru — Daycare UIN SSC')
@section('page-title', 'Pendaftaran Anak')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- 1. Header Halaman Pendaftaran --}}
    @include('orangtua.pendaftaran.partials.header')

    {{-- 2. 4 Kartu Metrik Ringkasan Pengajuan --}}
    @include('orangtua.pendaftaran.partials.stats')

    {{-- 3. Tabs Status Pendaftaran --}}
    @include('orangtua.pendaftaran.partials.tabs')

    {{-- 4. Toolbar Pencarian & Filter --}}
    @include('orangtua.pendaftaran.partials.toolbar')

    {{-- 5. Grid Kartu Pengajuan Pendaftaran (Maksimal 2 Kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($pendaftarans as $item)
            @include('orangtua.pendaftaran.partials.card-anak', ['item' => $item])
        @empty
            <div class="col-span-full">
                <x-ui.card>
                    <x-ui.empty-state
                        title="Belum Ada Berkas Pendaftaran"
                        description="{{ $search ? 'Tidak ada pengajuan yang cocok dengan pencarian ' . $search : ($statusFilter !== 'semua' ? 'Tidak ada berkas dengan status ' . ucfirst($statusFilter) : 'Anda belum mendaftarkan calon anak baru ke Daycare UIN SSC.') }}"
                        actionText="+ Daftarkan Calon Anak Sekarang"
                        actionClick="openTambahPendaftaranModal()"
                    >
                        <x-slot:icon>
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </x-slot:icon>
                    </x-ui.empty-state>
                </x-ui.card>
            </div>
        @endforelse
    </div>

    {{-- 6. Modals (Tambah, Detail & Batalkan) --}}
    @include('orangtua.pendaftaran.partials.modals')

</div>

{{-- 7. JavaScript Logic --}}
@include('orangtua.pendaftaran.partials.scripts')
@endsection
