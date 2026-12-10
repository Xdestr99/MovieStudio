<?php

namespace App\Providers;

use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Date in italiano (es. "venerdì 12 dicembre")
        Carbon::setLocale('it');

        // Le informazioni del cinema sono disponibili in tutte le pagine del sito come $settings
        View::composer(['layouts.site', 'site.*', 'components.*'], function ($view) {
            static $settings = null;
            $settings ??= Schema::hasTable('settings') ? Setting::current() : new Setting;
            $view->with('settings', $settings);
        });
    }
}
