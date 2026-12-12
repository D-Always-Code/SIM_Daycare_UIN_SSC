@extends('layouts.app')

@section('title', 'Manajemen Kelompok & Ploting Pengasuh — Daycare UIN SSC')
@section('page-title', 'Kelompok & Rasio')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    @include('admin.kelompok.partials.header')

    @include('admin.kelompok.partials.stats')

    {{-- DAFTAR KARTU KELOMPOK BERTUMPUK (STACKED) & HORIZONTAL PADA LAPTOP --}}
    <div class="space-y-6">
        @forelse($kelompoks as $kelompok)
            @include('admin.kelompok.partials.card-kelompok', ['kelompok' => $kelompok])
        @empty
            <div class="col-span-full">
                <x-ui.empty-state
                    title="Belum ada kelompok usia yang dibuat"
                    description="Belum ada kelompok kelas atau ruang belajar yang terdaftar. Buat kelompok pertama untuk mulai menugaskan pengasuh dan memplot anak."
                    actionText="Buat Kelompok Pertama"
                    actionClick="openCreateKelompokModal()"
                >
                    <x-slot:icon>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </x-slot:icon>
                </x-ui.empty-state>
            </div>
        @endforelse
    </div>

</div>

{{-- Quick Floating Notification Container --}}
<div id="quick-toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

@include('admin.kelompok.partials.modals')

@endsection

@push('scripts')
    @include('admin.kelompok.partials.scripts')
@endpush
