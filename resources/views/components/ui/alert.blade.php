@props([
    'type' => 'info', // success, warning, danger, info
    'title' => null,
    'dismissible' => false,
])

@php
    $baseStyles = 'p-4 rounded-lg border text-sm flex gap-3 transition-all duration-150 relative';

    $typeStyles = match($type) {
        'success' => 'bg-[#E8F5EE] border-[#2E7D5B]/30 text-[#2E7D5B]',
        'warning' => 'bg-[#FEF6E7] border-[#D99A2B]/30 text-[#9E6E1A]',
        'danger'  => 'bg-[#FDE8E8] border-[#D64545]/30 text-[#D64545]',
        default   => 'bg-[#EBF3FB] border-[#3978B7]/30 text-[#3978B7]',
    };

    $iconColor = match($type) {
        'success' => 'text-[#2E7D5B]',
        'warning' => 'text-[#D99A2B]',
        'danger'  => 'text-[#D64545]',
        default   => 'text-[#3978B7]',
    };
@endphp

<div x-data="{ open: true }"
     x-show="open"
     {{ $attributes->merge(['class' => "{$baseStyles} {$typeStyles}"]) }}
     role="alert">

    {{-- Icon based on type --}}
    <div class="shrink-0 mt-0.5 {{ $iconColor }}">
        @if($type === 'success')
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        @elseif($type === 'warning')
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        @elseif($type === 'danger')
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        @else
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        @endif
    </div>

    {{-- Content --}}
    <div class="flex-1 pr-6">
        @if($title)
            <h4 class="font-semibold text-sm mb-0.5">{{ $title }}</h4>
        @endif
        <div class="leading-relaxed">
            {{ $slot }}
        </div>
    </div>

    {{-- Dismiss Button --}}
    @if($dismissible)
        <button type="button"
                onclick="this.closest('[role=\'alert\']').remove()"
                class="absolute top-3.5 right-3.5 p-1 rounded-md opacity-70 hover:opacity-100 transition-opacity">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    @endif
</div>
