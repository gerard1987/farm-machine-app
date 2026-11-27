@php
    /**
     * Shared fields of the create and edit form.
     *
     * @var \App\Models\Product $product
     * @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductType> $productTypes
     */
    $inputClasses = 'w-full rounded-md border bg-background-light px-3 py-2 text-sm focus:border-foreground-dark focus:ring-2 focus:ring-foreground-dark/20 focus:outline-none';
    $decimalValue = fn (?string $value): string => $value === null ? '' : str_replace('.', ',', $value);
@endphp

<div class="grid gap-6 rounded-md border border-accent bg-background-light p-6 shadow-sm sm:grid-cols-2">
    <div class="flex flex-col gap-1 sm:col-span-2">
        <label for="name" class="text-sm font-semibold">Naam</label>
        <input
            id="name"
            name="name"
            type="text"
            required
            maxlength="255"
            value="{{ old('name', $product->name) }}"
            @class([$inputClasses, 'border-red-700' => $errors->has('name'), 'border-accent' => ! $errors->has('name')])
            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
        >
        @error('name')
            <p id="name-error" class="text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1">
        <label for="product_type_id" class="text-sm font-semibold">Producttype</label>
        <select
            id="product_type_id"
            name="product_type_id"
            required
            @class([$inputClasses, 'border-red-700' => $errors->has('product_type_id'), 'border-accent' => ! $errors->has('product_type_id')])
            @error('product_type_id') aria-invalid="true" aria-describedby="product_type_id-error" @enderror
        >
            <option value="">Kies een producttype</option>
            @foreach ($productTypes as $productType)
                <option value="{{ $productType->id }}" @selected((string) old('product_type_id', $product->product_type_id) === (string) $productType->id)>
                    {{ $productType->name }} ({{ $productType->unit }})
                </option>
            @endforeach
        </select>
        @error('product_type_id')
            <p id="product_type_id-error" class="text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1">
        <label for="amount" class="text-sm font-semibold">Inhoud</label>
        <input
            id="amount"
            name="amount"
            type="text"
            inputmode="decimal"
            required
            placeholder="Bijvoorbeeld 500 of 1,5"
            value="{{ old('amount', $decimalValue($product->amount)) }}"
            @class([$inputClasses, 'border-red-700' => $errors->has('amount'), 'border-accent' => ! $errors->has('amount')])
            aria-describedby="amount-hint @error('amount') amount-error @enderror"
            @error('amount') aria-invalid="true" @enderror
        >
        <p id="amount-hint" class="text-xs text-text/60">In de eenheid van het producttype.</p>
        @error('amount')
            <p id="amount-error" class="text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1">
        <label for="price" class="text-sm font-semibold">Prijs</label>
        <div class="relative">
            <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-sm text-text/60" aria-hidden="true">€</span>
            <input
                id="price"
                name="price"
                type="text"
                inputmode="decimal"
                required
                placeholder="0,00"
                value="{{ old('price', $decimalValue($product->price)) }}"
                @class([$inputClasses, 'pl-7', 'border-red-700' => $errors->has('price'), 'border-accent' => ! $errors->has('price')])
                @error('price') aria-invalid="true" aria-describedby="price-error" @enderror
            >
        </div>
        @error('price')
            <p id="price-error" class="text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1">
        <label for="image_url" class="text-sm font-semibold">Afbeelding-url <span class="font-normal text-text/60">(optioneel)</span></label>
        <input
            id="image_url"
            name="image_url"
            type="text"
            maxlength="2048"
            placeholder="/images/products/eieren.svg"
            value="{{ old('image_url', $product->image_url) }}"
            @class([$inputClasses, 'border-red-700' => $errors->has('image_url'), 'border-accent' => ! $errors->has('image_url')])
            @error('image_url') aria-invalid="true" aria-describedby="image_url-error" @enderror
        >
        @error('image_url')
            <p id="image_url-error" class="text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1 sm:col-span-2">
        <label for="description" class="text-sm font-semibold">Beschrijving <span class="font-normal text-text/60">(optioneel)</span></label>
        <textarea
            id="description"
            name="description"
            rows="4"
            maxlength="2000"
            @class([$inputClasses, 'border-red-700' => $errors->has('description'), 'border-accent' => ! $errors->has('description')])
            @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
        >{{ old('description', $product->description) }}</textarea>
        @error('description')
            <p id="description-error" class="text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>
</div>
