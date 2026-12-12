@props([
    'align' => 'left', // 'left' | 'center' | 'right'
    'width' => null,
])

@php
    $alignClasses = [
        'left' => 'text-left',
        'center' => 'text-center',
        'right' => 'text-right',
    ][$align] ?? 'text-left';
    
    $widthClass = $width ? $width : '';
@endphp

<th {{ $attributes->merge(['class' => "py-3 px-4 sm:px-5 font-semibold text-xs whitespace-nowrap {$alignClasses} {$widthClass}"]) }}
    style="color: var(--text-secondary);">
    {{ $slot }}
</th>
