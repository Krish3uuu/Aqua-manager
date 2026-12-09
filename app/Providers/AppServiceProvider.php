<?php

namespace App\Providers;

use App\Services\Accounting\AccountingService;
use App\Services\Accounting\AccountingServiceContract;
use App\Services\Inventory\InventoryService;
use App\Services\Inventory\InventoryServiceContract;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(InventoryServiceContract::class, InventoryService::class);
        $this->app->bind(AccountingServiceContract::class, AccountingService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
