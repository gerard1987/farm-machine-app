<x-layouts.app title="Boerderijautomaat">
    <x-banner />

    <section class="mx-auto max-w-6xl px-6 py-12">
        <h1 class="text-3xl text-foreground-dark">Boerderijautomaat</h1>

        <x-farm-machine
            class="mt-8"
            :boxes="$boxes"
            :boxes-per-row="4"
            :selected-box-number="$selectedBox?->order"
            :payment-panel-url="route('farm-machine.payment-panel')"
        >
            <x-slot:payment-panel>
                <x-farm-machine.payment-panel :selected-box="$selectedBox" :payment-status="$paymentStatus" />
            </x-slot:payment-panel>

            <x-slot:shopping-cart>
                <x-farm-machine.shopping-cart :products="$shoppingCartProducts" />
            </x-slot:shopping-cart>
        </x-farm-machine>
    </section>
</x-layouts.app>
