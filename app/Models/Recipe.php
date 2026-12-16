<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Recipe extends Model
{
    use LogsActivity;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'body', 'image_path', 'duration_label',
        'sort_order', 'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Recipe $recipe) {
            if (blank($recipe->slug)) {
                $recipe->slug = Str::slug($recipe->title);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getUrlAttribute(): ?string
    {
        return $this->is_published ? route('recipes.show', $this) : null;
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return Str::startsWith($this->image_path, 'http')
            ? $this->image_path
            : asset(ltrim($this->image_path, '/'));
    }
}
