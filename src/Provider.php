<?php

namespace Akaunting\Version;

use Illuminate\Support\ServiceProvider;

class Provider extends ServiceProvider
{
    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/Config/version.php', 'version');

        $this->app->singleton('version', function ($app) {
            return new Version($app);
        });

        $this->app->alias('version', Version::class);
    }

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        if (! $this->app->runningInConsole() || ! function_exists('config_path')) {
            return;
        }

        $this->publishes([
            __DIR__ . '/Config/version.php' => config_path('version.php'),
        ], 'version');
    }
}
