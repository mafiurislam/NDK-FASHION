<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'label',
        'type',
    ];

    /**
     * @return array<string, string|null>
     */
    public static function allKeyed(): array
    {
        return Cache::remember('pantaloons_site_settings', 300, function (): array {
            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = static::allKeyed();

        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('pantaloons_site_settings');
    }

    public static function clearCache(): void
    {
        Cache::forget('pantaloons_site_settings');
    }
}
