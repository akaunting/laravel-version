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
        if (! $this->app->runningInConsole()) {
            return;
        }

        if (function_exists('config_path')) {
            $this->publishes([
                __DIR__ . '/Config/version.php' => config_path('version.php'),
            ], 'version');
        }

        $this->commands([
            Console\VersionCommand::class,
        ]);

        $this->registerAboutCommand();
    }

    /**
     * Add the version information to the "php artisan about" command.
     *
     * The command only exists on Laravel 9.21 and higher.
     *
     * @return void
     */
    protected function registerAboutCommand()
    {
        $about = 'Illuminate\Foundation\Console\AboutCommand';

        if (! class_exists($about)) {
            return;
        }

        $about::add('Version', function () {
            return [
                'Name' => Version::name(),
                'Version' => Version::full(),
                'Code' => Version::code(),
                'Status' => Version::status(),
                'Released' => trim(Version::date() . ' ' . Version::time() . ' ' . Version::zone()),
            ];
        });
    }
}
