<figure {{ $attributes->class('flex flex-col gap-2') }}>
    <iframe
        src="{{ $embedUrl() }}"
        title="Kaart: {{ $label }}"
        class="aspect-[3/1] min-h-64 w-full rounded-md border border-accent"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
    ></iframe>
    <figcaption class="text-right text-xs">
        <a href="{{ $largerMapUrl() }}" target="_blank" rel="noopener" class="text-foreground-dark hover:underline">
            Bekijk grotere kaart
        </a>
    </figcaption>
</figure>
