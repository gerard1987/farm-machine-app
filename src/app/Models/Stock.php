<?php

namespace App\Models;

use Database\Factories\StockFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Stock extends Model
{
    /** @use HasFactory<StockFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'sold_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sold_at' => 'datetime',
        ];
    }

    /**
     * Get the product this stock item is of.
     *
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the farm machine box the stock item is placed in, if any.
     *
     * @return HasOne<ProductBox, $this>
     */
    public function productBox(): HasOne
    {
        return $this->hasOne(ProductBox::class);
    }

    /**
     * Get the transactions of customers paying for the stock item.
     *
     * @return HasMany<Transaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Limit the query to stock items in storage: not sold and not placed in a farm machine box.
     *
     * @param  Builder<Stock>  $query
     */
    #[Scope]
    protected function inStorage(Builder $query): void
    {
        $query->whereNull('sold_at')->whereDoesntHave('productBox');
    }

    /**
     * Determine if the stock item is in storage: not sold and not placed in a farm machine box.
     */
    public function isInStorage(): bool
    {
        return $this->sold_at === null && ! $this->productBox()->exists();
    }
}
