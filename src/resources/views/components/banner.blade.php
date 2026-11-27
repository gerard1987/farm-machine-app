@props([
    'title' => null,
    'subtitle' => null,
    'image' => 'images/boer-joep-met-koetjes-scaled-1-560x600.webp',
    'imageAlt' => 'Boer Joep tussen zijn koeien in de stal',
])

<section {{ $attributes->class('bg-accent/40') }}>
    <div class="mx-auto flex w-full max-w-6xl flex-col-reverse items-center gap-8 px-6 py-10 md:flex-row md:justify-between">
        @if ($title || $subtitle)
            <div class="flex-1 text-center md:text-left">
                @if ($title)
                    <h1 class="text-4xl font-bold text-foreground-dark">{{ $title }}</h1>
                @endif

                @if ($subtitle)
                    <p class="mt-2 text-lg">{{ $subtitle }}</p>
                @endif
            </div>
        @endif

        <img
            src="{{ asset($image) }}"
            alt="{{ $imageAlt }}"
            width="560"
            height="600"
            @class([
                'h-56 w-auto rounded-lg object-cover shadow-md sm:h-64 md:h-72',
                'md:ml-auto' => ! ($title || $subtitle),
            ])
        >
    </div>
</section>
