<x-layouts.app title="Inventaris">
    <div data-inventory class="group/inventory mx-auto max-w-7xl px-6 py-12 aria-busy:cursor-wait">
        <h1 class="text-3xl text-foreground-dark">Inventaris</h1>
        <p class="mt-2 text-sm text-text/60">Kies per leeg vak een producttype en sleep daarna een product van dat type uit de voorraad naar het vak.</p>

        <div class="mt-8 flex flex-col gap-8 lg:flex-row lg:items-stretch">
            <section class="flex flex-col lg:w-1/2" aria-labelledby="stock-heading">
                <h2 id="stock-heading" class="text-2xl text-foreground-dark">Voorraad</h2>

                <div data-stock-list class="mt-4 flex-1 rounded-md border border-accent bg-background-light p-4 in-aria-busy:cursor-not-allowed">
                    @include('inventory.stock-list', ['stocks' => $stocks])
                </div>
            </section>

            <section class="flex flex-col lg:w-1/2" aria-labelledby="farm-machine-heading">
                <h2 id="farm-machine-heading" class="text-2xl text-foreground-dark">Boerderijautomaat</h2>

                @php
                    $inventoryError = $errors->first('product_box_id') ?: $errors->first('stock_id') ?: $errors->first('product_type_id');
                    $inventoryMessage = $inventoryError ?: session('status');
                @endphp

                <p
                    data-inventory-message
                    role="status"
                    @class([
                        'mt-4 rounded-md bg-background-light px-3 py-2 text-sm',
                        'hidden' => ! $inventoryMessage,
                        'text-red-700' => $inventoryError,
                        'text-foreground-dark' => $inventoryMessage && ! $inventoryError,
                    ])
                >{{ $inventoryMessage }}</p>

                <div
                    class="flex flex-1 flex-col in-aria-busy:cursor-not-allowed"
                    data-fill-box-url="{{ route('inventory.fill-box') }}"
                    data-drop-target-classes="ring-4 ring-foreground-dark bg-foreground-dark/10"
                    data-drop-rejected-classes="ring-4 ring-red-600 bg-red-50"
                >
                    <x-farm-machine.product-boxes
                        class="mt-4 flex-1"
                        :boxes="$boxes"
                        :boxes-per-row="3"
                        :is-selectable="false"
                        :product-types="$productTypes"
                        :product-type-url="route('inventory.box-product-type')"
                        :empty-box-url="route('inventory.empty-box')"
                    />
                </div>
            </section>
        </div>

        <template data-loading-icon>
            <div data-loading-overlay role="status" class="absolute inset-0 z-10 flex items-center justify-center rounded-[inherit] bg-background-light/70">
                <svg class="size-8 animate-spin text-foreground-dark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25" />
                    <path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                </svg>
                <span class="sr-only">Bezig met laden</span>
            </div>
        </template>
    </div>
</x-layouts.app>
