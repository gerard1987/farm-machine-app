<section {{ $attributes->class('rounded-md border border-accent bg-background-light p-6') }}>
    <h2 class="text-2xl text-foreground-dark">{{ $title }}</h2>

    <div class="mt-6 grid gap-4 {{ $gridClasses() }}">
        @foreach ($boxes as $box)
            <x-farm-machine.product-box
                :number="$box['number']"
                :product="$box['product']"
                :is-selected="$box['number'] === $selectedBoxNumber"
                :href="$selectUrl($box['number'])"
                :config="$boxConfig"
            />
        @endforeach
    </div>
</section>
