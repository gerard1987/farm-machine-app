@props(['text' => null])

<div {{ $attributes->class('group/tooltip relative') }}>
    {{ $slot }}

    @if (filled($text))
        <p
            role="tooltip"
            class="pointer-events-none invisible absolute bottom-full left-1/2 z-20 mb-2 w-56 max-w-[80vw] -translate-x-1/2 rounded-md bg-text px-3 py-2 text-center text-xs text-background-light opacity-0 shadow-lg transition group-hover/tooltip:visible group-hover/tooltip:opacity-100 group-focus-within/tooltip:visible group-focus-within/tooltip:opacity-100"
        >
            {{ $text }}
        </p>
    @endif
</div>
