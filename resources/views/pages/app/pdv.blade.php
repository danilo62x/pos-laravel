<x-layout.app :pageTitle="$pageTitle ?? null" :wide="true">
    <div x-data="pdvPage()" class="grid h-full gap-3 lg:grid-cols-[1fr_400px]">
        {{-- LEFT: search + product grid --}}
        <div class="flex min-h-0 flex-col gap-3">
            {{-- Product search / barcode input --}}
            <div class="relative" @click.outside="open = false">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-muted"><x-icon name="barcode" :size="22" /></span>
                <input x-ref="search" x-model="query"
                    @focus="open = true" @input="open = true; active = 0"
                    @keydown.enter.prevent="onEnter()"
                    @keydown.arrow-down.prevent="active = Math.min(matches.length - 1, active + 1)"
                    @keydown.arrow-up.prevent="active = Math.max(0, active - 1)"
                    @keydown.escape="open = false"
                    :placeholder="$t('pdv.searchPlaceholder')"
                    class="focus-ring h-14 w-full rounded-xl border border-themed bg-card-bg pl-12 pr-4 text-base text-body surface-card" />
                <ul x-show="open && matches.length > 0" x-cloak class="surface-card absolute z-30 mt-2 max-h-80 w-full overflow-y-auto rounded-xl border py-1 shadow-theme-lg">
                    <template x-for="(p, i) in matches" :key="p.id">
                        <li>
                            <button type="button" @mousedown.prevent @click="pick(p.id)" @mouseenter="active = i" :disabled="p.stock === 0"
                                class="flex w-full items-center gap-3 px-3 py-2 text-left transition disabled:opacity-40"
                                :class="i === active ? 'bg-brand-50 dark:bg-brand-500/10' : 'hover:bg-gray-50 dark:hover:bg-gray-800'">
                                <img :src="p.image" alt="" class="h-10 w-10 rounded-lg object-cover" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-heading" x-text="p.name"></p>
                                    <p class="text-xs text-muted" x-text="p.sku + ' · ' + p.barcode"></p>
                                </div>
                                <span class="text-sm font-semibold text-heading" x-text="$currency(p.price)"></span>
                            </button>
                        </li>
                    </template>
                </ul>
            </div>
            <p class="px-1 text-xs text-muted" x-text="$t('pdv.shortcutHint')"></p>

            {{-- Category chips --}}
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="categoryId = null"
                    class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium transition"
                    :class="categoryId === null ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400' : 'border-themed text-muted hover:bg-gray-50 dark:hover:bg-gray-800'"
                    x-text="$t('common.all')"></button>
                <template x-for="c in $store.pos.categories" :key="c.id">
                    <button type="button" @click="categoryId = c.id"
                        class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium transition"
                        :class="categoryId === c.id ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400' : 'border-themed text-muted hover:bg-gray-50 dark:hover:bg-gray-800'">
                        <span class="h-2 w-2 rounded-full" :style="`background-color: ${c.color}`"></span>
                        <span x-text="c.name"></span>
                    </button>
                </template>
            </div>

            {{-- Product grid --}}
            <div class="grid flex-1 auto-rows-min grid-cols-2 gap-2 overflow-y-auto pr-1 sm:grid-cols-3 xl:grid-cols-4">
                <template x-for="p in grid" :key="p.id">
                    <button type="button" :disabled="p.stock === 0" @click="$store.pos.addToSale(p.id, 1)"
                        class="surface-card group flex flex-col overflow-hidden rounded-xl border text-left transition hover:border-brand-300 hover:shadow-theme-sm disabled:opacity-40">
                        <img :src="p.image" alt="" class="aspect-square w-full object-cover" />
                        <div class="flex flex-1 flex-col p-2.5">
                            <p class="line-clamp-2 text-xs font-medium text-heading" x-text="p.name"></p>
                            <div class="mt-auto flex items-center justify-between pt-1.5">
                                <span class="text-sm font-bold text-brand-600 dark:text-brand-400" x-text="$currency(p.price)"></span>
                                <span class="text-[10px] text-muted" x-text="p.stock + ' ' + p.unit"></span>
                            </div>
                        </div>
                    </button>
                </template>
            </div>
        </div>

        {{-- RIGHT: cart / payment / receipt --}}
        <div class="surface-card flex min-h-0 flex-col rounded-2xl border">
            {{-- Receipt --}}
            <template x-if="receipt">
                <div class="flex h-full flex-col p-4">
                    <div class="flex h-full flex-col">
                        <div class="flex flex-1 flex-col items-center overflow-y-auto px-2 py-4">
                            <span class="flex h-14 w-14 items-center justify-center rounded-full bg-success-50 text-success-600 dark:bg-success-500/15"><x-icon name="check-circle" :size="30" /></span>
                            <h3 class="mt-4 text-lg font-semibold text-heading" x-text="$t('pdv.saleCompleted')"></h3>
                            <p class="text-sm text-muted" x-text="receipt.code"></p>
                            <div class="mt-5 w-full max-w-sm rounded-xl border border-dashed border-themed bg-gray-50/60 p-4 text-sm dark:bg-gray-900/40">
                                <div class="mb-3 flex items-center justify-between text-xs text-muted">
                                    <span x-text="$datetime(receipt.createdAt)"></span>
                                    <span x-text="receipt.operator"></span>
                                </div>
                                <div class="space-y-1.5 border-y border-themed py-3">
                                    <template x-for="it in receipt.items" :key="it.productId">
                                        <div class="flex justify-between gap-2">
                                            <span class="truncate text-body" x-text="it.qty + '× ' + it.name"></span>
                                            <span class="shrink-0 font-medium text-heading" x-text="$currency(it.price * it.qty)"></span>
                                        </div>
                                    </template>
                                </div>
                                <div class="mt-3 space-y-1">
                                    <div class="flex justify-between text-muted"><span x-text="$t('pdv.subtotal')"></span><span class="text-body" x-text="$currency(receipt.subtotal)"></span></div>
                                    <template x-if="receipt.discount > 0">
                                        <div class="flex justify-between text-muted"><span x-text="$t('pdv.discount')"></span><span class="text-body" x-text="'- ' + $currency(receipt.discount)"></span></div>
                                    </template>
                                    <div class="flex justify-between pt-1 text-base font-bold text-heading"><span x-text="$t('pdv.total')"></span><span x-text="$currency(receipt.total)"></span></div>
                                    <div class="flex justify-between text-muted"><span x-text="$t('payment.' + receipt.payment)"></span><span class="text-body" x-text="$currency(receipt.tendered)"></span></div>
                                    <template x-if="receipt.payment === 'cash'">
                                        <div class="flex justify-between text-muted"><span x-text="$t('pdv.change')"></span><span class="text-body" x-text="$currency(receipt.change)"></span></div>
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2 border-t border-themed pt-4">
                            <button type="button" @click="window.print()" class="flex h-11 flex-1 items-center justify-center gap-2 rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="printer" :size="16" /> <span x-text="$t('pdv.print')"></span>
                            </button>
                            <button type="button" @click="receipt = null" class="flex h-11 flex-1 items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                                <x-icon name="plus" :size="16" /> <span x-text="$t('pdv.newSale')"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Cart --}}
            <template x-if="!receipt">
                <div class="flex h-full flex-col">
                    <div class="flex items-center justify-between border-b border-themed px-4 py-3">
                        <h2 class="flex items-center gap-2 font-semibold text-heading">
                            <x-icon name="cart" :size="18" /> <span x-text="$t('pdv.cart')"></span>
                        </h2>
                        <button type="button" x-show="$store.pos.cart.length > 0" @click="$store.pos.clearSale()" class="text-xs font-medium text-error-500 hover:text-error-600" x-text="$t('pdv.clear')"></button>
                    </div>

                    <div class="flex-1 overflow-y-auto px-4">
                        <template x-if="$store.pos.cart.length === 0">
                            <div class="flex h-full flex-col items-center justify-center py-10 text-center">
                                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800"><x-icon name="cart" :size="26" /></span>
                                <p class="mt-4 text-sm font-medium text-heading" x-text="$t('pdv.emptyCart')"></p>
                                <p class="mt-1 max-w-[16rem] text-xs text-muted" x-text="$t('pdv.emptyCartDesc')"></p>
                            </div>
                        </template>
                        <template x-for="line in $store.pos.cart" :key="line.productId">
                            <div class="flex items-center gap-3 border-b border-themed py-3 last:border-0">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-heading" x-text="line.name"></p>
                                    <p class="text-xs text-muted" x-text="line.sku + ' · ' + $currency(line.price) + '/' + line.unit"></p>
                                </div>
                                <div class="flex items-center rounded-lg border border-themed">
                                    <button type="button" @click="$store.pos.setQty(line.productId, line.qty - 1)" class="flex h-7 w-7 items-center justify-center text-muted hover:text-brand-600"><x-icon name="minus" :size="13" /></button>
                                    <span class="w-7 text-center text-sm font-medium text-heading" x-text="line.qty"></span>
                                    <button type="button" @click="$store.pos.setQty(line.productId, line.qty + 1)" :disabled="line.qty >= line.stock" class="flex h-7 w-7 items-center justify-center text-muted hover:text-brand-600 disabled:opacity-40"><x-icon name="plus" :size="13" /></button>
                                </div>
                                <span class="w-24 text-right text-sm font-semibold text-heading" x-text="$currency(line.price * line.qty)"></span>
                                <button type="button" @click="$store.pos.removeFromSale(line.productId)" class="text-gray-400 transition hover:text-error-500"><x-icon name="trash" :size="16" /></button>
                            </div>
                        </template>
                    </div>

                    <div x-show="$store.pos.cart.length > 0" class="space-y-3 border-t border-themed p-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-muted" x-text="$t('pdv.subtotal') + ' · ' + $store.pos.cartCount() + ' ' + $t('pdv.items').toLowerCase()"></span>
                            <span class="font-medium text-heading" x-text="$currency($store.pos.cartSubtotal())"></span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <label class="text-sm text-muted" x-text="$t('pdv.discountLabel')"></label>
                            <input type="number" min="0" step="0.01" placeholder="0,00"
                                :value="$store.pos.discount || ''" @input="$store.pos.setDiscount(parseFloat($event.target.value) || 0)"
                                class="focus-ring h-9 w-28 rounded-lg border border-themed bg-transparent px-2 text-right text-sm text-body" />
                        </div>

                        {{-- Payment panel --}}
                        <template x-if="$store.cash.isOpen">
                            <div class="space-y-4" x-data="{ method: 'cash', tendered: '',
                                get tNum() { return parseFloat(this.tendered || '0') || 0; },
                                get change() { return this.method === 'cash' ? Math.max(0, this.tNum - $store.pos.cartTotal()) : 0; },
                                get insufficient() { return this.method === 'cash' && this.tNum > 0 && this.tNum < $store.pos.cartTotal(); } }">
                                <div class="grid grid-cols-3 gap-2">
                                    <template x-for="m in [{ id: 'cash', icon: 'banknote' }, { id: 'card', icon: 'credit-card' }, { id: 'pix', icon: 'pix' }]" :key="m.id">
                                        <button type="button" @click="method = m.id"
                                            class="flex flex-col items-center gap-1.5 rounded-xl border px-2 py-3 text-xs font-medium transition"
                                            :class="method === m.id ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400' : 'border-themed text-muted hover:bg-gray-50 dark:hover:bg-gray-800'">
                                            <template x-if="m.icon === 'banknote'"><x-icon name="banknote" :size="22" /></template>
                                            <template x-if="m.icon === 'credit-card'"><x-icon name="credit-card" :size="22" /></template>
                                            <template x-if="m.icon === 'pix'"><x-icon name="pix" :size="22" /></template>
                                            <span x-text="$t('payment.' + m.id)"></span>
                                        </button>
                                    </template>
                                </div>

                                <div x-show="method === 'cash'" class="space-y-2">
                                    <label class="block text-xs font-medium text-muted" x-text="$t('pdv.amountReceived')"></label>
                                    <input type="number" inputmode="decimal" min="0" step="0.01" x-model="tendered" :placeholder="$currency($store.pos.cartTotal())"
                                        class="focus-ring h-12 w-full rounded-lg border border-themed bg-transparent px-3 text-right text-lg font-semibold text-heading" />
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="q in [0, 50, 100, 200]" :key="q">
                                            <button type="button" @click="tendered = String(q === 0 ? $store.pos.cartTotal() : q)"
                                                class="rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                                                x-text="q === 0 ? $t('pdv.exact') : $currency(q)"></button>
                                        </template>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-800/50">
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-muted" x-text="$t('pdv.total')"></span>
                                        <span class="text-xl font-bold text-heading" x-text="$currency($store.pos.cartTotal())"></span>
                                    </div>
                                    <div x-show="method === 'cash'" class="mt-2 flex items-center justify-between text-sm">
                                        <span class="text-muted" x-text="$t('pdv.change')"></span>
                                        <span class="font-semibold" :class="insufficient ? 'text-error-500' : 'text-success-600'" x-text="$currency(change)"></span>
                                    </div>
                                </div>

                                <button type="button" :disabled="insufficient" @click="finalize(method, method === 'cash' ? (tNum >= $store.pos.cartTotal() ? tNum : $store.pos.cartTotal()) : $store.pos.cartTotal())"
                                    class="focus-ring flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50">
                                    <x-icon name="check-circle" :size="18" /> <span x-text="$t('pdv.finalize')"></span>
                                </button>
                            </div>
                        </template>

                        <template x-if="!$store.cash.isOpen">
                            <div class="rounded-xl border border-dashed border-warning-300 bg-warning-50 p-4 text-center dark:bg-warning-500/10">
                                <p class="text-sm font-medium text-warning-700 dark:text-warning-500" x-text="$t('pdv.noCashSession')"></p>
                                <a href="{{ route('app.cash') }}" class="mt-3 inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                                    <x-icon name="banknote" :size="16" /> <span x-text="$t('pdv.openCash')"></span>
                                </a>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

    @push('scripts')
        <script>
            function pdvPage() {
                return {
                    query: '', open: false, active: 0,
                    categoryId: null,
                    receipt: null,
                    get matches() {
                        return this.query.trim() ? window.poHelpers.searchProducts($store.pos.products, this.query).slice(0, 8) : [];
                    },
                    get grid() {
                        return window.poHelpers.filterProducts($store.pos.products, { categoryId: this.categoryId }).filter(p => p.active).slice(0, 24);
                    },
                    pick(id) {
                        $store.pos.addToSale(id, 1);
                        this.query = '';
                        this.open = false;
                        this.$refs.search.focus();
                    },
                    onEnter() {
                        const exact = window.poHelpers.findByCode($store.pos.products, this.query);
                        if (exact) return this.pick(exact.id);
                        if (this.matches[this.active]) return this.pick(this.matches[this.active].id);
                    },
                    finalize(method, tendered) {
                        const operator = $store.auth.user?.name ?? 'Operador';
                        const sale = $store.pos.finalizeSale(method, tendered, operator);
                        if (method === 'cash') $store.cash.recordSale(sale.total);
                        this.receipt = sale;
                        $store.ui.notifySuccess($t('pdv.saleCompleted'));
                    },
                    init() {
                        document.addEventListener('keydown', (e) => {
                            if (e.key === '/' && document.activeElement?.tagName !== 'INPUT' && document.activeElement?.tagName !== 'TEXTAREA') {
                                e.preventDefault();
                                this.$refs.search.focus();
                            }
                        });
                        this.$nextTick(() => this.$refs.search.focus());
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
