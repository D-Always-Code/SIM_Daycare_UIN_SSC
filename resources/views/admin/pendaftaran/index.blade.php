@extends('layouts.app')

@section('title', 'Verifikasi Pendaftaran Masuk — Daycare UIN SSC')
@section('page-title', 'Verifikasi Pendaftaran')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    @include('admin.pendaftaran.partials.header')

    @include('admin.pendaftaran.partials.tabs')

    @include('admin.pendaftaran.partials.toolbar')

    {{-- Grid Kartu Pendaftaran Masuk (Maksimal 2 Kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($pendaftarans as $index => $item)
            @include('admin.pendaftaran.partials.card-pendaftaran', ['item' => $item, 'index' => $index])
        @empty
            <div class="col-span-full py-12 text-center p-8 rounded-2xl border" style="background-color: var(--bg-surface); border-color: var(--border-color);">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-950/40 text-amber-500 mx-auto flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <p class="text-sm font-semibold" style="color: var(--text-primary);">Tidak ada pengajuan pendaftaran pada filter ini</p>
                <p class="text-xs mt-1" style="color: var(--text-secondary);">Semua berkas pada status ini telah selesai diproses atau belum ada pendaftaran baru.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination & Count Toolbar --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 p-3 rounded-xl border" style="background-color: var(--bg-surface); border-color: var(--border-color);">
        <span class="text-xs font-medium" style="color: var(--text-secondary);">
            Menampilkan
            <span class="font-semibold" style="color: var(--text-primary);">{{ $pendaftarans->firstItem() ?? 0 }} - {{ $pendaftarans->lastItem() ?? 0 }}</span>
            dari
            <span class="font-semibold" style="color: var(--text-primary);">{{ $pendaftarans->total() }}</span>
            total berkas pendaftaran
        </span>

        {{ $pendaftarans->links('components.ui.pagination') }}
    </div>
</div>

@include('admin.pendaftaran.partials.modals')

@include('admin.pendaftaran.partials.scripts')
@endsection
