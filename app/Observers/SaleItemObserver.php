<?php

namespace App\Observers;

use App\Models\SaleItem;
use App\Services\StockService;

class SaleItemObserver
{
    public function created(SaleItem $item): void
    {
        $product = $item->product;

        if ($product) {
            // decrement() est une requête directe sans événements Eloquent,
            // donc on appelle checkAndCreateAlerts manuellement après.
            $product->decrement('stock_quantity', $item->quantity);
            $product->refresh();
            app(StockService::class)->checkAndCreateAlerts($product);
        }
    }
}
