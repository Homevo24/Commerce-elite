@extends('layouts.app')

@section('title', 'Gestion des stocks')

@section('content')

{{-- En-tête --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h2 class="text-base font-medium text-gray-500">{{ $products->total() }} produit(s) au total</h2>
    </div>
    <a href="{{ route('products.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-white shadow-sm transition-opacity hover:opacity-90"
       style="background-color:#001233">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Ajouter un produit
    </a>
</div>

{{-- Lien stock bas --}}
@php
    $lowCount = \App\Models\StockAlert::where('user_id', auth()->id())->where('is_read', false)->count();
@endphp
@if($lowCount > 0)
<div class="mb-4 flex items-center gap-3 px-4 py-2.5 rounded-lg border text-sm"
     style="background:#F4A261; border-color:#fde68a; color:#C1440E">
    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
    </svg>
    <span><strong>{{ $lowCount }}</strong> alerte(s) de stock actives —</span>
    <a href="{{ route('products.low-stock') }}" class="font-semibold underline" style="color:#001233">
        Voir les produits en stock bas
    </a>
</div>
@endif

{{-- Filtres : menus custom (bottom sheet < sm, liste sous le champ ≥ sm) --}}
<form method="GET" action="{{ route('products.index') }}"
      x-data="{
          catOpen: false,
          statOpen: false,
          category: @js($filters['category'] ?? ''),
          status: @js($filters['status'] ?? ''),
          perPage: @js(request('per_page', '')),
          activityPerPage: @js(request('activity_per_page', '')),
          categoryLabel() {
              if (this.category === '') return 'Toutes';
              return this.category.charAt(0).toUpperCase() + this.category.slice(1);
          },
          statusLabel() {
              if (this.status === '') return 'Tous';
              if (this.status === 'active') return 'Actifs';
              return 'Inactifs';
          },
          init() {
              const isMobile = window.matchMedia('(max-width: 639px)').matches;
              if (isMobile) {
                  if (!this.perPage) this.perPage = 6;
                  if (!this.activityPerPage) this.activityPerPage = 6;
              } else {
                  // Desktop : on laisse la pagination par défaut côté serveur
                  if (this.perPage === 6) this.perPage = '';
                  if (this.activityPerPage === 6) this.activityPerPage = '';
              }
          }
      }"
      @keydown.escape.window="catOpen = false; statOpen = false"
      class="bg-white rounded-lg border border-gray-200 shadow-sm px-4 sm:px-5 py-4 mb-5 flex min-w-0 max-w-full flex-wrap gap-3 items-end">
    <input type="hidden" name="category" :value="category">
    <input type="hidden" name="status" :value="status">
    <input type="hidden" name="per_page" :value="perPage">
    <input type="hidden" name="activity_per_page" :value="activityPerPage">
    <div class="w-full min-w-0 sm:flex-1 sm:min-w-48">
        <label class="block text-xs font-medium text-gray-600 mb-1">Recherche</label>
        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
               placeholder="Nom ou SKU..."
               class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-gray-400 py-1.5"/>
    </div>
    <div class="relative w-full min-w-0 max-w-full sm:w-44 sm:max-w-none"
         @click.outside="catOpen = false">
        <label class="block text-xs font-medium text-gray-600 mb-1">Catégorie</label>
        <button type="button"
                @click.stop="catOpen = !catOpen; statOpen = false"
                class="flex w-full min-w-0 items-center justify-between gap-2 rounded-md border border-gray-300 bg-white px-3 py-1.5 text-left text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#001233]/20">
            <span class="truncate" x-text="categoryLabel()"></span>
            <svg class="h-4 w-4 shrink-0 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>
        <div x-show="catOpen" x-cloak
             class="absolute left-0 right-0 top-full z-50 mt-1 hidden max-h-60 overflow-y-auto rounded-md border border-gray-200 bg-white py-1 shadow-lg sm:block">
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="category === '' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="category = ''; catOpen = false">Toutes</button>
            @foreach($categories as $cat)
                <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                        :class="category === @js($cat) ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                        @click.stop="category = @js($cat); catOpen = false">{{ ucfirst($cat) }}</button>
            @endforeach
        </div>
        <div x-show="catOpen" x-cloak
             class="fixed inset-0 z-[100] flex flex-col justify-end sm:hidden">
            <div class="absolute inset-0 bg-black/40" aria-hidden="true" @click="catOpen = false"></div>
            <div class="relative mx-0 max-h-[min(70vh,calc(100dvh-1rem))] w-full overflow-y-auto rounded-t-2xl border border-gray-200 bg-white shadow-2xl"
                 @click.stop>
                <div class="sticky top-0 flex items-center justify-between border-b border-gray-100 bg-white px-4 py-3">
                    <span class="text-sm font-semibold text-gray-800">Catégorie</span>
                    <button type="button" class="rounded-lg p-2 text-gray-500 hover:bg-[#e9ecef]" @click="catOpen = false" aria-label="Fermer">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="py-1 pb-6">
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="category === '' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="category = ''; catOpen = false">Toutes</button>
                    @foreach($categories as $cat)
                        <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                                :class="category === @js($cat) ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                                @click.stop="category = @js($cat); catOpen = false">{{ ucfirst($cat) }}</button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="relative w-full min-w-0 max-w-full sm:w-40 sm:max-w-none"
         @click.outside="statOpen = false">
        <label class="block text-xs font-medium text-gray-600 mb-1">Statut</label>
        <button type="button"
                @click.stop="statOpen = !statOpen; catOpen = false"
                class="flex w-full min-w-0 items-center justify-between gap-2 rounded-md border border-gray-300 bg-white px-3 py-1.5 text-left text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#001233]/20">
            <span class="truncate" x-text="statusLabel()"></span>
            <svg class="h-4 w-4 shrink-0 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>
        <div x-show="statOpen" x-cloak
             class="absolute left-0 right-0 top-full z-50 mt-1 hidden max-h-60 overflow-y-auto rounded-md border border-gray-200 bg-white py-1 shadow-lg sm:block">
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="status === '' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="status = ''; statOpen = false">Tous</button>
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="status === 'active' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="status = 'active'; statOpen = false">Actifs</button>
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="status === 'inactive' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="status = 'inactive'; statOpen = false">Inactifs</button>
        </div>
        <div x-show="statOpen" x-cloak
             class="fixed inset-0 z-[100] flex flex-col justify-end sm:hidden">
            <div class="absolute inset-0 bg-black/40" aria-hidden="true" @click="statOpen = false"></div>
            <div class="relative mx-0 max-h-[min(70vh,calc(100dvh-1rem))] w-full overflow-y-auto rounded-t-2xl border border-gray-200 bg-white shadow-2xl"
                 @click.stop>
                <div class="sticky top-0 flex items-center justify-between border-b border-gray-100 bg-white px-4 py-3">
                    <span class="text-sm font-semibold text-gray-800">Statut</span>
                    <button type="button" class="rounded-lg p-2 text-gray-500 hover:bg-[#e9ecef]" @click="statOpen = false" aria-label="Fermer">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="py-1 pb-6">
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="status === '' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="status = ''; statOpen = false">Tous</button>
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="status === 'active' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="status = 'active'; statOpen = false">Actifs</button>
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="status === 'inactive' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="status = 'inactive'; statOpen = false">Inactifs</button>
                </div>
            </div>
        </div>
    </div>
    <button type="submit"
            class="w-full sm:w-auto px-4 py-2 rounded-md text-sm font-semibold text-white"
            style="background-color:#001233">
        Filtrer
    </button>
    @if(array_filter($filters ?? []))
        <a href="{{ route('products.index') }}" class="w-full sm:w-auto px-3 py-2 rounded-md text-sm text-center text-gray-500 hover:bg-[#e9ecef]">Réinitialiser</a>
    @endif
</form>

{{-- Tableau --}}
<div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden"
     x-data="stockModal()">

    @if($products->isEmpty())
        <div class="py-16 text-center text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <p class="text-sm font-medium">Aucun produit trouvé.</p>
            <a href="{{ route('products.create') }}" class="mt-2 inline-block text-sm font-semibold" style="color:#001233">
                Ajouter votre premier produit →
            </a>
        </div>
    @else
    {{-- Mobile : liste en cards (clic = détail produit) --}}
    <div class="sm:hidden">
        <div class="divide-y divide-gray-100">
            @foreach($products as $product)
                @php
                    $stockOk     = $product->stock_quantity > $product->alert_threshold;
                    $stockLow    = $product->stock_quantity > 0 && $product->stock_quantity <= $product->alert_threshold;
                    $outOfStock  = $product->stock_quantity <= 0;
                @endphp
                <a href="{{ route('products.show', $product) }}"
                   class="block px-4 py-4 bg-white hover:bg-[#fafbfc] active:bg-[#f5f6f7] transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-semibold text-gray-800 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-400 font-mono mt-0.5 truncate">{{ $product->sku }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $product->category ? ucfirst($product->category) : '—' }}
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-sm font-bold text-gray-900 whitespace-nowrap">
                                {{ number_format((float)$product->selling_price, 0, ',', ' ') }} <span class="text-xs font-medium text-gray-400">F</span>
                            </p>
                            <div class="mt-1 flex items-center justify-end gap-2">
                                @if($product->is_active)
                                    <span class="text-[11px] px-2 py-0.5 rounded-full" style="background:#f0fdf4;color:#1A7A4A">Actif</span>
                                @else
                                    <span class="text-[11px] px-2 py-0.5 rounded-full bg-[#e9ecef] text-gray-400">Inactif</span>
                                @endif
                                @if($outOfStock)
                                    <span class="text-[11px] px-2 py-0.5 rounded-full font-semibold" style="background:#fef2f2; color:#780000">Rupture</span>
                                @elseif($stockLow)
                                    <span class="text-[11px] px-2 py-0.5 rounded-full font-semibold" style="background:#F4A261; color:#C1440E">
                                        {{ $product->stock_quantity }} {{ $product->unit }}
                                    </span>
                                @else
                                    <span class="text-[11px] px-2 py-0.5 rounded-full" style="background:#f0fdf4; color:#1A7A4A">
                                        {{ $product->stock_quantity }} {{ $product->unit }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center justify-between">
                        <span class="text-xs text-gray-400">Voir détails</span>
                        <svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>

        @if($products->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between bg-white">
                @php
                    $prev = $products->previousPageUrl();
                    $next = $products->nextPageUrl();
                @endphp
                <a href="{{ $prev ?? '#' }}"
                   class="inline-flex items-center justify-center h-10 w-10 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-[#e9ecef] transition-colors {{ $prev ? '' : 'opacity-40 pointer-events-none' }}"
                   aria-label="Page précédente">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <span class="text-xs text-gray-400">{{ $products->currentPage() }} / {{ $products->lastPage() }}</span>
                <a href="{{ $next ?? '#' }}"
                   class="inline-flex items-center justify-center h-10 w-10 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-[#e9ecef] transition-colors {{ $next ? '' : 'opacity-40 pointer-events-none' }}"
                   aria-label="Page suivante">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        @endif
    </div>

    {{-- Desktop : tableau complet --}}
    <div class="hidden sm:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#e9ecef] text-xs uppercase text-gray-500 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3 text-left font-medium">Produit</th>
                    <th class="px-4 py-3 text-left font-medium">Catégorie</th>
                    <th class="px-4 py-3 text-right font-medium">Prix achat</th>
                    <th class="px-4 py-3 text-right font-medium">Prix vente</th>
                    <th class="px-4 py-3 text-right font-medium">Marge</th>
                    <th class="px-4 py-3 text-center font-medium">Stock</th>
                    <th class="px-4 py-3 text-center font-medium">Statut</th>
                    <th class="px-5 py-3 text-right font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($products as $product)
                @php
                    $stockOk     = $product->stock_quantity > $product->alert_threshold;
                    $stockLow    = $product->stock_quantity > 0 && $product->stock_quantity <= $product->alert_threshold;
                    $outOfStock  = $product->stock_quantity <= 0;
                    $margin      = $product->purchase_price > 0
                                    ? round(((float)$product->selling_price - (float)$product->purchase_price) / (float)$product->purchase_price * 100, 1)
                                    : 0;
                @endphp
                <tr class="hover:bg-[#e9ecef] transition-colors">
                    <td class="px-5 py-3">
                        <a href="{{ route('products.show', $product) }}" class="block min-w-0">
                            <p class="font-medium text-gray-800 hover:underline truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-400 font-mono mt-0.5 truncate">{{ $product->sku }}</p>
                        </a>
                    </td>
                    <td class="px-4 py-3 text-gray-600">
                        {{ $product->category ? ucfirst($product->category) : '—' }}
                    </td>
                    <td class="px-4 py-3 text-right text-gray-600">
                        {{ number_format((float)$product->purchase_price, 0, ',', ' ') }}
                    </td>
                    <td class="px-4 py-3 text-right font-medium text-gray-800">
                        {{ number_format((float)$product->selling_price, 0, ',', ' ') }}
                    </td>
                    <td class="px-4 py-3 text-right">
                        <span class="font-semibold {{ $margin >= 20 ? '' : ($margin >= 10 ? '' : 'text-red-500') }}"
                              style="{{ $margin >= 20 ? 'color:#1A7A4A' : ($margin >= 10 ? 'color:#C1440E' : '') }}">
                            {{ $margin }}%
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($outOfStock)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold"
                                  style="background:#fef2f2; color:#780000">
                                0 — Rupture
                            </span>
                        @elseif($stockLow)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold"
                                  style="background:#F4A261; color:#C1440E">
                                {{ $product->stock_quantity }} {{ $product->unit }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium"
                                  style="background:#f0fdf4; color:#1A7A4A">
                                {{ $product->stock_quantity }} {{ $product->unit }}
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($product->is_active)
                            <span class="text-xs px-2 py-0.5 rounded-full" style="background:#f0fdf4;color:#1A7A4A">Actif</span>
                        @else
                            <span class="text-xs px-2 py-0.5 rounded-full bg-[#e9ecef] text-gray-400">Inactif</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-end gap-1 flex-wrap">
                            <a href="{{ route('products.edit', $product) }}"
                               class="px-3 py-1.5 rounded text-xs font-medium text-gray-600 hover:bg-[#e9ecef] transition-colors">
                                Modifier
                            </a>
                            <button type="button"
                                    @click="open = true; productId = {{ $product->id }}; productName = '{{ addslashes($product->name) }}'"
                                    class="px-3 py-1.5 rounded text-xs font-medium hover:bg-blue-50 transition-colors"
                                    style="color:#1E88E5">
                                Ajuster
                            </button>
                            <button type="button"
                                    @click="openDeleteModal('{{ route('products.destroy', $product) }}', '{{ addslashes($product->name) }}')"
                                    class="px-3 py-1.5 rounded text-xs font-medium hover:bg-red-50 transition-colors"
                                    style="color:#780000">
                                Supprimer
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($products->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 hidden sm:block">
        {{ $products->links() }}
    </div>
    @endif

    {{-- ═══ MODALE AJUSTEMENT STOCK (Alpine.js) ═══ --}}
    <div x-show="open" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center"
         @keydown.escape.window="open = false">
        <div class="absolute inset-0 bg-black/40" @click="open = false"></div>

        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md mx-4 p-6" @click.stop>
            <h3 class="text-base font-semibold text-gray-800 mb-1">Ajustement de stock</h3>
            <p class="text-sm text-gray-500 mb-5" x-text="productName"></p>

            {{-- URL absolue depuis APP_URL : évite POST vers /products/... à la racine du domaine (404 Apache sous XAMPP) --}}
            <form method="POST"
                  :action="`{{ rtrim(config('app.url'), '/') }}/products/${productId}/adjust-stock`">
                @csrf

                {{-- Opération --}}
                <div class="flex gap-3 mb-4" x-data="{ op: 'add' }">
                    <label class="flex-1 flex items-center gap-2 px-4 py-3 rounded-lg border cursor-pointer transition-colors"
                           :class="op === 'add' ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">
                        <input type="radio" name="operation" value="add" x-model="op" class="sr-only">
                        <svg class="w-4 h-4" :class="op === 'add' ? 'text-blue-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="text-sm font-medium" :class="op === 'add' ? 'text-blue-700' : 'text-gray-600'">Ajouter</span>
                    </label>
                    <label class="flex-1 flex items-center gap-2 px-4 py-3 rounded-lg border cursor-pointer transition-colors"
                           :class="op === 'remove' ? 'border-red-400 bg-red-50' : 'border-gray-200'">
                        <input type="radio" name="operation" value="remove" x-model="op" class="sr-only">
                        <svg class="w-4 h-4" :class="op === 'remove' ? 'text-red-500' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/>
                        </svg>
                        <span class="text-sm font-medium" :class="op === 'remove' ? 'text-red-600' : 'text-gray-600'">Retirer</span>
                    </label>
                </div>

                {{-- Quantité --}}
                <div class="mb-4">
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Quantité</label>
                    <input type="number" name="quantity" min="1" value="1" required
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-gray-400"/>
                </div>

                {{-- Raison --}}
                <div class="mb-6">
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Raison (optionnel)</label>
                    <input type="text" name="reason" placeholder="Ex: réapprovisionnement fournisseur..."
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-gray-400"/>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="flex-1 py-2.5 rounded-lg text-sm font-semibold text-white transition-opacity hover:opacity-90"
                            style="background-color:#001233">
                        Confirmer
                    </button>
                    <button type="button" @click="open = false"
                            class="flex-1 py-2.5 rounded-lg text-sm font-medium border border-gray-200 text-gray-600 hover:bg-[#e9ecef]">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══ MODALE CONFIRMATION SUPPRESSION (Alpine.js) ═══ --}}
    <div x-show="deleteOpen" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center"
         @keydown.escape.window="closeDeleteModal()">
        <div class="absolute inset-0 bg-black/45" @click="closeDeleteModal()"></div>

        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md mx-4 p-6" @click.stop>
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0"
                      style="background:#fef2f2;color:#780000">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </span>
                <div>
                    <h3 class="text-base font-semibold text-gray-800">Confirmer la suppression</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Vous êtes sur le point de supprimer
                        <span class="font-semibold text-gray-700" x-text="deleteProductName"></span>.
                    </p>
                    <p class="text-xs text-gray-400 mt-1">Cette action est irréversible.</p>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="button" @click="closeDeleteModal()"
                        class="flex-1 py-2.5 rounded-lg text-sm font-medium border border-gray-200 text-gray-600 hover:bg-[#e9ecef]">
                    Annuler
                </button>
                <form method="POST" :action="deleteAction" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full py-2.5 rounded-lg text-sm font-semibold text-white hover:opacity-90 transition-opacity"
                            style="background:#780000">
                        Oui, supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>

    @endif

    {{-- Historique : ajustements manuels & fiches produit --}}
    @php
        $activityLabels = [
            \App\Models\ProductActivityLog::ACTION_STOCK_ADJUST_ADD => 'Stock — ajout manuel',
            \App\Models\ProductActivityLog::ACTION_STOCK_ADJUST_REMOVE => 'Stock — retrait manuel',
            \App\Models\ProductActivityLog::ACTION_PRODUCT_CREATED => 'Produit créé',
            \App\Models\ProductActivityLog::ACTION_PRODUCT_UPDATED => 'Fiche modifiée',
            \App\Models\ProductActivityLog::ACTION_PRODUCT_DELETED => 'Produit supprimé',
        ];
        $fieldLabels = [
            'name' => 'Nom',
            'sku' => 'SKU',
            'description' => 'Description',
            'purchase_price' => "Prix d'achat",
            'selling_price' => 'Prix de vente',
            'stock_quantity' => 'Quantité en stock',
            'alert_threshold' => 'Seuil d’alerte',
            'unit' => 'Unité',
            'category' => 'Catégorie',
            'is_active' => 'Actif',
        ];
    @endphp
    <div class="border-t border-gray-200 px-4 sm:px-5 py-6 bg-[#fafbfc]">
        <h3 class="text-sm font-semibold text-gray-800 mb-1">Historique des opérations</h3>
        <p class="text-xs text-gray-500 mb-4">Ajustements manuels de stock et modifications de fiches produit.</p>

        @if($activityLogs->isEmpty())
            <p class="text-sm text-gray-400 py-4">Aucune opération enregistrée pour le moment.</p>
        @else
            {{-- Mobile : historique en cards --}}
            <div class="sm:hidden rounded-lg border border-gray-200 bg-white overflow-hidden">
                <div class="divide-y divide-gray-100">
                    @foreach($activityLogs as $log)
                        @php
                            $meta = $log->meta ?? [];
                            $productLabel = $log->product
                                ? $log->product->name
                                : ($meta['product_name'] ?? '—');
                        @endphp
                        <div class="px-4 py-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs text-gray-400 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</p>
                                    <p class="mt-1 font-semibold text-gray-800 truncate">{{ $productLabel }}</p>
                                    @if(!empty($meta['sku']))
                                        <p class="text-xs text-gray-400 font-mono mt-0.5 truncate">{{ $meta['sku'] }}</p>
                                    @endif
                                </div>
                                <span class="shrink-0 inline-flex text-[11px] font-medium px-2 py-0.5 rounded-md bg-white border border-gray-200 text-gray-700">
                                    {{ $activityLabels[$log->action] ?? $log->action }}
                                </span>
                            </div>
                            <div class="mt-2 text-xs text-gray-600">
                                @switch($log->action)
                                    @case(\App\Models\ProductActivityLog::ACTION_STOCK_ADJUST_ADD)
                                    @case(\App\Models\ProductActivityLog::ACTION_STOCK_ADJUST_REMOVE)
                                        @if($log->action === \App\Models\ProductActivityLog::ACTION_STOCK_ADJUST_REMOVE)
                                            Retrait {{ $meta['quantity'] ?? '?' }} {{ $meta['unit'] ?? '' }}
                                        @else
                                            Ajout {{ $meta['quantity'] ?? '?' }} {{ $meta['unit'] ?? '' }}
                                        @endif
                                        · {{ $meta['stock_before'] ?? '?' }} → <strong>{{ $meta['stock_after'] ?? '?' }}</strong>
                                        @if(!empty($meta['reason']))
                                            <br><span class="text-gray-500">Motif : {{ $meta['reason'] }}</span>
                                        @endif
                                        @break
                                    @case(\App\Models\ProductActivityLog::ACTION_PRODUCT_CREATED)
                                        <span class="text-gray-500">Nouvelle fiche enregistrée.</span>
                                        @break
                                    @case(\App\Models\ProductActivityLog::ACTION_PRODUCT_DELETED)
                                        <span class="text-gray-500">Stock final : {{ $meta['stock_quantity'] ?? '—' }} {{ $meta['unit'] ?? '' }}</span>
                                        @break
                                    @case(\App\Models\ProductActivityLog::ACTION_PRODUCT_UPDATED)
                                        @if(!empty($meta['changes']))
                                            <span class="text-gray-500">Fiche modifiée (voir détail sur desktop).</span>
                                        @else
                                            —
                                        @endif
                                        @break
                                    @default
                                        —
                                @endswitch
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($activityLogs->hasPages())
                    <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between bg-white">
                        @php
                            $aprev = $activityLogs->previousPageUrl();
                            $anext = $activityLogs->nextPageUrl();
                        @endphp
                        <a href="{{ $aprev ?? '#' }}"
                           class="inline-flex items-center justify-center h-10 w-10 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-[#e9ecef] transition-colors {{ $aprev ? '' : 'opacity-40 pointer-events-none' }}"
                           aria-label="Page précédente (historique)">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <span class="text-xs text-gray-400">{{ $activityLogs->currentPage() }} / {{ $activityLogs->lastPage() }}</span>
                        <a href="{{ $anext ?? '#' }}"
                           class="inline-flex items-center justify-center h-10 w-10 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-[#e9ecef] transition-colors {{ $anext ? '' : 'opacity-40 pointer-events-none' }}"
                           aria-label="Page suivante (historique)">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                @endif
            </div>

            {{-- Desktop : tableau historique --}}
            <div class="hidden sm:block overflow-x-auto rounded-lg border border-gray-200 bg-white">
                <table class="w-full text-sm">
                    <thead class="bg-[#e9ecef] text-xs uppercase text-gray-500 border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-2.5 text-left font-medium whitespace-nowrap">Date</th>
                            <th class="px-4 py-2.5 text-left font-medium">Type</th>
                            <th class="px-4 py-2.5 text-left font-medium">Produit</th>
                            <th class="px-4 py-2.5 text-left font-medium">Détail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($activityLogs as $log)
                            @php
                                $meta = $log->meta ?? [];
                                $productLabel = $log->product
                                    ? $log->product->name
                                    : ($meta['product_name'] ?? '—');
                            @endphp
                            <tr class="hover:bg-gray-50/80 align-top">
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap text-xs">
                                    {{ $log->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex text-xs font-medium px-2 py-0.5 rounded-md bg-white border border-gray-200 text-gray-700">
                                        {{ $activityLabels[$log->action] ?? $log->action }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-medium text-gray-800">{{ $productLabel }}</span>
                                    @if(!empty($meta['sku']))
                                        <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $meta['sku'] }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-600 text-xs max-w-md">
                                    @switch($log->action)
                                        @case(\App\Models\ProductActivityLog::ACTION_STOCK_ADJUST_ADD)
                                        @case(\App\Models\ProductActivityLog::ACTION_STOCK_ADJUST_REMOVE)
                                            @if($log->action === \App\Models\ProductActivityLog::ACTION_STOCK_ADJUST_REMOVE)
                                                Retrait {{ $meta['quantity'] ?? '?' }} {{ $meta['unit'] ?? '' }}
                                            @else
                                                Ajout {{ $meta['quantity'] ?? '?' }} {{ $meta['unit'] ?? '' }}
                                            @endif
                                            · {{ $meta['stock_before'] ?? '?' }} → <strong>{{ $meta['stock_after'] ?? '?' }}</strong>
                                            @if(!empty($meta['reason']))
                                                <br><span class="text-gray-500">Motif : {{ $meta['reason'] }}</span>
                                            @endif
                                            @break
                                        @case(\App\Models\ProductActivityLog::ACTION_PRODUCT_CREATED)
                                            <span class="text-gray-500">Nouvelle fiche enregistrée.</span>
                                            @break
                                        @case(\App\Models\ProductActivityLog::ACTION_PRODUCT_DELETED)
                                            <span class="text-gray-500">Stock final : {{ $meta['stock_quantity'] ?? '—' }} {{ $meta['unit'] ?? '' }}</span>
                                            @break
                                        @case(\App\Models\ProductActivityLog::ACTION_PRODUCT_UPDATED)
                                            @if(!empty($meta['changes']))
                                                <ul class="list-disc list-inside space-y-0.5">
                                                    @foreach($meta['changes'] as $field => $pair)
                                                        <li>
                                                            <span class="font-medium text-gray-700">{{ $fieldLabels[$field] ?? $field }}</span> :
                                                            @if($field === 'is_active')
                                                                {{ !empty($pair['old']) ? 'oui' : 'non' }}
                                                                →
                                                                {{ !empty($pair['new']) ? 'oui' : 'non' }}
                                                            @else
                                                                <span class="text-gray-500">{{ $pair['old'] ?? '—' }}</span>
                                                                →
                                                                <span class="text-gray-800">{{ $pair['new'] ?? '—' }}</span>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                —
                                            @endif
                                            @break
                                        @default
                                            —
                                    @endswitch
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($activityLogs->hasPages())
                <div class="mt-4 px-1 hidden sm:block">
                    {{ $activityLogs->links() }}
                </div>
            @endif
        @endif
    </div>

</div>

@endsection

@section('scripts')
<script>
function stockModal() {
    return {
        open: false,
        productId: null,
        productName: '',
        deleteOpen: false,
        deleteAction: '',
        deleteProductName: '',
        openDeleteModal(action, productName) {
            this.deleteAction = action;
            this.deleteProductName = productName;
            this.deleteOpen = true;
        },
        closeDeleteModal() {
            this.deleteOpen = false;
            this.deleteAction = '';
            this.deleteProductName = '';
        },
    };
}
</script>
@endsection
