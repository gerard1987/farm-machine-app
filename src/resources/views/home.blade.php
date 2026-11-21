<x-layouts.app title="Home">
    <x-banner title="Banner tekst" subtitle="Sub tekst" />

    {{-- Producten --}}
    <section class="mx-auto max-w-6xl px-6 py-16">
        <h2 class="text-center text-3xl font-bold text-foreground-dark">Producten</h2>

        <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach (range(1, 12) as $productNumber)
                <article class="flex flex-col gap-2">
                    <div class="aspect-square rounded-md border border-accent bg-background-light"></div>
                    <h3 class="text-sm font-medium">Product {{ $productNumber }}</h3>
                    <p class="text-xs text-foreground-dark">€ 0,00</p>
                </article>
            @endforeach
        </div>

        <div class="mt-10 flex justify-center">
            <a href="{{ route('products') }}" class="rounded-md bg-foreground-dark px-6 py-2 text-sm font-semibold text-background-light hover:bg-foreground-dark/90">
                Bekijk alle producten
            </a>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="bg-background-light py-16">
        <div class="mx-auto max-w-6xl px-6">
            <h2 class="text-center text-3xl font-bold text-foreground-dark">Testimonials</h2>
            <p class="mt-2 text-center text-lg">People love this!</p>

            <div class="mt-10 grid gap-8 md:grid-cols-3">
                @foreach (range(1, 3) as $testimonialNumber)
                    <figure class="flex flex-col items-center gap-4 text-center">
                        <blockquote class="text-sm">"This product brings so much value! I LOVE IT!"</blockquote>
                        <div class="flex gap-1 text-accent" aria-label="5 van 5 sterren">
                            @foreach (range(1, 5) as $star)
                                <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M10 1.5l2.6 5.3 5.9.9-4.25 4.1 1 5.85L10 14.9l-5.25 2.75 1-5.85L1.5 7.7l5.9-.9L10 1.5z" />
                                </svg>
                            @endforeach
                        </div>
                        <figcaption class="text-xs">Naam klant</figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Blog --}}
    <section class="mx-auto max-w-6xl px-6 py-16">
        <h2 class="text-center text-3xl font-bold text-foreground-dark">Blog</h2>

        <div class="mt-10 grid gap-8 md:grid-cols-2">
            @foreach (['Wat is er nieuw?', 'Recept van de maand'] as $blogTitle)
                <article class="flex flex-col gap-3">
                    <div class="aspect-video rounded-md border border-accent bg-background-light"></div>
                    <h3 class="font-semibold">{{ $blogTitle }}</h3>
                    <p class="text-sm">Korte samenvatting van het blogbericht.</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Newsletter --}}
    <section class="bg-background-light py-16">
        <div class="mx-auto max-w-6xl px-6 text-center">
            <h2 class="text-3xl font-bold text-foreground-dark">Nieuwsbrief</h2>

            <form class="mx-auto mt-6 flex max-w-md flex-col gap-2 sm:flex-row" onsubmit="return false;">
                <label for="newsletter-email" class="sr-only">E-mailadres</label>
                <input
                    id="newsletter-email"
                    type="email"
                    name="email"
                    placeholder="E-mailadres"
                    class="flex-1 rounded-md border border-accent bg-background-light px-4 py-2 text-sm focus:border-foreground-dark focus:outline-none"
                >
                <button type="submit" class="rounded-md bg-foreground-dark px-6 py-2 text-sm font-semibold text-background-light hover:bg-foreground-dark/90">
                    Aanmelden
                </button>
            </form>
        </div>
    </section>
</x-layouts.app>
