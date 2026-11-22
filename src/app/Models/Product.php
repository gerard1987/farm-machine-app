<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'product_type_id',
        'name',
        'description',
        'image_url',
        'amount',
        'price',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'price' => 'decimal:2',
        ];
    }

    /**
     * Get the type of the product.
     *
     * @return BelongsTo<ProductType, $this>
     */
    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class);
    }

    /**
     * Get the stock items of the product, one per item in stock.
     *
     * @return HasMany<Stock, $this>
     */
    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    /**
     * Get the price formatted with the given currency, e.g. "€ 7,95".
     */
    public function formattedPrice(string $currency = '€'): string
    {
        return $currency.' '.number_format((float) $this->price, 2, ',', '.');
    }

    /**
     * Get the amount without trailing zeros followed by the unit of the product type, e.g. "0,5 kg".
     */
    public function formattedAmount(): string
    {
        $amount = rtrim(rtrim(number_format((float) $this->amount, 2, ',', '.'), '0'), ',');

        return trim($amount.' '.$this->productType?->unit);
    }
}
