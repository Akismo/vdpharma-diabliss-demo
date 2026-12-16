<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_INIT_FAILED = 'init_failed';

    public const PROVIDER_SASPAY = 'saspay';

    protected $fillable = [
        'order_lead_id', 'order_reference', 'provider', 'environment', 'status',
        'amount', 'currency', 'description', 'customer_name', 'customer_email',
        'customer_phone', 'country', 'checkout_session_id', 'checkout_url',
        'checkout_slug', 'provider_status', 'transaction_id', 'transaction_reference',
        'transaction_status', 'network', 'payer_msisdn', 'net_amount',
        'charged_amount', 'fees_amount', 'public_token', 'attempts', 'last_error',
        'metadata', 'paid_at', 'failed_at', 'last_verified_at', 'last_webhook_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'attempts' => 'integer',
            'net_amount' => 'decimal:2',
            'charged_amount' => 'decimal:2',
            'fees_amount' => 'decimal:2',
            'metadata' => 'array',
            'paid_at' => 'datetime',
            'failed_at' => 'datetime',
            'last_verified_at' => 'datetime',
            'last_webhook_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Payment $payment) {
            if (blank($payment->public_token)) {
                $payment->public_token = static::generatePublicToken();
            }
        });
    }

    public static function generatePublicToken(): string
    {
        return Str::random(48);
    }

    public function orderLead(): BelongsTo
    {
        return $this->belongsTo(OrderLead::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isTerminal(): bool
    {
        return in_array($this->status, [
            self::STATUS_PAID,
            self::STATUS_FAILED,
            self::STATUS_CANCELLED,
            self::STATUS_EXPIRED,
            self::STATUS_INIT_FAILED,
        ], true);
    }

    public function canBeRetried(): bool
    {
        return in_array($this->status, [
            self::STATUS_FAILED,
            self::STATUS_CANCELLED,
            self::STATUS_EXPIRED,
            self::STATUS_INIT_FAILED,
        ], true);
    }

    protected static function statusLabels(): array
    {
        return [
            self::STATUS_PENDING => 'En attente',
            self::STATUS_PAID => 'Payé',
            self::STATUS_FAILED => 'Échoué',
            self::STATUS_CANCELLED => 'Annulé',
            self::STATUS_EXPIRED => 'Expiré',
            self::STATUS_INIT_FAILED => 'Non initié',
        ];
    }

    public static function statusOptions(): array
    {
        return static::statusLabels();
    }

    public static function statusLabel(?string $status): string
    {
        return static::statusLabels()[$status] ?? (string) $status;
    }

    public static function statusColor(?string $status): string
    {
        return match ($status) {
            self::STATUS_PAID => 'success',
            self::STATUS_PENDING => 'warning',
            self::STATUS_FAILED, self::STATUS_INIT_FAILED => 'danger',
            default => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return static::statusLabel($this->status);
    }

    public function getFormattedAmountAttribute(): string
    {
        return number_format((int) $this->amount, 0, ',', ' ').' '.$this->currency;
    }

    public function getEnvironmentLabelAttribute(): string
    {
        return $this->environment === 'live' ? 'Production' : 'Sandbox (test)';
    }

    public function getIsLiveAttribute(): bool
    {
        return $this->environment === 'live';
    }
}
