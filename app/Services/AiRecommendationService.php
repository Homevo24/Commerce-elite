<?php

namespace App\Services;

use App\Models\AiRecommendation;
use App\Models\Product;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Support\Collection;

class AiRecommendationService
{
    private const PRIORITY_ORDER_SQL = "CASE priority
        WHEN 'urgent' THEN 1
        WHEN 'high'   THEN 2
        WHEN 'medium' THEN 3
        WHEN 'low'    THEN 4
        ELSE 5
    END";

    /**
     * Analyse les ventes des 30 derniers jours et génère des recommandations d'achat.
     */
    public function generateRecommendations(User $user): Collection
    {
        $budget = max(0.0, app(AvailableBalanceService::class)->getAvailableBalance($user));

        $products = Product::where('user_id', $user->id)
            ->where('is_active', true)
            ->get();

        // Supprime les anciennes recommandations en attente
        AiRecommendation::where('user_id', $user->id)
            ->where('status', 'pending')
            ->delete();

        $candidates = collect();

        foreach ($products as $product) {
            $soldQty = SaleItem::whereHas('sale', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->where('sale_date', '>=', now()->subDays(30));
            })->where('product_id', $product->id)->sum('quantity');

            if ($soldQty == 0) {
                continue;
            }

            $avgDailyQty = $soldQty / 30;

            $daysLeft = $avgDailyQty > 0
                ? round($product->stock_quantity / $avgDailyQty)
                : 999;

            if ($daysLeft >= 30) {
                continue;
            }

            $stockNeeded = (int) ceil($avgDailyQty * 30);
            $qtyToOrder = max(1, $stockNeeded - $product->stock_quantity);

            $priority = match (true) {
                $daysLeft < 7 => 'urgent',
                $daysLeft < 14 => 'high',
                $daysLeft < 21 => 'medium',
                default => 'low',
            };

            $reason = sprintf(
                'Moyenne : %s vente(s)/jour sur 30 jours. '
                .'Stock actuel : %s %s = %s jour(s) restant(s). '
                .'Stock recommandé pour 30 jours : %s %s.',
                number_format($avgDailyQty, 1),
                $product->stock_quantity,
                $product->unit,
                $daysLeft,
                $stockNeeded,
                $product->unit
            );

            $candidates->push([
                'product' => $product,
                'qty' => (int) $qtyToOrder,
                'priority' => $priority,
                'reason' => $reason,
                'daysLeft' => (int) $daysLeft,
            ]);
        }

        if ($candidates->isEmpty()) {
            return collect();
        }

        $priorityOrder = ['urgent' => 1, 'high' => 2, 'medium' => 3, 'low' => 4];
        $candidates = $candidates->sort(function ($a, $b) use ($priorityOrder) {
            $pa = $priorityOrder[$a['priority']] ?? 99;
            $pb = $priorityOrder[$b['priority']] ?? 99;
            if ($pa !== $pb) return $pa <=> $pb;
            return ($a['daysLeft'] ?? 999) <=> ($b['daysLeft'] ?? 999);
        })->values();

        $recommendations = collect();
        $remaining = $budget;

        foreach ($candidates as $item) {
            /** @var Product $product */
            $product = $item['product'];
            $wantedQty = (int) $item['qty'];
            $unitCost = (float) $product->purchase_price;

            $finalQty = $wantedQty;
            $budgetNote = '';

            if ($unitCost > 0) {
                $affordable = (int) floor($remaining / $unitCost);
                if ($affordable <= 0) {
                    continue; // pas de budget pour 1 unité -> on n'affiche pas de reco
                }
                if ($affordable < $wantedQty) {
                    $finalQty = $affordable;
                    $budgetNote = sprintf(
                        ' Budget : solde disponible limité — quantité ajustée à %s %s.',
                        $finalQty,
                        $product->unit
                    );
                }
                $remaining -= $finalQty * $unitCost;
            }

            $rec = AiRecommendation::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'recommended_quantity' => $finalQty,
                'reason' => $item['reason'].$budgetNote,
                'priority' => $item['priority'],
                'status' => 'pending',
                'generated_at' => now(),
            ]);

            $recommendations->push($rec->load('product'));
        }

        return $recommendations;
    }

    /**
     * Retourne les recommandations en attente, groupées par priorité.
     */
    public function getGroupedRecommendations(User $user): array
    {
        $recs = AiRecommendation::with('product')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->orderByRaw(self::PRIORITY_ORDER_SQL)
            ->get();

        return [
            'urgent' => $recs->where('priority', 'urgent'),
            'high' => $recs->where('priority', 'high'),
            'medium' => $recs->where('priority', 'medium'),
            'low' => $recs->where('priority', 'low'),
            'total' => $recs->count(),
            'estimated_cost' => $recs->sum(function ($r) {
                return $r->recommended_quantity * (float) $r->product->purchase_price;
            }),
            'last_generated' => $recs->max('generated_at'),
        ];
    }

    /**
     * Retourne les recommandations validees (status=ordered) avec resume.
     */
    public function getValidatedRecommendations(User $user): array
    {
        $recs = AiRecommendation::with('product')
            ->where('user_id', $user->id)
            ->where('status', 'ordered')
            ->orderByRaw(self::PRIORITY_ORDER_SQL)
            ->get();

        return [
            'items' => $recs,
            'count' => $recs->count(),
            'total_quantity' => (int) $recs->sum('recommended_quantity'),
            'estimated_cost' => $recs->sum(function ($r) {
                return $r->recommended_quantity * (float) $r->product->purchase_price;
            }),
        ];
    }

    /**
     * Génère un export texte de la liste d'achat.
     */
    public function exportToText(User $user): string
    {
        $data = $this->getGroupedRecommendations($user);
        $lines = [];

        $lines[] = '+======================================+';
        $lines[] = '|   LISTE D\'ACHAT — COMMERCEELITE      |';
        $lines[] = '+======================================+';
        $lines[] = 'Generee le : '.now()->format('d/m/Y a H:i');
        $lines[] = 'Boutique : '.$user->shop_name;
        $lines[] = '';

        $sections = [
            'urgent' => '[URGENT] Commander immediatement',
            'high' => '[HAUTE PRIORITE] Cette semaine',
            'medium' => '[PRIORITE MOYENNE] Dans 15 jours',
            'low' => '[BASSE PRIORITE] Prochaine commande',
        ];

        foreach ($sections as $priority => $label) {
            $items = $data[$priority];
            if ($items->isEmpty()) {
                continue;
            }
            $lines[] = '';
            $lines[] = $label;
            $lines[] = str_repeat('-', 40);
            foreach ($items as $rec) {
                $lines[] = sprintf(
                    '* %-25s -> %s %s (Cout estime : %s FCFA)',
                    $rec->product->name,
                    $rec->recommended_quantity,
                    $rec->product->unit,
                    number_format($rec->recommended_quantity * (float) $rec->product->purchase_price, 0, ',', ' ')
                );
            }
        }

        $lines[] = '';
        $lines[] = str_repeat('=', 40);
        $lines[] = sprintf(
            'TOTAL ESTIME : %s FCFA',
            number_format($data['estimated_cost'], 0, ',', ' ')
        );
        $lines[] = '';
        $lines[] = 'COMMERCEELITE — www.commerceelite.bj';

        return implode("\n", $lines);
    }

    /**
     * Construit les donnees de la liste validee pour export PDF.
     */
    public function getValidatedRestockPdfData(User $user): array
    {
        $validated = $this->getValidatedRecommendations($user);
        $items = $validated['items'];

        $grouped = [
            'urgent' => $items->where('priority', 'urgent')->values(),
            'high' => $items->where('priority', 'high')->values(),
            'medium' => $items->where('priority', 'medium')->values(),
            'low' => $items->where('priority', 'low')->values(),
        ];

        return [
            'user' => $user,
            'generatedAt' => now(),
            'grouped' => $grouped,
            'count' => $validated['count'],
            'totalQuantity' => $validated['total_quantity'],
            'estimatedCost' => $validated['estimated_cost'],
        ];
    }
}
