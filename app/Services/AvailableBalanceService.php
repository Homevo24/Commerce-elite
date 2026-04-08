<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PersonalReserve;
use App\Models\ProductActivityLog;
use App\Models\Sale;
use App\Models\Saving;
use App\Models\User;

class AvailableBalanceService
{
    public function getAvailableBalance(User $user): float
    {
        $userId = $user->id;

        $salesPaid = (float) Sale::query()
            ->where('user_id', $userId)
            ->sum('paid_amount');

        $savingsTotal = (float) Saving::query()
            ->where('user_id', $userId)
            ->sum('amount');

        $reserveTotal = (float) PersonalReserve::query()
            ->where('user_id', $userId)
            ->sum('amount');

        $stockOutflows = $this->computeStockOutflows($userId);

        return round($salesPaid - $savingsTotal - $reserveTotal - $stockOutflows, 2);
    }

    private function computeStockOutflows(int $userId): float
    {
        $logs = ProductActivityLog::query()
            ->where('user_id', $userId)
            ->whereIn('action', [
                ProductActivityLog::ACTION_STOCK_ADJUST_ADD,
                ProductActivityLog::ACTION_PRODUCT_CREATED,
                ProductActivityLog::ACTION_PRODUCT_UPDATED,
            ])
            ->with('product:id,purchase_price')
            ->get();

        $total = 0.0;

        foreach ($logs as $log) {
            $meta = $log->meta ?? [];

            if ($log->action === ProductActivityLog::ACTION_STOCK_ADJUST_ADD) {
                $qty = (float) ($meta['quantity'] ?? 0);
                $unitPurchase = (float) ($meta['unit_purchase_price'] ?? ($log->product?->purchase_price ?? 0));
                $total += max(0, $qty) * max(0, $unitPurchase);
                continue;
            }

            if ($log->action === ProductActivityLog::ACTION_PRODUCT_CREATED) {
                $initialQty = (float) ($meta['initial_stock_quantity'] ?? 0);
                $unitPurchase = (float) ($meta['purchase_price'] ?? ($log->product?->purchase_price ?? 0));
                $total += max(0, $initialQty) * max(0, $unitPurchase);
                continue;
            }

            if ($log->action === ProductActivityLog::ACTION_PRODUCT_UPDATED) {
                $changes = $meta['changes'] ?? [];
                $stockOld = isset($changes['stock_quantity']['old']) ? (float) $changes['stock_quantity']['old'] : null;
                $stockNew = isset($changes['stock_quantity']['new']) ? (float) $changes['stock_quantity']['new'] : null;

                if ($stockOld === null || $stockNew === null || $stockNew <= $stockOld) {
                    continue;
                }

                $delta = $stockNew - $stockOld;
                $unitPurchase = isset($changes['purchase_price']['new'])
                    ? (float) $changes['purchase_price']['new']
                    : (float) ($log->product?->purchase_price ?? 0);

                $total += max(0, $delta) * max(0, $unitPurchase);
            }
        }

        return $total;
    }
}

