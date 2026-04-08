@extends('layouts.app')

@section('title', 'Épargne & Réserve Personnelle')

@section('content')

<div x-data="{ activeTab: 'savings' }">

    {{-- ═══════════════════════════ ONGLETS ═══════════════════════════ --}}
    <div class="inline-flex flex-wrap gap-1 p-1 bg-[#e9ecef] rounded-xl mb-6 max-w-full">
        <button @click="activeTab = 'savings'"
                :class="activeTab === 'savings'
                    ? 'bg-white text-gray-900 shadow-sm font-semibold'
                    : 'text-gray-500 hover:text-gray-700'"
                class="px-5 py-2 rounded-lg text-sm transition-all">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Épargne commerciale
            </span>
        </button>
        <button @click="activeTab = 'reserve'"
                :class="activeTab === 'reserve'
                    ? 'bg-white text-gray-900 shadow-sm font-semibold'
                    : 'text-gray-500 hover:text-gray-700'"
                class="px-5 py-2 rounded-lg text-sm transition-all">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                Réserve Personnelle
            </span>
        </button>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         ONGLET 1 — ÉPARGNE COMMERCIALE
    ════════════════════════════════════════════════════════════════ --}}
    <div x-show="activeTab === 'savings'" x-cloak>

        {{-- Section 1 : 4 cartes stats --}}
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Épargne totale</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ number_format($total_all_time, 0, ',', ' ') }}&nbsp;<span class="text-sm font-normal text-gray-400">FCFA</span></p>
                <p class="mt-2 text-xs text-gray-400">Cumul depuis le début</p>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Ce mois</p>
                <p class="text-lg sm:text-2xl font-bold" style="color:#001233">{{ number_format($this_month, 0, ',', ' ') }}&nbsp;<span class="text-sm font-normal text-gray-400">FCFA</span></p>
                <p class="mt-2 text-xs text-gray-400">{{ now()->isoFormat('MMMM YYYY') }}</p>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Cette semaine</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ number_format($this_week, 0, ',', ' ') }}&nbsp;<span class="text-sm font-normal text-gray-400">FCFA</span></p>
                <p class="mt-2 text-xs text-gray-400">Sem. du {{ now()->startOfWeek()->format('d/m') }}</p>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Taux configuré</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ (float) $user->savings_rate }}&nbsp;<span class="text-sm font-normal text-gray-400">%</span></p>
                <p class="mt-2 text-xs text-gray-400">Sur les {{ $user->savings_base === 'profit' ? 'bénéfices' : 'revenus bruts' }}</p>
            </div>
        </div>

        {{-- Section 2 : Barre de progression --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 mb-6">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-700">Progression vers l'objectif mensuel</h2>
                <a href="{{ route('savings.settings') }}" class="text-xs font-medium hover:underline" style="color:#001233">
                    Modifier l'objectif →
                </a>
            </div>

            @if($objective > 0)
                <div class="flex justify-between text-xs text-gray-500 mb-2">
                    <span class="font-semibold">{{ number_format($total_saved, 0, ',', ' ') }} FCFA épargnés</span>
                    <span>Objectif : {{ number_format($objective, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="w-full h-3 rounded-full bg-[#e9ecef] overflow-hidden mb-2">
                    @php
                        $barColor = $percentage >= 100 ? '#1A7A4A' : ($percentage >= 50 ? '#f59e0b' : '#780000');
                    @endphp
                    <div class="h-3 rounded-full transition-all duration-700"
                         style="width:{{ min(100, $percentage) }}%; background-color:{{ $barColor }}"></div>
                </div>
                <div class="flex justify-between text-xs">
                    <span style="color:{{ $barColor }}" class="font-semibold">{{ $percentage }}% atteint</span>
                    @if($percentage < 100)
                        <span class="text-gray-400">Il reste {{ number_format($remaining, 0, ',', ' ') }} FCFA — {{ $days_left }} jour(s)</span>
                    @else
                        <span class="inline-flex items-center gap-1.5 font-semibold" style="color:#1A7A4A">
                            <svg class="w-4 h-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" aria-hidden="true">
                                <path fill="currentColor" d="m13.637 2.363l1.676.335c.09.018.164.084.19.173a.25.25 0 0 1-.062.249l-1.373 1.374a.88.88 0 0 1-.619.256H12.31L9.45 7.611A1.5 1.5 0 1 1 6.5 8a1.5 1.5 0 0 1 1.889-1.449l2.861-2.862V2.552c0-.232.092-.455.256-.619L12.88.559a.25.25 0 0 1 .249-.062c.089.026.155.1.173.19Z"/>
                                <path fill="currentColor" d="M2 8a6 6 0 1 0 11.769-1.656a.751.751 0 1 1 1.442-.413a7.502 7.502 0 0 1-12.513 7.371A7.501 7.501 0 0 1 10.069.789a.75.75 0 0 1-.413 1.442A6 6 0 0 0 2 8"/>
                                <path fill="currentColor" d="M5 8a3.002 3.002 0 0 0 4.699 2.476a3 3 0 0 0 1.28-2.827a.748.748 0 0 1 1.045-.782a.75.75 0 0 1 .445.61A4.5 4.5 0 1 1 8.516 3.53a.75.75 0 1 1-.17 1.49A3 3 0 0 0 5 8"/>
                            </svg>
                            Objectif atteint !
                        </span>
                    @endif
                </div>
            @else
                <div class="flex items-center gap-3 py-2">
                    <p class="text-sm text-gray-400">Aucun objectif mensuel défini.</p>
                    <a href="{{ route('savings.settings') }}" class="text-sm font-medium hover:underline" style="color:#001233">
                        Définir un objectif →
                    </a>
                </div>
            @endif
        </div>

        @push('head')
        <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;600;700&display=swap" rel="stylesheet">
        @endpush

        {{-- Section 3 : Graphique évolution (Chart.js) --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-4">
                <div class="flex-1 min-w-0">
                    <p class="text-xl sm:text-[28px] font-bold leading-tight mb-1" style="color:#001233">
                        {{ number_format($this_month, 0, ',', ' ') }}&nbsp;<span class="text-lg font-semibold text-gray-400">FCFA</span>
                    </p>
                    @php
                        $momDelta = $savings_mom_delta ?? 0;
                    @endphp
                    <p class="text-sm font-medium {{ $momDelta >= 0 ? 'text-[#1A7A4A]' : 'text-[#780000]' }}">
                        {{ $momDelta >= 0 ? '+' : '−' }}{{ number_format(abs($momDelta), 0, ',', ' ') }} FCFA vs mois précédent
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <span class="inline-flex items-center gap-1 px-3 py-1.5 text-sm font-semibold text-white rounded-full"
                          style="background-color:#001233">
                        {{ $momDelta >= 0 ? '▲' : '▼' }} {{ $percentage }}%
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2" id="savings-chart-period-filters">
                    <button type="button" data-period="7"
                            class="savings-period-btn px-3 py-1.5 text-sm font-medium rounded-lg border transition-colors"
                            style="border-color:#DCDFE5;color:#667788;background:transparent">
                        7J
                    </button>
                    <button type="button" data-period="30"
                            class="savings-period-btn px-3 py-1.5 text-sm font-medium rounded-lg border transition-colors savings-period-btn--active"
                            style="border-color:#001233;color:#fff;background:#001233;border-radius:8px">
                        30J
                    </button>
                    <button type="button" data-period="90"
                            class="savings-period-btn px-3 py-1.5 text-sm font-medium rounded-lg border transition-colors"
                            style="border-color:#DCDFE5;color:#667788;background:transparent">
                        90J
                    </button>
                </div>
                <div class="flex items-center gap-4 text-xs font-medium text-gray-500">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3 h-0.5 rounded" style="background:#001233"></span>
                        Épargne commerciale
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3 h-0.5 border-t border-dashed" style="border-color:#0466C8"></span>
                        Réserve personnelle
                    </span>
                </div>
            </div>

            <div class="relative" style="height:280px;">
                <canvas id="savingsChart"></canvas>
                <div id="savingsChartTooltip" class="pointer-events-none opacity-0 absolute z-10 transition-opacity duration-75"
                     style="font-family:'Roboto Slab',Georgia,serif;min-width:160px;padding:12px;background:#fff;border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.08);border:1px solid #f0f0f0"></div>
            </div>
        </div>

        {{-- Section 4 : Ajouter épargne manuelle --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 mb-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-4">Ajouter une épargne manuelle</h2>
            <form action="{{ route('savings.manual') }}" method="POST">
                @csrf
                <div class="flex flex-col sm:flex-row gap-3 sm:items-end">
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Montant (FCFA)</label>
                        <input type="number" name="amount" min="1" placeholder="Ex: 5 000"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-200"
                               value="{{ old('amount') }}" required>
                    </div>
                    <div class="flex-[2]">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Description (optionnel)</label>
                        <input type="text" name="description" maxlength="255"
                               placeholder="Ex: Épargne de fin de semaine"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-200"
                               value="{{ old('description') }}">
                    </div>
                    <button type="submit"
                            class="w-full sm:w-auto px-5 py-2 rounded-lg text-sm font-semibold text-white transition-opacity hover:opacity-90"
                            style="background-color:#001233">
                        Épargner
                    </button>
                </div>
            </form>
        </div>

        {{-- Section 5 : Historique + filtre --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-700">Historique des épargnes</h2>
                <form method="GET" action="{{ route('savings.index') }}" class="flex gap-2">
                    <select name="period" onchange="this.form.submit()"
                            class="text-xs border border-gray-200 rounded-lg px-3 py-1.5 text-gray-600 focus:outline-none">
                        <option value="" {{ ! request('period') ? 'selected' : '' }}>Toute la période</option>
                        <option value="this_month" {{ request('period') === 'this_month' ? 'selected' : '' }}>Ce mois</option>
                        <option value="this_week" {{ request('period') === 'this_week' ? 'selected' : '' }}>Cette semaine</option>
                        <option value="last_30" {{ request('period') === 'last_30' ? 'selected' : '' }}>30 derniers jours</option>
                    </select>
                </form>
            </div>

            @if($savings->isEmpty())
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-gray-400">Aucune épargne enregistrée.</p>
                    @if($user->savings_auto_enabled && (float)$user->savings_rate > 0)
                        <p class="text-xs text-gray-400 mt-1">Les épargnes automatiques apparaîtront après vos prochaines ventes.</p>
                    @else
                        <a href="{{ route('savings.settings') }}" class="text-xs mt-2 inline-block hover:underline" style="color:#001233">Configurer l'épargne automatique →</a>
                    @endif
                </div>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-[#e9ecef] text-xs font-semibold text-gray-500 uppercase tracking-wide">
                            <th class="px-5 py-3 text-left">Date</th>
                            <th class="px-5 py-3 text-right">Montant</th>
                            <th class="hidden sm:table-cell px-5 py-3 text-left">Source</th>
                            <th class="hidden md:table-cell px-5 py-3 text-left">Fréquence</th>
                            <th class="hidden lg:table-cell px-5 py-3 text-left">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($savings as $saving)
                        <tr class="hover:bg-[#e9ecef]/50 transition-colors">
                            <td class="px-5 py-3 text-gray-600">{{ $saving->date->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 text-right font-semibold" style="color:#001233">
                                {{ number_format($saving->amount, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="hidden sm:table-cell px-5 py-3">
                                @php
                                    $sourceBadges = [
                                        'auto_daily'   => ['label' => 'Auto journalier',  'bg' => '#dbeafe', 'color' => '#1d4ed8'],
                                        'auto_weekly'  => ['label' => 'Auto hebdo',        'bg' => '#ede9fe', 'color' => '#7c3aed'],
                                        'auto_monthly' => ['label' => 'Auto mensuel',      'bg' => '#e0e7ff', 'color' => '#4338ca'],
                                        'manual'       => ['label' => 'Manuel',            'bg' => '#f3f4f6', 'color' => '#6b7280'],
                                    ];
                                    $badge = $sourceBadges[$saving->source] ?? ['label' => $saving->source, 'bg' => '#f3f4f6', 'color' => '#6b7280'];
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                      style="background:{{ $badge['bg'] }}; color:{{ $badge['color'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="hidden md:table-cell px-5 py-3 text-gray-500 text-xs capitalize">{{ $saving->period_type }}</td>
                            <td class="hidden lg:table-cell px-5 py-3 text-gray-500 text-xs">{{ $saving->description ?? '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($savings->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $savings->links('pagination::custom') }}
                </div>
                @endif
            @endif
        </div>

    </div>{{-- /Onglet épargne --}}

    {{-- ═══════════════════════════════════════════════════════════════
         ONGLET 2 — RÉSERVE PERSONNELLE
    ════════════════════════════════════════════════════════════════ --}}
    <div x-show="activeTab === 'reserve'" x-cloak>

        {{-- Section 1 : 2 cartes --}}
        <div class="grid grid-cols-2 sm:grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Réserve ce mois</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ number_format($reserve_this_month, 0, ',', ' ') }}&nbsp;<span class="text-sm font-normal text-gray-400">FCFA</span></p>
                <p class="mt-2 text-xs text-gray-400">{{ now()->isoFormat('MMMM YYYY') }}</p>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Réserve totale cumulée</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ number_format($reserve_all_time, 0, ',', ' ') }}&nbsp;<span class="text-sm font-normal text-gray-400">FCFA</span></p>
                <p class="mt-2 text-xs text-gray-400">Depuis le début</p>
            </div>
        </div>

        {{-- Section 2 : Explication --}}
        <div class="rounded-lg border p-4 mb-6" style="background:#f0fdf4; border-color:#bbf7d0">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" style="color:#1A7A4A" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold mb-1" style="color:#1A7A4A">La Réserve Personnelle</p>
                    <p class="text-sm text-gray-600">
                        La Réserve Personnelle est votre argent de poche automatique, séparé du fond de commerce
                        et de votre épargne long terme. Un pourcentage de vos bénéfices nets est mis de côté selon votre fréquence,
                        à chaque vente concernée.
                    </p>
                    <p class="text-sm font-medium mt-2" style="color:#1A7A4A">
                        Taux configuré :
                        <span class="font-bold">{{ number_format((float) $user->reserve_rate, 1, ',', ' ') }}%</span>
                        des bénéfices /
                        @php
                            $freqLabels = ['daily' => 'jour', 'weekly' => 'semaine', 'monthly' => 'mois'];
                        @endphp
                        {{ $freqLabels[$user->reserve_frequency] ?? $user->reserve_frequency }}
                    </p>
                    <a href="{{ route('savings.settings') }}" class="text-xs font-medium hover:underline mt-1 inline-block" style="color:#001233">
                        Modifier les paramètres →
                    </a>
                </div>
            </div>
        </div>

        {{-- Section 3 : Ajout manuel --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 mb-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-4">Ajouter une réserve manuelle</h2>
            <form action="{{ route('savings.reserve-manual') }}" method="POST">
                @csrf
                <div class="flex flex-col sm:flex-row gap-3 sm:items-end">
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Montant (FCFA)</label>
                        <input type="number" name="amount" min="1" placeholder="Ex: 2 000"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-200"
                               value="{{ old('amount') }}" required>
                    </div>
                    <div class="flex-[2]">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Description (optionnel)</label>
                        <input type="text" name="description" maxlength="255"
                               placeholder="Ex: Dépenses personnelles de la semaine"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-200"
                               value="{{ old('reserve_description') }}">
                    </div>
                    <button type="submit"
                            class="w-full sm:w-auto px-5 py-2 rounded-lg text-sm font-semibold text-white transition-opacity hover:opacity-90"
                            style="background-color:#1A7A4A">
                        Ajouter
                    </button>
                </div>
            </form>
        </div>

        {{-- Section 4 : Historique réserves --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-700">Historique des réserves</h2>
            </div>

            @if($reserves->isEmpty())
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-gray-400">Aucune réserve enregistrée.</p>
                    <p class="text-xs text-gray-400 mt-1">Les réserves automatiques apparaîtront après vos prochaines ventes.</p>
                </div>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-[#e9ecef] text-xs font-semibold text-gray-500 uppercase tracking-wide">
                            <th class="px-5 py-3 text-left">Date</th>
                            <th class="px-5 py-3 text-right">Montant</th>
                            <th class="hidden sm:table-cell px-5 py-3 text-left">Source</th>
                            <th class="hidden md:table-cell px-5 py-3 text-left">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($reserves as $reserve)
                        <tr class="hover:bg-[#e9ecef]/50 transition-colors">
                            <td class="px-5 py-3 text-gray-600">{{ $reserve->date->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 text-right font-semibold" style="color:#1A7A4A">
                                {{ number_format($reserve->amount, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="hidden sm:table-cell px-5 py-3">
                                @if($reserve->source === 'auto')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                          style="background:#f0fdf4; color:#1A7A4A">Automatique</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                          style="background:#f3f4f6; color:#6b7280">Manuel</span>
                                @endif
                            </td>
                            <td class="hidden md:table-cell px-5 py-3 text-gray-500 text-xs">{{ $reserve->description ?? '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($reserves->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $reserves->links('pagination::custom') }}
                </div>
                @endif
            @endif
        </div>

    </div>{{-- /Onglet réserve --}}

</div>{{-- /x-data --}}

@endsection

@section('scripts')
<script>
(function () {
    var chartBaseUrl = @json(url('/api/savings/chart'));
    var savingsChartInstance = null;

    function isoToDdMm(iso) {
        if (!iso || typeof iso !== 'string') return '';
        var p = iso.split('-');
        return p[2] + '/' + p[1];
    }

    function formatLongDateFr(iso) {
        try {
            var d = new Date(iso + 'T12:00:00');
            return d.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        } catch (e) {
            return iso;
        }
    }

    function formatFcfa(n) {
        return Number(n).toLocaleString('fr-FR') + ' FCFA';
    }

    function setActivePeriodButton(period) {
        document.querySelectorAll('.savings-period-btn').forEach(function (btn) {
            var p = parseInt(btn.getAttribute('data-period'), 10);
            var active = p === period;
            btn.classList.toggle('savings-period-btn--active', active);
            if (active) {
                btn.style.borderColor = '#001233';
                btn.style.color = '#fff';
                btn.style.background = '#001233';
                btn.style.borderRadius = '8px';
            } else {
                btn.style.borderColor = '#DCDFE5';
                btn.style.color = '#667788';
                btn.style.background = 'transparent';
                btn.style.borderRadius = '';
            }
        });
    }

    function buildChart(period) {
        var canvas = document.getElementById('savingsChart');
        var tipEl = document.getElementById('savingsChartTooltip');
        if (!canvas || typeof Chart === 'undefined') return;

        fetch(chartBaseUrl + '?period=' + period)
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.savings || !data.reserves) return;

                if (savingsChartInstance) {
                    savingsChartInstance.destroy();
                    savingsChartInstance = null;
                }

                var labels = data.savings.map(function (d) { return isoToDdMm(d.date); });
                var savingsAmounts = data.savings.map(function (d) { return d.amount; });
                var reserveAmounts = data.reserves.map(function (d) { return d.amount; });
                var isoDates = data.savings.map(function (d) { return d.date; });
                var n = labels.length;

                var crosshairPlugin = {
                    id: 'savingsCrosshair',
                    afterDraw: function (chart) {
                        var active = chart.getActiveElements();
                        if (!active.length) return;
                        var idx = active[0].index;
                        var meta = chart.getDatasetMeta(0);
                        if (!meta.data[idx]) return;
                        var x = meta.data[idx].x;
                        var top = chart.chartArea.top;
                        var bottom = chart.chartArea.bottom;
                        var ctx = chart.ctx;
                        ctx.save();
                        ctx.beginPath();
                        ctx.strokeStyle = 'rgba(0, 18, 51, 0.3)';
                        ctx.lineWidth = 1;
                        ctx.moveTo(x, top);
                        ctx.lineTo(x, bottom);
                        ctx.stroke();
                        ctx.restore();
                    }
                };

                var ctx = canvas.getContext('2d');
                savingsChartInstance = new Chart(ctx, {
                    type: 'line',
                    plugins: [crosshairPlugin],
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Épargne commerciale',
                                data: savingsAmounts,
                                borderColor: '#001233',
                                backgroundColor: 'transparent',
                                borderWidth: 2,
                                tension: 0.35,
                                fill: false,
                                pointRadius: 0,
                                pointHoverRadius: 6,
                                pointHoverBackgroundColor: '#001233',
                                pointHoverBorderColor: '#ffffff',
                                pointHoverBorderWidth: 2
                            },
                            {
                                label: 'Réserve personnelle',
                                data: reserveAmounts,
                                borderColor: '#0466C8',
                                backgroundColor: 'transparent',
                                borderWidth: 1.5,
                                borderDash: [6, 4],
                                tension: 0.35,
                                fill: false,
                                pointRadius: 0,
                                pointHoverRadius: 6,
                                pointHoverBackgroundColor: '#0466C8',
                                pointHoverBorderColor: '#ffffff',
                                pointHoverBorderWidth: 2
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        hover: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: false,
                                external: function (context) {
                                    if (!tipEl) return;
                                    var tooltip = context.tooltip;
                                    if (tooltip.opacity === 0) {
                                        tipEl.classList.add('opacity-0');
                                        return;
                                    }
                                    var idx = tooltip.dataPoints && tooltip.dataPoints[0] ? tooltip.dataPoints[0].dataIndex : 0;
                                    var iso = isoDates[idx];
                                    var sAmt = savingsAmounts[idx] != null ? savingsAmounts[idx] : 0;
                                    var rAmt = reserveAmounts[idx] != null ? reserveAmounts[idx] : 0;
                                    tipEl.innerHTML =
                                        '<div style="color:#64748b;font-size:12px;margin-bottom:8px;text-transform:capitalize">' +
                                        formatLongDateFr(iso) + '</div>' +
                                        '<div style="color:#001233;font-weight:700;font-size:14px;margin-bottom:4px">' + formatFcfa(sAmt) + '</div>' +
                                        '<div style="color:#0466C8;font-size:14px">' + formatFcfa(rAmt) + '</div>';
                                    tipEl.classList.remove('opacity-0');
                                    var chart = context.chart;
                                    var canvas = chart.canvas;
                                    var parent = canvas.parentElement;
                                    requestAnimationFrame(function () {
                                        var tx = tooltip.x != null ? tooltip.x : tooltip.caretX;
                                        var ty = tooltip.y != null ? tooltip.y : tooltip.caretY;
                                        tipEl.style.left = (tx - tipEl.offsetWidth / 2) + 'px';
                                        tipEl.style.top = (ty - tipEl.offsetHeight - 12) + 'px';
                                        tipEl.style.transform = 'none';
                                    });
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false, drawBorder: false },
                                border: { display: false },
                                ticks: {
                                    color: '#94a3b8',
                                    maxRotation: 0,
                                    autoSkip: false,
                                    font: { family: 'Poppins, sans-serif', size: 11 },
                                    callback: function (val, index) {
                                        if (index % 5 !== 0 && index !== n - 1) return '';
                                        return labels[index] || '';
                                    }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f0f0f0', drawBorder: false },
                                border: { display: false },
                                ticks: {
                                    color: '#94a3b8',
                                    padding: 8,
                                    font: { family: 'Poppins, sans-serif', size: 11 },
                                    callback: function (v) {
                                        return Number(v).toLocaleString('fr-FR') + ' FCFA';
                                    }
                                }
                            }
                        }
                    }
                });
            });
    }

    document.addEventListener('DOMContentLoaded', function () {
        setActivePeriodButton(30);
        buildChart(30);

        document.querySelectorAll('.savings-period-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var p = parseInt(btn.getAttribute('data-period'), 10);
                if (![7, 30, 90].includes(p)) return;
                setActivePeriodButton(p);
                buildChart(p);
            });
        });
    });
})();
</script>
@endsection
