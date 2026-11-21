<x-layouts.app title="Producten">
    <x-banner />

    <section class="mx-auto max-w-6xl px-6 py-12">
        <h1 class="text-3xl text-foreground-dark">Producten</h1>

        <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($products as $product)
                <x-product :product="$product" />
            @endforeach
        </div>
    </section>
</x-layouts.app>
