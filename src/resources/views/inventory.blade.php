<x-layouts.app title="Inventaris">
    <x-banner />

    <section class="mx-auto max-w-6xl px-6 py-12">
        <h1 class="text-3xl text-foreground-dark">Inventaris</h1>

        <div class="mt-6 rounded-md border border-accent bg-background-light p-4">
            <div class="hidden gap-2 border-b border-accent px-2 pb-2 text-xs font-semibold xl:grid {{ \App\View\Components\InventoryProduct::ROW_COLUMNS }}" aria-hidden="true">
                <span>Product ID</span>
                <span>Naam</span>
                <span>Prijs</span>
                <span>Type</span>
                <span>Product vak ID</span>
                <span>Aangemaakt</span>
                <span>Aangepast</span>
                <span></span>
            </div>

            <div class="flex flex-col gap-4 xl:gap-0">
                @foreach ($products as $product)
                    <x-inventory-product
                        :product="$product"
                        :product-types="$productTypes"
                        :box-numbers="$boxNumbers"
                    />
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 pb-16">
        <h2 class="text-3xl text-foreground-dark">Boerderijautomaat</h2>

        <x-farm-machine.product-boxes
            class="mt-6 lg:max-w-3xl"
            :boxes="$boxes"
            :boxes-per-row="4"
            :is-selectable="false"
        />
    </section>
</x-layouts.app>
