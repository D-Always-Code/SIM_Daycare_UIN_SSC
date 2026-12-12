@props([
    'type' => 'card', // card, text, table-row
    'count' => 1,
])

<div {{ $attributes->merge(['class' => 'space-y-3 animate-pulse']) }}>
    @for($i = 0; $i < $count; $i++)
        @if($type === 'card')
            <div class="p-4 rounded-xl border" style="background-color: var(--bg-surface); border-color: var(--border-color);">
                <div class="h-4 w-1/3 rounded-md mb-3" style="background-color: var(--border-color);"></div>
                <div class="h-8 w-1/2 rounded-md mb-2" style="background-color: var(--border-color);"></div>
                <div class="h-3 w-1/4 rounded-md" style="background-color: var(--border-color);"></div>
            </div>
        @elseif($type === 'table-row')
            <div class="flex items-center gap-4 py-3 px-4 border-b" style="border-color: var(--border-color);">
                <div class="w-8 h-8 rounded-full shrink-0" style="background-color: var(--border-color);"></div>
                <div class="h-4 flex-1 rounded-md" style="background-color: var(--border-color);"></div>
                <div class="h-4 w-24 rounded-md" style="background-color: var(--border-color);"></div>
                <div class="h-4 w-16 rounded-md" style="background-color: var(--border-color);"></div>
            </div>
        @else
            <div class="h-4 w-full rounded-md" style="background-color: var(--border-color);"></div>
        @endif
    @endfor
</div>
