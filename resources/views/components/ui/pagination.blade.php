@props([
    'current' => 1,
    'total' => 1,
    'prevUrl' => null,
    'nextUrl' => null,
])

<div {{ $attributes->merge(['class' => 'flex items-center gap-1.5']) }}>
    {{-- Prev Button --}}
    @if($current > 1)
        <a href="{{ $prevUrl ?? request()->fullUrlWithQuery(['page' => $current - 1]) }}" 
           class="w-7 h-7 rounded-lg border flex items-center justify-center text-xs transition-colors hover:bg-slate-100 dark:hover:bg-slate-800" 
           style="border-color: var(--border-color); color: var(--text-primary);" 
           title="Halaman Sebelumnya">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
    @else
        <button type="button" 
                class="w-7 h-7 rounded-lg border flex items-center justify-center text-xs opacity-40 cursor-not-allowed" 
                style="border-color: var(--border-color); color: var(--text-muted);" 
                disabled 
                title="Halaman Sebelumnya">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
    @endif

    {{-- Page Number Buttons --}}
    @for($page = 1; $page <= max(1, $total); $page++)
        @if($page == $current)
            <span class="px-2.5 py-1 text-xs font-semibold rounded-md text-white shadow-xs"
                  style="background-color: var(--primary);">
                {{ $page }}
            </span>
        @else
            <a href="{{ request()->fullUrlWithQuery(['page' => $page]) }}" 
               class="px-2.5 py-1 text-xs font-medium rounded-md border hover:bg-black/5 dark:hover:bg-white/5 transition-colors" 
               style="border-color: var(--border-color); color: var(--text-secondary);">
                {{ $page }}
            </a>
        @endif
    @endfor

    {{-- Next Button --}}
    @if($current < $total)
        <a href="{{ $nextUrl ?? request()->fullUrlWithQuery(['page' => $current + 1]) }}" 
           class="w-7 h-7 rounded-lg border flex items-center justify-center text-xs transition-colors hover:bg-slate-100 dark:hover:bg-slate-800" 
           style="border-color: var(--border-color); color: var(--text-primary);" 
           title="Halaman Selanjutnya">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    @else
        <button type="button" 
                class="w-7 h-7 rounded-lg border flex items-center justify-center text-xs opacity-40 cursor-not-allowed" 
                style="border-color: var(--border-color); color: var(--text-muted);" 
                disabled 
                title="Halaman Selanjutnya">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    @endif
</div>
