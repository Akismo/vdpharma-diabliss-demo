<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    public const STATUS_NEW = 'new';

    public const STATUS_READ = 'read';

    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message',
        'status', 'internal_notes', 'ip_hash',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_READ => 'Lue',
            self::STATUS_ARCHIVED => 'Archivée',
            default => 'Nouvelle',
        };
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_NEW => 'Nouvelle',
            self::STATUS_READ => 'Lue',
            self::STATUS_ARCHIVED => 'Archivée',
        ];
    }
}
