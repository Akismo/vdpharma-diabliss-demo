<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    use LogsActivity;

    protected $fillable = [
        'key', 'value', 'type', 'group', 'label', 'hint', 'is_public',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site_settings.all'));
        static::deleted(fn () => Cache::forget('site_settings.all'));
    }

    public static function allCached(): array
    {
        return Cache::rememberForever('site_settings.all', function () {
            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = static::allCached()[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }

    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function whatsappNumber(): string
    {
        $raw = static::get('whatsapp_order_number', config('vdpharma.whatsapp_order_number', '2250777057015'));

        return preg_replace('/\D+/', '', (string) $raw) ?: '2250777057015';
    }

    public static function whatsappLink(?string $message = null): string
    {
        $url = 'https://wa.me/'.static::whatsappNumber();

        if ($message) {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }

    public static function phoneLink(?string $phone = null): string
    {
        $number = $phone ?: static::get('order_phone', '+225 07 77 05 70 15');

        return 'tel:+'.preg_replace('/\D+/', '', (string) $number);
    }
}
