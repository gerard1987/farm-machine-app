<x-layouts.app title="Over ons">
    <div class="bg-background-light">
        <section class="mx-auto max-w-4xl px-6 py-12 text-center">
            <h1 class="text-3xl font-bold text-foreground-dark">Over ons</h1>
            <p class="mt-1 text-sm">Maak kennis met ons bedrijf</p>

            <div class="mt-8 aspect-[3/1] overflow-hidden rounded-md border border-accent bg-background-dark">
                <img
                    src="{{ asset('images/boer-joep-met-koetjes-scaled-1-560x600.webp') }}"
                    alt="Boer Joep tussen zijn koeien in de stal"
                    width="560"
                    height="600"
                    class="size-full object-cover object-[center_30%]"
                >
            </div>
        </section>

        <section class="mx-auto max-w-4xl px-6 pb-16 text-center">
            <h2 class="text-2xl font-bold text-foreground-dark">Team</h2>
            <p class="mt-1 text-sm">Onze toppers!</p>

            <div class="mt-10 grid grid-cols-2 gap-x-6 gap-y-10 md:grid-cols-4">
                @foreach ($teamMembers as $teamMember)
                    <x-team-member :member="$teamMember" />
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.app>
