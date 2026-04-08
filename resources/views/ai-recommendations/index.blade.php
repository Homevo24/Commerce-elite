@extends('layouts.app')

@section('title', "Recommandations d'achat")

@section('content')

{{-- ═══ EN-TÊTE ══════════════════════════════════════════════════════════ --}}
<div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6">
    <div>
        <p class="text-sm text-gray-500 mt-0.5">Analyse basée sur vos ventes des 30 derniers jours</p>
        @if($last_generated)
        <p class="text-xs text-gray-400 mt-1">
            Dernière analyse :
            {{ \Carbon\Carbon::parse($last_generated)->format('d/m/Y à H:i') }}
        </p>
        @endif
    </div>
    <div x-data="{ showBalance: false }" class="w-full lg:w-auto">
        <div class="flex flex-col justify-center items-center gap-2 sm:flex-row sm:items-center sm:flex-wrap sm:justify-end">
        <form method="POST" action="{{ route('ai.generate') }}">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-white shadow-sm hover:opacity-90 transition-opacity"
                    style="background-color:#001233">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                Générer les recommandations
            </button>
        </form>
            <button type="button"
                    @click="showBalance = !showBalance"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-medium border border-gray-200 text-gray-600 hover:bg-[#e9ecef] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 10h4"/><path stroke-width="1.5" d="M20.833 11h-2.602C16.446 11 15 12.343 15 14s1.447 3 3.23 3h2.603c.084 0 .125 0 .16-.002c.54-.033.97-.432 1.005-.933c.002-.032.002-.071.002-.148v-3.834c0-.077 0-.116-.002-.148c-.036-.501-.465-.9-1.005-.933c-.035-.002-.076-.002-.16-.002Z"/><path stroke-width="1.5" d="M20.965 11c-.078-1.872-.328-3.02-1.137-3.828C18.657 6 16.771 6 13 6h-3C6.229 6 4.343 6 3.172 7.172S2 10.229 2 14s0 5.657 1.172 6.828S6.229 22 10 22h3c3.771 0 5.657 0 6.828-1.172c.809-.808 1.06-1.956 1.137-3.828"/><path stroke-linecap="round" stroke-width="1.5" d="m6 6l3.735-2.477a3.24 3.24 0 0 1 3.53 0L17 6"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.991 14h.01"/></g></svg>
                Voir mon solde actuel
            </button>
        </div>
        <div x-show="showBalance" x-cloak
             class="mt-2 px-4 py-2.5 rounded-lg border text-sm font-medium text-right"
             style="background:#eff6ff;border-color:#bfdbfe;color:#1e40af">
            Solde disponible (hors épargne & réserve) :
            <span class="font-bold" style="color:#001233">{{ number_format($available_balance, 0, ',', ' ') }} FCFA</span>
        </div>
    </div>
</div>

{{-- Flash info (ex : stocks suffisants) --}}
@if(session('info'))
<div class="mb-5 flex items-center gap-3 px-4 py-3 rounded-lg border text-sm font-medium"
     style="background:#eff6ff; border-color:#bfdbfe; color:#1e40af">
    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
    </svg>
    {{ session('info') }}
</div>
@endif

{{-- ═══ CARTES DE RÉSUMÉ ══════════════════════════════════════════════════ --}}
@if($total > 0)
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm px-5 py-4">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Produits à commander</p>
        <p class="text-3xl font-bold text-gray-800">{{ $total }}</p>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm px-5 py-4">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Coût total estimé</p>
        <p class="text-2xl font-bold" style="color:#001233">
            {{ number_format($estimated_cost, 0, ',', ' ') }}
            <span class="text-sm font-normal text-gray-400">FCFA</span>
        </p>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm px-5 py-4">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Urgences</p>
        @php $urgentCount = $urgent->count(); @endphp
        <p class="text-3xl font-bold {{ $urgentCount > 0 ? '' : 'text-gray-800' }}"
           @if($urgentCount > 0) style="color:#780000" @endif>
            {{ $urgentCount }}
        </p>
    </div>
</div>
@endif

{{-- ═══ LISTE VALIDÉE (APRÈS "COMMANDER") ═══════════════════════════════════ --}}
@if(($validated['count'] ?? 0) > 0)
<div class="mb-6 bg-white rounded-lg border border-gray-200 shadow-sm px-5 py-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Liste de réapprovisionnement validée</p>
            <div class="flex flex-wrap items-center gap-3 text-sm text-gray-600">
                <span><strong class="text-gray-800">{{ $validated['count'] }}</strong> produit(s)</span>
                <span class="text-gray-300">•</span>
                <span><strong class="text-gray-800">{{ number_format($validated['total_quantity'], 0, ',', ' ') }}</strong> unité(s)</span>
                <span class="text-gray-300">•</span>
                <span>Coût estimé : <strong style="color:#001233">{{ number_format($validated['estimated_cost'], 0, ',', ' ') }} FCFA</strong></span>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
            <a href="{{ route('ai.restock-pdf') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold text-white w-full sm:w-auto hover:opacity-90 transition-opacity"
               style="background-color:#001233">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-8m0 8l-3-3m3 3l3-3M4 16.5A2.5 2.5 0 006.5 19h11a2.5 2.5 0 002.5-2.5"/>
                </svg>
                Générer la liste PDF
            </a>
            <form method="POST" action="{{ route('ai.restock-confirm') }}" class="w-full sm:w-auto">
                @csrf
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold w-full sm:w-auto border border-gray-200 text-gray-700 hover:bg-[#e9ecef] transition-colors">
                    Réapprovisionnement effectué
                </button>
            </form>
        </div>
    </div>
</div>
@endif

{{-- ═══ ENCADRÉ ALGORITHME ════════════════════════════════════════════════ --}}
<div class="mb-6 flex items-start gap-3 px-4 py-3.5 rounded-lg border text-sm"
     style="background:#eff6ff; border-color:#bfdbfe">
    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20" style="color:#1e40af">
        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
    </svg>
    <div style="color:#1e40af">
        <span class="font-semibold">Comment fonctionne l'algorithme ?</span>
        L'analyse porte sur vos ventes des <strong>30 derniers jours</strong>, calcule la <strong>moyenne journalière</strong>
        de chaque produit et estime le <strong>stock nécessaire pour les 30 prochains jours</strong>.
        Les produits avec un stock suffisant ne sont pas listés.
        <span class="ml-2 font-medium">Urgence</span> (&lt;7j) •
        <span class="font-medium">Haute</span> (7–14j) •
        <span class="font-medium">Moyenne</span> (14–21j) •
        <span class="font-medium">Basse</span> (21–30j)
    </div>
</div>

{{-- ═══ SECTIONS PAR PRIORITÉ ══════════════════════════════════════════════ --}}
@if($total > 0)

@php
$sections = [
    'urgent' => [
        'collection' => $urgent,
        'label'      => 'URGENT — Commander immédiatement',
        'dot'        => '#780000',
        'bg'         => '#fef2f2',
        'border'     => '#fecaca',
        'text'       => '#780000',
        'badge_bg'   => '#fef2f2',
        'badge_text' => '#780000',
    ],
    'high' => [
        'collection' => $high,
        'label'      => 'HAUTE PRIORITÉ — Cette semaine',
        'dot'        => '#ea580c',
        'bg'         => '#fff7ed',
        'border'     => '#fed7aa',
        'text'       => '#c2410c',
        'badge_bg'   => '#fff7ed',
        'badge_text' => '#c2410c',
    ],
    'medium' => [
        'collection' => $medium,
        'label'      => 'PRIORITÉ MOYENNE — Dans 15 jours',
        'dot'        => '#ca8a04',
        'bg'         => '#fefce8',
        'border'     => '#fde68a',
        'text'       => '#a16207',
        'badge_bg'   => '#fefce8',
        'badge_text' => '#a16207',
    ],
    'low' => [
        'collection' => $low,
        'label'      => 'BASSE PRIORITÉ — Prochaine commande',
        'dot'        => '#1A7A4A',
        'bg'         => '#f0fdf4',
        'border'     => '#bbf7d0',
        'text'       => '#1A7A4A',
        'badge_bg'   => '#f0fdf4',
        'badge_text' => '#1A7A4A',
    ],
];
@endphp

@foreach($sections as $key => $section)
@if($section['collection']->isNotEmpty())
<div class="mb-6">
    {{-- En-tête de section --}}
    <div class="flex flex-wrap items-center gap-2.5 mb-3 px-4 py-2.5 rounded-lg border"
         style="background:{{ $section['bg'] }}; border-color:{{ $section['border'] }}">
        <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background-color:{{ $section['dot'] }}"></span>
        <span class="text-sm font-bold" style="color:{{ $section['text'] }}">{{ $section['label'] }}</span>
        <span class="ml-0 sm:ml-auto text-xs font-semibold px-2 py-0.5 rounded-full"
              style="background:{{ $section['badge_bg'] }};color:{{ $section['badge_text'] }};border:1px solid {{ $section['border'] }}">
            {{ $section['collection']->count() }} produit(s)
        </span>
    </div>

    {{-- Cartes produits --}}
    <div class="space-y-3">
        @foreach($section['collection'] as $rec)
        @php
            $product = $rec->product;
            $estimatedCost = $rec->recommended_quantity * (float) $product->purchase_price;
            $stockOk  = $product->stock_quantity > $product->alert_threshold;
            $stockLow = $product->stock_quantity > 0 && $product->stock_quantity <= $product->alert_threshold;
        @endphp
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm px-5 py-4">
            <div class="flex flex-col sm:flex-row sm:items-start gap-4">

                {{-- Infos produit --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap mb-1">
                        <h3 class="font-bold text-gray-800 text-sm">{{ $product->name }}</h3>
                        <span class="text-xs font-mono text-gray-400">{{ $product->sku }}</span>
                        @if($product->category)
                        <span class="text-xs px-2 py-0.5 rounded-full bg-[#e9ecef] text-gray-500">
                            {{ ucfirst($product->category) }}
                        </span>
                        @endif
                    </div>

                    {{-- Stock actuel --}}
                    <div class="flex items-center gap-3 mb-2">
                        <span class="text-xs text-gray-500">Stock actuel :</span>
                        @if($product->stock_quantity <= 0)
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full" style="background:#fef2f2;color:#780000">
                            0 — Rupture
                        </span>
                        @elseif($stockLow)
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full" style="background:#F4A261;color:#C1440E">
                            {{ $product->stock_quantity }} {{ $product->unit }} — Stock bas
                        </span>
                        @else
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full" style="background:#f0fdf4;color:#1A7A4A">
                            {{ $product->stock_quantity }} {{ $product->unit }}
                        </span>
                        @endif
                    </div>

                    {{-- Raison --}}
                    <p class="text-xs text-gray-400 italic leading-relaxed">{{ $rec->reason }}</p>
                </div>

                {{-- Quantité à commander --}}
                <div class="text-center flex-shrink-0 px-4 py-3 rounded-lg border w-full sm:w-auto sm:min-w-[110px]" style="background:#eff6ff;border-color:#bfdbfe;min-width:0">
                    <p class="text-xs text-gray-500 mb-0.5">À commander</p>
                    <p class="text-2xl font-bold" style="color:#001233">{{ $rec->recommended_quantity }}</p>
                    <p class="text-xs text-gray-500">{{ $product->unit }}</p>
                    <p class="text-xs font-semibold mt-1.5" style="color:#1A7A4A">
                        {{ number_format($estimatedCost, 0, ',', ' ') }} FCFA
                    </p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="mt-3 pt-3 border-t border-gray-100 flex flex-col md:flex-row md:items-center md:justify-end gap-2">
                <form method="POST" action="{{ route('ai.update-quantity', $rec) }}" class="w-full md:w-auto">
                    @csrf
                    <div class="flex items-center gap-2 flex-wrap">
                        <label for="qty-{{ $rec->id }}" class="text-xs text-gray-500">Quantité :</label>
                        <input id="qty-{{ $rec->id }}"
                               type="number"
                               name="recommended_quantity"
                               min="1"
                               value="{{ $rec->recommended_quantity }}"
                               class="w-24 rounded-md border-gray-300 text-xs focus:ring-0 focus:border-gray-400 py-1.5">
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium border border-gray-200 text-gray-600 hover:bg-[#e9ecef] transition-colors">
                            Mettre à jour
                        </button>
                    </div>
                </form>
                <form method="POST" action="{{ route('ai.ordered', $rec) }}" class="w-full md:w-auto">
                    @csrf
                    <button type="submit"
                            class="inline-flex w-full md:w-auto items-center justify-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-white hover:opacity-90 transition-opacity"
                            style="background-color:#1A7A4A">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Valider pour réapprovisionnement
                    </button>
                </form>
                <form method="POST" action="{{ route('ai.ignore', $rec) }}" class="w-full md:w-auto">
                    @csrf
                    <button type="submit"
                            class="inline-flex w-full md:w-auto items-center justify-center gap-1.5 px-4 py-2 rounded-lg text-xs font-medium border border-gray-200 text-gray-500 hover:bg-[#e9ecef] transition-colors">
                        Ignorer
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endforeach

{{-- Barre de total --}}
<div class="mt-4 px-4 sm:px-6 py-4 rounded-lg border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2"
     style="background:#eff6ff;border-color:#bfdbfe">
    <span class="text-sm font-medium" style="color:#1e40af">Coût total estimé de la commande</span>
    <span class="text-xl font-bold" style="color:#001233">
        {{ number_format($estimated_cost, 0, ',', ' ') }} FCFA
    </span>
</div>

{{-- Actions globales --}}
<div class="mt-3 flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center sm:justify-end gap-2">
    <form method="POST" action="{{ route('ai.validate-all') }}">
        @csrf
        <button type="submit"
                class="inline-flex w-full sm:w-auto items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-white shadow-sm hover:opacity-90 transition-opacity"
                style="background-color:#1A7A4A">
            Tout valider
        </button>
    </form>
    <form method="POST" action="{{ route('ai.ignore-all') }}">
        @csrf
        <button type="submit"
                class="inline-flex w-full sm:w-auto items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-medium border border-gray-200 text-gray-600 hover:bg-[#e9ecef] transition-colors">
            Tout ignorer
        </button>
    </form>
    <form method="POST" action="{{ route('ai.reset') }}">
        @csrf
        <button type="submit"
                class="inline-flex w-full sm:w-auto items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-medium border border-gray-200 text-gray-600 hover:bg-[#e9ecef] transition-colors">
            Réinitialiser
        </button>
    </form>
</div>

{{-- ═══ ÉTAT VIDE ══════════════════════════════════════════════════════════ --}}
@else
<div class="bg-white rounded-lg border border-gray-200 shadow-sm py-20 text-center">
    <svg class="w-16 h-16 mx-auto mb-4 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2"
              d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
    </svg>
    <h3 class="text-base font-semibold text-gray-700 mb-2">Aucune recommandation disponible</h3>
    <p class="text-sm text-gray-400 mb-6">Cliquez sur "Générer" pour analyser vos ventes et obtenir des recommandations d'achat.</p>
    <form method="POST" action="{{ route('ai.generate') }}" class="inline-block">
        @csrf
        <button type="submit"
                class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white shadow-sm hover:opacity-90"
                style="background-color:#001233">
            Générer les recommandations
        </button>
    </form>
</div>
@endif

@endsection
