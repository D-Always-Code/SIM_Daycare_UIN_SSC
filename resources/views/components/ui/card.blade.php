@props([
    'title' => null,
    'subtitle' => null,
    'headerAction' => null,
    'footer' => null,
    'padding' => true,
])

<div {{ $attributes->merge(['class' => 'rounded-xl border transition-all duration-150 overflow-hidden shadow-xs']) }}
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    {{-- Card Header (Optional) --}}
    @if($title || $headerAction)
        <div class="px-5 py-4 border-b flex items-center justify-between gap-4"
             style="border-color: var(--border-color);">
            <div>
                @if($title)
                    <h3 class="text-base font-semibold tracking-tight" style="color: var(--text-primary);">
                        {{ $title }}
                    </h3>
                @endif
                @if($subtitle)
                    <p class="text-xs mt-0.5" style="color: var(--text-secondary);">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            @if($headerAction)
                <div class="shrink-0">
                    {{ $headerAction }}
                </div>
            @endif
        </div>
    @endif

    {{-- Card Content --}}
    <div class="{{ $padding ? 'p-5 sm:p-6' : '' }}">
        {{ $slot }}
    </div>

    {{-- Card Footer (Optional) --}}
    @if($footer)
        <div class="px-5 py-3 border-t flex items-center justify-between gap-3 flex-wrap"
             style="background-color: var(--bg-app); border-color: var(--border-color);">
            {{ $footer }}
        </div>
    @endif
</div>
