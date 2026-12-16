<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    use LogsActivity;

    protected $fillable = [
        'slug', 'title', 'subtitle', 'body', 'template', 'meta_title',
        'meta_description', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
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
        return match ($this->slug) {
            'mentions-legales' => route('legal.mentions'),
            'politique-confidentialite' => route('legal.privacy'),
            'conditions-generales-vente' => route('legal.terms'),
            'a-propos' => route('about'),
            default => $this->is_published ? route('pages.show', $this) : null,
        };
    }

    public function getIsHtmlBodyAttribute(): bool
    {
        return Str::contains($this->body, '<');
    }
}
