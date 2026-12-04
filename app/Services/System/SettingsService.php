<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\System\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    public function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            $setting = Setting::where('key', $key)->first();

            return $setting?->value ?? $default;
        });
    }

    public function set(string $key, mixed $value, string $group = 'general'): Setting
    {
        $setting = Setting::updateOrCreate(
            ['key' => $key],
            ['group' => $group, 'value' => $value],
        );

        Cache::forget("setting.{$key}");

        return $setting;
    }

    public function getGroup(string $group): array
    {
        return Setting::where('group', $group)
            ->pluck('value', 'key')
            ->toArray();
    }

    public function flush(): void
    {
        Setting::pluck('key')->each(fn ($key) => Cache::forget("setting.{$key}"));
    }
}
