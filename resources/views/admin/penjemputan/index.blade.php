@extends('layouts.app')

@section('title', 'Data Penjemput Resmi — Daycare UIN SSC')
@section('page-title', 'Penjemput Resmi')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    @include('admin.penjemputan.partials.header')

    @include('admin.penjemputan.partials.stats')

    @include('admin.penjemputan.partials.toolbar')

    {{-- Grid Kartu Anak (Maksimal 2 Kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($anaks as $anak)
            @include('admin.penjemputan.partials.card-anak', ['anak' => $anak])
        @empty
            <div class="col-span-full">
                @if($allAnaksForSelect->isNotEmpty())
                    <x-ui.empty-state
                        title="Belum Ada Data Penjemput Resmi"
                        description="Belum ada penjemput resmi yang terdaftar untuk anak pada filter ini. Silakan tambahkan data penjemput baru."
                        actionText="Tambah Penjemput Baru"
                        actionClick="openCreatePenjemputModal()"
                    >
                        <x-slot:icon>
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </x-slot:icon>
                    </x-ui.empty-state>
                @else
                    <x-ui.empty-state
                        title="Belum Ada Data Anak Terdaftar"
                        description="Data penjemput resmi dikelompokkan per ananda. Silakan daftarkan data anak terlebih dahulu sebelum menambahkan penjemput resmi."
                        actionText="Tambah Data Anak"
                        actionHref="{{ route('admin.anak.index') }}"
                    >
                        <x-slot:icon>
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </x-slot:icon>
                    </x-ui.empty-state>
                @endif
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="pt-2 flex items-center justify-between">
        <span class="text-xs font-medium" style="color: var(--text-secondary);">
            Menampilkan
            <span class="font-semibold" style="color: var(--text-primary);">{{ $anaks->firstItem() ?? 0 }} - {{ $anaks->lastItem() ?? 0 }}</span>
            dari
            <span class="font-semibold" style="color: var(--text-primary);">{{ $anaks->total() }}</span>
            anak
        </span>
        {{ $anaks->links('components.ui.pagination') }}
    </div>

</div>

@include('admin.penjemputan.partials.modals')

@include('admin.penjemputan.partials.scripts')
@endsection
