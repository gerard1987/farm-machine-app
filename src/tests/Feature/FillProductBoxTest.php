<?php

use App\Models\FarmMachine;
use App\Models\Product;
use App\Models\ProductBox;
use App\Models\ProductType;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a product can not be put in a product box of another product type', function () {
    $farmMachine = FarmMachine::factory()->create();
    $eggs = ProductType::factory()->create(['name' => 'Eieren']);
    $vegetables = ProductType::factory()->create(['name' => 'Groente']);

    $productBox = ProductBox::factory()->for($farmMachine)->for($eggs)->create();
    $stock = Stock::factory()->for(Product::factory()->for($vegetables))->create();

    $response = $this->actingAs(User::factory()->administrator()->create())
        ->post(route('inventory.fill-box'), [
            'stock_id' => $stock->id,
            'product_box_id' => $productBox->id,
        ]);

    $response->assertSessionHasErrors('stock_id');
    expect($productBox->refresh()->stock_id)->toBeNull()
        ->and($stock->refresh()->isInStorage())->toBeTrue();
});

test('a product can not be put in a product box without a product type', function () {
    $farmMachine = FarmMachine::factory()->create();
    $productBox = ProductBox::factory()->for($farmMachine)->empty()->create();
    $stock = Stock::factory()->create();

    $response = $this->actingAs(User::factory()->administrator()->create())
        ->post(route('inventory.fill-box'), [
            'stock_id' => $stock->id,
            'product_box_id' => $productBox->id,
        ]);

    $response->assertSessionHasErrors('product_box_id');
    expect($productBox->refresh()->stock_id)->toBeNull()
        ->and($stock->refresh()->isInStorage())->toBeTrue();
});
