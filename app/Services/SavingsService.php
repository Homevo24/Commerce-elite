<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PersonalReserve;
use App\Models\Sale;
use App\Models\Saving;
use App\Models\User;
use App\Notifications\PersonalReserveCredited;
use App\Notifications\SavingsObjectiveReached;

class SavingsService
{
    /**
     * Calcule et enregistre l'épargne automatique après une vente.
     * Appelé par SaleObserver::created()
     */
    public function processSaving(Sale $sale): ?Saving
    {
        $user = $sale->user;

        if (! $user->savings_auto_enabled) {
            return null;
        }

        if ((float) $user->savings_rate <= 0) {
            return null;
        }

        $base = $user->savings_base === 'profit'
            ? (float) $sale->profit_amount
            : (float) $sale->total_amount;

        if ($base <= 0) {
            return null;
        }

        $amount = (int) round($base * ((float) $user->savings_rate / 100));

        if ($amount <= 0) {
            return null;
        }

        $saving = Saving::create([
            'user_id' => $user->id,
            'amount' => $amount,
            'source' => 'auto_'.$user->savings_frequency,
            'period_type' => $user->savings_frequency,
            'description' => 'Épargne automatique — Facture #'.$sale->invoice_number,
            'date' => today(),
        ]);

        // Notifie si l'objectif mensuel vient d'être atteint pour la première fois
        $objective = (float) ($user->monthly_objective ?? 0);

        if ($objective > 0) {
            $progress = $this->getMonthlyProgress($user);

            if ($progress['percentage'] >= 100
                && ($progress['total_saved'] - $amount) < $objective
            ) {
                $user->notify(new SavingsObjectiveReached($progress['total_saved'], $objective));
            }
        }

        return $saving;
    }

    /**
     * Calcule et enregistre la Réserve Personnelle après une vente.
     * Appelé par SaleObserver::created()
     */
    public function processPersonalReserve(Sale $sale): ?PersonalReserve
    {
        $user = $sale->user;

        if ((float) $user->reserve_rate <= 0) {
            return null;
        }

        $amount = (int) round((float) $sale->profit_amount * ((float) $user->reserve_rate / 100));

        if ($amount <= 0) {
            return null;
        }

        if ($user->reserve_frequency === 'weekly') {
            $alreadyThisWeek = PersonalReserve::where('user_id', $user->id)
                ->where('source', 'auto')
                ->whereBetween('date', [
                    now()->startOfWeek()->toDateString(),
                    now()->endOfWeek()->toDateString(),
                ])->exists();

            if ($alreadyThisWeek) {
                return null;
            }
        }

        if ($user->reserve_frequency === 'monthly') {
            $alreadyThisMonth = PersonalReserve::where('user_id', $user->id)
                ->where('source', 'auto')
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->exists();

            if ($alreadyThisMonth) {
                return null;
            }
        }

        $reserve = PersonalReserve::create([
            'user_id' => $user->id,
            'amount' => $amount,
            'source' => 'auto',
            'description' => 'Réserve Personnelle automatique — '.now()->format('d/m/Y'),
            'date' => today(),
        ]);

        $user->notify(new PersonalReserveCredited(
            (float) $amount,
            $user->reserve_frequency
        ));

        return $reserve;
    }

    /**
     * Calcule la progression mensuelle de l'épargne.
     */
    public function getMonthlyProgress(User $user): array
    {
        $totalSaved = (float) Saving::where('user_id', $user->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');

        $objective = (float) ($user->monthly_objective ?? 0);

        $percentage = $objective > 0
            ? (int) min(100, round(($totalSaved / $objective) * 100))
            : 0;

        return [
            'total_saved' => $totalSaved,
            'objective' => $objective,
            'percentage' => $percentage,
            'remaining' => max(0, $objective - $totalSaved),
            'days_left' => now()->daysInMonth - now()->day,
        ];
    }

    /**
     * Données pour le graphique épargne (série journalière sur N jours glissants).
     *
     * @param  int  $periodDays  7, 30 ou 90
     */
    public function getChartData(User $user, int $periodDays = 30): array
    {
        $periodDays = $this->normalizeChartPeriod($periodDays);
        $data = [];

        for ($i = $periodDays - 1; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $dateStr = $day->toDateString();
            $amount = (int) Saving::where('user_id', $user->id)
                ->where('date', $dateStr)
                ->sum('amount');

            $data[] = [
                'date' => $dateStr,
                'amount' => $amount,
            ];
        }

        return $data;
    }

    /**
     * Données pour le graphique Réserve Personnelle (même fenêtre que l'épargne).
     *
     * @param  int  $periodDays  7, 30 ou 90
     */
    public function getReserveChartData(User $user, int $periodDays = 30): array
    {
        $periodDays = $this->normalizeChartPeriod($periodDays);
        $data = [];

        for ($i = $periodDays - 1; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $dateStr = $day->toDateString();
            $amount = (int) PersonalReserve::where('user_id', $user->id)
                ->where('date', $dateStr)
                ->sum('amount');

            $data[] = [
                'date' => $dateStr,
                'amount' => $amount,
            ];
        }

        return $data;
    }

    private function normalizeChartPeriod(int $periodDays): int
    {
        return in_array($periodDays, [7, 30, 90], true) ? $periodDays : 30;
    }

    /**
     * Statistiques globales épargne.
     */
    public function getStats(User $user): array
    {
        $thisMonth = (float) Saving::where('user_id', $user->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');

        $prevMonth = (float) Saving::where('user_id', $user->id)
            ->whereMonth('date', now()->subMonth()->month)
            ->whereYear('date', now()->subMonth()->year)
            ->sum('amount');

        return [
            'total_all_time' => (float) Saving::where('user_id', $user->id)->sum('amount'),
            'this_month' => $thisMonth,
            'prev_month_savings' => $prevMonth,
            'savings_mom_delta' => $thisMonth - $prevMonth,
            'this_week' => (float) Saving::where('user_id', $user->id)
                ->whereBetween('date', [
                    now()->startOfWeek()->toDateString(),
                    now()->endOfWeek()->toDateString(),
                ])
                ->sum('amount'),
            'reserve_this_month' => (float) PersonalReserve::where('user_id', $user->id)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->sum('amount'),
            'reserve_all_time' => (float) PersonalReserve::where('user_id', $user->id)->sum('amount'),
        ];
    }
}
