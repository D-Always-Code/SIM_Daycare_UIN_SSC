@props([
    'title' => null,
    'subtitle' => null,
    'avatarName' => null,
    'avatarUrl' => null,
    'avatarSize' => 'md',
    'footerLeft' => null,
    'footerRight' => null,
])

<div {{ $attributes->merge(['class' => 'p-4 rounded-xl border flex flex-col justify-between transition-all duration-150 hover:shadow-xs']) }}
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    <div class="space-y-3">
        {{-- Header Kartu: Avatar, Nama, Subtitle & Tombol Aksi --}}
        <div class="flex items-start justify-between gap-2">
            <div class="flex items-center gap-3 min-w-0">
                @if(isset($avatar))
                    {{ $avatar }}
                @elseif($avatarName)
                    <x-ui.avatar :name="$avatarName" :avatar="$avatarUrl" :size="$avatarSize" />
                @endif

                <div class="min-w-0">
                    @if(isset($headerTitle))
                        {{ $headerTitle }}
                    @elseif($title)
                        <h3 class="font-bold text-sm leading-tight truncate" style="color: var(--text-primary);" title="{{ $title }}">
                            {{ $title }}
                        </h3>
                    @endif

                    @if(isset($subtitleSlot))
                        {{ $subtitleSlot }}
                    @elseif($subtitle)
                        <span class="text-[11px] block font-semibold mt-0.5 truncate text-[var(--primary)]" title="{{ $subtitle }}">
                            {{ $subtitle }}
                        </span>
                    @endif
                </div>
            </div>

            @if(isset($actions))
                <div class="flex items-center gap-1 shrink-0">
                    {{ $actions }}
                </div>
            @endif
        </div>

        {{-- Panel Informasi Tengah (Box Kontras) --}}
        @if(isset($slot) && !empty(trim($slot)))
            <div class="p-3 rounded-lg border text-xs space-y-1.5"
                 style="background-color: var(--bg-app); border-color: var(--border-color);">
                {{ $slot }}
            </div>
        @endif
    </div>

    {{-- Footer Kartu --}}
    @if(isset($footer) || $footerLeft || $footerRight)
        <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs" style="border-color: var(--border-color);">
            @if(isset($footer))
                {{ $footer }}
            @else
                <div class="text-[11px]" style="color: var(--text-muted);">
                    {!! $footerLeft !!}
                </div>
                <div class="text-[11px]">
                    {!! $footerRight !!}
                </div>
            @endif
        </div>
    @endif
</div>

