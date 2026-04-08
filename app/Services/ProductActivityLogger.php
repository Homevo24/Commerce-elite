<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Models\ProductActivityLog;

class ProductActivityLogger
{
    /** @var list<string> */
    private const TRACKED_UPDATE_KEYS = [
        'name',
        'sku',
        'description',
        'purchase_price',
        'selling_price',
        'stock_quantity',
        'alert_threshold',
        'unit',
        'category',
        'is_active',
    ];

    public function logStockAdjust(
        int $userId,
        Product $product,
        string $operation,
        int $quantity,
        int $stockBefore,
        int $stockAfter,
        ?string $reason,
    ): void {
        $action = $operation === 'add'
            ? ProductActivityLog::ACTION_STOCK_ADJUST_ADD
            : ProductActivityLog::ACTION_STOCK_ADJUST_REMOVE;

        ProductActivityLog::query()->create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'action' => $action,
            'meta' => [
                'product_name' => $product->name,
                'sku' => $product->sku,
                'unit' => $product->unit,
                'quantity' => $quantity,
                'unit_purchase_price' => (float) $product->purchase_price,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reason' => $reason,
            ],
        ]);
    }

    public function logProductCreated(int $userId, Product $product): void
    {
        ProductActivityLog::query()->create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'action' => ProductActivityLog::ACTION_PRODUCT_CREATED,
            'meta' => [
                'product_name' => $product->name,
                'sku' => $product->sku,
                'unit' => $product->unit,
                'purchase_price' => (float) $product->purchase_price,
                'initial_stock_quantity' => (int) $product->stock_quantity,
            ],
        ]);
    }

    public function logProductUpdated(int $userId, Product $product, array $attributesBefore): void
    {
        $changes = $this->diffAttributes($attributesBefore, $product->only(self::TRACKED_UPDATE_KEYS));

        if ($changes === []) {
            return;
        }

        ProductActivityLog::query()->create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'action' => ProductActivityLog::ACTION_PRODUCT_UPDATED,
            'meta' => [
                'product_name' => $product->name,
                'sku' => $product->sku,
                'changes' => $changes,
            ],
        ]);
    }

    public function logProductDeleted(int $userId, Product $product): void
    {
        ProductActivityLog::query()->create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'action' => ProductActivityLog::ACTION_PRODUCT_DELETED,
            'meta' => [
                'product_name' => $product->name,
                'sku' => $product->sku,
                'unit' => $product->unit,
                'stock_quantity' => $product->stock_quantity,
            ],
        ]);
    }

    /**
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     * @return array<string, array{old: mixed, new: mixed}>
     */
    private function diffAttributes(array $before, array $after): array
    {
        $changes = [];

        foreach (self::TRACKED_UPDATE_KEYS as $key) {
            $old = $before[$key] ?? null;
            $new = $after[$key] ?? null;

            if ($key === 'is_active') {
                $old = (bool) $old;
                $new = (bool) $new;
            }

            if ($key === 'purchase_price' || $key === 'selling_price') {
                $old = $old === null ? null : (string) $old;
                $new = $new === null ? null : (string) $new;
            }

            if ($old !== $new) {
                $changes[$key] = ['old' => $old, 'new' => $new];
            }
        }

        return $changes;
    }
}
