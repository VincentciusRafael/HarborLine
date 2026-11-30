<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['provider', 'mode', 'api_key', 'base_url', 'model_name', 'is_active'])]
class LlmSetting extends Model
{
    public static function current(): self
    {
        // Same singleton guarantee as PlatformSetting::current() — `id` isn't mass-assignable,
        // so firstOrCreate(['id' => 1]) would silently create a new auto-increment row instead.
        return static::query()->find(1) ?? static::forceCreate(['id' => 1]);
    }

    protected function casts(): array
    {
        return [
            'api_key' => 'encrypted',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Last 4 characters only, for display after the key has been saved — never show it in full
     * again (standard §3.3).
     */
    public function maskedApiKey(): ?string
    {
        if (! $this->api_key) {
            return null;
        }

        return str_repeat('•', 8).substr($this->api_key, -4);
    }
}
