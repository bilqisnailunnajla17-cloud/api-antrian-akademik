<?php

namespace App\Modules\ServiceCatalog\Providers;

use App\Modules\ServiceCatalog\Contracts\ServiceCatalogContract;
use App\Modules\ServiceCatalog\Services\EloquentServiceCatalog;
use Illuminate\Support\ServiceProvider;

class ServiceCatalogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            ServiceCatalogContract::class,
            EloquentServiceCatalog::class,
        );
    }
}
