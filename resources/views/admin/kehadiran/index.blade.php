@extends('layouts.app')

@section('title', 'Rekap Presensi Kehadiran — Daycare UIN SSC')
@section('page-title', 'Kehadiran Anak')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- Header Halaman & Flash Notifications --}}
    @include('admin.kehadiran.partials.header')

    {{-- 5 Stat Metric Cards Presensi (Menggunakan komponen x-ui.stat-card) --}}
    @include('admin.kehadiran.partials.stats')

    {{-- Toolbar Filter & Navigasi Tanggal Presensi --}}
    @include('admin.kehadiran.partials.toolbar')

    {{-- Grid Card Presensi Anak (Maksimal 2 Kolom ke Samping) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($dataKehadiran as $anak)
            @include('admin.kehadiran.partials.card-anak', ['anak' => $anak])
        @empty
            <div class="col-span-full">
                <x-ui.card :padding="true">
                    <x-ui.empty-state
                        title="Tidak Ada Data Presensi Anak"
                        description="Tidak ditemukan data anak untuk filter tanggal, kelompok, atau status yang dipilih."
                    />
                </x-ui.card>
            </div>
        @endforelse
    </div>

    {{-- Footer Info Data & Paginasi --}}
    <div class="p-3 sm:p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-center sm:text-left"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        
        {{-- Kiri: Info Tanggal & Hitungan Data --}}
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 text-xs" style="color: var(--text-secondary);">
            <div class="inline-flex items-center justify-center sm:justify-start gap-1.5 font-medium">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Presensi: <strong>{{ $selectedDate->translatedFormat('d M Y') }}</strong></span>
            </div>
            <span class="hidden sm:inline" style="color: var(--text-muted);">•</span>
            <span class="text-[11px] sm:text-xs">
                Menampilkan <strong>{{ $dataKehadiran->firstItem() ?? 0 }} - {{ $dataKehadiran->lastItem() ?? 0 }}</strong> dari <strong>{{ $dataKehadiran->total() }}</strong> anak
            </span>
        </div>

        {{-- Kanan: Komponen Paginasi --}}
        <div class="flex justify-center sm:justify-end shrink-0">
            <x-ui.pagination
                :current="$dataKehadiran->currentPage()"
                :total="$dataKehadiran->lastPage()"
                :prevUrl="$dataKehadiran->previousPageUrl()"
                :nextUrl="$dataKehadiran->nextPageUrl()"
            />
        </div>
    </div>
</div>

{{-- Modal Presensi --}}
@include('admin.kehadiran.partials.modals')
@endsection

@push('scripts')
    @include('admin.kehadiran.partials.scripts')
@endpush
