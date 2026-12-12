@extends('layouts.pengasuh')

@section('title', 'Pemantauan Tidur Siang — Daycare UIN SSC')
@section('page-title', 'Pemantauan Tidur Siang')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- 1. Header Halaman Pemantauan Tidur Siang --}}
    @include('pengasuh.tidur.partials.header')

    {{-- 2. 4 Kartu Metrik Pemantauan Tidur Siang --}}
    @include('pengasuh.tidur.partials.stats')

    {{-- 3. Banner Aksi Cepat Serentak (Mulai Tidur & Bangun Serentak) --}}
    @include('pengasuh.tidur.partials.banner-serentak')

    {{-- 4. Toolbar Filter & Pencarian Tidur Siang --}}
    @include('pengasuh.tidur.partials.toolbar')

    {{-- 4. Grid Card Pemantauan Tidur Siang Anak Binaan (Maksimal 2 Kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($anakPaginated as $anak)
            @include('pengasuh.tidur.partials.card-anak', ['anak' => $anak])
        @empty
            <div class="col-span-full">
                <x-ui.card :padding="true">
                    <x-ui.empty-state
                        title="Belum Ada Catatan Tidur Siang Hari Ini"
                        description="Belum ada jadwal waktu istirahat atau tidur siang ananda yang dicatat untuk tanggal ini."
                    >
                        <x-slot:icon>
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                        </x-slot:icon>
                    </x-ui.empty-state>
                </x-ui.card>
            </div>
        @endforelse
    </div>

    {{-- 5. Footer Info Data & Paginasi Anak Binaan --}}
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

{{-- Modals --}}
@include('pengasuh.tidur.partials.modals')

@endsection

@push('scripts')
    @include('pengasuh.tidur.partials.scripts')
@endpush
