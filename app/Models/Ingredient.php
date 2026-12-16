<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Ingredient extends Model
{
    use LogsActivity;

    protected $fillable = [
        'name', 'slug', 'description', 'image_path', 'source_note',
        'is_confirmed', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_confirmed' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_ingredient')->withPivot('sort_order');
    }

    public function getUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (Str::startsWith($this->image_path, 'http')) {
            return $this->image_path;
        }

        return asset(ltrim($this->image_path, '/'));
    }
}
