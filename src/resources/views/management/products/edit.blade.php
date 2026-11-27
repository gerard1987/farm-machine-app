<x-layouts.management
    :title="$product->name.' bewerken'"
    :back-url="route('management.products.show', $product)"
    :back-label="$product->name"
>
    <form method="POST" action="{{ route('management.products.update', $product) }}" novalidate class="max-w-3xl">
        @csrf
        @method('PUT')

        @include('management.products.form')

        <div class="mt-6 flex flex-wrap gap-2">
            <button type="submit" class="rounded-md bg-foreground-dark px-4 py-2 text-sm font-semibold text-background-light hover:bg-foreground-dark/90">
                Opslaan
            </button>
            <a href="{{ route('management.products.show', $product) }}" class="rounded-md border border-accent px-4 py-2 text-sm hover:border-foreground-dark hover:text-foreground-dark">
                Annuleren
            </a>
        </div>
    </form>
</x-layouts.management>
