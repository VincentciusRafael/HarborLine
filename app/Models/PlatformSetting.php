<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Singleton row (always id=1). Cached because `current()` is read on every request (locale
 * resolution, guide button visibility) — cache is busted on every save.
 */
#[Fillable([
    'platform_name', 'guides_floating_button_enabled', 'default_locale', 'default_timezone',
    'password_min_length', 'maintenance_mode', 'maintenance_message',
])]
class PlatformSetting extends Model
{
    private const CACHE_KEY = 'platform_settings.singleton';

    /**
     * Caches the raw attribute array, not the Eloquent instance — caching the model object
     * itself through the file/database cache driver round-trips through serialize/unserialize,
     * which can come back as a broken `__PHP_Incomplete_Class` depending on autoload timing.
     */
    public static function current(): self
    {
        $attributes = Cache::rememberForever(
            self::CACHE_KEY,
            // firstOrCreate(['id' => 1]) would silently drop `id` on insert since it's not in
            // #[Fillable] — forceCreate bypasses mass-assignment protection for this one
            // framework-managed column, guaranteeing the singleton is always row id=1.
            fn () => (static::query()->find(1) ?? static::forceCreate(['id' => 1]))->getAttributes(),
        );

        $model = (new self)->forceFill($attributes)->syncOriginal();
        $model->exists = true;

        return $model;
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
    }

    protected function casts(): array
    {
        return [
            'guides_floating_button_enabled' => 'boolean',
            'maintenance_mode' => 'boolean',
        ];
    }
}
