<?php

namespace MoshoodRafiu\LaravelTranslate;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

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
        // Load views
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'laravel-translate');

        // Register Livewire component
        // Register with the full kebab-case name that Livewire expects
        Livewire::component(
            'moshood-rafiu.laravel-translate.livewire.translation-dashboard',
            \MoshoodRafiu\LaravelTranslate\Livewire\TranslationDashboard::class
        );

        // Register routes
        $this->registerRoutes();

        // Publish assets
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/laravel-translate.php' => config_path('laravel-translate.php'),
            ], 'laravel-translate-config');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/laravel-translate'),
            ], 'laravel-translate-views');
        }
    }

    protected function registerRoutes(): void
    {
        Route::group([
            'prefix' => config('laravel-translate.route_prefix', 'translations'),
            'middleware' => config('laravel-translate.middleware', ['web']),
        ], function () {
            Route::get('/', \MoshoodRafiu\LaravelTranslate\Livewire\TranslationDashboard::class)
                ->name('laravel-translate.index');
        });
    }
}