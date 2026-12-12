@extends('layouts.pengasuh')

@section('title', 'Kondisi & Kesehatan Anak — Daycare UIN SSC')
@section('page-title', 'Kondisi Anak')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- Header Halaman & Flash Notifications / Alert Banner --}}
    @include('pengasuh.kondisi.partials.header')

    {{-- 4 Stat Metric Cards Pemantauan Kondisi --}}
    @include('pengasuh.kondisi.partials.stats')

    {{-- Banner Skrining Kondisi Serentak --}}
    @include('pengasuh.kondisi.partials.banner-serentak')

    {{-- Toolbar Filter & Pencarian Kondisi Kesehatan --}}
    @include('pengasuh.kondisi.partials.toolbar')

    {{-- Grid Card Pemantauan Kondisi & Kesehatan Anak Binaan (Maksimal 2 Kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($anakPaginated as $index => $anak)
            @include('pengasuh.kondisi.partials.card-anak', ['anak' => $anak])
        @empty
            <div class="col-span-full">
                <x-ui.card :padding="true">
                    <x-ui.empty-state
                        title="Belum Ada Catatan Kondisi & Kesehatan Hari Ini"
                        description="Belum ada pemantauan suhu tubuh, mood, atau kondisi fisik ananda yang dicatat untuk tanggal ini."
                    >
                        <x-slot:icon>
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </x-slot:icon>
                    </x-ui.empty-state>
                </x-ui.card>
            </div>
        @endforelse
    </div>

    {{-- Footer Info Data & Paginasi Anak Binaan --}}
    <div class="p-3 sm:p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-center sm:text-left"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        
        {{-- Kiri: Info Tanggal & Hitungan Data --}}
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 text-xs" style="color: var(--text-secondary);">
            <div class="inline-flex items-center justify-center sm:justify-start gap-1.5 font-medium">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Pemantauan Kesehatan: <strong>{{ $selectedDate->translatedFormat('d M Y') }}</strong></span>
            </div>
            <span class="hidden sm:inline" style="color: var(--text-muted);">•</span>
            <span class="text-[11px] sm:text-xs">
                Menampilkan <strong>{{ $anakPaginated->firstItem() ?? 0 }} - {{ $anakPaginated->lastItem() ?? 0 }}</strong> dari <strong>{{ $anakPaginated->total() }}</strong> anak
            </span>
        </div>

        {{-- Kanan: Komponen Paginasi --}}
        <div class="flex justify-center sm:justify-end shrink-0">
            <x-ui.pagination
                :current="$anakPaginated->currentPage()"
                :total="$anakPaginated->lastPage()"
                :prevUrl="$anakPaginated->previousPageUrl()"
                :nextUrl="$anakPaginated->nextPageUrl()"
            />
        </div>
    </div>

</div>

{{-- Modals Kondisi & Kesehatan --}}
@include('pengasuh.kondisi.partials.modals')
@endsection

@push('scripts')
    @include('pengasuh.kondisi.partials.scripts')
@endpush
