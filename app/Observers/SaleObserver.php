<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Sale;
use App\Notifications\SaleCompleted;
use App\Services\SavingsService;
use Illuminate\Support\Facades\Cache;

class SaleObserver
{
    public function creating(Sale $sale): void
    {
        // Ne génère que si aucun numéro n'a été fourni explicitement
        if (empty($sale->invoice_number)) {
            $date = now()->format('Ymd');
            $userId = (int) $sale->user_id;

            // Compteur par boutique (user) et par jour ; préfixe U{id} pour respecter l’unicité globale en BDD
            $count = Sale::query()
                ->where('user_id', $userId)
                ->whereDate('created_at', today())
                ->lockForUpdate()
                ->count() + 1;

            $sale->invoice_number = 'FAC-'.$date.'-U'.$userId.'-'.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
        }
    }

    public function created(Sale $sale): void
    {
        $service = app(SavingsService::class);

        // Épargne automatique
        $service->processSaving($sale);

        // Réserve Personnelle automatique
        $service->processPersonalReserve($sale);

        // Notifie le commerçant de la vente
        $sale->user->notify(new SaleCompleted($sale));

        // Invalide le cache dashboard
        Cache::forget('dashboard_stats_'.$sale->user_id);
    }
}
