@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

{{-- ═══════════════════════════════════════════════════
     LIGNE 1 — 4 CARTES KPI
════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">

    {{-- Carte 1 : CA du jour --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-3 sm:p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">CA aujourd'hui</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ number_format($ca_today, 0, ',', ' ') }}&nbsp;<span class="text-xs sm:text-sm font-medium text-gray-500">FCFA</span></p>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                 style="background:rgba(2,62,125,0.1)">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" style="color:#001233" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
        </div>
        <div class="mt-2 sm:mt-3 flex items-center gap-1.5">
            @if($ca_variation > 0)
                <span class="inline-flex items-center gap-0.5 text-xs font-semibold px-2 py-0.5 rounded-full" style="background:#f0fdf4;color:#1A7A4A">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                    +{{ number_format($ca_variation, 1) }}%
                </span>
            @elseif($ca_variation < 0)
                <span class="inline-flex items-center gap-0.5 text-xs font-semibold px-2 py-0.5 rounded-full" style="background:#fef2f2;color:#780000">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                    {{ number_format($ca_variation, 1) }}%
                </span>
            @else
                <span class="text-xs text-gray-400">—</span>
            @endif
            <span class="text-xs text-gray-400">vs hier</span>
        </div>
    </div>

    {{-- Carte 2 : Bénéfice net --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-3 sm:p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Bénéfice net</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ number_format($profit_today, 0, ',', ' ') }}&nbsp;<span class="text-xs sm:text-sm font-medium text-gray-500">FCFA</span></p>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                 style="background:rgba(30,139,76,0.1)">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" style="color:#1A7A4A" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="mt-2 sm:mt-3 text-xs text-gray-400">Bénéfice de la journée</p>
    </div>

    {{-- Carte 3 : Ventes du jour --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-3 sm:p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Ventes du jour</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $sales_count_today }}</p>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                 style="background:rgba(30,136,229,0.1)">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" style="color:#1E88E5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
        </div>
        <p class="mt-2 sm:mt-3 text-xs text-gray-400">transactions aujourd'hui</p>
    </div>

    {{-- Carte 4 : Alertes stock --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-3 sm:p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Alertes stock</p>
                <p class="text-lg sm:text-2xl font-bold {{ $active_alerts > 0 ? '' : 'text-gray-900' }}"
                   @if($active_alerts > 0) style="color:#780000" @endif>
                    {{ $active_alerts }}
                </p>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                 style="{{ $active_alerts > 0 ? 'background:rgba(192,57,43,0.1)' : 'background:rgba(30,139,76,0.1)' }}">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" style="{{ $active_alerts > 0 ? 'color:#780000' : 'color:#1A7A4A' }}"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>
        <p class="mt-2 sm:mt-3 text-xs text-gray-400">produits à réapprovisionner</p>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════
     LIGNE 2 — BANDEAU ALERTES STOCK BAS
════════════════════════════════════════════════════ --}}
@if($low_stock_products->isNotEmpty())
<div class="mb-6 rounded-lg border px-4 py-3 flex flex-wrap items-center gap-x-4 gap-y-2"
     style="background:#F4A261; border-color:#fde68a">
    <div class="flex items-center gap-2 text-sm font-semibold" style="color:#C1440E">
        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        Stock bas — {{ $low_stock_products->count() }} produit(s) :
    </div>
    @foreach($low_stock_products as $p)
        <span class="inline-flex items-center gap-1 text-xs font-medium px-2.5 py-1 rounded-full"
              style="background:#fef3c7; color:#C1440E">
            {{ $p->name }}
            <span class="font-bold" style="color:#780000">{{ $p->stock_quantity }}</span>
            / seuil {{ $p->alert_threshold }}
        </span>
    @endforeach
</div>
@endif

{{-- ═══════════════════════════════════════════════════
     LIGNE 3 — GRAPHIQUE + TABLEAU | WIDGETS
════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Colonne gauche (col-span-2) --}}
    <div class="col-span-3 lg:col-span-2 space-y-6">

        {{-- Graphique CA : 6 barres = 6 derniers jours (1 j / barre) — /api/dashboard/chart --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-sm font-semibold text-gray-800">Chiffre d'affaires — 6 derniers jours</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Un jour par barre (FCFA)</p>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <span class="text-xs text-gray-400 bg-[#e9ecef] border border-gray-200 px-2 py-1 rounded">6 j</span>
                    <a href="{{ route('sales.index') }}"
                       class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-gray-200 bg-[#e9ecef] text-gray-600 transition hover:bg-[#dde2e6] hover:text-[#001233]"
                       title="Voir toutes les ventes">
                        <span class="sr-only">Voir les ventes</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="relative h-56">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        {{-- Tableau 10 dernières ventes --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-gray-700">Dernières ventes</h2>
                <span class="text-xs text-gray-400">10 plus récentes</span>
            </div>

            @if($recent_sales->isEmpty())
                <div class="px-5 py-10 text-center text-sm text-gray-400">Aucune vente enregistrée.</div>
            @else
                {{-- Mobile : Date, N° facture, Montant uniquement (pas de scroll horizontal). md+ : colonnes complètes. --}}
                <table class="w-full text-sm table-fixed">
                    <thead class="bg-[#e9ecef] text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-3 sm:px-5 py-3 text-left font-medium w-[24%] md:w-auto">Date</th>
                            <th class="px-3 sm:px-5 py-3 text-left font-medium w-[38%] md:w-auto">N° facture</th>
                            <th class="px-3 sm:px-5 py-3 text-right font-medium w-[38%] md:w-auto">Montant</th>
                            <th class="hidden md:table-cell px-3 sm:px-5 py-3 text-right font-medium">Bénéfice</th>
                            <th class="hidden md:table-cell px-3 sm:px-5 py-3 text-left font-medium">Mode</th>
                            <th class="hidden md:table-cell px-3 sm:px-5 py-3 text-left font-medium">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recent_sales as $sale)
                        <tr class="hover:bg-[#e9ecef] transition-colors">
                            <td class="px-3 sm:px-5 py-3 text-gray-600">
                                {{ $sale->sale_date->format('d/m/Y') }}
                            </td>
                            <td class="px-3 sm:px-5 py-3 text-gray-800 font-mono text-xs truncate max-w-0">{{ $sale->invoice_number }}</td>
                            <td class="px-3 sm:px-5 py-3 text-right font-semibold text-gray-800 whitespace-nowrap">
                                {{ number_format((float)$sale->total_amount, 0, ',', ' ') }} <span class="text-gray-400 font-normal text-xs">F</span>
                            </td>
                            <td class="hidden md:table-cell px-3 sm:px-5 py-3 text-right" style="color:#1A7A4A">
                                +{{ number_format((float)$sale->profit_amount, 0, ',', ' ') }} <span class="text-xs" style="color:#1A7A4A">F</span>
                            </td>
                            <td class="hidden md:table-cell px-3 sm:px-5 py-3">
                                @php $modes = ['cash'=>'Espèces','mobile_money'=>'Mobile Money','card'=>'Carte','credit'=>'Crédit']; @endphp
                                <span class="text-gray-600 text-xs">{{ $modes[$sale->payment_method] ?? $sale->payment_method }}</span>
                            </td>
                            <td class="hidden md:table-cell px-3 sm:px-5 py-3">
                                @if($sale->payment_status === 'paid')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium" style="background:#f0fdf4;color:#1A7A4A">Payé</span>
                                @elseif($sale->payment_status === 'partial')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium" style="background:#F4A261;color:#C1440E">Partiel</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium" style="background:#fef2f2;color:#780000">En attente</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- Colonne droite (col-span-1) --}}
    <div class="col-span-3 lg:col-span-1 space-y-5">

        {{-- Widget Épargne --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-700">Épargne ce mois</h2>
                <a href="{{ route('savings.settings') }}" title="Paramètres épargne"
                   class="text-gray-300 hover:text-blue-500 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </a>
            </div>

            <p class="text-2xl font-bold text-gray-900 mb-1">
                {{ number_format($savings_this_month, 0, ',', ' ') }}&nbsp;<span class="text-sm font-medium text-gray-400">FCFA</span>
            </p>

            @php $authUser = auth()->user(); @endphp
            <div class="flex items-center gap-2 mb-3">
                <span class="text-xs px-2 py-0.5 rounded-full font-medium"
                      style="background:rgba(2,62,125,0.08);color:#001233">
                    {{ (float)$authUser->savings_rate }}%
                </span>
                <span class="text-xs text-gray-400">
                    sur les {{ $authUser->savings_base === 'profit' ? 'bénéfices' : 'revenus' }}
                </span>
                @if(!$authUser->savings_auto_enabled)
                <span class="text-xs text-orange-500">(désactivée)</span>
                @endif
            </div>

            @if($monthly_objective > 0)
            <div class="mt-1">
                <div class="flex justify-between text-xs text-gray-500 mb-1.5">
                    <span>{{ number_format($savings_percentage, 1) }}% atteint</span>
                    <span>Objectif : {{ number_format($monthly_objective, 0, ',', ' ') }} F</span>
                </div>
                <div class="w-full h-2 rounded-full bg-[#e9ecef] overflow-hidden">
                    <div class="h-2 rounded-full transition-all duration-500"
                         style="width:{{ min(100, $savings_percentage) }}%;background:#1A7A4A"></div>
                </div>
                @if($savings_percentage >= 100)
                <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold" style="color:#1A7A4A">
                    <svg class="w-4 h-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" aria-hidden="true">
                        <path fill="currentColor" d="m13.637 2.363l1.676.335c.09.018.164.084.19.173a.25.25 0 0 1-.062.249l-1.373 1.374a.88.88 0 0 1-.619.256H12.31L9.45 7.611A1.5 1.5 0 1 1 6.5 8a1.5 1.5 0 0 1 1.889-1.449l2.861-2.862V2.552c0-.232.092-.455.256-.619L12.88.559a.25.25 0 0 1 .249-.062c.089.026.155.1.173.19Z"/>
                        <path fill="currentColor" d="M2 8a6 6 0 1 0 11.769-1.656a.751.751 0 1 1 1.442-.413a7.502 7.502 0 0 1-12.513 7.371A7.501 7.501 0 0 1 10.069.789a.75.75 0 0 1-.413 1.442A6 6 0 0 0 2 8"/>
                        <path fill="currentColor" d="M5 8a3.002 3.002 0 0 0 4.699 2.476a3 3 0 0 0 1.28-2.827a.748.748 0 0 1 1.045-.782a.75.75 0 0 1 .445.61A4.5 4.5 0 1 1 8.516 3.53a.75.75 0 1 1-.17 1.49A3 3 0 0 0 5 8"/>
                    </svg>
                    Objectif atteint !
                </p>
                @endif
            </div>
            @else
            <p class="mt-1 text-xs text-gray-400">
                Aucun objectif défini.
                <a href="{{ route('savings.settings') }}" class="hover:underline" style="color:#001233">En définir un →</a>
            </p>
            @endif

            <a href="{{ route('savings.index') }}" class="mt-3 inline-block text-xs font-medium hover:underline" style="color:#001233">
                Voir le détail →
            </a>
        </div>

        {{-- Widget Réserve Personnelle --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-700">Réserve Personnelle</h2>
                <svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
            <p class="text-2xl font-bold text-gray-900">
                {{ number_format($reserve_balance, 0, ',', ' ') }}&nbsp;<span class="text-sm font-medium text-gray-400">FCFA</span>
            </p>
            <p class="mt-1 text-xs text-gray-500">
                Taux : <span class="font-semibold" style="color:#001233">{{ number_format((float) auth()->user()->reserve_rate, 1, ',', ' ') }}%</span> des bénéfices
            </p>
            <p class="mt-0.5 text-xs text-gray-400">Solde du mois en cours</p>
        </div>

        {{-- Top 5 produits --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-4">Top 5 produits du mois</h2>

            @if($top_products->isEmpty())
                <p class="text-xs text-gray-400 text-center py-4">Aucune vente ce mois.</p>
            @else
                <ol class="space-y-2.5">
                    @foreach($top_products as $i => $p)
                    <li class="flex items-center gap-3">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 text-white"
                              style="background:{{ $i === 0 ? '#001233' : ($i === 1 ? '#1E88E5' : '#64B5F6') }}">
                            {{ $i + 1 }}
                        </span>
                        <span class="flex-1 text-sm text-gray-700 truncate">{{ $p->name }}</span>
                        <span class="text-sm font-semibold" style="color:#001233">{{ (int)$p->total_qty }}<span class="text-xs font-normal text-gray-400"> vdus</span></span>
                    </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </div>
</div>

@endsection

@push('head')
{{-- Chart.js est chargé via app.js (window.Chart) --}}
@endpush

{{-- Script Chart.js injecté après window.Chart disponible --}}
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    fetch('{{ url('/api/dashboard/chart') }}')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            var canvas = document.getElementById('salesChart');
            if (!canvas || typeof Chart === 'undefined') return;
            if (!data.sales_bars || !data.sales_bars.length) return;

            var ctx = canvas.getContext('2d');
            var bars = data.sales_bars;
            var labels = bars.map(function(b) { return b.label; });
            var amounts = bars.map(function(b) { return b.amount; });
            var highlightIndex = typeof data.highlight_index === 'number' ? data.highlight_index : 0;

            var stripePattern = (function() {
                var p = document.createElement('canvas');
                p.width = 10;
                p.height = 10;
                var g = p.getContext('2d');
                g.fillStyle = '#1e293b';
                g.fillRect(0, 0, 10, 10);
                g.strokeStyle = 'rgba(255,255,255,0.14)';
                g.lineWidth = 1.25;
                for (var o = -10; o <= 15; o += 5) {
                    g.beginPath();
                    g.moveTo(o, 0);
                    g.lineTo(o + 10, 10);
                    g.stroke();
                }
                return ctx.createPattern(p, 'repeat') || '#1e293b';
            })();

            var solidHighlight = '#94a3b8';

            var hiIndex = highlightIndex;
            var customXLabels = {
                id: 'customXLabels',
                afterDraw: function(chart) {
                    var meta = chart.getDatasetMeta(0);
                    var labelsData = chart.data.labels || [];
                    if (!meta || !meta.data || !labelsData.length) return;
                    var c = chart.ctx;
                    var bottom = chart.chartArea.bottom;
                    labelsData.forEach(function(label, i) {
                        var el = meta.data[i];
                        if (!el) return;
                        var x = el.x;
                        c.save();
                        c.font = i === hiIndex
                            ? '600 12px Poppins, system-ui, sans-serif'
                            : '400 11px Poppins, system-ui, sans-serif';
                        c.fillStyle = i === hiIndex ? '#111827' : '#9ca3af';
                        c.textAlign = 'center';
                        c.textBaseline = 'top';
                        c.fillText(label, x, bottom + 8);
                        c.restore();
                    });
                }
            };

            new Chart(ctx, {
                type: 'bar',
                plugins: [customXLabels],
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'CA (FCFA)',
                        data: amounts,
                        maxBarThickness: 36,
                        categoryPercentage: 0.58,
                        barPercentage: 0.72,
                        borderWidth: 0,
                        borderRadius: 4,
                        borderSkipped: false,
                        backgroundColor: function(c) {
                            return c.dataIndex === highlightIndex ? solidHighlight : stripePattern;
                        }
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: { bottom: 32, top: 4, left: 0, right: 4 }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(0, 18, 51, 0.92)',
                            titleFont: { family: 'Poppins, sans-serif', size: 12 },
                            bodyFont: { family: 'Poppins, sans-serif', size: 13 },
                            padding: 10,
                            callbacks: {
                                title: function(items) {
                                    var i = items[0].dataIndex;
                                    var b = bars[i];
                                    if (b && b.start_date && b.end_date) {
                                        return b.start_date === b.end_date ? b.start_date : (b.start_date + ' → ' + b.end_date);
                                    }
                                    return items[0].label || '';
                                },
                                label: function(item) {
                                    return ' ' + Number(item.parsed.y).toLocaleString('fr-FR') + ' FCFA';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { display: false, drawTicks: false },
                            border: { display: false },
                            ticks: {
                                color: '#9ca3af',
                                padding: 10,
                                font: { family: 'Poppins, sans-serif', size: 11 },
                                callback: function(v) {
                                    if (v >= 1000000) return (v / 1000000).toFixed(1).replace(/\.0$/, '') + 'M';
                                    if (v >= 1000) return (v / 1000).toFixed(0) + 'k';
                                    return v;
                                }
                            }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            border: { display: false },
                            ticks: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
});
</script>
@endsection
