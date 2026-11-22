<section {{ $attributes->class('flex flex-col gap-4 rounded-md border border-accent bg-background-light p-6') }}>
    <h2 class="text-2xl text-foreground-dark">{{ $settings['title'] }}</h2>

    @if ($products->isEmpty())
        <p class="text-sm text-text/60">{{ $settings['emptyLabel'] }}</p>
    @else
        <ul class="flex flex-col divide-y divide-accent">
            @foreach ($products as $product)
                <li class="flex items-center gap-3 py-2">
                    @if ($product->image_url)
                        <img src="{{ $product->image_url }}" alt="" class="size-10 rounded-md object-cover">
                    @endif
                    <div class="flex flex-1 flex-col">
                        <span class="text-sm font-medium">{{ $product->name }}</span>
                        <span class="text-xs text-text/60">{{ $product->formattedAmount() }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</section>
