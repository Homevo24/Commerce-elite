<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Observers\ProductObserver;
use App\Observers\SaleItemObserver;
use App\Observers\SaleObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Product::observe(ProductObserver::class);
        Sale::observe(SaleObserver::class);
        SaleItem::observe(SaleItemObserver::class);
    }
}
