<section {{ $attributes->class('rounded-md border border-accent bg-background-light p-6') }}>
    @if ($instructions)
        <p class="text-sm text-text/80">{{ $instructions }}</p>
    @endif

    <div @class(['grid gap-4', $gridClasses(), 'mt-4' => $instructions])>
        @foreach ($boxes as $box)
            <x-farm-machine.product-box
                :number="$box->order"
                :product-box-id="$box->id"
                :product="$box->product"
                :is-selected="$box->id === $selectedProductBoxId"
                :href="$selectUrl($box->id)"
                :product-type-id="$box->product_type_id"
                :product-types="$productTypes"
                :product-type-url="$productTypeUrl"
                :empty-box-url="$emptyBoxUrl"
                :config="$boxConfig"
            />
        @endforeach
    </div>
</section>
