@extends('layouts.app')

@section('title', 'Produits en stock bas')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <p class="text-sm text-gray-500">{{ $products->count() }} produit(s) nécessitant une attention</p>
    </div>
</div>

@if($products->isEmpty())
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm py-16 text-center">
        <svg class="w-12 h-12 mx-auto mb-3 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-sm font-medium text-gray-600">Tous les stocks sont suffisants !</p>
    </div>
@else
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto md:overflow-visible">
            <table class="w-full text-sm table-fixed md:table-auto">
                <thead class="bg-[#e9ecef] text-xs uppercase text-gray-500 border-b border-gray-100">
                    <tr>
                        <th class="px-3 sm:px-5 py-3 text-left font-medium">Produit</th>
                        <th class="hidden md:table-cell px-4 py-3 text-left font-medium">Catégorie</th>
                        <th class="px-3 sm:px-4 py-3 text-center font-medium">Stock</th>
                        <th class="hidden sm:table-cell px-4 py-3 text-center font-medium">Seuil</th>
                        <th class="hidden lg:table-cell px-4 py-3 text-center font-medium">État</th>
                        <th class="px-3 sm:px-5 py-3 text-right font-medium">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($products as $product)
                    <tr class="hover:bg-[#e9ecef]">
                        <td class="px-3 sm:px-5 py-3">
                            <p class="font-medium text-gray-800">{{ $product->name }}</p>
                            <p class="text-xs font-mono text-gray-400 mt-0.5">{{ $product->sku }}</p>
                            <p class="text-[11px] text-gray-500 mt-1 lg:hidden leading-snug">
                                <span class="md:hidden">{{ ucfirst($product->category ?? '—') }} · </span>
                                <span class="sm:hidden">Seuil {{ $product->alert_threshold }} · </span>
                                @if($product->stock_quantity <= 0)
                                    <span class="font-semibold" style="color:#780000">Rupture</span>
                                @else
                                    <span class="font-semibold" style="color:#C1440E">Stock bas</span>
                                @endif
                            </p>
                        </td>
                        <td class="hidden md:table-cell px-4 py-3 text-gray-600">{{ ucfirst($product->category ?? '—') }}</td>
                        <td class="px-3 sm:px-4 py-3 text-center">
                            <span class="font-bold text-lg {{ $product->stock_quantity <= 0 ? 'text-red-500' : 'text-yellow-600' }}">
                                {{ $product->stock_quantity }}
                            </span>
                            <span class="text-xs text-gray-400"> {{ $product->unit }}</span>
                        </td>
                        <td class="hidden sm:table-cell px-4 py-3 text-center text-gray-500">{{ $product->alert_threshold }}</td>
                        <td class="hidden lg:table-cell px-4 py-3 text-center">
                            @if($product->stock_quantity <= 0)
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold" style="background:#fef2f2;color:#780000">Rupture</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold" style="background:#F4A261;color:#C1440E">Stock bas</span>
                            @endif
                        </td>
                        <td class="px-3 sm:px-5 py-3 text-right">
                            <a href="{{ route('products.edit', $product) }}"
                               class="inline-flex items-center justify-center px-3 py-1.5 rounded text-xs font-semibold text-white hover:opacity-90 w-full sm:w-auto"
                               style="background-color:#001233">
                                Réapprovisionner
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@endsection
