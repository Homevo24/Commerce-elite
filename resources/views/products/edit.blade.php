@extends('layouts.app')

@section('title', 'Modifier ' . $product->name)

@section('content')

<div class="max-w-3xl space-y-6">

    <div class="flex items-center gap-3">
        <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <span class="text-sm text-gray-400">Retour à la liste</span>
    </div>

    {{-- Statut stock actuel --}}
    @php
        $qty = $product->stock_quantity;
        $thr = $product->alert_threshold;
    @endphp
    <div class="bg-white rounded-lg border shadow-sm px-4 sm:px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-0.5">Stock actuel</p>
            <p class="text-3xl font-bold text-gray-900">{{ $qty }} <span class="text-sm font-normal text-gray-400">{{ $product->unit }}</span></p>
        </div>
        <div>
            @if($qty <= 0)
                <span class="px-3 py-1.5 rounded-full text-sm font-bold" style="background:#fef2f2;color:#780000">Rupture</span>
            @elseif($qty <= $thr)
                <span class="px-3 py-1.5 rounded-full text-sm font-bold" style="background:#F4A261;color:#C1440E">Stock bas</span>
            @else
                <span class="px-3 py-1.5 rounded-full text-sm font-bold" style="background:#f0fdf4;color:#1A7A4A">OK</span>
            @endif
        </div>
    </div>

    {{-- Formulaire de modification --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-700">Informations du produit</h2>
        </div>

        <form method="POST" action="{{ route('products.update', $product) }}" class="px-4 sm:px-6 py-5 space-y-5"
              x-data="{
                  achat: {{ (float)$product->purchase_price }},
                  vente: {{ (float)$product->selling_price }},
                  get marge() {
                      return this.achat > 0
                          ? (((this.vente - this.achat) / this.achat) * 100).toFixed(1)
                          : 0;
                  }
              }">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nom <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400
                                  @error('name') border-red-400 @enderror"/>
                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400
                                  @error('sku') border-red-400 @enderror"/>
                    @error('sku') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catégorie</label>
                    <input type="text" name="category" value="{{ old('category', $product->category) }}"
                           list="categories-list-edit"
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400"/>
                    <datalist id="categories-list-edit">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}">
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Unité <span class="text-red-500">*</span></label>
                    <select name="unit" required
                            class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400">
                        @foreach($units as $unit)
                            <option value="{{ $unit }}" @selected(old('unit', $product->unit) === $unit)>{{ $unit }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-start">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Prix d'achat <span class="text-red-500">*</span></label>
                    <input type="number" name="purchase_price" value="{{ old('purchase_price', (float)$product->purchase_price) }}"
                           min="0" step="1" required x-model.number="achat"
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400
                                  @error('purchase_price') border-red-400 @enderror"/>
                    @error('purchase_price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Prix de vente <span class="text-red-500">*</span></label>
                    <input type="number" name="selling_price" value="{{ old('selling_price', (float)$product->selling_price) }}"
                           min="0" step="1" required x-model.number="vente"
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400
                                  @error('selling_price') border-red-400 @enderror"/>
                    @error('selling_price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Marge calculée</label>
                    <div class="flex items-center h-9 px-3 rounded-md border border-gray-200 bg-[#e9ecef]">
                        <span class="text-sm font-bold"
                              :class="marge >= 20 ? 'text-green-600' : (marge >= 10 ? 'text-yellow-600' : 'text-red-500')"
                              x-text="marge + '%'"></span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Stock <span class="text-red-500">*</span></label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}"
                           min="0" required
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Seuil d'alerte <span class="text-red-500">*</span></label>
                    <input type="number" name="alert_threshold" value="{{ old('alert_threshold', $product->alert_threshold) }}"
                           min="0" required
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400"/>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Description</label>
                <textarea name="description" rows="2"
                          class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="flex items-center gap-3">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="sr-only peer">
                    <div class="w-10 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer
                                peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5
                                after:left-[2px] after:bg-white after:border after:rounded-full after:h-4 after:w-4
                                after:transition-all peer-checked:bg-blue-600"></div>
                </label>
                <span class="text-sm text-gray-700">Produit actif</span>
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-3 pt-2 border-t border-gray-100">
                <button type="submit"
                        class="w-full sm:w-auto px-6 py-2.5 rounded-lg text-sm font-semibold text-white shadow-sm hover:opacity-90"
                        style="background-color:#001233">
                    Mettre à jour
                </button>
                <a href="{{ route('products.index') }}"
                   class="w-full sm:w-auto text-center px-6 py-2.5 rounded-lg text-sm font-medium border border-gray-200 text-gray-600 hover:bg-[#e9ecef]">
                    Annuler
                </a>
            </div>
        </form>
    </div>

    {{-- Ajustement de stock --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            <h2 class="text-base font-semibold text-gray-700">Ajustement de stock</h2>
        </div>

        <form method="POST" action="{{ route('products.adjust-stock', $product) }}"
              class="px-4 sm:px-6 py-5"
              x-data="{ op: 'add' }">
            @csrf
            <div class="flex flex-col sm:flex-row flex-wrap gap-4 sm:items-end">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Opération</label>
                    <div class="flex gap-2">
                        <label class="flex items-center gap-1.5 px-3 py-2 rounded-lg border cursor-pointer text-sm transition-colors"
                               :class="op === 'add' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-600'">
                            <input type="radio" name="operation" value="add" x-model="op" class="sr-only">
                            + Ajouter
                        </label>
                        <label class="flex items-center gap-1.5 px-3 py-2 rounded-lg border cursor-pointer text-sm transition-colors"
                               :class="op === 'remove' ? 'border-red-400 bg-red-50 text-red-600' : 'border-gray-200 text-gray-600'">
                            <input type="radio" name="operation" value="remove" x-model="op" class="sr-only">
                            − Retirer
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Quantité</label>
                    <input type="number" name="quantity" min="1" value="1" required
                           class="w-28 border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400"/>
                </div>
                <div class="flex-1 min-w-40">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Raison (optionnel)</label>
                    <input type="text" name="reason" placeholder="Ex: livraison fournisseur..."
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400"/>
                </div>
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2 rounded-lg text-sm font-semibold text-white hover:opacity-90"
                        style="background-color:#001233">
                    Mettre à jour le stock
                </button>
            </div>
        </form>
    </div>

</div>

@endsection
