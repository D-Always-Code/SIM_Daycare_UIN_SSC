@props([
    'variant' => 'neutral', // success, warning, danger, info, primary, neutral
    'dot' => false,
    'size' => 'md', // sm, md
])

@php
    $sizeStyles = match($size) {
        'sm' => 'px-2 py-0.5 text-[10px]',
        default => 'px-2.5 py-0.5 text-xs',
    };

    $baseStyles = "inline-flex items-center gap-1.5 font-medium rounded-md select-none {$sizeStyles}";

    // Status colors based on Design_System3.md (Semantic colors with subtle alpha backgrounds)
    $variantStyles = match($variant) {
        'success' => 'bg-[#16A34A]/10 text-[#16A34A] dark:bg-[#16A34A]/20 dark:text-[#4ADE80]',
        'warning' => 'bg-[#D97706]/10 text-[#D97706] dark:bg-[#D97706]/20 dark:text-[#FBBF24]',
        'danger'  => 'bg-[#DC2626]/10 text-[#DC2626] dark:bg-[#DC2626]/20 dark:text-[#F87171]',
        'info'    => 'bg-[#2563EB]/10 text-[#2563EB] dark:bg-[#2563EB]/20 dark:text-[#60A5FA]',
        'primary' => 'bg-[var(--menu-active-bg)] text-[var(--primary)]',
        default   => 'bg-black/5 dark:bg-white/10 text-[var(--text-secondary)] border border-[var(--border-color)]',
    };

    $dotStyles = match($variant) {
        'success' => 'bg-[#16A34A]',
        'warning' => 'bg-[#D97706]',
        'danger'  => 'bg-[#DC2626]',
        'info'    => 'bg-[#2563EB]',
        'primary' => 'bg-[var(--primary)]',
        default   => 'bg-[var(--text-muted)]',
    };
@endphp

<span {{ $attributes->merge(['class' => "{$baseStyles} {$variantStyles}"]) }}>
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $dotStyles }}"></span>
    @endif
    {{ $slot }}
</span>
