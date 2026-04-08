<?php

namespace App\Http\Controllers;

use App\Models\AiRecommendation;
use App\Services\AiRecommendationService;
use App\Services\AvailableBalanceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AiRecommendationsController extends Controller
{
    public function __construct(
        private AiRecommendationService $service,
        private AvailableBalanceService $balanceService,
    ) {}

    public function index(): View
    {
        $availableBalance = $this->balanceService->getAvailableBalance(auth()->user());
        $data = array_merge(
            $this->service->getGroupedRecommendations(auth()->user()),
            [
                'validated' => $this->service->getValidatedRecommendations(auth()->user()),
                'available_balance' => $availableBalance,
            ]
        );

        return view('ai-recommendations.index', $data);
    }

    public function generate(): RedirectResponse
    {
        $recommendations = $this->service->generateRecommendations(auth()->user());

        if ($recommendations->isEmpty()) {
            return redirect()->route('ai.index')
                ->with('info', 'Tous vos stocks sont suffisants pour 30 jours.');
        }

        return redirect()->route('ai.index')
            ->with('success', $recommendations->count().' recommandation(s) générée(s).');
    }

    public function export(): Response
    {
        $text = $this->service->exportToText(auth()->user());

        return response($text, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="liste-achat-'.now()->format('Y-m-d').'.txt"',
        ]);
    }

    public function markAsOrdered(AiRecommendation $recommendation): RedirectResponse
    {
        abort_if($recommendation->user_id !== auth()->id(), 403);

        $recommendation->update([
            'status' => 'ordered',
            'stock_at_validation' => (float) $recommendation->product->stock_quantity,
            'validated_at' => now(),
        ]);

        return back()->with('success', 'Produit ajouté à la liste de réapprovisionnement : '.$recommendation->product->name.'.');
    }

    public function updateQuantity(Request $request, AiRecommendation $recommendation): RedirectResponse
    {
        abort_if($recommendation->user_id !== auth()->id(), 403);

        if ($recommendation->status !== 'pending') {
            return back()->with('warning', 'Seules les recommandations en attente peuvent être ajustées.');
        }

        $data = $request->validate([
            'recommended_quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
        ]);

        $recommendation->update([
            'recommended_quantity' => (int) $data['recommended_quantity'],
        ]);

        return back()->with('success', 'Quantité de réapprovisionnement mise à jour pour '.$recommendation->product->name.'.');
    }

    public function ignore(AiRecommendation $recommendation): RedirectResponse
    {
        abort_if($recommendation->user_id !== auth()->id(), 403);

        $recommendation->update(['status' => 'ignored']);

        return back();
    }

    public function validateAll(): RedirectResponse
    {
        $pending = AiRecommendation::query()
            ->with('product')
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->get();

        if ($pending->isEmpty()) {
            return back()->with('info', 'Aucune recommandation en attente à valider.');
        }

        $now = now();
        foreach ($pending as $rec) {
            $rec->update([
                'status' => 'ordered',
                'stock_at_validation' => (float) ($rec->product?->stock_quantity ?? 0),
                'validated_at' => $now,
            ]);
        }

        return back()->with('success', $pending->count().' recommandation(s) validée(s) pour réapprovisionnement.');
    }

    public function ignoreAll(): RedirectResponse
    {
        $count = AiRecommendation::query()
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->update(['status' => 'ignored']);

        if ($count === 0) {
            return back()->with('info', 'Aucune recommandation en attente à ignorer.');
        }

        return back()->with('success', $count.' recommandation(s) ignorée(s).');
    }

    public function resetPending(): RedirectResponse
    {
        $deleted = AiRecommendation::query()
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'ignored'])
            ->delete();

        if ($deleted === 0) {
            return back()->with('info', 'Aucune recommandation à réinitialiser.');
        }

        return back()->with('success', 'Recommandations réinitialisées.');
    }

    public function exportValidatedPdf(): Response|RedirectResponse
    {
        $data = $this->service->getValidatedRestockPdfData(auth()->user());

        if ($data['count'] === 0) {
            return redirect()->route('ai.index')
                ->with('info', 'Aucune recommandation validée à exporter.');
        }

        $pdf = Pdf::loadView('ai-recommendations.restock-pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('liste-reapprovisionnement-'.now()->format('Y-m-d').'.pdf');
    }

    public function confirmRestocked(): RedirectResponse
    {
        $ordered = AiRecommendation::query()
            ->with('product')
            ->where('user_id', auth()->id())
            ->where('status', 'ordered')
            ->get();

        if ($ordered->isEmpty()) {
            return back()->with('info', 'Aucune ligne validée à clôturer.');
        }

        $closableIds = [];
        $blockedItems = [];

        foreach ($ordered as $rec) {
            $product = $rec->product;
            $baseline = $rec->stock_at_validation;

            if (! $product || $baseline === null) {
                $blockedItems[] = $product?->name ?? 'Produit inconnu';
                continue;
            }

            $requiredStock = (float) $baseline + (float) $rec->recommended_quantity;
            $currentStock = (float) $product->stock_quantity;

            if ($currentStock >= $requiredStock) {
                $closableIds[] = $rec->id;
                continue;
            }

            $blockedItems[] = $product->name;
        }

        if (! empty($closableIds)) {
            AiRecommendation::query()->whereIn('id', $closableIds)->delete();
        }

        if (! empty($closableIds) && empty($blockedItems)) {
            return back()->with('success', 'Réapprovisionnement confirmé. La liste validée a été clôturée.');
        }

        if (! empty($closableIds)) {
            return back()->with(
                'warning',
                'Certaines lignes n\'ont pas été clôturées: stock non encore réapprovisionné pour '.implode(', ', $blockedItems).'.'
            );
        }

        return back()->with(
            'info',
            'Réapprovisionnement non détecté dans le stock. Mettez à jour les produits avant confirmation.'
        );
    }
}
