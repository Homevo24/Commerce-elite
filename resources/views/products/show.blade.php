@extends('layouts.app')

@section('title', $product->name)

@section('content')

<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <span class="text-sm text-gray-400">Retour à la liste</span>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 sm:p-6 space-y-4"
         x-data="{ deleteOpen: false }"
         @keydown.escape.window="deleteOpen = false">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-lg font-bold text-gray-800 break-words">{{ $product->name }}</h2>
                <p class="text-xs font-mono text-gray-400 mt-0.5 break-all">{{ $product->sku }}</p>
            </div>
            <div class="w-full sm:w-auto shrink-0 flex flex-col sm:flex-row gap-2">
                <a href="{{ route('products.edit', $product) }}"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-lg text-sm font-semibold text-white w-full sm:w-auto"
                   style="background-color:#001233">
                    Modifier
                </a>

                {{-- Mobile : bouton supprimer (modale design) --}}
                <button type="button"
                        @click="deleteOpen = true"
                        class="sm:hidden inline-flex items-center justify-center px-4 py-2 rounded-lg text-sm font-semibold text-white w-full"
                        style="background:#780000">
                    Supprimer
                </button>
            </div>
        </div>

        {{-- Modale suppression (mobile uniquement) --}}
        <div x-show="deleteOpen" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center sm:hidden">
            <div class="absolute inset-0 bg-black/45" @click="deleteOpen = false"></div>

            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md mx-4 p-6" @click.stop>
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0"
                          style="background:#fef2f2;color:#780000">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <h3 class="text-base font-semibold text-gray-800">Confirmer la suppression</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Supprimer <span class="font-semibold text-gray-700">{{ $product->name }}</span> ?
                        </p>
                        <p class="text-xs text-gray-400 mt-1">Cette action est irréversible.</p>
                    </div>
                </div>

                <div class="mt-6 flex gap-3">
                    <button type="button"
                            @click="deleteOpen = false"
                            class="flex-1 py-2.5 rounded-lg text-sm font-medium border border-gray-200 text-gray-600 hover:bg-[#e9ecef]">
                        Annuler
                    </button>
                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="flex-1">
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

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 sm:gap-x-8 gap-y-3 text-sm">
            <div>
                <dt class="text-xs text-gray-500 uppercase tracking-wide">Catégorie</dt>
                <dd class="mt-0.5 font-medium text-gray-700">{{ ucfirst($product->category ?? '—') }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500 uppercase tracking-wide">Unité</dt>
                <dd class="mt-0.5 font-medium text-gray-700">{{ $product->unit }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500 uppercase tracking-wide">Prix d'achat</dt>
                <dd class="mt-0.5 font-medium text-gray-700">{{ number_format((float)$product->purchase_price, 0, ',', ' ') }} FCFA</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500 uppercase tracking-wide">Prix de vente</dt>
                <dd class="mt-0.5 font-semibold" style="color:#001233">{{ number_format((float)$product->selling_price, 0, ',', ' ') }} FCFA</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500 uppercase tracking-wide">Marge</dt>
                <dd class="mt-0.5 font-semibold" style="color:#1A7A4A">{{ round($product->margin_percent, 1) }}%</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500 uppercase tracking-wide">Stock</dt>
                <dd class="mt-0.5 font-bold {{ $product->stock_quantity <= 0 ? 'text-red-500' : ($product->stock_quantity <= $product->alert_threshold ? 'text-yellow-600' : 'text-green-600') }}">
                    {{ $product->stock_quantity }} {{ $product->unit }}
                </dd>
            </div>
        </dl>

        @if($product->description)
        <div class="pt-3 border-t border-gray-100">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Description</p>
            <p class="text-sm text-gray-700">{{ $product->description }}</p>
        </div>
        @endif
    </div>
</div>

@endsection
