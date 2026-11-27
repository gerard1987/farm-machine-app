<div class="hidden gap-2 border-b border-accent px-2 pb-2 text-xs font-semibold md:grid {{ \App\View\Components\InventoryProduct::ROW_COLUMNS }}" aria-hidden="true">
    <span>Id</span>
    <span>Naam</span>
    <span>Type</span>
    <span>Aangemaakt</span>
    <span>Aangepast</span>
    <span>Vak</span>
</div>

<div class="flex flex-col gap-4 md:gap-0">
    @forelse ($stocks as $stock)
        <x-inventory-product
            :stock="$stock"
            :product-boxes="$emptyBoxesByProductType->get($stock->product->product_type_id, collect())"
            :fill-box-url="route('inventory.fill-box')"
        />
    @empty
        <p class="px-2 py-4 text-sm text-text/60">Er zijn geen producten op voorraad.</p>
    @endforelse
</div>

<x-pagination :paginator="$stocks" class="mt-4 px-2" />
