@props([
    'variant' => 'primary', // primary, secondary, outline, ghost, danger
    'size' => 'md',        // sm, md, lg
    'type' => 'button',
    'href' => null,
    'disabled' => false,
    'icon' => null,
])

@php
    // Base styles: 150ms transition, 8px radius, inline-flex, center alignment, accessible focus ring
    $baseStyles = 'inline-flex items-center justify-center font-semibold rounded-lg transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-offset-1 disabled:opacity-50 disabled:pointer-events-none gap-2 select-none shrink-0 cursor-pointer';

    // Sizes based on Design_System3.md (sm=32px, md=40px, lg=44px)
    $sizeStyles = match($size) {
        'sm' => 'h-8 px-3 text-xs',
        'lg' => 'h-11 px-5 text-base',
        default => 'h-10 px-4 text-sm',
    };

    // Variants based on Design_System3.md (Token-driven & Dark-ready)
    $variantStyles = match($variant) {
        'secondary' => 'border border-[var(--border-color)] bg-[var(--bg-surface)] text-[var(--text-primary)] hover:bg-black/5 dark:hover:bg-white/5 focus:ring-[var(--primary)]/30',
        'outline'   => 'border-2 border-[var(--primary)] text-[var(--primary)] bg-transparent hover:bg-[var(--primary-light)] focus:ring-[var(--primary)]/30',
        'ghost'     => 'text-[var(--text-secondary)] hover:text-[var(--primary)] hover:bg-[var(--primary-light)] bg-transparent focus:ring-[var(--primary)]/20',
        'danger'    => 'bg-[#DC2626] text-white hover:bg-[#B91C1C] focus:ring-[#DC2626]/40 shadow-xs',
        default     => 'bg-[var(--primary)] text-white hover:opacity-90 focus:ring-[var(--primary)]/40 shadow-xs',
    };

    $classes = "{$baseStyles} {$sizeStyles} {$variantStyles}";
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
