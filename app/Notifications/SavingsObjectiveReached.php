<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SavingsObjectiveReached extends Notification
{
    use Queueable;

    public function __construct(
        public readonly float $totalSaved,
        public readonly float $objective
    ) {}

    public function via(mixed $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(mixed $notifiable): array
    {
        return [
            'type'        => 'savings_objective',
            'total_saved' => $this->totalSaved,
            'objective'   => $this->objective,
            'message'     => sprintf(
                "Félicitations ! Vous avez atteint votre objectif d'épargne de %s FCFA ce mois-ci !",
                number_format($this->objective, 0, ',', ' ')
            ),
            'url' => route('savings.index'),
        ];
    }
}
