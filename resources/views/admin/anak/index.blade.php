@extends('layouts.app')

@section('title', 'Manajemen Data Anak — Daycare UIN SSC')
@section('page-title', 'Data Anak')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    @include('admin.anak.partials.header')

    @include('admin.anak.partials.stats')

    @include('admin.anak.partials.toolbar')

    {{-- Grid Kartu Anak --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($anaks as $anak)
            @include('admin.anak.partials.card-anak', ['anak' => $anak])
        @empty
            <div class="col-span-full">
                <x-ui.empty-state
                    title="Belum ada data anak terdaftar"
                    description="Belum ada profil ananda yang tercatat di sistem atau sesuai filter. Silakan tambahkan data anak baru."
                    actionText="Tambah Anak Baru"
                    actionClick="openModal('modal-create-anak')"
                >
                    <x-slot:icon>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </x-slot:icon>
                </x-ui.empty-state>
            </div>
        @endforelse
    </div>

    {{ $anaks->links('components.ui.pagination') }}
</div>

@include('admin.anak.partials.modals')

@include('admin.anak.partials.scripts')
@endsection
