@props(['member'])

<figure {{ $attributes->class('flex flex-col items-center gap-2 text-center') }}>
    <div class="flex size-28 items-center justify-center rounded-full border border-accent bg-background-dark text-2xl font-semibold text-foreground-dark" aria-hidden="true">
        {{ mb_substr($member['name'], 0, 1) }}
    </div>
    <figcaption class="flex flex-col">
        <span class="font-medium">{{ $member['name'] }}</span>
        <span class="text-xs text-text/60">{{ $member['role'] }}</span>
    </figcaption>
</figure>
