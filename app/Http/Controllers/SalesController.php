<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SalesController extends Controller
{
    public function index(Request $request): View
    {
        $query = Sale::query()
            ->where('user_id', auth()->id())
            ->with(['saleItems.product'])
            ->orderByDesc('created_at');

        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $perPage = (int) $request->get('per_page', 15);
        if ($perPage < 1 || $perPage > 60) {
            $perPage = 15;
        }

        $sales = $query->paginate($perPage)->withQueryString();
        $totalDisplayed = $query->sum('total_amount');

        return view('sales.index', [
            'sales' => $sales,
            'totalDisplayed' => $totalDisplayed,
            'filters' => $request->only(['date_from', 'date_to', 'payment_method', 'payment_status']),
        ]);
    }

    public function create(): View
    {
        $products = Product::query()
            ->where('user_id', auth()->id())
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $categories = $products->pluck('category')->filter()->unique()->sort()->values();

        $salesTodayCount = Sale::query()
            ->where('user_id', auth()->id())
            ->whereDate('sale_date', today())
            ->count();

        return view('sales.create', compact('products', 'categories', 'salesTodayCount'));
    }

    public function store(SaleRequest $request): RedirectResponse
    {
        $sale = DB::transaction(function () use ($request) {
            $items = $request->input('items');

            // ── a. Calcul des totaux ───────────────────────────────────────
            $totalAmount = 0;
            $profitAmount = 0;
            $enrichedItems = [];

            foreach ($items as $item) {
                $product = Product::query()
                    ->where('user_id', auth()->id())
                    ->whereKey($item['product_id'])
                    ->firstOrFail();

                $qty = (int) $item['quantity'];
                $unitPrice = (float) $item['unit_price'];
                $purchasePrice = (float) $product->purchase_price;

                $subtotal = $qty * $unitPrice;
                $totalAmount += $subtotal;
                $profitAmount += $qty * ($unitPrice - $purchasePrice);

                $enrichedItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'purchase_price' => $purchasePrice,
                    'subtotal' => $subtotal,
                ];
            }

            // ── b. Statut de paiement ──────────────────────────────────────
            $paidAmount = (float) $request->paid_amount;
            if ($paidAmount >= $totalAmount) {
                $paymentStatus = 'paid';
            } elseif ($paidAmount > 0) {
                $paymentStatus = 'partial';
            } else {
                $paymentStatus = 'pending';
            }

            // ── c. Création de la vente ────────────────────────────────────
            $sale = Sale::create([
                'user_id' => auth()->id(),
                'total_amount' => $totalAmount,
                'profit_amount' => $profitAmount,
                'paid_amount' => $paidAmount,
                'payment_status' => $paymentStatus,
                'payment_method' => $request->payment_method,
                'sale_date' => now(),
                'notes' => $request->notes,
            ]);

            // ── d. Création des lignes (SaleItemObserver décrémente le stock)
            foreach ($enrichedItems as $itemData) {
                SaleItem::create(array_merge(['sale_id' => $sale->id], $itemData));
            }

            return $sale;
        });

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', "Vente enregistrée ! Facture #{$sale->invoice_number}");
    }

    public function show(Sale $sale): View
    {
        abort_if($sale->user_id !== auth()->id(), 403);

        $sale->load('saleItems.product');

        return view('sales.show', compact('sale'));
    }

    public function generateInvoice(Sale $sale): Response
    {
        abort_if($sale->user_id !== auth()->id(), 403);

        $sale->load('saleItems.product');
        $user = auth()->user();

        $pdf = Pdf::loadView('invoices.template', compact('sale', 'user'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('facture-'.$sale->invoice_number.'.pdf');
    }

    public function markAsPaid(Sale $sale): RedirectResponse
    {
        abort_if($sale->user_id !== auth()->id(), 403);

        $sale->update([
            'payment_status' => 'paid',
            'paid_amount' => $sale->total_amount,
        ]);

        return back()->with('success', 'Vente marquée comme payée.');
    }
}
