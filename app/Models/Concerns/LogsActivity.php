<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Journalise les modifications effectuées depuis l'administration
 * (utilisateur connecté uniquement — les seeders et commandes ne génèrent
 * pas de bruit dans le journal).
 */
trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model) {
            static::recordActivity($model, ActivityLog::EVENT_CREATED);
        });

        static::updated(function (Model $model) {
            $ignored = static::activityIgnoredAttributes();
            $changes = [];

            foreach ($model->getChanges() as $key => $newValue) {
                if (in_array($key, $ignored, true)) {
                    continue;
                }

                $changes[$key] = [
                    'old' => static::normalizeActivityValue($model->getOriginal($key)),
                    'new' => static::normalizeActivityValue($newValue),
                ];
            }

            if ($changes !== []) {
                static::recordActivity($model, ActivityLog::EVENT_UPDATED, $changes);
            }
        });

        static::deleted(function (Model $model) {
            static::recordActivity($model, ActivityLog::EVENT_DELETED);
        });
    }

    protected static function recordActivity(Model $model, string $event, ?array $changes = null): void
    {
        if (! auth()->check()) {
            return;
        }

        if (! Schema::hasTable('activity_logs')) {
            return;
        }

        ActivityLog::query()->create([
            'user_id' => auth()->id(),
            'subject_type' => $model::class,
            'subject_id' => $model->getKey(),
            'subject_label' => static::activityLabel($model),
            'event' => $event,
            'changes' => $changes,
        ]);
    }

    protected static function activityLabel(Model $model): string
    {
        foreach (['name', 'title', 'label', 'question', 'subject', 'key'] as $attribute) {
            $value = $model->getAttribute($attribute);

            if (is_string($value) && $value !== '') {
                return Str::limit($value, 120);
            }
        }

        return class_basename($model).' #'.$model->getKey();
    }

    /** @return array<int, string> */
    protected static function activityIgnoredAttributes(): array
    {
        return [
            'created_at', 'updated_at', 'deleted_at',
            'password', 'remember_token', 'email_verified_at',
            'ip_hash', 'contacted_at',
        ];
    }

    protected static function normalizeActivityValue(mixed $value): mixed
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i');
        }

        if (is_string($value)) {
            return Str::limit($value, 600);
        }

        return $value;
    }
}
