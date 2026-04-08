<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Models\StockAlert;
use App\Models\User;
use App\Notifications\LowStockAlert;
use Illuminate\Database\Eloquent\Collection;

class StockService
{
    /**
     * Vérifie le stock et crée/supprime les alertes automatiquement.
     * Envoie une notification uniquement si l'alerte est nouvellement créée.
     */
    public function checkAndCreateAlerts(Product $product): void
    {
        $user = $product->user;

        if ($product->stock_quantity <= 0) {
            $alert = StockAlert::updateOrCreate(
                ['user_id' => $user->id, 'product_id' => $product->id],
                ['alert_type' => 'out_of_stock', 'is_read' => false]
            );

            if ($alert->wasRecentlyCreated) {
                $user->notify(new LowStockAlert($product, 'out_of_stock'));
            }
        } elseif ($product->stock_quantity <= $product->alert_threshold) {
            $alert = StockAlert::updateOrCreate(
                ['user_id' => $user->id, 'product_id' => $product->id],
                ['alert_type' => 'low_stock', 'is_read' => false]
            );

            if ($alert->wasRecentlyCreated) {
                $user->notify(new LowStockAlert($product, 'low_stock'));
            }
        } else {
            StockAlert::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->delete();
        }
    }

    /**
     * Ajuste le stock (add ou remove) et met à jour les alertes.
     */
    public function updateStock(Product $product, int $quantity, string $operation): int
    {
        if ($operation === 'add') {
            $product->increment('stock_quantity', $quantity);
        } else {
            $product->decrement('stock_quantity', $quantity);
        }

        $product->refresh();

        $this->checkAndCreateAlerts($product);

        return $product->stock_quantity;
    }

    /**
     * Retourne les alertes non lues de l'utilisateur, ruptures en premier.
     * CASE WHEN utilisé pour la portabilité SQLite/MySQL.
     */
    public function getUnreadAlerts(User $user): Collection
    {
        return StockAlert::with('product')
            ->where('user_id', $user->id)
            ->where('is_read', false)
            ->orderByRaw("CASE WHEN alert_type = 'out_of_stock' THEN 0 ELSE 1 END")
            ->get();
    }
}
