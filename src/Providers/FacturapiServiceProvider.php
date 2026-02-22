<?php

namespace Webkul\Facturapi\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Webkul\Facturapi\Services\FacturapiClient;

class FacturapiServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->registerConfig();
        $this->registerServices();
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Route::middleware(['web', 'admin'])
            ->prefix(config('app.admin_url'))
            ->group(__DIR__.'/../Routes/admin-routes.php');

        Route::middleware('web')
            ->group(__DIR__.'/../Routes/shop-routes.php');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'facturapi');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'facturapi');

        $this->app->register(EventServiceProvider::class);

        $this->publishAssets();
    }

    /**
     * Register package config.
     */
    protected function registerConfig(): void
    {
        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/menu.php',
            'menu.admin'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/acl.php',
            'acl'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/system.php',
            'core'
        );
    }

    /**
     * Register services in the container.
     */
    protected function registerServices(): void
    {
        $this->app->singleton(FacturapiClient::class, function ($app) {
            return new FacturapiClient(
                apiKey: $this->getApiKey(),
                isTest: $this->isTestEnvironment()
            );
        });
    }

    /**
     * Get the appropriate API key based on environment.
     */
    protected function getApiKey(): string
    {
        if ($this->isTestEnvironment()) {
            return core()->getConfigData('sales.facturapi.api_keys.test_api_key') ?? '';
        }

        return core()->getConfigData('sales.facturapi.api_keys.live_api_key') ?? '';
    }

    /**
     * Determine if using test environment.
     */
    protected function isTestEnvironment(): bool
    {
        return core()->getConfigData('sales.facturapi.general.environment') !== 'live';
    }

    /**
     * Publish package assets for customization.
     */
    protected function publishAssets(): void
    {
        $this->publishes([
            __DIR__.'/../Resources/views' => resource_path('views/vendor/facturapi'),
        ], 'facturapi-views');

        $this->publishes([
            __DIR__.'/../Resources/lang' => lang_path('vendor/facturapi'),
        ], 'facturapi-lang');
    }
}
