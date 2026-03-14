<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'group', 'label'];

    public $timestamps = true;

    /**
     * Get a setting value by key with optional default.
     */
    public static function get(string $key, $default = null)
    {
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("setting.{$key}");
    }

    /**
     * Get all settings as key => value array, optionally filtered by group.
     */
    public static function allGrouped(?string $group = null): array
    {
        $query = static::query();
        if ($group) {
            $query->where('group', $group);
        }
        return $query->orderBy('group')->orderBy('id')->pluck('value', 'key')->toArray();
    }

    /**
     * Clear all setting caches.
     */
    public static function clearCache(): void
    {
        static::all()->each(function ($setting) {
            Cache::forget("setting.{$setting->key}");
        });
    }
}
