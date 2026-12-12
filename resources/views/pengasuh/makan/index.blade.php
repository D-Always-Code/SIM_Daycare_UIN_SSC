@extends('layouts.pengasuh')

@section('title', 'Pencatatan Makan & Snack')

@section('content')
<div class="space-y-6">

    {{-- 1. Header & Aksi Cepat --}}
    @include('pengasuh.makan.partials.header')

    {{-- 2. Ringkasan Statistik Makan Harian --}}
    @include('pengasuh.makan.partials.stats')

    {{-- 3. Banner Menu Terencana dari Admin & Aksi Serentak --}}
    @include('pengasuh.makan.partials.banner-menu')

    {{-- 4. Toolbar: Navigasi Tanggal, Filter, & Search --}}
    @include('pengasuh.makan.partials.toolbar')

    {{-- 5. Grid Riwayat Makan Per Anak (1 Card = 3 Sesi) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($anakListPaginated as $anak)
            @include('pengasuh.makan.partials.card-anak', ['anak' => $anak])
        @empty
            <div class="col-span-full">
                <x-ui.card :padding="true">
                    <x-ui.empty-state
                        title="Belum Ada Anak Binaan"
                        description="Belum ada data anak binaan yang ditugaskan kepada Anda pada periode ini."
                    >
                        <x-slot:icon>
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </x-slot:icon>
                    </x-ui.empty-state>
                </x-ui.card>
            </div>
        @endforelse
    </div>

    {{-- 6. Footer Paginasi --}}
    <div class="p-3 sm:p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-center sm:text-left"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 text-xs" style="color: var(--text-secondary);">
            <div class="inline-flex items-center justify-center sm:justify-start gap-1.5 font-medium">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Pemantauan Makan: <strong>{{ $selectedDate->translatedFormat('d M Y') }}</strong></span>
            </div>
            <span class="hidden sm:inline" style="color: var(--text-muted);">•</span>
            <span class="text-[11px] sm:text-xs">
                Menampilkan <strong>{{ $anakListPaginated->firstItem() ?? 0 }} - {{ $anakListPaginated->lastItem() ?? 0 }}</strong> dari <strong>{{ $anakListPaginated->total() }}</strong> anak
            </span>
        </div>

        <div class="flex justify-center sm:justify-end shrink-0">
            <x-ui.pagination
                :current="$anakListPaginated->currentPage()"
                :total="$anakListPaginated->lastPage()"
                :prevUrl="$anakListPaginated->previousPageUrl()"
                :nextUrl="$anakListPaginated->nextPageUrl()"
            />
        </div>
    </div>

</div>

{{-- Modals --}}
@include('pengasuh.makan.partials.modals')

@endsection

@push('scripts')
    @include('pengasuh.makan.partials.scripts')
@endpush
