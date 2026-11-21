<div {{ $attributes->class('grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]') }}>
    <x-farm-machine.product-boxes
        :boxes="$boxes"
        :boxes-per-row="$boxesPerRow"
        :selected-box-number="$selectedBoxNumber"
        :title="$title"
        :box-config="$boxConfig"
    />

    @isset($paymentPanel)
        <aside>
            {{ $paymentPanel }}
        </aside>
    @endisset
</div>
