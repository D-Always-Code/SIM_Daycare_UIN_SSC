@props([
    'id',
    'title' => null,
    'maxWidth' => 'md', // sm, md, lg, xl
    'footer' => null,
])

@php
    $maxWidthClass = match($maxWidth) {
        'sm' => 'sm:max-w-sm',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        default => 'sm:max-w-md',
    };
@endphp

<div id="{{ $id }}"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto"
     aria-labelledby="modal-title-{{ $id }}"
     role="dialog"
     aria-modal="true">

    {{-- Backdrop (Subtle blur & dark) --}}
    <div class="fixed inset-0 bg-[#1F2933]/40 backdrop-blur-xs transition-opacity duration-200"
         onclick="closeModal('{{ $id }}')">
    </div>

    {{-- Modal Dialog Box --}}
    <div class="relative rounded-xl border shadow-xl w-full {{ $maxWidthClass }} my-8 z-10 overflow-hidden transform transition-all duration-200"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        {{-- Header --}}
        <div class="px-5 py-4 border-b flex items-center justify-between"
             style="border-color: var(--border-color);">
            <h3 id="modal-title-{{ $id }}" class="text-base font-semibold" style="color: var(--text-primary);">
                {{ $title }}
            </h3>
            <button type="button"
                    onclick="closeModal('{{ $id }}')"
                    class="p-1 rounded-md hover:bg-black/5 dark:hover:bg-white/10 transition-colors"
                    style="color: var(--text-secondary);">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Content Body --}}
        <div class="p-5 sm:p-6 text-sm overflow-y-auto" style="color: var(--text-primary); max-height: calc(100vh - 14rem);">
            {{ $slot }}
        </div>

        {{-- Footer (Optional) --}}
        @if($footer)
            <div class="px-5 py-3.5 border-t flex items-center justify-end gap-2.5"
                 style="background-color: var(--bg-app); border-color: var(--border-color);">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
