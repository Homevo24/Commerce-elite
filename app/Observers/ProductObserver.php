<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\StockService;

class ProductObserver
{
    public function created(Product $product): void
    {
        app(StockService::class)->checkAndCreateAlerts($product);
    }

    public function updated(Product $product): void
    {
        if ($product->wasChanged('stock_quantity')) {
            app(StockService::class)->checkAndCreateAlerts($product);
        }
    }
}
