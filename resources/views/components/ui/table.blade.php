@props([
    'title' => null,
    'subtitle' => null,
    'striped' => false,
])

@php
    $hasHeaderCard = !empty($title) || isset($actions) || isset($badge);
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl border transition-all duration-150 overflow-hidden shadow-xs']) }}
     style="background-color: var(--bg-surface); border-color: var(--border-color);">

    {{-- Header Tabel / Toolbar (Opsional) --}}
    @if ($hasHeaderCard)
        <div class="p-3.5 sm:px-4 border-b flex flex-col xl:flex-row xl:items-center justify-between gap-3"
             style="border-color: var(--border-color);">
            {{-- Bagian Kiri: Judul, Subtitle & Badge (hanya render jika ada isinya) --}}
            @if ($title || isset($badge) || $subtitle)
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 shrink-0">
                    <div class="flex items-center gap-2">
                        @if ($title)
                            <h3 class="text-sm font-bold tracking-tight" style="color: var(--text-primary);">
                                {{ $title }}
                            </h3>
                        @endif

                        @if (isset($badge))
                            <div class="flex items-center gap-1.5">
                                {{ $badge }}
                            </div>
                        @endif
                    </div>

                    @if ($subtitle)
                        @if ($title)
                            <span class="text-xs hidden sm:inline" style="color: var(--text-muted);">•</span>
                        @endif
                        <p class="text-xs" style="color: var(--text-secondary);">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>
            @endif

            {{-- Bagian Kanan: Actions / Fitur Search & Filter --}}
            @if (isset($actions))
                <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap w-full {{ (!$title && !isset($badge) && !$subtitle) ? 'justify-between' : '' }}">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif

    {{-- Kontainer Tabel --}}
    <div class="overflow-x-auto w-full">
        <table class="w-full text-left text-xs border-collapse">
            @if (isset($header))
                <thead>
                    <tr class="border-b text-xs font-semibold transition-colors" 
                        style="border-color: var(--border-color); background-color: var(--bg-app); color: var(--text-secondary);">
                        {{ $header }}
                    </tr>
                </thead>
            @endif

            <tbody class="divide-y {{ $striped ? '[&>tr:nth-child(even)]:bg-black/[0.02] dark:[&>tr:nth-child(even)]:bg-white/[0.02]' : '' }}" style="border-color: var(--border-color);">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    {{-- Footer Tabel / Pagination (Opsional) --}}
    @if (isset($footer))
        <div class="px-4 py-3 border-t flex flex-col sm:flex-row sm:items-center justify-between gap-3"
             style="background-color: var(--bg-app); border-color: var(--border-color);">
            {{ $footer }}
        </div>
    @endif
</div>

