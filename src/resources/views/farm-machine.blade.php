<x-layouts.app title="Boerderijautomaat">
    <x-banner />

    <section class="mx-auto max-w-6xl px-6 py-12">
        <h1 class="text-3xl text-foreground-dark">Boerderijautomaat</h1>

        <x-farm-machine
            class="mt-8"
            :boxes="$boxes"
            :boxes-per-row="4"
            :selected-box-number="$selectedBox['number'] ?? null"
        >
            <x-slot:payment-panel>
                <x-farm-machine.payment-panel :selected-box="$selectedBox" />
            </x-slot:payment-panel>
        </x-farm-machine>
    </section>
</x-layouts.app>
