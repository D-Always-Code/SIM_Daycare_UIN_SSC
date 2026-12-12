@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'placeholder' => '',
    'helper' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'id' => null,
    'value' => null,
])

@php
    $inputId = $id ?? ($name ?? 'input-' . uniqid());
    $hasError = !empty($error);
@endphp

<div class="w-full space-y-1.5">
    {{-- Label --}}
    @if($label)
        <label for="{{ $inputId }}" class="block text-xs font-semibold" style="color: var(--text-primary);">
            {{ $label }}
            @if($required)
                <span class="text-[#DC2626] font-semibold">*</span>
            @endif
        </label>
    @endif

    {{-- Input Element --}}
    <div class="relative">
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $inputId }}"
            value="{{ $value ?? ($name ? old($name, '') : '') }}"
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->merge([
                'class' => 'w-full h-10 px-3.5 text-sm rounded-lg border transition-all duration-150 outline-none ' .
                ($hasError
                    ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-2 focus:ring-[#DC2626]/20'
                    : 'border-[var(--border-color)] hover:border-[var(--text-muted)] focus:border-[var(--primary)] focus:ring-2 focus:ring-[var(--primary)]/20') .
                ($disabled ? ' opacity-60 cursor-not-allowed' : '')
            ]) }}
            style="background-color: var(--bg-surface); color: var(--text-primary);"
        />
    </div>

    {{-- Error Message --}}
    @if($hasError)
        <p class="text-xs text-[#DC2626] flex items-center gap-1 mt-1">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span>{{ $error }}</span>
        </p>
    {{-- Helper Text --}}
    @elseif($helper)
        <p class="text-xs mt-1" style="color: var(--text-muted);">
            {{ $helper }}
        </p>
    @endif
</div>
