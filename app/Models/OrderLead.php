<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class OrderLead extends Model
{
    public const STATUS_NEW = 'new';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_CONVERTED = 'converted';

    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'reference', 'product_id', 'customer_name', 'phone', 'email', 'commune',
        'quantity', 'message', 'source', 'status', 'internal_notes',
        'contacted_at', 'marketing_consent', 'terms_accepted_at', 'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'contacted_at' => 'datetime',
            'marketing_consent' => 'boolean',
            'terms_accepted_at' => 'datetime',
            'quantity' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (OrderLead $lead) {
            if (blank($lead->reference)) {
                $lead->reference = static::generateReference();
            }
        });
    }

    public static function generateReference(): string
    {
        do {
            $reference = 'VD-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (static::query()->where('reference', $reference)->exists());

        return $reference;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_CONTACTED => 'Contactée',
            self::STATUS_CONVERTED => 'Convertie',
            self::STATUS_CLOSED => 'Clôturée',
            default => 'Nouvelle',
        };
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_NEW => 'Nouvelle',
            self::STATUS_CONTACTED => 'Contactée',
            self::STATUS_CONVERTED => 'Convertie',
            self::STATUS_CLOSED => 'Clôturée',
        ];
    }

    public function getSourceLabelAttribute(): string
    {
        return match ($this->source) {
            'whatsapp' => 'WhatsApp',
            'phone' => 'Téléphone',
            'catalogue' => 'Catalogue',
            'product_page' => 'Fiche produit',
            'online_payment' => 'Paiement en ligne',
            default => 'Formulaire du site',
        };
    }
}
