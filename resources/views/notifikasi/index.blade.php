@extends($layout)

@section('title', 'Notifikasi — Daycare UIN SSC')
@section('page-title', 'Pusat Notifikasi')

@section('content')
<div class="space-y-6 page-enter max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b" style="border-color: var(--border-color);">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                    Pusat Notifikasi
                </h1>
                @if($totalBelumDibaca > 0)
                    <x-ui.badge variant="danger">{{ $totalBelumDibaca }} Belum Dibaca</x-ui.badge>
                @else
                    <x-ui.badge variant="success">Semua Terbaca</x-ui.badge>
                @endif
            </div>
            <p class="text-xs mt-1" style="color: var(--text-secondary);">
                Pembaruan penting terkait pendaftaran, kehadiran, kondisi kesehatan, dan penjemputan anak.
            </p>
        </div>

        <div class="flex items-center gap-2">
            @if($totalBelumDibaca > 0)
                <form method="POST" action="{{ route($routePrefix . '.baca-semua') }}">
                    @csrf
                    @method('PATCH')
                    <x-ui.button variant="primary" size="sm" type="submit">
                        ✓ Tandai Semua Dibaca
                    </x-ui.button>
                </form>
            @endif
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <x-ui.alert type="success" dismissible="true">
            {{ session('success') }}
        </x-ui.alert>
    @endif

    {{-- Filter Tabs --}}
    <div class="inline-flex p-1 rounded-xl border" style="background-color: var(--bg-surface); border-color: var(--border-color);">
        <a href="{{ route($routePrefix . '.index', ['filter' => 'semua']) }}"
           class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all {{ $filter !== 'belum_dibaca' ? 'bg-[var(--primary)] text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5' }}"
           style="{{ $filter === 'belum_dibaca' ? 'color: var(--text-secondary);' : '' }}">
            Semua Notifikasi
        </a>
        <a href="{{ route($routePrefix . '.index', ['filter' => 'belum_dibaca']) }}"
           class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all {{ $filter === 'belum_dibaca' ? 'bg-[var(--primary)] text-white shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5' }}"
           style="{{ $filter !== 'belum_dibaca' ? 'color: var(--text-secondary);' : '' }}">
            Belum Dibaca ({{ $totalBelumDibaca }})
        </a>
    </div>

    {{-- Daftar Notifikasi --}}
    <div class="space-y-3">
        @forelse($notifikasis as $notif)
            @php
                $isUnread = is_null($notif->dibaca_pada);
                $levelStyles = match($notif->level) {
                    'danger'  => ['icon' => '🚨', 'bg' => 'bg-rose-500/10 text-rose-600 dark:text-rose-400', 'border' => 'border-rose-300/70 dark:border-rose-800/60'],
                    'warning' => ['icon' => '⚠️', 'bg' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400', 'border' => 'border-amber-300/70 dark:border-amber-800/60'],
                    'success' => ['icon' => '✅', 'bg' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400', 'border' => 'border-emerald-300/70 dark:border-emerald-800/60'],
                    default   => ['icon' => '🔔', 'bg' => 'bg-sky-500/10 text-sky-600 dark:text-sky-400', 'border' => ''],
                };
            @endphp

            <div class="p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-all {{ $isUnread ? 'ring-1 ring-[var(--primary)]/25 ' . $levelStyles['border'] : 'opacity-80' }}"
                 style="background-color: var(--bg-surface); border-color: var(--border-color);">

                <div class="flex items-start gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-base shrink-0 {{ $levelStyles['bg'] }}">
                        {{ $levelStyles['icon'] }}
                    </div>

                    <div class="min-w-0 space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            @if($isUnread)
                                <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0" title="Belum dibaca"></span>
                            @endif
                            <h3 class="font-bold text-sm" style="color: var(--text-primary);">
                                {{ $notif->judul }}
                            </h3>
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-semibold uppercase tracking-wider bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                {{ $notif->tipe }}
                            </span>
                        </div>
                        <p class="text-xs leading-relaxed" style="color: var(--text-secondary);">
                            {{ $notif->pesan }}
                        </p>
                        <span class="text-[11px] block" style="color: var(--text-muted);">
                            {{ $notif->created_at->diffForHumans() }} &bull; {{ $notif->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-1.5 shrink-0 self-end sm:self-center">
                    <form method="POST" action="{{ route($routePrefix . '.baca', $notif->id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="px-3 py-1.5 rounded-lg border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer text-[var(--primary)]"
                            style="border-color: var(--border-color);">
                            {{ $notif->tautan ? 'Lihat' : ($isUnread ? 'Tandai Dibaca' : 'Buka') }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route($routePrefix . '.destroy', $notif->id) }}" onsubmit="return confirm('Hapus notifikasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="p-1.5 rounded-lg border hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors text-rose-500 cursor-pointer"
                            style="border-color: var(--border-color);"
                            title="Hapus Notifikasi">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <x-ui.card :padding="true">
                <x-ui.empty-state
                    title="{{ $filter === 'belum_dibaca' ? 'Tidak Ada Notifikasi Belum Dibaca' : 'Belum Ada Notifikasi' }}"
                    description="{{ $filter === 'belum_dibaca' ? 'Semua notifikasi Anda sudah dibaca.' : 'Notifikasi pendaftaran, kehadiran, penjemputan, dan kondisi kesehatan akan muncul di sini.' }}"
                >
                    <x-slot:icon>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </x-slot:icon>
                </x-ui.empty-state>
            </x-ui.card>
        @endforelse
    </div>

    {{-- Paginasi --}}
    @if($notifikasis->hasPages())
        <div class="pt-2 flex justify-end">
            <x-ui.pagination
                :current="$notifikasis->currentPage()"
                :total="$notifikasis->lastPage()"
                :prevUrl="$notifikasis->previousPageUrl()"
                :nextUrl="$notifikasis->nextPageUrl()"
            />
        </div>
    @endif

</div>
@endsection
