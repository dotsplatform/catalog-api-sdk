<?php

namespace Dotsplatform\CatalogApiSdk;

use Illuminate\Support\ServiceProvider;

class CatalogAppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/catalog-api-sdk.php', 'catalog-api-sdk');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/catalog-api-sdk.php' => config_path('catalog-api-sdk.php'),
        ], 'config');
    }
}
