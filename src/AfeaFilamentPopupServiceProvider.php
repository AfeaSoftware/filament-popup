<?php

declare(strict_types=1);

namespace Afea\Cms\Popup;

use Afea\Cms\Popup\Console\Commands\InstallPopupCommand;
use Illuminate\Support\ServiceProvider;

final class AfeaFilamentPopupServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/afea-popup.php',
            'afea-popup'
        );
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'afea-popup');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/afea-popup.php' => config_path('afea-popup.php'),
            ], 'afea-popup-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'afea-popup-migrations');

            $this->publishes([
                __DIR__.'/../resources/lang' => $this->app->langPath('vendor/afea-popup'),
            ], 'afea-popup-translations');

            $this->commands([
                InstallPopupCommand::class,
            ]);
        }
    }
}
