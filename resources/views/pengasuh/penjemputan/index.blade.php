@extends('layouts.pengasuh')

@section('title', 'Operasional Penjemputan Anak — Daycare UIN SSC')
@section('page-title', 'Penjemputan Anak')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- 1. Header, Indikator Kelompok, dan Aksi Cepat --}}
    @include('pengasuh.penjemputan.partials.header')

    {{-- 2. Ringkasan Statistik Penjemputan Hari Ini (PRD BR-11) --}}
    @include('pengasuh.penjemputan.partials.stats')

    {{-- 3. Switcher Tab Navigasi: Operasional VS Direktori --}}
    @include('pengasuh.penjemputan.partials.tab-nav')

    {{-- 4. Konten Tab Aktif --}}
    @if($activeTab === 'operasional')
        @include('pengasuh.penjemputan.partials.tab-operasional')
    @else
        @include('pengasuh.penjemputan.partials.tab-direktori')
    @endif

</div>

{{-- Modals --}}
@include('pengasuh.penjemputan.partials.modals')

@endsection

@push('scripts')
    @include('pengasuh.penjemputan.partials.scripts')
@endpush
