<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LowStockAlert extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Product $product,
        public readonly string $alertType // 'low_stock' ou 'out_of_stock'
    ) {}

    public function via(mixed $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(mixed $notifiable): array
    {
        $message = $this->alertType === 'out_of_stock'
            ? "Rupture de stock : {$this->product->name} (stock = 0)"
            : "Stock bas : {$this->product->name} "
              ."({$this->product->stock_quantity} {$this->product->unit}"
              ." — seuil : {$this->product->alert_threshold})";

        return [
            'type'         => $this->alertType,
            'product_id'   => $this->product->id,
            'product_name' => $this->product->name,
            'stock'        => $this->product->stock_quantity,
            'threshold'    => $this->product->alert_threshold,
            'unit'         => $this->product->unit,
            'message'      => $message,
            'url'          => route('products.edit', $this->product),
        ];
    }
}
