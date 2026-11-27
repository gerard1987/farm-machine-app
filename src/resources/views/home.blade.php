<x-layouts.app title="Home">
    <x-banner title="Eerlijk rundvlees, rechtstreeks van de boer." subtitle="Gemakkelijk gekocht bij onze nieuwe boerderijautomaat" />

    {{-- Producten --}}
    <section class="mx-auto max-w-6xl px-6 py-16">
        <h2 class="text-center text-3xl font-bold text-foreground-dark">Producten</h2>

        <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @forelse ($products as $product)
                <x-product :product="$product" />
            @empty
                <p class="col-span-full text-center text-sm text-text/60">Er zijn nog geen producten.</p>
            @endforelse
        </div>

        <div class="mt-10 flex justify-center">
            <a href="{{ route('products') }}" class="rounded-md bg-foreground-dark px-6 py-2 text-sm font-semibold text-background-light hover:bg-foreground-dark/90">
                Bekijk alle producten
            </a>
        </div>
    </section>

    {{-- Testimonials --}}
    @php
        $reviews = [
            [
                'quote' => 'Het vlees is echt van topkwaliteit. Je proeft dat de koeien goed verzorgd worden. De entrecote was boterzacht!',
                'name' => 'Marieke de Vries',
                'place' => 'Amersfoort',
                'rating' => 5,
            ],
            [
                'quote' => 'Superhandig dat ik ook \'s avonds nog verse eieren en melk uit de automaat kan halen. Betalen gaat snel en makkelijk.',
                'name' => 'Henk Jansen',
                'place' => 'Leusden',
                'rating' => 5,
            ],
            [
                'quote' => 'Ons vleespakket was keurig vacuüm verpakt en ruim genoeg voor de hele maand. Volgende keer bestel ik zeker weer.',
                'name' => 'Fatima El Amrani',
                'place' => 'Soest',
                'rating' => 4,
            ],
        ];
    @endphp

    <section class="bg-background-light py-16">
        <div class="mx-auto max-w-6xl px-6">
            <h2 class="text-center text-3xl font-bold text-foreground-dark">Wat klanten zeggen</h2>
            <p class="mt-2 text-center text-lg">Ervaringen van onze klanten</p>

            <div class="mt-10 grid gap-8 md:grid-cols-3">
                @foreach ($reviews as $review)
                    <figure class="flex flex-col items-center gap-4 rounded-md border border-accent p-6 text-center">
                        <div class="flex gap-1" role="img" aria-label="{{ $review['rating'] }} van 5 sterren">
                            @foreach (range(1, 5) as $star)
                                <svg @class(['size-5', 'text-foreground-dark' => $star <= $review['rating'], 'text-accent' => $star > $review['rating']]) viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M10 1.5l2.6 5.3 5.9.9-4.25 4.1 1 5.85L10 14.9l-5.25 2.75 1-5.85L1.5 7.7l5.9-.9L10 1.5z" />
                                </svg>
                            @endforeach
                        </div>
                        <blockquote class="text-sm italic">"{{ $review['quote'] }}"</blockquote>
                        <figcaption class="text-xs">
                            <span class="font-semibold">{{ $review['name'] }}</span>
                            <span class="text-text/60">uit {{ $review['place'] }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Blog --}}
    @php
        $blogPosts = [
            [
                'title' => 'Onze koeien genieten weer van de wei',
                'date' => '12 april',
                'summary' => 'Zodra het gras weer groeit, gaan onze koeien naar buiten. Lees hoe wij zorgen voor rust, ruimte en vers gras, en waarom dat terug te proeven is in ons vlees.',
                'image' => 'images/cows-in-farmland.webp',
                'imageAlt' => 'Twee koeien liggen in het gras in de wei',
            ],
            [
                'title' => 'Het vleespakket: de beste stukken in één doos',
                'date' => '28 maart',
                'summary' => 'Ons vleespakket bevat een mix van biefstuk, gehakt, lappen en meer, vacuüm verpakt zodat je het makkelijk kunt invriezen. Ideaal voor een maand lang lekker eten.',
                'image' => 'images/Vleespakket-topdown-1-e1790943951364.webp',
                'imageAlt' => 'Een doos met vacuüm verpakt rundvlees op het gras',
            ],
        ];
    @endphp

    <section class="mx-auto max-w-6xl px-6 py-16">
        <h2 class="text-center text-3xl font-bold text-foreground-dark">Blog</h2>
        <p class="mt-2 text-center text-lg">Nieuws van de boerderij</p>

        <div class="mt-10 grid gap-8 md:grid-cols-2">
            @foreach ($blogPosts as $blogPost)
                <article class="flex flex-col overflow-hidden rounded-md border border-accent bg-background-light">
                    <img
                        src="{{ asset($blogPost['image']) }}"
                        alt="{{ $blogPost['imageAlt'] }}"
                        class="aspect-video w-full object-cover"
                        loading="lazy"
                    >
                    <div class="flex flex-1 flex-col gap-2 p-5">
                        <p class="text-xs text-text/60">{{ $blogPost['date'] }}</p>
                        <h3 class="text-lg font-semibold text-foreground-dark">{{ $blogPost['title'] }}</h3>
                        <p class="text-sm">{{ $blogPost['summary'] }}</p>
                    </div>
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
