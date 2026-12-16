<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductNutritionFact extends Model
{
    protected $fillable = [
        'product_id', 'label', 'value_per_100', 'value_per_portion',
        'portion_label', 'sort_order',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
