@extends('layouts.app')

@section('title', 'Jadwal & Topik Pembelajaran — Daycare UIN SSC')
@section('page-title', 'Jadwal & Topik Pembelajaran')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">
    {{-- 1. Header & Tab Utama (Jadwal Harian vs Topik Semester) --}}
    @include('admin.pembelajaran.partials.header')

    {{-- 2. Statistik Singkat --}}
    @include('admin.pembelajaran.partials.stats')

    {{-- 3. Konten Berdasarkan Tab Aktif --}}
    @if($activeTab === 'topik')
        @include('admin.pembelajaran.partials.tab-topik')
    @else
        @include('admin.pembelajaran.partials.tab-jadwal')
    @endif

    {{-- 4. Modals --}}
    @include('admin.pembelajaran.partials.modals')
</div>

@push('scripts')
    @include('admin.pembelajaran.partials.scripts')
@endpush
@endsection
