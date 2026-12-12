@props([
    'title' => 'Belum Ada Data',
    'description' => 'Data untuk kategori ini belum tersedia atau belum ditambahkan.',
    'actionText' => null,
    'actionHref' => null,
    'actionClick' => null,
])

<div {{ $attributes->merge(['class' => 'w-full py-12 px-4 rounded-xl border border-dashed text-center flex flex-col items-center justify-center transition-all']) }}
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    
    {{-- Icon container --}}
    <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-3 transition-colors"
         style="background-color: var(--menu-active-bg); color: var(--primary);">
        @if(isset($icon))
            {{ $icon }}
        @else
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
        @endif
    </div>

    {{-- Title & Description --}}
    <h3 class="text-sm font-bold tracking-tight" style="color: var(--text-primary);">
        {{ $title }}
    </h3>
    <p class="text-xs mt-1 max-w-sm leading-relaxed" style="color: var(--text-secondary);">
        {{ $description }}
    </p>

    {{-- Optional Action Button --}}
    @if($actionText)
        <div class="mt-4">
            @if($actionHref)
                <x-ui.button href="{{ $actionHref }}" size="sm" variant="primary">
                    {{ $actionText }}
                </x-ui.button>
            @elseif($actionClick)
                <x-ui.button onclick="{{ $actionClick }}" size="sm" variant="primary">
                    {{ $actionText }}
                </x-ui.button>
            @endif
        </div>
    @endif
</div>
