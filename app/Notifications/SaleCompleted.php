<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Sale;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SaleCompleted extends Notification
{
    use Queueable;

    public function __construct(public readonly Sale $sale) {}

    public function via(mixed $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(mixed $notifiable): array
    {
        $total  = (float) $this->sale->total_amount;
        $profit = (float) $this->sale->profit_amount;

        return [
            'type'           => 'sale_completed',
            'sale_id'        => $this->sale->id,
            'invoice_number' => $this->sale->invoice_number,
            'total_amount'   => $total,
            'profit_amount'  => $profit,
            'message'        => sprintf(
                'Vente %s enregistrée — %s FCFA (bénéfice : %s FCFA)',
                $this->sale->invoice_number,
                number_format($total, 0, ',', ' '),
                number_format($profit, 0, ',', ' ')
            ),
            'url' => route('sales.show', $this->sale),
        ];
    }
}
