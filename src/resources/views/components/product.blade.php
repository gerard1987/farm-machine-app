<x-tooltip :text="$product->description">
    <article {{ $attributes->class('group flex flex-col gap-2') }}>
        <a href="{{ $href ?? '#' }}" class="flex flex-col gap-2">
            @if ($product->image_url)
                <img
                    src="{{ $product->image_url }}"
                    alt="{{ $product->name }}"
                    class="aspect-square w-full rounded-md border border-accent bg-background-light object-cover transition group-hover:border-foreground-dark"
                    loading="lazy"
                >
            @else
                <div class="aspect-square rounded-md border border-accent bg-background-light transition group-hover:border-foreground-dark"></div>
            @endif
            <h3 class="text-sm font-medium group-hover:text-foreground-dark">{{ $product->name }}</h3>
        </a>
        <p class="text-xs">
            <span class="font-semibold text-foreground-dark">{{ $formattedPrice() }}</span>
            <span class="text-text/60">/ {{ $product->formattedAmount() }}</span>
        </p>
    </article>
</x-tooltip>
