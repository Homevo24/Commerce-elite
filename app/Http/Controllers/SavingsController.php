<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SavingsSettingsRequest;
use App\Models\PersonalReserve;
use App\Models\Saving;
use App\Services\SavingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SavingsController extends Controller
{
    public function __construct(private SavingsService $service) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $stats = $this->service->getStats($user);
        $progress = $this->service->getMonthlyProgress($user);

        $savingsQuery = Saving::where('user_id', $user->id)
            ->orderByDesc('date')
            ->orderByDesc('id');

        if ($request->filled('period')) {
            match ($request->period) {
                'this_month' => $savingsQuery->whereMonth('date', now()->month)->whereYear('date', now()->year),
                'this_week' => $savingsQuery->whereBetween('date', [
                    now()->startOfWeek()->toDateString(),
                    now()->endOfWeek()->toDateString(),
                ]),
                'last_30' => $savingsQuery->where('date', '>=', now()->subDays(30)->toDateString()),
                default => null,
            };
        }

        $savings = $savingsQuery->paginate(6, ['*'], 'savings_page')->withQueryString();
        $reserves = PersonalReserve::where('user_id', $user->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(6, ['*'], 'reserves_page')
            ->withQueryString();

        return view('savings.index', array_merge($stats, $progress, [
            'savings' => $savings,
            'reserves' => $reserves,
            'user' => $user,
        ]));
    }

    public function settings(Request $request): View
    {
        return view('savings.settings', ['user' => $request->user()]);
    }

    public function updateSettings(SavingsSettingsRequest $request): RedirectResponse
    {
        $request->user()->update([
            'savings_rate' => $request->savings_rate,
            'savings_frequency' => $request->savings_frequency,
            'savings_base' => $request->savings_base,
            'savings_auto_enabled' => (bool) $request->savings_auto_enabled,
            'reserve_rate' => $request->reserve_rate,
            'reserve_frequency' => $request->reserve_frequency,
            'monthly_objective' => $request->monthly_objective,
        ]);

        Cache::forget('dashboard_stats_'.$request->user()->id);

        return redirect()->route('savings.index')
            ->with('success', "Paramètres d'épargne mis à jour.");
    }

    public function manualSaving(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        Saving::create([
            'user_id' => $request->user()->id,
            'amount' => $data['amount'],
            'source' => 'manual',
            'period_type' => 'monthly',
            'description' => $data['description'] ?? null,
            'date' => today(),
        ]);

        return back()->with('success', 'Épargne manuelle de '.number_format($data['amount'], 0, ',', ' ').' FCFA ajoutée.');
    }

    public function manualReserve(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        PersonalReserve::create([
            'user_id' => $request->user()->id,
            'amount' => $data['amount'],
            'source' => 'manual',
            'description' => $data['description'] ?? null,
            'date' => today(),
        ]);

        return back()->with('success', 'Réserve de '.number_format($data['amount'], 0, ',', ' ').' FCFA ajoutée.');
    }
}
