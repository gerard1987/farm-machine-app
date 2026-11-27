@php
    /** @var \App\Models\Product $product */
    $stockCounts = [
        'Op voorraad' => $product->in_storage_count,
        'In automaat' => $product->in_farm_machine_count,
        'Verkocht' => $product->sold_count,
    ];
@endphp

<x-layouts.management
    :title="$product->name"
    :back-url="route('management.products.index')"
    back-label="Alle producten"
>
    <x-slot:actions>
        <a href="{{ route('management.products.edit', $product) }}" class="rounded-md bg-foreground-dark px-4 py-2 text-sm font-semibold text-background-light hover:bg-foreground-dark/90">
            Bewerken
        </a>

        @if ($canBeDeleted)
            <form
                method="POST"
                action="{{ route('management.products.destroy', $product) }}"
                onsubmit="return confirm(@js('Weet je zeker dat je '.$product->name.' wilt verwijderen?'))"
            >
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-md border border-red-700 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-700 hover:text-background-light">
                    Verwijderen
                </button>
            </form>
        @endif
    </x-slot:actions>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
        <section class="rounded-md border border-accent bg-background-light p-6 shadow-sm" aria-labelledby="product-details-heading">
            <h2 id="product-details-heading" class="sr-only">Gegevens</h2>

            <div class="flex flex-col gap-6 sm:flex-row">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="size-32 shrink-0 rounded-md border border-accent object-cover">
                @endif

                <dl class="grid flex-1 grid-cols-[auto_1fr] gap-x-6 gap-y-3 text-sm">
                    <dt class="font-semibold">Id</dt>
                    <dd class="tabular-nums">{{ $product->id }}</dd>

                    <dt class="font-semibold">Type</dt>
                    <dd>{{ $product->productType?->name ?? '—' }}</dd>

                    <dt class="font-semibold">Inhoud</dt>
                    <dd>{{ $product->formattedAmount() }}</dd>

                    <dt class="font-semibold">Prijs</dt>
                    <dd class="font-semibold text-foreground-dark">{{ $product->formattedPrice() }}</dd>

                    <dt class="font-semibold">Beschrijving</dt>
                    <dd class="text-text/80">{{ $product->description ?: '—' }}</dd>

                    <dt class="font-semibold">Afbeelding</dt>
                    <dd class="break-all text-text/80">{{ $product->image_url ?: '—' }}</dd>

                    <dt class="font-semibold">Aangemaakt</dt>
                    <dd class="tabular-nums">{{ $product->created_at?->format('d-m-Y H:i') }}</dd>

                    <dt class="font-semibold">Aangepast</dt>
                    <dd class="tabular-nums">{{ $product->updated_at?->format('d-m-Y H:i') }}</dd>
                </dl>
            </div>
        </section>

        <section class="flex flex-col gap-4" aria-labelledby="product-stock-heading">
            <h2 id="product-stock-heading" class="text-xl text-foreground-dark">Voorraad</h2>

            <dl class="grid grid-cols-3 gap-3 lg:grid-cols-1">
                @foreach ($stockCounts as $label => $stockCount)
                    <div class="rounded-md border border-accent bg-background-light p-4 shadow-sm">
                        <dt class="text-xs text-text/60">{{ $label }}</dt>
                        <dd class="mt-1 text-2xl font-semibold tabular-nums text-foreground-dark">{{ $stockCount }}</dd>
                    </div>
                @endforeach
            </dl>

            @unless ($canBeDeleted)
                <p class="text-xs text-text/60">Dit product heeft voorraad of verkopen en kan daarom niet verwijderd worden.</p>
            @endunless
        </section>
    </div>
</x-layouts.management>
