<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key.
     */
    public static function getValue(string $key, $default = null)
    {
        try {
            $value = Cache::get("setting_{$key}");

            if ($value !== null) {
                return $value;
            }

            $setting = static::where('key', $key)->first();

            if ($setting) {
                Cache::put("setting_{$key}", $setting->value, now()->addHours(24));
                return $setting->value;
            }

            return $default;
        } catch (\Exception $e) {
            return $default;
        }
    }

    /**
     * Set a setting value by key.
     */
    public static function setValue(string $key, $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::put("setting_{$key}", $value, now()->addHours(24));
    }

    /**
     * Remove a setting by key.
     */
    public static function removeKey(string $key): void
    {
        static::where('key', $key)->delete();
        Cache::forget("setting_{$key}");
    }
}

