@extends('layouts.app')

@section('title', 'Historique des ventes')

@section('content')

{{-- En-tête --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
    <p class="text-sm text-gray-500">{{ $sales->total() }} vente(s)</p>
    <a href="{{ route('sales.create') }}"
       class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-white shadow-sm hover:opacity-90 transition-opacity w-full sm:w-auto"
       style="background-color:#001233">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Nouvelle vente
    </a>
</div>

{{-- Résumé --}}
@if($sales->count() > 0)
<div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4 mb-5">
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm px-5 py-4">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Total affiché</p>
        <p class="text-xl font-bold" style="color:#001233">{{ number_format($totalDisplayed, 0, ',', ' ') }} <span class="text-sm font-normal text-gray-400">FCFA</span></p>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm px-5 py-4">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Ventes affichées</p>
        <p class="text-xl font-bold text-gray-800">{{ $sales->count() }}</p>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm px-5 py-4 col-span-2 sm:col-span-1 justify-self-center w-full ">
        <p class="text-xs text-center sm:text-left font-medium text-gray-500 uppercase tracking-wide mb-1">Bénéfice affiché</p>
        <p class="text-xl text-center sm:text-left font-bold" style="color:#1A7A4A">
            {{ number_format($sales->sum(fn($s) => (float)$s->profit_amount), 0, ',', ' ') }} FCFA
        </p>
    </div>
</div>
@endif

{{-- Filtres --}}
<form method="GET" action="{{ route('sales.index') }}"
      x-data="{
          perPage: @js(request('per_page', '')),
          payOpen: false,
          statOpen: false,
          paymentMethod: @js($filters['payment_method'] ?? ''),
          paymentStatus: @js($filters['payment_status'] ?? ''),
          paymentMethodLabel() {
              if (this.paymentMethod === '') return 'Tous';
              const map = {
                  cash: 'Espèces',
                  mobile_money: 'Mobile Money',
                  card: 'Carte',
                  credit: 'Crédit',
              };
              return map[this.paymentMethod] ?? this.paymentMethod;
          },
          paymentStatusLabel() {
              if (this.paymentStatus === '') return 'Tous';
              const map = { paid: 'Payé', partial: 'Partiel', pending: 'En attente' };
              return map[this.paymentStatus] ?? this.paymentStatus;
          },
          init() {
              const isMobile = window.matchMedia('(max-width: 639px)').matches;
              if (isMobile) {
                  if (!this.perPage) this.perPage = 6;
              } else {
                  if (this.perPage == 6) this.perPage = '';
              }
          }
      }"
      @keydown.escape.window="payOpen = false; statOpen = false"
      class="bg-white rounded-lg border border-gray-200 shadow-sm px-4 sm:px-5 py-4 mb-5 flex flex-wrap gap-3 items-end">
    <input type="hidden" name="per_page" :value="perPage">
    <input type="hidden" name="payment_method" :value="paymentMethod">
    <input type="hidden" name="payment_status" :value="paymentStatus">
    <div class="w-full sm:w-auto">
        <label class="block text-xs font-medium text-gray-600 mb-1">Du</label>
        <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}"
               class="w-full sm:w-auto border-gray-300 rounded-md text-sm focus:ring-0 focus:border-gray-400 py-1.5"/>
    </div>
    <div class="w-full sm:w-auto">
        <label class="block text-xs font-medium text-gray-600 mb-1">Au</label>
        <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
               class="w-full sm:w-auto border-gray-300 rounded-md text-sm focus:ring-0 focus:border-gray-400 py-1.5"/>
    </div>
    <div class="relative w-full sm:w-40"
         @click.outside="payOpen = false">
        <label class="block text-xs font-medium text-gray-600 mb-1">Mode de paiement</label>
        <button type="button"
                @click.stop="payOpen = !payOpen; statOpen = false"
                class="flex w-full min-w-0 items-center justify-between gap-2 rounded-md border border-gray-300 bg-white px-3 py-1.5 text-left text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#001233]/20">
            <span class="truncate" x-text="paymentMethodLabel()"></span>
            <svg class="h-4 w-4 shrink-0 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        {{-- Desktop : liste sous le champ --}}
        <div x-show="payOpen" x-cloak
             class="absolute left-0 right-0 top-full z-50 mt-1 hidden max-h-60 overflow-y-auto rounded-md border border-gray-200 bg-white py-1 shadow-lg sm:block">
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="paymentMethod === '' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="paymentMethod = ''; payOpen = false">Tous</button>
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="paymentMethod === 'cash' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="paymentMethod = 'cash'; payOpen = false">Espèces</button>
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="paymentMethod === 'mobile_money' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="paymentMethod = 'mobile_money'; payOpen = false">Mobile Money</button>
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="paymentMethod === 'card' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="paymentMethod = 'card'; payOpen = false">Carte</button>
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="paymentMethod === 'credit' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="paymentMethod = 'credit'; payOpen = false">Crédit</button>
        </div>

        {{-- Mobile : bottom sheet --}}
        <div x-show="payOpen" x-cloak
             class="fixed inset-0 z-[100] flex flex-col justify-end sm:hidden">
            <div class="absolute inset-0 bg-black/40" aria-hidden="true" @click="payOpen = false"></div>
            <div class="relative mx-0 max-h-[min(70vh,calc(100dvh-1rem))] w-full overflow-y-auto rounded-t-2xl border border-gray-200 bg-white shadow-2xl"
                 @click.stop>
                <div class="sticky top-0 flex items-center justify-between border-b border-gray-100 bg-white px-4 py-3">
                    <span class="text-sm font-semibold text-gray-800">Mode de paiement</span>
                    <button type="button" class="rounded-lg p-2 text-gray-500 hover:bg-[#e9ecef]" @click="payOpen = false" aria-label="Fermer">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="py-1 pb-6">
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="paymentMethod === '' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="paymentMethod = ''; payOpen = false">Tous</button>
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="paymentMethod === 'cash' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="paymentMethod = 'cash'; payOpen = false">Espèces</button>
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="paymentMethod === 'mobile_money' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="paymentMethod = 'mobile_money'; payOpen = false">Mobile Money</button>
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="paymentMethod === 'card' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="paymentMethod = 'card'; payOpen = false">Carte</button>
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="paymentMethod === 'credit' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="paymentMethod = 'credit'; payOpen = false">Crédit</button>
                </div>
            </div>
        </div>
    </div>
    <div class="relative w-full sm:w-40"
         @click.outside="statOpen = false">
        <label class="block text-xs font-medium text-gray-600 mb-1">Statut</label>
        <button type="button"
                @click.stop="statOpen = !statOpen; payOpen = false"
                class="flex w-full min-w-0 items-center justify-between gap-2 rounded-md border border-gray-300 bg-white px-3 py-1.5 text-left text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#001233]/20">
            <span class="truncate" x-text="paymentStatusLabel()"></span>
            <svg class="h-4 w-4 shrink-0 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div x-show="statOpen" x-cloak
             class="absolute left-0 right-0 top-full z-50 mt-1 hidden max-h-60 overflow-y-auto rounded-md border border-gray-200 bg-white py-1 shadow-lg sm:block">
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="paymentStatus === '' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="paymentStatus = ''; statOpen = false">Tous</button>
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="paymentStatus === 'paid' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="paymentStatus = 'paid'; statOpen = false">Payé</button>
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="paymentStatus === 'partial' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="paymentStatus = 'partial'; statOpen = false">Partiel</button>
            <button type="button" class="flex w-full px-3 py-2 text-left text-sm hover:bg-[#e9ecef]"
                    :class="paymentStatus === 'pending' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                    @click.stop="paymentStatus = 'pending'; statOpen = false">En attente</button>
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
                            :class="paymentStatus === '' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="paymentStatus = ''; statOpen = false">Tous</button>
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="paymentStatus === 'paid' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="paymentStatus = 'paid'; statOpen = false">Payé</button>
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="paymentStatus === 'partial' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="paymentStatus = 'partial'; statOpen = false">Partiel</button>
                    <button type="button" class="flex w-full px-4 py-3 text-left text-sm hover:bg-[#e9ecef]"
                            :class="paymentStatus === 'pending' ? 'bg-[#001233] text-white hover:bg-[#001233]' : 'text-gray-800'"
                            @click.stop="paymentStatus = 'pending'; statOpen = false">En attente</button>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-md text-sm font-semibold text-white" style="background-color:#001233">Filtrer</button>
    @if(array_filter($filters ?? []))
        <a href="{{ route('sales.index') }}" class="w-full sm:w-auto px-3 py-2 rounded-md text-sm text-center text-gray-500 hover:bg-[#e9ecef]">Réinitialiser</a>
    @endif
</form>

{{-- Tableau --}}
<div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
    @if($sales->isEmpty())
        <div class="py-16 text-center text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-sm font-medium">Aucune vente pour les critères sélectionnés.</p>
            <a href="{{ route('sales.create') }}" class="mt-2 inline-block text-sm font-semibold" style="color:#001233">
                Enregistrer votre première vente →
            </a>
        </div>
    @else
    <div class="overflow-x-auto md:overflow-visible">
        <table class="w-full text-sm table-fixed md:table-auto min-w-0">
            <thead class="bg-[#e9ecef] text-xs uppercase text-gray-500 border-b border-gray-100">
                <tr>
                    <th class="px-3 sm:px-5 py-3 text-left font-medium">N° Facture</th>
                    <th class="px-3 sm:px-4 py-3 text-left font-medium hidden sm:table-cell">Date</th>
                    <th class="px-3 sm:px-4 py-3 text-right font-medium">Montant</th>
                    <th class="hidden md:table-cell px-4 py-3 text-right font-medium">Bénéfice</th>
                    <th class="hidden lg:table-cell px-4 py-3 text-center font-medium">Paiement</th>
                    <th class="hidden lg:table-cell px-4 py-3 text-center font-medium">Statut</th>
                    <th class="px-3 sm:px-5 py-3 text-right font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($sales as $sale)
                @php
                    $statusMap = [
                        'paid'    => ['label' => 'Payé',       'bg' => '#f0fdf4', 'color' => '#1A7A4A'],
                        'partial' => ['label' => 'Partiel',    'bg' => '#F4A261', 'color' => '#C1440E'],
                        'pending' => ['label' => 'En attente', 'bg' => '#fef2f2', 'color' => '#780000'],
                    ];
                    $s = $statusMap[$sale->payment_status] ?? $statusMap['pending'];
                    $methodMap = ['cash' => 'Espèces', 'mobile_money' => 'Mobile Money', 'card' => 'Carte', 'credit' => 'Crédit'];
                @endphp
                <tr class="hover:bg-[#e9ecef] transition-colors">
                    <td class="px-3 sm:px-5 py-3">
                        <a href="{{ route('sales.show', $sale) }}" class="font-mono text-xs font-semibold hover:underline break-all sm:break-normal" style="color:#001233">
                            {{ $sale->invoice_number }}
                        </a>
                        <p class="text-[11px] text-gray-500 mt-1 sm:hidden">
                            {{ $sale->sale_date?->format('d/m/Y H:i') ?? $sale->created_at->format('d/m/Y H:i') }}
                        </p>
                    </td>
                    <td class="hidden sm:table-cell px-4 py-3 text-xs text-gray-600">
                        {{ $sale->sale_date?->format('d/m/Y H:i') ?? $sale->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-3 sm:px-4 py-3 text-right font-semibold text-gray-800 whitespace-nowrap">
                        {{ number_format((float)$sale->total_amount, 0, ',', ' ') }}
                    </td>
                    <td class="hidden md:table-cell px-4 py-3 text-right font-medium" style="color:#1A7A4A">
                        {{ number_format((float)$sale->profit_amount, 0, ',', ' ') }}
                    </td>
                    <td class="hidden lg:table-cell px-4 py-3 text-center text-xs text-gray-600">
                        {{ $methodMap[$sale->payment_method] ?? $sale->payment_method }}
                    </td>
                    <td class="hidden lg:table-cell px-4 py-3 text-center">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold"
                              style="background:{{ $s['bg'] }};color:{{ $s['color'] }}">
                            {{ $s['label'] }}
                        </span>
                    </td>
                    <td class="px-3 sm:px-5 py-3">
                        <div class="flex items-center justify-end gap-1 flex-wrap">
                            <a href="{{ route('sales.show', $sale) }}"
                               class="px-2.5 py-1.5 rounded text-xs font-medium text-gray-600 hover:bg-[#e9ecef]">
                                Voir
                            </a>
                            <a href="{{ route('sales.invoice', $sale) }}"
                               class="px-2.5 py-1.5 rounded text-xs font-medium hover:bg-blue-50 transition-colors"
                               style="color:#1E88E5">
                                PDF
                            </a>
                            @if($sale->payment_status !== 'paid')
                            <form method="POST" action="{{ route('sales.mark-paid', $sale) }}">
                                @csrf
                                <button type="submit"
                                        class="px-2.5 py-1.5 rounded text-xs font-medium hover:bg-green-50 transition-colors"
                                        style="color:#1A7A4A">
                                    Marquer payé
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($sales->hasPages())
    {{-- Mobile : pagination flèches --}}
    <div class="sm:hidden px-4 py-3 border-t border-gray-100 flex items-center justify-between bg-white">
        @php
            $prev = $sales->previousPageUrl();
            $next = $sales->nextPageUrl();
        @endphp
        <a href="{{ $prev ?? '#' }}"
           class="inline-flex items-center justify-center h-10 w-10 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-[#e9ecef] transition-colors {{ $prev ? '' : 'opacity-40 pointer-events-none' }}"
           aria-label="Page précédente">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <span class="text-xs text-gray-400">{{ $sales->currentPage() }} / {{ $sales->lastPage() }}</span>
        <a href="{{ $next ?? '#' }}"
           class="inline-flex items-center justify-center h-10 w-10 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-[#e9ecef] transition-colors {{ $next ? '' : 'opacity-40 pointer-events-none' }}"
           aria-label="Page suivante">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    {{-- Desktop : pagination standard --}}
    <div class="hidden sm:block px-5 py-4 border-t border-gray-100">{{ $sales->links() }}</div>
    @endif
    @endif
</div>

@endsection
