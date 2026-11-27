@props([
    'href' => '#',
    'active' => false,
    'mobile' => false,
])

@php
    $layoutClasses = $mobile
        ? 'flex min-h-11 items-center rounded-md px-3'
        : 'inline-flex items-center border-b-2 py-1';

    $stateClasses = match (true) {
        $active && $mobile => 'bg-background-dark font-semibold text-foreground-dark',
        $active => 'border-foreground-dark text-foreground-dark',
        $mobile => 'hover:bg-background-dark hover:text-foreground-dark',
        default => 'border-transparent hover:border-accent hover:text-foreground-dark',
    };
@endphp

<li>
    <a
        href="{{ $href }}"
        @if ($active) aria-current="page" @endif
        {{ $attributes->class([$layoutClasses, $stateClasses]) }}
    >
        {{ $slot }}
    </a>
</li>
