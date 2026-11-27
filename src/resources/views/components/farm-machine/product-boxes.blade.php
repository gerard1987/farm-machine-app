<section {{ $attributes->class('rounded-md border border-accent bg-background-light p-6') }}>
    <h2 class="text-2xl text-foreground-dark">{{ $title }}</h2>

    <div class="mt-6 grid gap-4 {{ $gridClasses() }}">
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
