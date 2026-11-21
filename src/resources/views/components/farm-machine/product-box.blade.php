@php
    $isLink = $isFilled() && $href !== null;
    $tag = $isLink ? 'a' : 'div';
@endphp

<{{ $tag }}
    @if ($isLink) href="{{ $href }}" @endif
    {{ $attributes->class([
        'flex aspect-[4/3] flex-col items-center justify-center gap-1 rounded-md border p-4 text-center text-sm',
        'bg-background-light' => $isFilled(),
        'transition hover:border-foreground-dark' => $isLink,
        'border-foreground-dark ring-2 ring-foreground-dark' => $isSelected,
        'border-text' => $isFilled() && ! $isSelected,
        'border-text/60 bg-accent/30 text-text/40' => ! $isFilled(),
    ]) }}
    @if ($isSelected) aria-current="true" @endif
    @unless ($isFilled()) aria-disabled="true" @endunless
>
    <span>{{ $settings['boxLabel'] }} {{ $number }}</span>
    @if ($isFilled())
        <span class="font-bold">{{ $settings['filledLabel'] }}</span>
        <span>{{ $product['name'] }} &amp; {{ $formattedPrice() }}</span>
    @else
        <span class="font-bold">{{ $settings['emptyLabel'] }}</span>
        <span>Productnaam &amp; Prijs</span>
    @endif
</{{ $tag }}>
