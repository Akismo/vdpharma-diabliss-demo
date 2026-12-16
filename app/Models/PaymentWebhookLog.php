<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentWebhookLog extends Model
{
    public const OUTCOME_PROCESSED = 'processed';

    public const OUTCOME_TEST_RECEIVED = 'test_received';

    public const OUTCOME_IGNORED_EVENT = 'ignored_event';

    public const OUTCOME_UNMATCHED = 'unmatched_transaction';

    public const OUTCOME_AMOUNT_MISMATCH = 'amount_mismatch';

    public const OUTCOME_ALREADY_PAID = 'already_paid';

    public const OUTCOME_INVALID_SIGNATURE = 'invalid_signature';

    public const OUTCOME_STALE_TIMESTAMP = 'stale_timestamp';

    public const OUTCOME_SECRET_MISSING = 'secret_missing';

    public const OUTCOME_INVALID_PAYLOAD = 'invalid_payload';

    public const OUTCOME_ERROR = 'error';

    protected $fillable = [
        'provider', 'event', 'transaction_id', 'reference', 'signature_valid',
        'outcome', 'message', 'payload', 'ip_hash', 'received_at', 'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'signature_valid' => 'boolean',
            'payload' => 'array',
            'received_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }

    public function getOutcomeLabelAttribute(): string
    {
        return match ($this->outcome) {
            self::OUTCOME_PROCESSED => 'Traité',
            self::OUTCOME_TEST_RECEIVED => 'Test reçu',
            self::OUTCOME_IGNORED_EVENT => 'Événement ignoré',
            self::OUTCOME_UNMATCHED => 'Transaction non rapprochée',
            self::OUTCOME_AMOUNT_MISMATCH => 'Montant incohérent',
            self::OUTCOME_ALREADY_PAID => 'Déjà payé',
            self::OUTCOME_INVALID_SIGNATURE => 'Signature invalide',
            self::OUTCOME_STALE_TIMESTAMP => 'Horodatage hors tolérance',
            self::OUTCOME_SECRET_MISSING => 'Secret non configuré',
            self::OUTCOME_INVALID_PAYLOAD => 'Charge utile invalide',
            self::OUTCOME_ERROR => 'Erreur de traitement',
            default => (string) $this->outcome,
        };
    }
}
