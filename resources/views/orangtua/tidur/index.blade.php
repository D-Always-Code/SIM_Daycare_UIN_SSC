@extends('layouts.orangtua')

@section('title', 'Pemantauan Tidur Siang Ananda — Daycare UIN SSC')
@section('page-title', 'Tidur Siang Ananda')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- 1. Header Halaman Pemantauan Tidur Siang --}}
    @include('orangtua.tidur.partials.header')

    {{-- 2. 4 Kartu Metrik Pemantauan Tidur Siang --}}
    @include('orangtua.tidur.partials.stats')

    {{-- 3. Toolbar Filter & Pencarian Tidur Siang --}}
    @include('orangtua.tidur.partials.toolbar')

    {{-- 4. Grid Card Pemantauan Tidur Siang Ananda (Maksimal 2 Kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($anakPaginated as $anak)
            @include('orangtua.tidur.partials.card-anak', ['anak' => $anak])
        @empty
            <div class="col-span-full">
                <x-ui.card :padding="true">
                    <x-ui.empty-state
                        title="Belum Ada Data Ananda"
                        description="Tidak ditemukan ananda yang terdaftar atau cocok dengan pencarian dan filter status."
                    />
                </x-ui.card>
            </div>
        @endforelse
    </div>

    {{-- 5. Footer Info Data & Paginasi Ananda --}}
    <div class="p-3 sm:p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-center sm:text-left"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 text-xs" style="color: var(--text-secondary);">
            <div class="inline-flex items-center justify-center sm:justify-start gap-1.5 font-medium">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Pemantauan Tidur: <strong>{{ $selectedDate->translatedFormat('d M Y') }}</strong></span>
            </div>
            <span class="hidden sm:inline" style="color: var(--text-muted);">•</span>
            <span class="text-[11px] sm:text-xs">
                Menampilkan <strong>{{ $anakPaginated->firstItem() ?? 0 }} - {{ $anakPaginated->lastItem() ?? 0 }}</strong> dari <strong>{{ $anakPaginated->total() }}</strong> anak
            </span>
        </div>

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
@endsection
