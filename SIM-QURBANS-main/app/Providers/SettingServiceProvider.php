<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class SettingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Share settings to all views
        View::composer('*', function ($view) {
            if (!Schema::hasTable('settings')) {
                $view->with('appSettings', [
                    'logo_url' => null,
                    'primary_color' => null,
                    'secondary_color' => null,
                    'background_color' => null,
                ]);
                return;
            }

            $view->with('appSettings', [
                'logo_url' => Setting::getValue('app_logo') ? asset('storage/' . Setting::getValue('app_logo')) : null,
                'primary_color' => Setting::getValue('primary_color'),
                'secondary_color' => Setting::getValue('secondary_color'),
                'background_color' => Setting::getValue('background_color'),
            ]);
        });
    }
}
