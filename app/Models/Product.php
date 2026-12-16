<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, LogsActivity;

    public const PRICE_CONFIRMED = 'confirmed';

    public const PRICE_PENDING = 'pending';

    public const PRICE_HIDDEN = 'hidden';

    public const AVAILABILITY_AVAILABLE = 'available';

    public const AVAILABILITY_OUT = 'out_of_stock';

    public const AVAILABILITY_ON_REQUEST = 'on_request';

    public const MODEL_NONE = 'none';

    public const MODEL_PREVIEW = 'preview';

    public const MODEL_VALIDATED = 'validated';

    protected $fillable = [
        'slug', 'name', 'subtitle', 'short_description', 'description', 'usage_notes',
        'composition_summary', 'net_weight_grams', 'packaging_type', 'packaging_label',
        'units_per_pack', 'unit_weight_grams', 'price_amount', 'currency', 'price_status',
        'availability_status', 'origin', 'nutrition_source_note', 'product_warning',
        'meta_title', 'meta_description', 'is_published', 'is_featured', 'sort_order',
        'published_at', 'model_3d_path', 'model_3d_status', 'viewer_enabled',
        'model_poster_path',
    ];

    protected function casts(): array
    {
        return [
            'price_amount' => 'integer',
            'net_weight_grams' => 'integer',
            'units_per_pack' => 'integer',
            'unit_weight_grams' => 'integer',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'viewer_enabled' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if (blank($product->slug)) {
                $product->slug = Str::slug($product->name);
            }

            if ($product->is_published && blank($product->published_at)) {
                $product->published_at = now();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)
            ->where('is_primary', true)
            ->orderBy('sort_order');
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'product_ingredient')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }

    public function nutritionFacts(): HasMany
    {
        return $this->hasMany(ProductNutritionFact::class)->orderBy('sort_order');
    }

    public function orderLeads(): HasMany
    {
        return $this->hasMany(OrderLead::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function (Builder $q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getUrlAttribute(): string
    {
        return route('products.show', $this);
    }

    public function getNetWeightLabelAttribute(): string
    {
        if ($this->net_weight_grams >= 1000 && $this->net_weight_grams % 1000 === 0) {
            return ((int) ($this->net_weight_grams / 1000)).' kg';
        }

        return $this->net_weight_grams.' g';
    }

    public function getFormatLabelAttribute(): string
    {
        return $this->packaging_label ?: match ($this->packaging_type) {
            'box' => 'Boîte',
            'bag' => 'Sachet',
            default => 'Sachet refermable',
        };
    }

    public function getPresentationLabelAttribute(): ?string
    {
        if ($this->units_per_pack && $this->unit_weight_grams) {
            return $this->units_per_pack.' sachets de '.$this->unit_weight_grams.' g';
        }

        return null;
    }

    public function getDisplayPriceAttribute(): ?string
    {
        if ($this->price_status !== self::PRICE_CONFIRMED || $this->price_amount === null) {
            return null;
        }

        return number_format($this->price_amount, 0, ',', ' ').' '.$this->currency;
    }

    public function getPriceIsPendingAttribute(): bool
    {
        return $this->price_status !== self::PRICE_CONFIRMED || $this->price_amount === null;
    }

    public function getAvailabilityLabelAttribute(): string
    {
        return match ($this->availability_status) {
            self::AVAILABILITY_AVAILABLE => 'Disponible',
            self::AVAILABILITY_OUT => 'Rupture de stock',
            default => 'Disponibilité sur demande',
        };
    }

    public function getAvailabilityToneAttribute(): string
    {
        return match ($this->availability_status) {
            self::AVAILABILITY_AVAILABLE => 'green',
            self::AVAILABILITY_OUT => 'muted',
            default => 'gold',
        };
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $image = $this->primaryImage ?? $this->images->first();

        if ($image) {
            return $image->url;
        }

        return asset('images/source/placeholder.webp');
    }

    public function getHasValidatedModelAttribute(): bool
    {
        return $this->viewer_enabled
            && $this->model_3d_path
            && $this->model_3d_status === self::MODEL_VALIDATED;
    }

    public function getHasPreviewModelAttribute(): bool
    {
        return $this->viewer_enabled
            && $this->model_3d_path
            && $this->model_3d_status === self::MODEL_PREVIEW;
    }

    public function getModelUrlAttribute(): ?string
    {
        if (! $this->model_3d_path) {
            return null;
        }

        return Str::startsWith($this->model_3d_path, 'http')
            ? $this->model_3d_path
            : asset(ltrim($this->model_3d_path, '/'));
    }

    public function getPosterUrlAttribute(): ?string
    {
        if (! $this->model_poster_path) {
            return null;
        }

        return Str::startsWith($this->model_poster_path, 'http')
            ? $this->model_poster_path
            : asset(ltrim($this->model_poster_path, '/'));
    }

    public function whatsappMessage(?int $quantity = 1, ?string $commune = null): string
    {
        $lines = [
            'Bonjour Vert Distribution,',
            '',
            'Je souhaite commander le produit Diabliss.',
            '',
            'Produit : '.$this->name.' ('.$this->net_weight_label.')',
            'Quantité : '.max(1, (int) $quantity),
        ];

        if ($commune) {
            $lines[] = 'Commune : '.$commune;
        }

        $lines[] = '';
        $lines[] = 'Merci de me confirmer le prix et les modalités de livraison.';

        return implode("\n", $lines);
    }
}
