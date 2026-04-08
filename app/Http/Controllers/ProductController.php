<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\ProductActivityLog;
use App\Services\ProductActivityLogger;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const UNITS = [
        'pièce', 'kg', 'g', 'L', 'cl', 'ml',
        'boîte', 'paquet', 'sac', 'lot', 'carton',
        'bouteille', 'canette', 'brique',
    ];

    public function index(Request $request): View
    {
        $query = Product::query()
            ->where('user_id', auth()->id())
            ->with('stockAlerts');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', '%'.$term.'%')
                    ->orWhere('sku', 'like', '%'.$term.'%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            match ($request->status) {
                'active' => $query->where('is_active', true),
                'inactive' => $query->where('is_active', false),
                default => null,
            };
        }

        $perPage = (int) $request->get('per_page', 15);
        if ($perPage < 1 || $perPage > 60) {
            $perPage = 15;
        }

        $products = $query->orderBy('name')->paginate($perPage)->withQueryString();

        $categories = $this->getUserCategories();

        $activityPerPage = (int) $request->get('activity_per_page', 12);
        if ($activityPerPage < 1 || $activityPerPage > 60) {
            $activityPerPage = 12;
        }

        $activityLogs = ProductActivityLog::query()
            ->where('user_id', auth()->id())
            ->with(['product:id,name,sku'])
            ->latest()
            ->paginate($activityPerPage, ['*'], 'activity_page')
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category', 'status']),
            'activityLogs' => $activityLogs,
        ]);
    }

    public function create(): View
    {
        return view('products.create', [
            'categories' => $this->getUserCategories(),
            'units' => self::UNITS,
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::create([
            'user_id' => auth()->id(),
            ...$request->validated(),
        ]);

        app(ProductActivityLogger::class)->logProductCreated(auth()->id(), $product);

        Cache::forget('dashboard_stats_'.auth()->id());

        return redirect()->route('products.index')
            ->with('success', 'Produit ajouté avec succès.');
    }

    public function show(Product $product): View
    {
        abort_if($product->user_id !== auth()->id(), 403);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        abort_if($product->user_id !== auth()->id(), 403);

        return view('products.edit', [
            'product' => $product,
            'categories' => $this->getUserCategories(),
            'units' => self::UNITS,
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        abort_if($product->user_id !== auth()->id(), 403);

        $before = $product->only([
            'name', 'sku', 'description', 'purchase_price', 'selling_price',
            'stock_quantity', 'alert_threshold', 'unit', 'category', 'is_active',
        ]);

        $product->update($request->validated());
        $product->refresh();

        app(ProductActivityLogger::class)->logProductUpdated(auth()->id(), $product, $before);

        Cache::forget('dashboard_stats_'.auth()->id());

        return redirect()->route('products.index')
            ->with('success', 'Produit mis à jour.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        abort_if($product->user_id !== auth()->id(), 403);

        app(ProductActivityLogger::class)->logProductDeleted(auth()->id(), $product);

        $product->delete();

        Cache::forget('dashboard_stats_'.auth()->id());

        return redirect()->route('products.index')
            ->with('success', 'Produit supprimé.');
    }

    public function lowStock(): View
    {
        $products = Product::query()
            ->where('user_id', auth()->id())
            ->active()
            ->lowStock()
            ->orderBy('stock_quantity')
            ->get();

        return view('products.low-stock', compact('products'));
    }

    public function adjustStock(Request $request, Product $product): RedirectResponse
    {
        abort_if($product->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'operation' => 'required|in:add,remove',
            'reason' => 'nullable|string|max:500',
        ]);

        if ($validated['operation'] === 'remove' && $product->stock_quantity < $validated['quantity']) {
            return back()->with('error', 'Stock insuffisant pour cette opération.');
        }

        $stockBefore = $product->stock_quantity;

        $newStock = app(StockService::class)->updateStock(
            $product,
            $validated['quantity'],
            $validated['operation']
        );

        $product->refresh();

        app(ProductActivityLogger::class)->logStockAdjust(
            auth()->id(),
            $product,
            $validated['operation'],
            $validated['quantity'],
            $stockBefore,
            $newStock,
            $validated['reason'] ?? null,
        );

        Cache::forget('dashboard_stats_'.auth()->id());

        return back()->with('success', 'Stock mis à jour. Nouveau stock : '.$newStock);
    }

    public function search(Request $request): JsonResponse
    {
        $term = $request->get('q', '');

        $products = Product::query()
            ->where('user_id', auth()->id())
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->where(function ($q) use ($term) {
                $q->where('name', 'like', '%'.$term.'%')
                    ->orWhere('sku', 'like', '%'.$term.'%');
            })
            ->limit(20)
            ->get(['id', 'name', 'sku', 'selling_price', 'stock_quantity', 'unit']);

        return response()->json($products);
    }

    private function getUserCategories(): Collection
    {
        return Product::query()
            ->where('user_id', auth()->id())
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();
    }
}
