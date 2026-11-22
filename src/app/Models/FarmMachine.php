<?php

namespace App\Models;

use Database\Factories\FarmMachineFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FarmMachine extends Model
{
    /** @use HasFactory<FarmMachineFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Get the product boxes of the farm machine.
     *
     * @return HasMany<ProductBox, $this>
     */
    public function productBoxes(): HasMany
    {
        return $this->hasMany(ProductBox::class);
    }
}
