<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PersonalReserveCredited extends Notification
{
    use Queueable;

    public function __construct(
        public readonly float $amount,
        public readonly string $frequency
    ) {}

    public function via(mixed $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(mixed $notifiable): array
    {
        return [
            'type' => 'reserve_credited',
            'amount' => $this->amount,
            'frequency' => $this->frequency,
            'message' => sprintf(
                'Réserve Personnelle créditée : %s FCFA',
                number_format($this->amount, 0, ',', ' ')
            ),
            'url' => route('savings.index'),
        ];
    }
}
