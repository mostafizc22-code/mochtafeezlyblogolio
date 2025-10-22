<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\View;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $allSettings = Setting::all()->pluck('value', 'key')->toArray();

        // Decode all JSON
        $decoded = collect($allSettings)->map(fn($item) => json_decode($item, true))->toArray();

        View::share('settings', $decoded);

        // Optionally, make available via config()
        foreach ($allSettings as $key => $value) {
            Config::set("settings.$key", $value);
        }
    }
}
