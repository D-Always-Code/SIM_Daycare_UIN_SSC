@props([
    'name',
    'avatar' => null,
    'size' => 'md', // sm, md, lg
])

@php
    $sizeStyles = match($size) {
        'sm' => 'w-7 h-7 text-[11px]',
        'lg' => 'w-12 h-12 text-base',
        default => 'w-9 h-9 text-xs',
    };

    // Extract initials (e.g., "Aisyah Putri" -> "AP")
    $words = explode(' ', trim($name));
    $initials = '';
    if (count($words) >= 2) {
        $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
    } else {
        $initials = strtoupper(substr($name, 0, min(2, strlen($name))));
    }
@endphp

<div {{ $attributes->merge(['class' => "rounded-full overflow-hidden flex items-center justify-center font-bold text-white shrink-0 shadow-xs select-none {$sizeStyles}"]) }}
     style="background-color: var(--primary);">
    @if($avatar)
        <img src="{{ $avatar }}"
             alt="{{ $name }}"
             class="w-full h-full object-cover rounded-[inherit]"
             onerror="this.style.display='none'; if (this.nextElementSibling) this.nextElementSibling.classList.remove('hidden');">
        <span class="hidden">{{ $initials }}</span>
    @else
        <span>{{ $initials }}</span>
    @endif
</div>
