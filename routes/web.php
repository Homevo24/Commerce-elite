<?php

use App\Http\Controllers\AiRecommendationsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SavingsController;
use App\Services\SavingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Redirection vers login pour les utilisateurs non authentifiés
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/dashboard/stats', [DashboardController::class, 'liveStats'])->name('dashboard.stats');
    Route::get('/api/dashboard/chart', [DashboardController::class, 'chartData'])->name('dashboard.chart');

    // Produits & stocks
    Route::resource('products', ProductController::class);
    Route::get('/products-low-stock', [ProductController::class, 'lowStock'])->name('products.low-stock');
    Route::post('/products/{product}/adjust-stock', [ProductController::class, 'adjustStock'])->name('products.adjust-stock');
    Route::get('/api/products/search', [ProductController::class, 'search'])->name('products.search');

    // Point de Vente & Ventes
    Route::get('/pos', [SalesController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SalesController::class, 'store'])->name('sales.store');
    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
    Route::get('/sales/{sale}', [SalesController::class, 'show'])->name('sales.show');
    Route::get('/sales/{sale}/invoice', [SalesController::class, 'generateInvoice'])->name('sales.invoice');
    Route::post('/sales/{sale}/mark-paid', [SalesController::class, 'markAsPaid'])->name('sales.mark-paid');

    // Recommandations IA
    Route::get('/recommendations', [AiRecommendationsController::class, 'index'])->name('ai.index');
    Route::post('/recommendations/generate', [AiRecommendationsController::class, 'generate'])->name('ai.generate');
    Route::get('/recommendations/export', [AiRecommendationsController::class, 'export'])->name('ai.export');
    Route::post('/recommendations/validate-all', [AiRecommendationsController::class, 'validateAll'])->name('ai.validate-all');
    Route::post('/recommendations/ignore-all', [AiRecommendationsController::class, 'ignoreAll'])->name('ai.ignore-all');
    Route::post('/recommendations/reset', [AiRecommendationsController::class, 'resetPending'])->name('ai.reset');
    Route::get('/recommendations/restock-list/pdf', [AiRecommendationsController::class, 'exportValidatedPdf'])->name('ai.restock-pdf');
    Route::post('/recommendations/restock-list/confirm', [AiRecommendationsController::class, 'confirmRestocked'])->name('ai.restock-confirm');
    Route::post('/recommendations/{recommendation}/quantity', [AiRecommendationsController::class, 'updateQuantity'])->name('ai.update-quantity');
    Route::post('/recommendations/{recommendation}/ordered', [AiRecommendationsController::class, 'markAsOrdered'])->name('ai.ordered');
    Route::post('/recommendations/{recommendation}/ignore', [AiRecommendationsController::class, 'ignore'])->name('ai.ignore');

    // Épargne & Réserve Personnelle
    Route::get('/savings', [SavingsController::class, 'index'])->name('savings.index');
    Route::get('/savings/settings', [SavingsController::class, 'settings'])->name('savings.settings');
    Route::post('/savings/settings', [SavingsController::class, 'updateSettings'])->name('savings.update-settings');
    Route::post('/savings/manual', [SavingsController::class, 'manualSaving'])->name('savings.manual');
    Route::post('/savings/reserve/manual', [SavingsController::class, 'manualReserve'])->name('savings.reserve-manual');
    Route::get('/api/savings/chart', function (Request $request) {
        $service = app(SavingsService::class);
        $period = (int) $request->query('period', 30);
        if (! in_array($period, [7, 30, 90], true)) {
            $period = 30;
        }
        $user = $request->user();

        return response()->json([
            'savings' => $service->getChartData($user, $period),
            'reserves' => $service->getReserveChartData($user, $period),
            'period' => $period,
        ]);
    })->name('savings.chart');

    // Notifications
    Route::get('/notifications', [NotificationsController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationsController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationsController::class, 'markAsRead'])->name('notifications.read');
    Route::delete('/notifications/{id}', [NotificationsController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications', [NotificationsController::class, 'destroyAll'])->name('notifications.destroy-all');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
