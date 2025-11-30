<?php

namespace MoshoodRafiu\LaravelTranslate;

use Illuminate\Support\ServiceProvider;

class LaravelTranslateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/laravel-translate.php',
            'laravel-translate'
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/laravel-translate.php' => config_path('laravel-translate.php'),
            ], 'laravel-translate-config');
        }
    }
}