@extends('layouts.app')

@section('title', 'Point de Vente')

@section('content')

<div class="flex items-center justify-between gap-3 mb-4 flex-wrap">
    <h1 class="text-base font-semibold text-gray-800">
        {{ $salesTodayCount }} vente{{ $salesTodayCount !== 1 ? 's' : '' }} aujourd’hui
    </h1>
    <a href="{{ route('sales.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold border border-gray-300 text-gray-700 bg-white shadow-sm hover:bg-[#e9ecef] transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Historique
    </a>
</div>

<div
    class="grid grid-cols-1 xl:grid-cols-5 gap-4 h-full xl:min-h-[calc(100vh-120px)]"
    x-data="posApp({{ $products->map(fn($p) => [
        'id'         => $p->id,
        'name'       => $p->name,
        'sku'        => $p->sku,
        'price'      => (float) $p->selling_price,
        'stock'      => $p->stock_quantity,
        'threshold'  => $p->alert_threshold,
        'unit'       => $p->unit,
        'category'   => $p->category ?? 'autre',
    ])->values()->toJson() }})">

    {{-- ═══════════════════════════════════════════
         COLONNE GAUCHE — Catalogue
    ════════════════════════════════════════════ --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm flex flex-col overflow-hidden xl:col-span-3">

        {{-- Barre de recherche --}}
        <div class="px-4 pt-4 pb-3 border-b border-gray-100">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" x-model="searchQuery" placeholder="Rechercher un produit..."
                       class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-0 focus:border-blue-400 bg-[#e9ecef]"/>
            </div>
        </div>

        {{-- Filtres par catégorie --}}
        <div class="px-4 py-2 flex gap-2 flex-wrap border-b border-gray-100 bg-[#e9ecef]">
            <button type="button" @click="selectedCategory = 'all'"
                    class="px-3 py-1 rounded-full text-xs font-medium transition-colors"
                    :class="selectedCategory === 'all' ? 'text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-[#e9ecef]'"
                    :style="selectedCategory === 'all' ? 'background-color:#001233' : ''">
                Tout
            </button>
            @foreach($categories as $cat)
            <button type="button" @click="selectedCategory = '{{ $cat }}'"
                    class="px-3 py-1 rounded-full text-xs font-medium transition-colors"
                    :class="selectedCategory === '{{ $cat }}' ? 'text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-[#e9ecef]'"
                    :style="selectedCategory === '{{ $cat }}' ? 'background-color:#001233' : ''">
                {{ ucfirst($cat) }}
            </button>
            @endforeach
        </div>

        {{-- Grille produits --}}
        <div class="flex-1 overflow-y-auto p-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <template x-for="p in pagedProducts" :key="p.id">
                    <button type="button"
                            @click="addToCart(p)"
                            :disabled="p.stock <= 0"
                            class="relative text-left p-3 rounded-lg border transition-all"
                            :class="p.stock <= 0
                                ? 'border-gray-100 bg-[#e9ecef] cursor-not-allowed opacity-50'
                                : 'border-gray-200 bg-white hover:border-blue-300 hover:shadow-md active:scale-95'">

                        {{-- Badge stock bas --}}
                        <template x-if="p.stock > 0 && p.stock <= p.threshold">
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full" style="background:#f59e0b"></span>
                        </template>
                        <template x-if="p.stock <= 0">
                            <span class="absolute top-1.5 right-1.5 text-xs font-bold px-1.5 py-0.5 rounded" style="background:#fef2f2;color:#780000;font-size:9px">Épuisé</span>
                        </template>

                        <p class="text-xs font-semibold text-gray-800 leading-tight pr-3" x-text="p.name"></p>
                        <p class="text-sm font-bold mt-1.5" style="color:#001233">
                            <span x-text="p.price.toLocaleString('fr-FR')"></span> <span class="text-xs font-normal text-gray-400">FCFA</span>
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            Stock: <span x-text="p.stock" :class="p.stock <= p.threshold ? 'text-orange-500 font-semibold' : ''"></span>
                            <span x-text="' ' + p.unit"></span>
                        </p>
                    </button>
                </template>

                <template x-if="filteredProducts.length === 0">
                    <div class="col-span-1 sm:col-span-2 lg:col-span-3 py-12 text-center text-gray-400 text-sm">
                        Aucun produit ne correspond à votre recherche.
                    </div>
                </template>
            </div>

            {{-- Pagination catalogue (mobile uniquement) --}}
            <div class="sm:hidden mt-4" x-show="totalPages > 1" x-cloak>
                <div class="flex items-center justify-between">
                    <button type="button"
                            @click="prevPage()"
                            class="inline-flex items-center justify-center h-10 w-10 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-[#e9ecef] transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
                            :disabled="page <= 1"
                            aria-label="Page précédente">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <span class="text-xs text-gray-400" x-text="page + ' / ' + totalPages"></span>
                    <button type="button"
                            @click="nextPage()"
                            class="inline-flex items-center justify-center h-10 w-10 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-[#e9ecef] transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
                            :disabled="page >= totalPages"
                            aria-label="Page suivante">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         COLONNE DROITE — Panier
    ════════════════════════════════════════════ --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm flex flex-col overflow-hidden xl:col-span-2">

        {{-- En-tête panier --}}
        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.35 2.7A1 1 0 007 17h10M17 21a2 2 0 100-4 2 2 0 000 4zm-10 0a2 2 0 100-4 2 2 0 000 4z"/>
                </svg>
                Panier
            </h2>
            <span class="text-xs font-semibold text-white px-2 py-0.5 rounded-full"
                  style="background-color:#001233"
                  x-text="cartCount + ' article' + (cartCount > 1 ? 's' : '')"></span>
        </div>

        {{-- Liste panier --}}
        <div class="flex-1 overflow-y-auto px-4 py-3 space-y-2">
            <template x-if="cart.length === 0">
                <div class="py-10 text-center text-gray-400">
                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <p class="text-sm">Le panier est vide</p>
                    <p class="text-xs mt-1">Cliquez sur un produit pour l'ajouter</p>
                </div>
            </template>

            <template x-for="(item, idx) in cart" :key="item.product_id">
                <div class="flex items-start gap-3 p-2.5 rounded-lg border border-gray-100 bg-[#e9ecef]">
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-gray-800 truncate" x-text="item.name"></p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            <span x-text="item.price.toLocaleString('fr-FR')"></span> FCFA / unité
                        </p>
                    </div>
                    <div class="flex items-center gap-1.5 flex-shrink-0">
                        <button type="button" @click="updateQuantity(idx, item.qty - 1)"
                                class="w-6 h-6 rounded border border-gray-200 text-gray-500 hover:bg-gray-200 flex items-center justify-center text-xs font-bold">−</button>
                        <input type="number" x-model.number="item.qty"
                               @change="updateQuantity(idx, $event.target.value)"
                               :min="1" :max="item.stock"
                               class="w-10 text-center border-gray-200 rounded text-xs py-0.5 focus:ring-0"/>
                        <button type="button" @click="updateQuantity(idx, item.qty + 1)"
                                class="w-6 h-6 rounded border border-gray-200 text-gray-500 hover:bg-gray-200 flex items-center justify-center text-xs font-bold">+</button>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-xs font-bold text-gray-800">
                            <span x-text="(item.qty * item.price).toLocaleString('fr-FR')"></span>
                        </p>
                        <button type="button" @click="removeFromCart(idx)"
                                class="text-xs hover:text-red-500 transition-colors mt-0.5"
                                style="color:#780000">×</button>
                    </div>
                </div>
            </template>
        </div>

        {{-- Total --}}
        <div class="px-5 py-3 border-t border-gray-100 bg-[#e9ecef]">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-gray-700">Total à payer</span>
                <span class="text-xl font-bold" style="color:#001233">
                    <span x-text="total.toLocaleString('fr-FR')"></span>
                    <span class="text-sm font-normal text-gray-400 ml-1">FCFA</span>
                </span>
            </div>
        </div>

        {{-- Paiement --}}
        <div class="px-5 py-3 border-t border-gray-100 space-y-3">

            {{-- Mode de paiement --}}
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-2">Mode de paiement</label>
                <div class="grid grid-cols-2 gap-1.5">
                    @foreach(['cash' => 'Espèces', 'mobile_money' => 'Mobile Money', 'card' => 'Carte', 'credit' => 'Crédit'] as $key => $label)
                    <label class="flex items-center justify-center gap-1.5 px-2 py-2 rounded-lg border cursor-pointer text-xs font-medium transition-colors"
                           :class="paymentMethod === '{{ $key }}' ? 'text-white border-transparent' : 'border-gray-200 text-gray-600 hover:bg-[#e9ecef]'"
                           :style="paymentMethod === '{{ $key }}' ? 'background-color:#001233' : ''">
                        <input type="radio" x-model="paymentMethod" value="{{ $key }}" class="sr-only">
                        {{ $label }}
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Montant reçu (espèces) --}}
            <div x-show="paymentMethod === 'cash' || paymentMethod === 'mobile_money'" x-cloak>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Montant reçu (FCFA)</label>
                <input type="number" x-model.number="paidAmount" :min="0" :placeholder="total"
                       @input="paidAmount = parseFloat($event.target.value) || 0"
                       class="w-full border-gray-200 rounded-md text-sm focus:ring-0 focus:border-blue-400 py-2"/>
                <div class="flex items-center justify-between mt-1.5" x-show="paidAmount > 0">
                    <span class="text-xs text-gray-500">Monnaie à rendre</span>
                    <span class="text-sm font-bold" style="color:#1A7A4A">
                        <span x-text="change.toLocaleString('fr-FR')"></span> FCFA
                    </span>
                </div>
            </div>

            {{-- Notes --}}
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Notes (optionnel)</label>
                <textarea x-model="notes" rows="2" placeholder="Remarques sur la vente..."
                          class="w-full border-gray-200 rounded-md text-xs focus:ring-0 focus:border-blue-400 resize-none"></textarea>
            </div>
        </div>

        {{-- Bouton Finaliser --}}
        <div class="px-5 py-4 border-t border-gray-100">
            <button type="button"
                    @click="submitSale()"
                    :disabled="cart.length === 0"
                    class="w-full py-3 rounded-lg text-sm font-bold text-white transition-opacity disabled:opacity-40 disabled:cursor-not-allowed"
                    style="background-color:#001233">
                <template x-if="cart.length > 0">
                    <span>
                        Finaliser la vente —
                        <span x-text="total.toLocaleString('fr-FR')"></span> FCFA
                    </span>
                </template>
                <template x-if="cart.length === 0">
                    <span>Panier vide</span>
                </template>
            </button>
        </div>
    </div>

    {{-- Formulaire caché soumis par Alpine.js --}}
    <form id="sale-form" method="POST" action="{{ route('sales.store') }}" class="hidden">
        @csrf
        <input type="hidden" name="payment_method" :value="paymentMethod">
        <input type="hidden" name="paid_amount" :value="effectivePaid">
        <input type="hidden" name="notes" :value="notes">
    </form>

</div>

@endsection

@section('scripts')
<script>
function posApp(products) {
    return {
        products: products,
        cart: [],
        paymentMethod: 'cash',
        paidAmount: 0,
        notes: '',
        searchQuery: '',
        selectedCategory: 'all',
        page: 1,
        mobilePerPage: 5,
        mq: null,

        init() {
            this.mq = window.matchMedia('(max-width: 639px)');
            // Reset pagination when switching between mobile/desktop widths
            const onMqChange = () => { this.page = 1; };
            if (this.mq.addEventListener) this.mq.addEventListener('change', onMqChange);
            else this.mq.addListener(onMqChange);

            this.$watch('searchQuery', () => { this.page = 1; });
            this.$watch('selectedCategory', () => { this.page = 1; });
        },

        get filteredProducts() {
            return this.products.filter(p => {
                const matchCat  = this.selectedCategory === 'all' || p.category === this.selectedCategory;
                const matchSearch = this.searchQuery.trim() === ''
                    || p.name.toLowerCase().includes(this.searchQuery.toLowerCase())
                    || p.sku.toLowerCase().includes(this.searchQuery.toLowerCase());
                return matchCat && matchSearch;
            });
        },

        get perPage() {
            const isMobile = this.mq ? this.mq.matches : window.matchMedia('(max-width: 639px)').matches;
            return isMobile ? this.mobilePerPage : Math.max(1, this.filteredProducts.length);
        },

        get totalPages() {
            return Math.max(1, Math.ceil(this.filteredProducts.length / this.perPage));
        },

        get pagedProducts() {
            // Desktop : afficher tout, Mobile : slice page (5 par page)
            const start = (this.page - 1) * this.perPage;
            return this.filteredProducts.slice(start, start + this.perPage);
        },

        prevPage() {
            this.page = Math.max(1, this.page - 1);
        },

        nextPage() {
            this.page = Math.min(this.totalPages, this.page + 1);
        },

        addToCart(product) {
            if (product.stock <= 0) return;
            const existing = this.cart.find(i => i.product_id === product.id);
            if (existing) {
                if (existing.qty < product.stock) existing.qty++;
            } else {
                this.cart.push({
                    product_id: product.id,
                    name: product.name,
                    price: product.price,
                    stock: product.stock,
                    unit: product.unit,
                    qty: 1,
                });
            }
        },

        removeFromCart(index) {
            this.cart.splice(index, 1);
        },

        updateQuantity(index, qty) {
            qty = parseInt(qty) || 1;
            const item = this.cart[index];
            if (qty < 1) qty = 1;
            if (qty > item.stock) qty = item.stock;
            item.qty = qty;
        },

        get total() {
            return this.cart.reduce((s, i) => s + i.qty * i.price, 0);
        },

        get change() {
            return Math.max(0, this.paidAmount - this.total);
        },

        get cartCount() {
            return this.cart.reduce((s, i) => s + i.qty, 0);
        },

        get effectivePaid() {
            if (this.paymentMethod === 'cash' || this.paymentMethod === 'mobile_money') {
                return this.paidAmount || 0;
            }
            if (this.paymentMethod === 'card') return this.total;
            return 0; // credit
        },

        submitSale() {
            if (this.cart.length === 0) return;

            const form = document.getElementById('sale-form');

            // Supprimer anciens inputs dynamiques
            form.querySelectorAll('.cart-input').forEach(el => el.remove());

            // Ajouter les items du panier
            this.cart.forEach((item, i) => {
                [
                    ['product_id', item.product_id],
                    ['quantity',   item.qty],
                    ['unit_price', item.price],
                ].forEach(([field, value]) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `items[${i}][${field}]`;
                    input.value = value;
                    input.className = 'cart-input';
                    form.appendChild(input);
                });
            });

            // Mettre à jour les champs Alpine liés
            form.querySelector('[name="payment_method"]').value = this.paymentMethod;
            form.querySelector('[name="paid_amount"]').value    = this.effectivePaid;
            form.querySelector('[name="notes"]').value          = this.notes;

            form.submit();
        },
    };
}
</script>
@endsection
