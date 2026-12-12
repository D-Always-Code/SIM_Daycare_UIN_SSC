@extends('layouts.app')

@section('title', 'Perencanaan Menu Makan — Daycare UIN SSC')
@section('page-title', 'Menu Makan Harian')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">
    {{-- 1. Header & Toolbar Navigasi Tanggal --}}
    @include('admin.menu-makan.partials.header')

    {{-- 2. Ringkasan Statistik Status Menu Hari Ini --}}
    @include('admin.menu-makan.partials.stats')

    {{-- 3. Daftar Kartu Menu Makan (Max 2 Kolom) --}}
    @include('admin.menu-makan.partials.card-menu')

    {{-- 4. Modals (Tambah & Edit Menu) --}}
    @include('admin.menu-makan.partials.modals')
</div>

{{-- 5. Client Scripts --}}
@push('scripts')
    @include('admin.menu-makan.partials.scripts')
@endpush
@endsection
