@extends('layouts.orangtua')

@section('title', 'Aktivitas & Jurnal Harian Ananda — Daycare UIN SSC')
@section('page-title', 'Aktivitas Ananda')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- Header Halaman & Flash Notifications --}}
    @include('orangtua.aktivitas.partials.header')

    {{-- 4 Stat Metric Cards --}}
    @include('orangtua.aktivitas.partials.stats')

    {{-- Banner Topik & Jadwal Pembelajaran Hari Ini --}}
    @include('orangtua.aktivitas.partials.banner-pembelajaran')

    {{-- Tracker Target 2 Foto Dokumentasi Per Ananda --}}
    @include('orangtua.aktivitas.partials.tracker-foto')

    {{-- Toolbar Filter & Navigasi Tanggal --}}
    @include('orangtua.aktivitas.partials.toolbar')

    {{-- Grid Card Per Anak — 1 Card = 1 Anak Dengan Timeline Vertikal (Maksimal 2 Kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($paginatedAnakCards as $anak)
            @include('orangtua.aktivitas.partials.card-anak', ['anak' => $anak])
        @empty
            <div class="col-span-full">
                <x-ui.card :padding="true">
                    <x-ui.empty-state
                        title="Belum Ada Data Ananda"
                        description="Tidak ada ananda yang terdaftar atau cocok dengan pencarian."
                    />
                </x-ui.card>
            </div>
        @endforelse
    </div>

    {{-- Footer Info Data & Paginasi --}}
    <div class="p-3 sm:p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-center sm:text-left"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">

        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 text-xs" style="color: var(--text-secondary);">
            <div class="inline-flex items-center justify-center sm:justify-start gap-1.5 font-medium">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Aktivitas: <strong>{{ $selectedDate->translatedFormat('d M Y') }}</strong></span>
            </div>
            <span class="hidden sm:inline" style="color: var(--text-muted);">•</span>
            <span class="text-[11px] sm:text-xs">
                Menampilkan <strong>{{ $paginatedAnakCards->firstItem() ?? 0 }} - {{ $paginatedAnakCards->lastItem() ?? 0 }}</strong> dari <strong>{{ $paginatedAnakCards->total() }}</strong> ananda
            </span>
        </div>

        <div class="flex justify-center sm:justify-end shrink-0">
            <x-ui.pagination
                :current="$paginatedAnakCards->currentPage()"
                :total="$paginatedAnakCards->lastPage()"
                :prevUrl="$paginatedAnakCards->previousPageUrl()"
                :nextUrl="$paginatedAnakCards->nextPageUrl()"
            />
        </div>
    </div>
</div>

{{-- Modal Detail Aktivitas --}}
@include('orangtua.aktivitas.partials.modals')
@endsection

@push('scripts')
    @include('orangtua.aktivitas.partials.scripts')
@endpush
