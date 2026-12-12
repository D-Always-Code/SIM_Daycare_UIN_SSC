@props([
    'align' => 'left',    // 'left' | 'center' | 'right'
    'nowrap' => true,
])

@php
    $alignClasses = [
        'left' => 'text-left',
        'center' => 'text-center',
        'right' => 'text-right',
    ][$align] ?? 'text-left';

    $nowrapClass = $nowrap ? 'whitespace-nowrap' : '';
@endphp

<td {{ $attributes->merge(['class' => "py-3.5 px-4 sm:px-5 align-middle text-xs {$alignClasses} {$nowrapClass}"]) }}>
    {{ $slot }}
</td>
