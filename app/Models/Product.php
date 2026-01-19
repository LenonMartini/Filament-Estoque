<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'unit',
        'unit_price',
        'quantity',
        'minimum_quantity',
        'maximum_quantity',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
