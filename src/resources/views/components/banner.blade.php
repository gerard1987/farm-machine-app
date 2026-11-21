@props(['title' => null, 'subtitle' => null])

<section {{ $attributes->class('flex min-h-64 items-center bg-accent/40') }}>
    <div class="mx-auto w-full max-w-6xl px-6 py-16">
        @if ($title)
            <h1 class="text-4xl font-bold text-foreground-dark">{{ $title }}</h1>
        @endif

        @if ($subtitle)
            <p class="mt-2 text-lg">{{ $subtitle }}</p>
        @endif
    </div>
</section>
