<article {{ $attributes->class('group flex flex-col gap-2') }}>
    <a href="{{ $href ?? '#' }}" class="flex flex-col gap-2">
        <div class="aspect-square rounded-md border border-accent bg-background-light transition group-hover:border-foreground-dark"></div>
        <h3 class="text-sm font-medium group-hover:text-foreground-dark">{{ $product['name'] }}</h3>
    </a>
    <p class="text-xs">
        <span class="font-semibold text-foreground-dark">{{ $formattedPrice() }}</span>
        <span class="text-text/60">/ {{ $product['unit'] }}</span>
    </p>
</article>
