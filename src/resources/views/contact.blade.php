<x-layouts.app title="Contact">
    <div class="bg-background-light">
        <section class="mx-auto max-w-4xl px-6 py-12">
            <h1 class="text-3xl font-bold text-foreground-dark">Contact</h1>

            <div class="mt-8 grid gap-10 md:grid-cols-2">
                <form class="flex flex-col gap-4" onsubmit="return false;">
                    @foreach (['name' => ['Naam', 'text'], 'email' => ['E-mail', 'email'], 'subject' => ['Onderwerp', 'text']] as $fieldName => [$fieldLabel, $fieldType])
                        <div class="flex flex-col gap-1">
                            <label for="contact-{{ $fieldName }}" class="text-sm">{{ $fieldLabel }}</label>
                            <input
                                id="contact-{{ $fieldName }}"
                                type="{{ $fieldType }}"
                                name="{{ $fieldName }}"
                                class="rounded-md border border-text px-3 py-1.5 text-sm focus:border-foreground-dark focus:outline-none"
                            >
                        </div>
                    @endforeach

                    <div class="flex flex-col gap-1">
                        <label for="contact-message" class="text-sm">Bericht</label>
                        <textarea
                            id="contact-message"
                            name="message"
                            rows="4"
                            class="rounded-md border border-text px-3 py-1.5 text-sm focus:border-foreground-dark focus:outline-none"
                        ></textarea>
                    </div>

                    <button type="submit" class="rounded-md bg-foreground-dark px-6 py-2 text-sm font-semibold text-background-light hover:bg-foreground-dark/90">
                        Verstuur bericht
                    </button>
                </form>

                <div class="aspect-square overflow-hidden rounded-md border border-accent bg-background-dark">
                    <img
                        src="{{ asset('images/contact.webp') }}"
                        alt="Boer Joep met een emmer tussen zijn koeien in de wei"
                        width="768"
                        height="577"
                        class="size-full object-cover"
                        loading="lazy"
                    >
                </div>
            </div>
        </section>

        <section class="mx-auto grid max-w-4xl gap-6 px-6 pb-12 text-center text-xs sm:grid-cols-3">
            <div class="flex flex-col gap-1">
                <h2 class="text-sm font-semibold text-foreground-dark">Onze locatie</h2>
                <p>Kom langs bij de boerderij en haal je verse producten uit de boerderijautomaat.</p>
            </div>
            <div class="flex flex-col gap-1">
                <h2 class="text-sm font-semibold text-foreground-dark">{{ $location['name'] }}</h2>
                <p>{{ $location['street'] }}</p>
                <p>{{ $location['city'] }}</p>
            </div>
            <div class="flex flex-col gap-1">
                <h2 class="text-sm font-semibold text-foreground-dark">Openingstijden</h2>
                <p>Boerderijautomaat: dagelijks</p>
                <p>07:00 - 21:00</p>
            </div>
        </section>

        <section class="mx-auto max-w-4xl px-6 pb-16">
            <h2 class="text-center text-2xl font-bold text-foreground-dark">Vind ons hier</h2>

            <x-map
                class="mt-6"
                :latitude="$location['latitude']"
                :longitude="$location['longitude']"
                :zoom="$location['zoom']"
                :label="$location['name']"
            />
        </section>
    </div>
</x-layouts.app>
