<?php

namespace App\Models;

use Database\Factories\ProductBoxFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class ProductBox extends Model
{
    /** @use HasFactory<ProductBoxFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'farm_machine_id',
        'product_type_id',
        'stock_id',
        'order',
    ];

    /**
     * Get the type of product the box is meant for.
     *
     * @return BelongsTo<ProductType, $this>
     */
    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class);
    }

    /**
     * Get the stock item in the box, if the box is filled.
     *
     * @return BelongsTo<Stock, $this>
     */
    public function stock(): BelongsTo
    {
        return $this->belongsTo(Stock::class);
    }

    /**
     * Get the product of the stock item in the box, if the box is filled.
     *
     * @return HasOneThrough<Product, Stock, $this>
     */
    public function product(): HasOneThrough
    {
        return $this->hasOneThrough(Product::class, Stock::class, 'id', 'id', 'stock_id', 'product_id');
    }

    /**
     * Get the farm machine the box belongs to.
     *
     * @return BelongsTo<FarmMachine, $this>
     */
    public function farmMachine(): BelongsTo
    {
        return $this->belongsTo(FarmMachine::class);
    }
}
