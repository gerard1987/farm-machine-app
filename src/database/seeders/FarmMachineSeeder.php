<?php

namespace Database\Seeders;

use App\Models\FarmMachine;
use App\Models\Product;
use App\Models\ProductBox;
use App\Models\ProductType;
use App\Models\Stock;
use Illuminate\Database\Seeder;

class FarmMachineSeeder extends Seeder
{
    private const FARM_MACHINE_NAME = 'Boerderijautomaat';

    private const PRODUCT_BOX_COUNT = 12;

    /**
     * The product name per box order, following the filled and empty pattern of the wireframe.
     * Boxes that are not listed stay empty.
     *
     * @var array<int, string>
     */
    private const FILLED_PRODUCT_BOXES = [
        1 => 'Eieren',
        4 => 'Kaas',
        6 => 'Entrecote',
        7 => 'Melk',
        9 => 'Gehakt',
        12 => 'Worstjes',
    ];

    /**
     * The product type name per empty box order, so the empty boxes are ready to be filled.
     *
     * @var array<int, string>
     */
    private const EMPTY_PRODUCT_BOX_TYPES = [
        2 => 'Vlees',
        3 => 'Vlees',
        5 => 'Zuivel',
        8 => 'Eieren',
        10 => 'Kaas',
        11 => 'Vlees',
    ];

    /**
     * Seed the farm machine with its product boxes, filled with stock items of products seeded by the ProductSeeder.
     *
     * Existing records are updated, so the seeder can be run more than once.
     */
    public function run(): void
    {
        $farmMachine = FarmMachine::firstOrCreate(['name' => self::FARM_MACHINE_NAME]);

        foreach (range(1, self::PRODUCT_BOX_COUNT) as $order) {
            $product = isset(self::FILLED_PRODUCT_BOXES[$order])
                ? Product::where('name', self::FILLED_PRODUCT_BOXES[$order])->firstOrFail()
                : null;

            $productBox = $farmMachine->productBoxes()->firstOrNew(['order' => $order]);
            $productBox->fill([
                'stock_id' => $product === null ? null : $this->stockFor($product, $productBox)->id,
                'product_type_id' => $product?->product_type_id ?? $this->emptyBoxProductTypeId($order),
            ])->save();
        }
    }

    /**
     * Get the product type of an empty box, if one is listed for it.
     */
    private function emptyBoxProductTypeId(int $order): ?int
    {
        if (! isset(self::EMPTY_PRODUCT_BOX_TYPES[$order])) {
            return null;
        }

        return ProductType::where('name', self::EMPTY_PRODUCT_BOX_TYPES[$order])->firstOrFail()->id;
    }

    /**
     * Get the stock item to put in the box: the one already in it, a free item from storage, or a new item.
     */
    private function stockFor(Product $product, ProductBox $productBox): Stock
    {
        if ($productBox->stock?->product_id === $product->id) {
            return $productBox->stock;
        }

        return $product->stocks()->inStorage()->oldest('id')->first()
            ?? $product->stocks()->create();
    }
}
