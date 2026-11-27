<x-layouts.management
    title="Nieuw product"
    description="Voeg een product toe aan het assortiment."
    :back-url="route('management.products.index')"
    back-label="Alle producten"
>
    <form method="POST" action="{{ route('management.products.store') }}" novalidate class="max-w-3xl">
        @csrf

        @include('management.products.form')

        <div class="mt-6 flex flex-wrap gap-2">
            <button type="submit" class="rounded-md bg-foreground-dark px-4 py-2 text-sm font-semibold text-background-light hover:bg-foreground-dark/90">
                Product toevoegen
            </button>
            <a href="{{ route('management.products.index') }}" class="rounded-md border border-accent px-4 py-2 text-sm hover:border-foreground-dark hover:text-foreground-dark">
                Annuleren
            </a>
        </div>
    </form>
</x-layouts.management>
