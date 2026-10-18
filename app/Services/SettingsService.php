<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    private const CACHE_PREFIX = 'app_setting:';

    private const CACHE_TTL_SECONDS = 86400; // 24 hours

    /**
     * Get a setting by key with optional fallback.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember(self::CACHE_PREFIX.$key, self::CACHE_TTL_SECONDS, function () use ($key, $default) {
            $setting = Setting::query()->where('key', $key)->first();

            return $setting !== null ? $setting->value : $default;
        });
    }

    /**
     * Set a setting value (handles encryption flag).
     */
    public function set(string $key, mixed $value, bool $encrypted = false, string $group = 'general', ?string $description = null): Setting
    {
        $setting = Setting::query()->firstOrNew(['key' => $key]);
        $setting->is_encrypted = $encrypted;
        $setting->group = $group;
        if ($description !== null) {
            $setting->description = $description;
        }
        $setting->value = $value !== null ? (string) $value : null;
        $setting->save();

        Cache::forget(self::CACHE_PREFIX.$key);

        return $setting;
    }

    /**
     * Check if a setting key exists.
     */
    public function has(string $key): bool
    {
        return Setting::query()->where('key', $key)->exists();
    }

    /**
     * Delete a setting key.
     */
    public function delete(string $key): bool
    {
        Cache::forget(self::CACHE_PREFIX.$key);

        return (bool) Setting::query()->where('key', $key)->delete();
    }

    /**
     * Get all settings in a group.
     *
     * @return array<string, mixed>
     */
    public function getGroup(string $group): array
    {
        return Setting::query()
            ->where('group', $group)
            ->get()
            ->mapWithKeys(fn (Setting $s): array => [$s->key => $s->value])
            ->all();
    }
}
