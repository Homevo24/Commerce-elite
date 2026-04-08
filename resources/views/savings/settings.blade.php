@extends('layouts.app')

@section('title', "Paramètres d'épargne")

@section('content')

<div class="max-w-2xl">

    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('savings.index') }}"
           class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour au tableau épargne
        </a>
    </div>

    <form action="{{ route('savings.update-settings') }}" method="POST"
          x-data="{
              autoEnabled: {{ $user->savings_auto_enabled ? 'true' : 'false' }},
              savingsRate: {{ (float) $user->savings_rate }},
              savingsBase: '{{ $user->savings_base }}',
              reserveRate: {{ (float) $user->reserve_rate }},
              reserveFrequency: '{{ $user->reserve_frequency }}',
              get exampleReserve() {
                  return Math.round(10000 * this.reserveRate / 100);
              },
              get exampleSaving() {
                  let base = this.savingsBase === 'profit' ? 10000 : 10000;
                  return Math.round(base * this.savingsRate / 100);
              }
          }">
        @csrf

        {{-- ═══════════════════════════════════════════════════════════
             SECTION 1 — Épargne automatique
        ════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 sm:p-6 mb-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Épargne automatique</h2>
                    <p class="text-xs text-gray-400 mt-0.5">L'épargne sera calculée automatiquement à chaque vente</p>
                </div>
                {{-- Toggle --}}
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="savings_auto_enabled" value="1" class="sr-only peer"
                           x-model="autoEnabled"
                           {{ $user->savings_auto_enabled ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer
                                peer-checked:after:translate-x-full peer-checked:after:border-white
                                after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                                after:bg-white after:border-gray-300 after:border after:rounded-full
                                after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"
                         style=""></div>
                </label>
            </div>

            <div x-show="autoEnabled" x-transition>

                {{-- Slider taux --}}
                <div class="mb-5">
                    <div class="flex justify-between items-center mb-1">
                        <label class="text-sm font-medium text-gray-700">Taux d'épargne</label>
                        <span class="text-xl font-bold tabular-nums" style="color:#001233"
                              x-text="savingsRate + '%'"></span>
                    </div>
                    <input type="range" name="savings_rate"
                           min="0" max="50" step="0.5"
                           x-model="savingsRate"
                           class="w-full h-2 rounded-lg appearance-none cursor-pointer"
                           style="accent-color:#001233"
                           value="{{ $user->savings_rate }}">
                    <div class="flex justify-between text-xs text-gray-400 mt-1">
                        <span>0%</span><span>25%</span><span>50%</span>
                    </div>
                </div>

                {{-- Base de calcul --}}
                <div class="mb-5">
                    <label class="text-sm font-medium text-gray-700 block mb-2">Base de calcul</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="relative flex items-start gap-3 p-3 rounded-lg border cursor-pointer transition-colors"
                               :class="savingsBase === 'profit' ? 'border-blue-300 bg-blue-50' : 'border-gray-200 hover:bg-[#e9ecef]'">
                            <input type="radio" name="savings_base" value="profit"
                                   x-model="savingsBase" class="mt-0.5 accent-blue-600"
                                   {{ $user->savings_base === 'profit' ? 'checked' : '' }}>
                            <div>
                                <p class="text-sm font-medium text-gray-800">Bénéfices nets</p>
                                <p class="text-xs text-gray-400">Recommandé — sur ce que vous gagnez réellement</p>
                            </div>
                        </label>
                        <label class="relative flex items-start gap-3 p-3 rounded-lg border cursor-pointer transition-colors"
                               :class="savingsBase === 'revenue' ? 'border-blue-300 bg-blue-50' : 'border-gray-200 hover:bg-[#e9ecef]'">
                            <input type="radio" name="savings_base" value="revenue"
                                   x-model="savingsBase" class="mt-0.5 accent-blue-600"
                                   {{ $user->savings_base === 'revenue' ? 'checked' : '' }}>
                            <div>
                                <p class="text-sm font-medium text-gray-800">Chiffre d'affaires brut</p>
                                <p class="text-xs text-gray-400">Sur le total de la vente</p>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Fréquence épargne --}}
                <div class="mb-5">
                    <label class="text-sm font-medium text-gray-700 block mb-2">Fréquence de calcul</label>
                    <div class="flex flex-col sm:flex-row sm:flex-wrap gap-3">
                        @foreach(['daily' => 'Journalière (à chaque vente)', 'weekly' => 'Hebdomadaire', 'monthly' => 'Mensuelle'] as $val => $label)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="savings_frequency" value="{{ $val }}"
                                   class="accent-blue-600"
                                   {{ $user->savings_frequency === $val ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Exemple de calcul --}}
                <div class="rounded-lg p-3 text-sm" style="background:#eff6ff; border:1px solid #bfdbfe">
                    <p class="font-medium" style="color:#1d4ed8">Exemple de calcul :</p>
                    <p class="text-gray-600 mt-1">
                        Pour une vente avec <strong>10 000 FCFA</strong> de
                        <span x-text="savingsBase === 'profit' ? 'bénéfice net' : 'chiffre d\'affaires'"></span> :
                        <br>
                        → Vous épargneriez
                        <strong x-text="new Intl.NumberFormat('fr-FR').format(exampleSaving) + ' FCFA'" style="color:#001233"></strong>
                    </p>
                </div>

            </div>{{-- /x-show autoEnabled --}}
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             SECTION 2 — Objectif mensuel
        ════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 sm:p-6 mb-5">
            <h2 class="text-base font-semibold text-gray-800 mb-1">Objectif mensuel d'épargne</h2>
            <p class="text-xs text-gray-400 mb-4">Fixez un objectif pour suivre votre progression chaque mois</p>

            <div class="flex items-center gap-3">
                <div class="flex-1 relative">
                    <input type="number" name="monthly_objective" min="0" step="500"
                           placeholder="Ex: 50 000"
                           class="w-full px-3 py-2 pr-14 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-200"
                           value="{{ old('monthly_objective', $user->monthly_objective) }}">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 font-medium">FCFA</span>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             SECTION 3 — Réserve Personnelle
        ════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 sm:p-6 mb-5">

            {{-- Explication --}}
            <div class="rounded-lg p-4 mb-5" style="background:#eff6ff; border:1px solid #bfdbfe">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" style="color:#1d4ed8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold" style="color:#1d4ed8">Réserve Personnelle</p>
                        <p class="text-xs text-gray-600 mt-1">
                            Pourcentage de vos bénéfices nets mis de côté automatiquement pour vos dépenses personnelles.
                            Séparé de votre fond de commerce et de l'épargne long terme.
                        </p>
                    </div>
                </div>
            </div>

            <h2 class="text-base font-semibold text-gray-800 mb-4">Paramètres de la Réserve Personnelle</h2>

            <div class="mb-5">
                <div class="flex justify-between items-center mb-1">
                    <label class="text-sm font-medium text-gray-700">Taux de réserve (bénéfices nets)</label>
                    <span class="text-xl font-bold tabular-nums" style="color:#0466C8"
                          x-text="reserveRate + '%'"></span>
                </div>
                <input type="range" name="reserve_rate"
                       min="0" max="50" step="0.5"
                       x-model="reserveRate"
                       class="w-full h-2 rounded-lg appearance-none cursor-pointer"
                       style="accent-color:#0466C8"
                       value="{{ old('reserve_rate', $user->reserve_rate) }}">
                <div class="flex justify-between text-xs text-gray-400 mt-1">
                    <span>0%</span><span>25%</span><span>50%</span>
                </div>
            </div>

            <div class="mb-4">
                <label class="text-sm font-medium text-gray-700 block mb-2">Fréquence de versement</label>
                <div class="flex flex-col sm:flex-row sm:flex-wrap gap-3 sm:gap-4">
                    @foreach(['daily' => 'Journalière', 'weekly' => 'Hebdomadaire', 'monthly' => 'Mensuelle'] as $val => $label)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="reserve_frequency" value="{{ $val }}"
                               x-model="reserveFrequency"
                               class="accent-blue-600"
                               {{ $user->reserve_frequency === $val ? 'checked' : '' }}>
                        <span class="text-sm text-gray-700">{{ $label }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Exemple en temps réel --}}
            <div class="rounded-lg p-3 text-sm" style="background:#f0fdf4; border:1px solid #bbf7d0">
                <p class="font-medium mb-1" style="color:#1A7A4A">Exemple de calcul :</p>
                <p class="text-gray-600">
                    Pour un <strong>bénéfice journalier de 10 000 FCFA</strong> :
                    <br>
                    → Réserve Personnelle =
                    <strong x-text="new Intl.NumberFormat('fr-FR').format(exampleReserve) + ' FCFA'" style="color:#0466C8"></strong>
                    <span class="text-gray-500">(à chaque vente selon votre fréquence)</span>
                </p>
            </div>
        </div>

        {{-- Bouton enregistrer --}}
        <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
            <button type="submit"
                    class="w-full sm:w-auto px-8 py-3 rounded-lg text-base font-semibold text-white shadow-sm hover:opacity-90 transition-opacity"
                    style="background-color:#001233">
                Enregistrer les paramètres
            </button>
            <a href="{{ route('savings.index') }}" class="text-sm text-gray-500 hover:text-gray-700 text-center sm:text-left">Annuler</a>
        </div>

        @if($errors->any())
        <div class="mt-4 p-3 rounded-lg" style="background:#fef2f2; border:1px solid #fecaca">
            <ul class="text-sm list-disc list-inside space-y-0.5" style="color:#780000">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

    </form>

</div>

@endsection
