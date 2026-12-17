<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    /**
     * The primary key is a string setting name, not an auto increment id.
     */
    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    /**
     * Get a setting value, falling back to the provided default.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        return static::cached()[$key] ?? $default;
    }

    /**
     * Persist a setting value and flush the cached map.
     */
    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);

        static::flush();
    }

    /**
     * Forget the cached settings map.
     */
    public static function flush(): void
    {
        Cache::forget('site_settings');
    }

    /**
     * All settings as a key => value map, cached forever until flushed.
     *
     * @return array<string, string|null>
     */
    private static function cached(): array
    {
        return Cache::rememberForever('site_settings', fn () => static::query()
            ->pluck('value', 'key')
            ->all());
    }
}
