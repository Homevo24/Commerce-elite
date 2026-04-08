@extends('layouts.app')

@section('title', 'Vente ' . $sale->invoice_number)

@section('content')

<div class="max-w-3xl">

    {{-- Navigation --}}
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('sales.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <span class="text-sm text-gray-400">Retour à la liste</span>
    </div>

    {{-- En-tête vente --}}
    @php
        $statusMap = [
            'paid'    => ['label' => 'Payé',       'bg' => '#f0fdf4', 'color' => '#1A7A4A'],
            'partial' => ['label' => 'Partiel',    'bg' => '#F4A261', 'color' => '#C1440E'],
            'pending' => ['label' => 'En attente', 'bg' => '#fef2f2', 'color' => '#780000'],
        ];
        $s = $statusMap[$sale->payment_status] ?? $statusMap['pending'];
        $methodMap = ['cash' => 'Espèces', 'mobile_money' => 'Mobile Money', 'card' => 'Carte', 'credit' => 'Crédit'];
    @endphp

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 sm:p-6 mb-5">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Numéro de facture</p>
                <p class="text-lg sm:text-xl font-bold font-mono break-all" style="color:#001233">{{ $sale->invoice_number }}</p>
                <p class="text-sm text-gray-500 mt-1">
                    {{ ($sale->sale_date ?? $sale->created_at)->format('d/m/Y à H:i') }}
                </p>
            </div>
            <span class="self-start px-3 py-1.5 rounded-full text-sm font-bold shrink-0"
                  style="background:{{ $s['bg'] }};color:{{ $s['color'] }}">
                {{ $s['label'] }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mt-5 pt-5 border-t border-gray-100">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide mb-0.5">Total</p>
                <p class="text-lg font-bold text-gray-800">{{ number_format((float)$sale->total_amount, 0, ',', ' ') }} FCFA</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide mb-0.5">Bénéfice net</p>
                <p class="text-lg font-bold" style="color:#1A7A4A">{{ number_format((float)$sale->profit_amount, 0, ',', ' ') }} FCFA</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide mb-0.5">Mode de paiement</p>
                <p class="text-lg font-semibold text-gray-700">{{ $methodMap[$sale->payment_method] ?? $sale->payment_method }}</p>
            </div>
        </div>

        @if($sale->payment_status !== 'paid')
        <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-4 py-2.5 rounded-lg" style="background:#fef2f2">
            <div>
                <p class="text-xs text-gray-600">Montant reçu</p>
                <p class="text-sm font-semibold text-gray-800">{{ number_format((float)$sale->paid_amount, 0, ',', ' ') }} FCFA</p>
            </div>
            <div>
                <p class="text-xs text-gray-600">Reste dû</p>
                <p class="text-sm font-bold" style="color:#780000">
                    {{ number_format((float)$sale->total_amount - (float)$sale->paid_amount, 0, ',', ' ') }} FCFA
                </p>
            </div>
        </div>
        @endif
    </div>

    {{-- Tableau des articles --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden mb-5">
        <div class="px-4 sm:px-5 py-3.5 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700">Articles ({{ $sale->saleItems->count() }})</h3>
        </div>
        <div class="overflow-x-auto md:overflow-visible">
            <table class="w-full text-sm min-w-0">
                <thead class="bg-[#e9ecef] text-xs uppercase text-gray-500 border-b border-gray-100">
                    <tr>
                        <th class="px-3 sm:px-5 py-3 text-left font-medium">Produit</th>
                        <th class="px-3 sm:px-4 py-3 text-center font-medium w-14">Qté</th>
                        <th class="hidden sm:table-cell px-4 py-3 text-right font-medium">Prix unitaire</th>
                        <th class="px-3 sm:px-4 py-3 text-right font-medium">Sous-total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($sale->saleItems as $item)
                    <tr>
                        <td class="px-3 sm:px-5 py-3">
                            <p class="font-medium text-gray-800">{{ $item->product?->name ?? 'Produit supprimé' }}</p>
                            @if($item->product?->sku)
                                <p class="text-xs font-mono text-gray-400 mt-0.5">{{ $item->product->sku }}</p>
                            @endif
                            <p class="text-xs text-gray-500 mt-1 sm:hidden">
                                {{ number_format((float)$item->unit_price, 0, ',', ' ') }} F / u.
                            </p>
                        </td>
                        <td class="px-3 sm:px-4 py-3 text-center text-gray-700">{{ $item->quantity }}</td>
                        <td class="hidden sm:table-cell px-4 py-3 text-right text-gray-700">{{ number_format((float)$item->unit_price, 0, ',', ' ') }}</td>
                        <td class="px-3 sm:px-4 py-3 text-right font-semibold text-gray-800 whitespace-nowrap">{{ number_format((float)$item->subtotal, 0, ',', ' ') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t-2 border-gray-200">
                    <tr class="bg-[#e9ecef] sm:hidden">
                        <td colspan="2" class="px-3 py-3 text-right font-bold text-gray-700">TOTAL</td>
                        <td class="px-3 py-3 text-right text-lg font-bold" style="color:#001233">
                            {{ number_format((float)$sale->total_amount, 0, ',', ' ') }} FCFA
                        </td>
                    </tr>
                    <tr class="hidden sm:table-row bg-[#e9ecef]">
                        <td colspan="3" class="px-5 py-3 text-right font-bold text-gray-700">TOTAL</td>
                        <td class="px-4 py-3 text-right text-lg font-bold" style="color:#001233">
                            {{ number_format((float)$sale->total_amount, 0, ',', ' ') }} FCFA
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @if($sale->notes)
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm px-5 py-4 mb-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Notes</p>
        <p class="text-sm text-gray-700">{{ $sale->notes }}</p>
    </div>
    @endif

    {{-- Actions --}}
    <div class="flex flex-col sm:flex-row flex-wrap gap-3">
        <a href="{{ route('sales.invoice', $sale) }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold text-white shadow-sm hover:opacity-90 transition-opacity w-full sm:w-auto"
           style="background-color:#001233">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Télécharger PDF
        </a>

        @if($sale->payment_status !== 'paid')
        <form method="POST" action="{{ route('sales.mark-paid', $sale) }}" class="w-full sm:w-auto">
            @csrf
            <button type="submit"
                    class="inline-flex w-full sm:w-auto items-center justify-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold border-2 hover:bg-green-50 transition-colors"
                    style="border-color:#1A7A4A;color:#1A7A4A">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Marquer comme payée
            </button>
        </form>
        @endif

        <a href="{{ route('sales.index') }}"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg text-sm font-medium border border-gray-200 text-gray-600 hover:bg-[#e9ecef] w-full sm:w-auto text-center">
            Retour à la liste
        </a>
    </div>
</div>

@endsection
