@props([
    'title',
    'value',
    'subtitle' => null,
    'trend' => null,     // text trend like '+12%'
    'trendUp' => true,   // boolean for green / red
    'icon' => null,
])

<div {{ $attributes->merge(['class' => 'p-4 rounded-xl border transition-all duration-150 shadow-xs']) }}
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-medium" style="color: var(--text-secondary);">
            {{ $title }}
        </span>
        @if(isset($icon))
            <span class="p-1.5 rounded-lg shrink-0" style="background-color: var(--menu-active-bg); color: var(--primary);">
                {{ $icon }}
            </span>
        @endif
    </div>

    <div class="text-2xl font-bold tracking-tight" style="color: var(--text-primary);">
        {{ $value }}
    </div>

    @if($subtitle || $trend)
        <div class="mt-1 flex items-center gap-1.5 text-[11px]">
            @if($trend)
                <span class="font-semibold {{ $trendUp ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                    {{ $trendUp ? '↑' : '↓' }} {{ $trend }}
                </span>
            @endif
            @if($subtitle)
                <span style="color: var(--text-muted);">
                    {{ $subtitle }}
                </span>
            @endif
        </div>
    @endif
</div>
