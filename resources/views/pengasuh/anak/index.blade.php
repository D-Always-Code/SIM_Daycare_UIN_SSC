@extends('layouts.pengasuh')

@section('title', 'Anak Tanggung Jawab — Daycare UIN SSC')
@section('page-title', 'Anak Tanggung Jawab')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- Header Halaman Profil Anak Binaan --}}
    @include('pengasuh.anak.partials.header')

    {{-- 4 Stat Metric Cards Binaan --}}
    @include('pengasuh.anak.partials.stats')

    {{-- Toolbar Filter & Pencarian Anak Binaan --}}
    @include('pengasuh.anak.partials.toolbar')

    {{-- Grid Kartu Profil Anak Binaan (Maksimal 2 Kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($anakList as $anak)
            @include('pengasuh.anak.partials.card-anak', ['anak' => $anak])
        @empty
            <div class="col-span-full">
                <x-ui.card>
                    <x-ui.empty-state
                        title="Belum Ada Anak Binaan"
                        description="Saat ini Anda belum memiliki anak binaan yang ditugaskan ke kelompok asuhan Anda, atau ananda yang dicari belum terdaftar."
                    >
                        <x-slot:icon>
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </x-slot:icon>
                    </x-ui.empty-state>
                </x-ui.card>
            </div>
        @endforelse
    </div>

    @if($anakList->hasPages())
        <div class="mt-4">
            {{ $anakList->links('components.ui.pagination') }}
        </div>
    @endif

</div>

{{-- Modals Detail Profil Lengkap & Catatan Medis --}}
@include('pengasuh.anak.partials.modals')
@endsection

@push('scripts')
    @include('pengasuh.anak.partials.scripts')
@endpush
