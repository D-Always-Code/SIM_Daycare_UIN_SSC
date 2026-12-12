@extends('layouts.pengasuh')

@section('title', 'Aktivitas & Dokumentasi Foto — Daycare UIN SSC')
@section('page-title', 'Aktivitas & Foto Anak')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- Header Halaman & Flash Notifications --}}
    @include('pengasuh.aktivitas.partials.header')

    {{-- 4 Stat Metric Cards --}}
    @include('pengasuh.aktivitas.partials.stats')

    {{-- Banner Jadwal & Topik Pembelajaran dari Admin + Aksi Serentak --}}
    @include('pengasuh.aktivitas.partials.banner-pembelajaran')

    {{-- Tracker Target 2 Foto Dokumentasi Per Anak --}}
    @include('pengasuh.aktivitas.partials.tracker-foto')

    {{-- Toolbar Filter & Pencarian Aktivitas --}}
    @include('pengasuh.aktivitas.partials.toolbar')

    {{-- Grid Card Per Anak — 1 Card = 1 Anak Dengan Timeline Vertikal (Maksimal 2 Kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($paginatedAnakCards as $anak)
            @include('pengasuh.aktivitas.partials.card-anak', ['anak' => $anak])
        @empty
            <div class="col-span-full">
                <x-ui.card :padding="true">
                    <x-ui.empty-state
                        title="Belum Ada Log Aktivitas Hari Ini"
                        description="Belum ada catatan kegiatan bermain, belajar, atau stimulasi ananda yang dicatat untuk tanggal ini."
                    >
                        <x-slot:icon>
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </x-slot:icon>
                    </x-ui.empty-state>
                </x-ui.card>
            </div>
        @endforelse
    </div>

    {{-- Footer Info Data & Paginasi Kartu Anak --}}
    <div class="p-3 sm:p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-center sm:text-left"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">

        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 text-xs" style="color: var(--text-secondary);">
            <div class="inline-flex items-center justify-center sm:justify-start gap-1.5 font-medium">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Aktivitas: <strong>{{ $selectedDate->translatedFormat('d M Y') }}</strong></span>
            </div>
            <span class="hidden sm:inline" style="color: var(--text-muted);">&bull;</span>
            <span class="text-[11px] sm:text-xs">
                Menampilkan <strong>{{ $paginatedAnakCards->firstItem() ?? 0 }} - {{ $paginatedAnakCards->lastItem() ?? 0 }}</strong> dari <strong>{{ $paginatedAnakCards->total() }}</strong> anak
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

{{-- Modals Aktivitas --}}
@include('pengasuh.aktivitas.partials.modals')
@endsection

@push('scripts')
    @include('pengasuh.aktivitas.partials.scripts')
@endpush
