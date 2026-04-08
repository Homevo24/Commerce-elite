<?php

namespace App\Http\Controllers;

use App\Models\PersonalReserve;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Saving;
use App\Models\StockAlert;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $stats = $this->computeStats($request->user()->id);

        return view('dashboard.index', $stats);
    }

    public function liveStats(Request $request): JsonResponse
    {
        Cache::forget('dashboard_stats_'.$request->user()->id);

        $stats = $this->computeStats($request->user()->id);

        return response()->json([
            'ca_today' => $stats['ca_today'],
            'ca_yesterday' => $stats['ca_yesterday'],
            'ca_variation' => $stats['ca_variation'],
            'profit_today' => $stats['profit_today'],
            'sales_count_today' => $stats['sales_count_today'],
            'active_alerts' => $stats['active_alerts'],
            'savings_this_month' => $stats['savings_this_month'],
            'monthly_objective' => $stats['monthly_objective'],
            'savings_percentage' => $stats['savings_percentage'],
            'reserve_balance' => $stats['reserve_balance'],
        ]);
    }

    public function chartData(Request $request): JsonResponse
    {
        $userId = $request->user()->id;
        $start = now()->subDays(29)->startOfDay();

        $salesRaw = Sale::query()
            ->where('user_id', $userId)
            ->where('sale_date', '>=', $start)
            ->selectRaw('DATE(sale_date) as day, SUM(total_amount) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $savingsRaw = Saving::query()
            ->where('user_id', $userId)
            ->where('date', '>=', $start->toDateString())
            ->selectRaw('date as day, SUM(amount) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $salesEvolution = [];
        $savingsEvolution = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $salesEvolution[] = ['date' => $date, 'amount' => (float) ($salesRaw[$date] ?? 0)];
            $savingsEvolution[] = ['date' => $date, 'amount' => (float) ($savingsRaw[$date] ?? 0)];
        }

        // Histogramme dashboard : 6 barres = les 6 derniers jours (1 jour par barre, ordre ancien → récent).
        $salesBars = [];
        foreach (array_slice($salesEvolution, -6) as $row) {
            $day = $row['date'];
            $salesBars[] = [
                'label' => $this->formatSalesBarDayLabel($day),
                'amount' => round((float) $row['amount'], 2),
                'start_date' => $day,
                'end_date' => $day,
            ];
        }

        $highlightIndex = 5;
        $maxAmount = -1.0;
        foreach ($salesBars as $idx => $bar) {
            if ($bar['amount'] > $maxAmount) {
                $maxAmount = $bar['amount'];
                $highlightIndex = $idx;
            }
        }
        if ($maxAmount <= 0) {
            $highlightIndex = 5;
        }

        return response()->json([
            'sales_evolution' => $salesEvolution,
            'savings_evolution' => $savingsEvolution,
            'sales_bars' => $salesBars,
            'highlight_index' => $highlightIndex,
        ]);
    }

    private function formatSalesBarDayLabel(string $date): string
    {
        // Format court demandé : jour/mois (ex: 01/04), sans nom du jour.
        return Carbon::parse($date)->format('d/m');
    }

    private function computeStats(int $userId): array
    {
        return Cache::remember('dashboard_stats_'.$userId, 300, function () use ($userId) {
            $user = User::find($userId);

            $caToday = (float) Sale::query()
                ->where('user_id', $userId)
                ->today()
                ->sum('total_amount');

            $caYesterday = (float) Sale::query()
                ->where('user_id', $userId)
                ->whereDate('sale_date', today()->subDay())
                ->sum('total_amount');

            $caVariation = $caYesterday > 0
                ? round(($caToday - $caYesterday) / $caYesterday * 100, 2)
                : 0.0;

            $profitToday = (float) Sale::query()
                ->where('user_id', $userId)
                ->today()
                ->sum('profit_amount');

            $salesCountToday = Sale::query()
                ->where('user_id', $userId)
                ->today()
                ->count();

            $activeAlerts = StockAlert::query()
                ->where('user_id', $userId)
                ->unread()
                ->count();

            $topProducts = SaleItem::query()
                ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
                ->join('products', 'sale_items.product_id', '=', 'products.id')
                ->where('sales.user_id', $userId)
                ->whereYear('sales.sale_date', now()->year)
                ->whereMonth('sales.sale_date', now()->month)
                ->whereNotNull('sale_items.product_id')
                ->selectRaw('products.id, products.name, SUM(sale_items.quantity) as total_qty')
                ->groupBy('products.id', 'products.name')
                ->orderByDesc('total_qty')
                ->limit(5)
                ->get();

            $recentSales = Sale::query()
                ->where('user_id', $userId)
                ->with('saleItems.product')
                ->orderByDesc('sale_date')
                ->limit(10)
                ->get();

            $savingsThisMonth = (float) Saving::query()
                ->where('user_id', $userId)
                ->thisMonth()
                ->sum('amount');

            $monthlyObjective = (float) ($user->monthly_objective ?? 0);

            $savingsPercentage = $monthlyObjective > 0
                ? round(($savingsThisMonth / $monthlyObjective) * 100, 2)
                : 0.0;

            $reserveBalance = (float) PersonalReserve::query()
                ->where('user_id', $userId)
                ->whereYear('date', now()->year)
                ->whereMonth('date', now()->month)
                ->sum('amount');

            $lowStockProducts = Product::query()
                ->where('user_id', $userId)
                ->active()
                ->lowStock()
                ->get();

            return [
                'ca_today' => $caToday,
                'ca_yesterday' => $caYesterday,
                'ca_variation' => $caVariation,
                'profit_today' => $profitToday,
                'sales_count_today' => $salesCountToday,
                'active_alerts' => $activeAlerts,
                'top_products' => $topProducts,
                'recent_sales' => $recentSales,
                'savings_this_month' => $savingsThisMonth,
                'monthly_objective' => $monthlyObjective,
                'savings_percentage' => $savingsPercentage,
                'reserve_balance' => $reserveBalance,
                'low_stock_products' => $lowStockProducts,
            ];
        });
    }
}
