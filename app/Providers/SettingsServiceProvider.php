<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\System\Setting;
use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        try {
            if (Setting::query()->exists()) {
                $settings = Setting::all()->groupBy('group');

                $settings->each(function ($items, $group) {
                    $config = config($group, []);

                    $items->each(function ($setting) use (&$config) {
                        if (!empty($setting->value)) {
                            $config[$setting->key] = $setting->value;
                        }
                    });

                    config([$group => $config]);
                });
            }
        } catch (\Throwable) {
            // Table might not exist yet (pre-migration)
        }
    }
}
