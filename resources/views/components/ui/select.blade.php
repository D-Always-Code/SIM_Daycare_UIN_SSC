@props([
    'label' => null,
    'name' => null,
    'placeholder' => 'Pilih salah satu...',
    'helper' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'id' => null,
    'options' => [], // array of ['value' => '...', 'label' => '...'] or key => value
    'selected' => null,
])

@php
    $selectId = $id ?? ($name ?? 'select-' . uniqid());
    $hasError = !empty($error);
    $currentValue = $selected ?? old($name);
@endphp

<div class="w-full space-y-1.5">
    {{-- Label (Design_System.md Bab 13) --}}
    @if($label)
        <label for="{{ $selectId }}" class="block text-xs font-semibold" style="color: var(--text-primary);">
            {{ $label }}
            @if($required)
                <span class="text-[#DC2626] font-semibold">*</span>
            @endif
        </label>
    @endif

    {{-- Select Element --}}
    <div class="relative">
        <select
            name="{{ $name }}"
            id="{{ $selectId }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->merge([
                'class' => 'w-full h-10 pl-3.5 pr-10 text-sm rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer ' .
                ($hasError
                    ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-2 focus:ring-[#DC2626]/20'
                    : 'border-[var(--border-color)] hover:border-[var(--text-muted)] focus:border-[var(--primary)] focus:ring-2 focus:ring-[var(--primary)]/20') .
                ($disabled ? ' opacity-60 cursor-not-allowed' : '')
            ]) }}
            style="background-color: var(--bg-surface); color: var(--text-primary);"
        >
            @if($placeholder)
                <option value="" disabled {{ is_null($currentValue) || $currentValue === '' ? 'selected' : '' }}>
                    {{ $placeholder }}
                </option>
            @endif

            @if(count($options) > 0)
                @foreach($options as $val => $text)
                    @php
                        $optValue = is_array($text) ? ($text['value'] ?? $val) : $val;
                        $optLabel = is_array($text) ? ($text['label'] ?? $text['name'] ?? $val) : $text;
                        $isSelected = (string)$optValue === (string)$currentValue;
                    @endphp
                    <option value="{{ $optValue }}" {{ $isSelected ? 'selected' : '' }}>
                        {{ $optLabel }}
                    </option>
                @endforeach
            @else
                {{ $slot }}
            @endif
        </select>

        {{-- Dropdown Indicator Arrow --}}
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-[#667085]">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
        </div>
    </div>

    {{-- Error Message --}}
    @if($hasError)
        <p class="text-xs text-[#D64545] flex items-center gap-1 mt-1">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span>{{ $error }}</span>
        </p>
    @elseif($helper)
        <p class="text-xs text-[#98A2B3] mt-1">
            {{ $helper }}
        </p>
    @endif
</div>
