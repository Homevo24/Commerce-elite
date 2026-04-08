@extends('layouts.app')

@section('title', 'Ajouter un produit')

@section('content')

<div class="max-w-3xl">
    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <span class="text-sm text-gray-400">Retour à la liste</span>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-700">Informations du produit</h2>
        </div>

        <form method="POST" action="{{ route('products.store') }}" class="px-4 sm:px-6 py-5 space-y-5"
              x-data="{
                  achat: 0,
                  vente: 0,
                  get marge() {
                      return this.achat > 0
                          ? (((this.vente - this.achat) / this.achat) * 100).toFixed(1)
                          : 0;
                  }
              }">
            @csrf

            {{-- Nom + SKU --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Nom du produit <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400
                                  @error('name') border-red-400 @enderror"/>
                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Code SKU</label>
                    <input type="text" name="sku" value="{{ old('sku') }}"
                           placeholder="Laissez vide pour générer automatiquement"
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400
                                  @error('sku') border-red-400 @enderror"/>
                    @error('sku') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Catégorie + Unité --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catégorie</label>
                    <input type="text" name="category" value="{{ old('category') }}"
                           list="categories-list" placeholder="Ex: alimentaire, boissons..."
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400"/>
                    <datalist id="categories-list">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}">
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Unité <span class="text-red-500">*</span>
                    </label>
                    <select name="unit" required
                            class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400
                                   @error('unit') border-red-400 @enderror">
                        <option value="">— Choisir —</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit }}" @selected(old('unit') === $unit)>{{ $unit }}</option>
                        @endforeach
                    </select>
                    @error('unit') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Prix + Marge --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-start">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Prix d'achat (FCFA) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="purchase_price" value="{{ old('purchase_price', 0) }}"
                           min="0" step="1" required
                           x-model.number="achat"
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400
                                  @error('purchase_price') border-red-400 @enderror"/>
                    @error('purchase_price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Prix de vente (FCFA) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="selling_price" value="{{ old('selling_price', 0) }}"
                           min="0" step="1" required
                           x-model.number="vente"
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

            {{-- Stock + Seuil --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Stock initial <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}"
                           min="0" required
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400"/>
                    @error('stock_quantity') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Seuil d'alerte <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="alert_threshold" value="{{ old('alert_threshold', 5) }}"
                           min="0" required
                           class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400"/>
                    @error('alert_threshold') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Description</label>
                <textarea name="description" rows="3" placeholder="Description optionnelle du produit..."
                          class="w-full border-gray-300 rounded-md text-sm focus:ring-0 focus:border-blue-400">{{ old('description') }}</textarea>
            </div>

            {{-- Actif --}}
            <div class="flex items-center gap-3">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', true))
                           class="sr-only peer">
                    <div class="w-10 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer
                                peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5
                                after:left-[2px] after:bg-white after:border after:rounded-full after:h-4 after:w-4
                                after:transition-all peer-checked:bg-blue-600" style="peer-checked:background:#001233"></div>
                </label>
                <span class="text-sm text-gray-700">Produit actif</span>
            </div>

            {{-- Boutons --}}
            <div class="flex flex-col-reverse sm:flex-row gap-3 pt-2 border-t border-gray-100">
                <button type="submit"
                        class="w-full sm:w-auto px-6 py-2.5 rounded-lg text-sm font-semibold text-white shadow-sm hover:opacity-90 transition-opacity"
                        style="background-color:#001233">
                    Enregistrer
                </button>
                <a href="{{ route('products.index') }}"
                   class="w-full sm:w-auto text-center px-6 py-2.5 rounded-lg text-sm font-medium border border-gray-200 text-gray-600 hover:bg-[#e9ecef]">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
