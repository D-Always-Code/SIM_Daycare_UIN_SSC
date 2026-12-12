@extends('layouts.orangtua')

@section('title', 'Anak Saya & Penjemput Resmi — Daycare UIN SSC')
@section('page-title', 'Profil Anak Saya')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- Header Halaman & Flash Notifications --}}
    @include('orangtua.anak.partials.header')

    {{-- 4 Stat Metric Cards Ringkasan Profil --}}
    @include('orangtua.anak.partials.stats')

    {{-- Daftar Kartu Profil Anak --}}
    @if($anaks->isEmpty())
        <x-ui.card>
            <x-ui.empty-state
                title="Belum Ada Anak Terdaftar"
                description="Anda belum mendaftarkan ananda ke Daycare UIN SSC. Silakan lakukan pendaftaran ananda terlebih dahulu."
            />
        </x-ui.card>
    @else
        <div class="space-y-6">
            @foreach($anaks as $anak)
                @include('orangtua.anak.partials.card-anak', ['anak' => $anak])
            @endforeach
        </div>
    @endif

</div>

{{-- Modals Tambah/Edit Penjemput & Biodata Anak --}}
@include('orangtua.anak.partials.modals')
@endsection

@push('scripts')
    @include('orangtua.anak.partials.scripts')
@endpush
