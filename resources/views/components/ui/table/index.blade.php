@props([
    'striped' => false,
])

<div {{ $attributes->merge(['class' => 'overflow-x-auto w-full']) }}>
    <table class="w-full text-left text-xs border-collapse">
        @if (isset($header))
            <thead>
                <tr class="border-b text-[11px] font-bold tracking-wider uppercase text-slate-700 dark:text-slate-200" 
                    style="border-color: var(--border-color); background-color: var(--bg-app);">
                    {{ $header }}
                </tr>
            </thead>
        @endif

        <tbody class="divide-y {{ $striped ? '[&>tr:nth-child(even)]:bg-black/[0.02] dark:[&>tr:nth-child(even)]:bg-white/[0.02]' : '' }}" style="border-color: var(--border-color);">
            {{ $slot }}
        </tbody>

        @if (isset($footer))
            <tfoot>
                {{ $footer }}
            </tfoot>
        @endif
    </table>
</div>
