<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="salesPage()">
        <x-app.page-header title="sales.title" subtitle="sales.subtitle" />

        {{-- Filters --}}
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <div class="relative">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                <input x-model="query" :placeholder="$t('common.search')" class="h-10 w-56 rounded-lg border border-themed surface-card pl-9 pr-3 text-sm text-body focus-ring" />
            </div>
            <select x-model="payment" class="h-10 rounded-lg border border-themed surface-card px-3 text-sm text-body focus-ring">
                <option value="" x-text="$t('common.all')"></option>
                <option value="cash" x-text="$t('payment.cash')"></option>
                <option value="card" x-text="$t('payment.card')"></option>
                <option value="pix" x-text="$t('payment.pix')"></option>
            </select>
            <select x-model="operator" class="h-10 rounded-lg border border-themed surface-card px-3 text-sm text-body focus-ring">
                <option value="" x-text="$t('common.all')"></option>
                <template x-for="o in operators" :key="o"><option :value="o" x-text="o"></option></template>
            </select>
            <select x-model.number="days" class="h-10 rounded-lg border border-themed surface-card px-3 text-sm text-body focus-ring">
                <option value="0" x-text="$t('sales.period.all')"></option>
                <option value="1" x-text="$t('sales.period.today')"></option>
                <option value="7" x-text="$t('sales.period.week')"></option>
                <option value="30" x-text="$t('sales.period.month')"></option>
            </select>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('sales.code')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('sales.datetime')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('sales.operator')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('sales.items')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('sales.payment')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('sales.status.label')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('sales.total')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="s in paged" :key="s.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3 font-medium text-heading" x-text="s.code"></td>
                                <td class="px-5 py-3 text-muted" x-text="$datetime(s.createdAt)"></td>
                                <td class="px-5 py-3 text-body" x-text="s.operator"></td>
                                <td class="px-5 py-3 text-muted" x-text="s.items.reduce((q, i) => q + i.qty, 0)"></td>
                                <td class="px-5 py-3"><x-pos.payment-pill payment="s.payment" /></td>
                                <td class="px-5 py-3"><x-pos.status-pill status="s.status" /></td>
                                <td class="px-5 py-3 font-semibold text-heading" x-text="$currency(s.total)"></td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="selected = s" class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-brand-600" :aria-label="$t('sales.viewDetail')">
                                        <x-icon name="eye" :size="16" />
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="filtered.length === 0">
                            <tr><td colspan="8" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('sales.empty')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="totalPages > 1">
                <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-50" x-text="$t('common.previous')"></button>
                <span class="text-muted" x-text="page + ' / ' + totalPages"></span>
                <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-50" x-text="$t('common.next')"></button>
            </div>
        </div>

        {{-- Detail drawer --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-[80]" @keydown.escape.window="selected = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="selected = null" x-transition.opacity></div>
            <div class="surface-card absolute right-0 top-0 flex h-full w-full max-w-md flex-col border-l shadow-theme-xl"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full">
                <template x-if="selected">
                    <div class="flex h-full flex-col">
                        <div class="flex items-start justify-between border-b border-themed p-5">
                            <div>
                                <h3 class="text-lg font-semibold text-heading" x-text="selected.code"></h3>
                                <p class="text-xs text-muted" x-text="$datetime(selected.createdAt)"></p>
                            </div>
                            <button type="button" @click="selected = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                        </div>
                        <div class="flex-1 space-y-5 overflow-y-auto p-5">
                            <div class="flex items-center gap-2">
                                <x-pos.payment-pill payment="selected.payment" />
                                <x-pos.status-pill status="selected.status" />
                                <span class="ml-auto text-xs text-muted" x-text="selected.operator"></span>
                            </div>
                            <div class="divide-y divide-themed rounded-xl border border-themed">
                                <template x-for="it in selected.items" :key="it.productId">
                                    <div class="flex items-center justify-between gap-2 px-4 py-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-medium text-heading" x-text="it.name"></p>
                                            <p class="text-xs text-muted" x-text="it.qty + ' × ' + $currency(it.price)"></p>
                                        </div>
                                        <span class="text-sm font-semibold text-heading" x-text="$currency(it.price * it.qty)"></span>
                                    </div>
                                </template>
                            </div>
                            <div class="space-y-1.5 text-sm">
                                <div class="flex justify-between text-muted"><span x-text="$t('sales.subtotal')"></span><span class="text-body" x-text="$currency(selected.subtotal)"></span></div>
                                <template x-if="selected.discount > 0">
                                    <div class="flex justify-between text-muted"><span x-text="$t('sales.discount')"></span><span class="text-body" x-text="'- ' + $currency(selected.discount)"></span></div>
                                </template>
                                <div class="flex justify-between pt-1 text-base font-bold text-heading"><span x-text="$t('sales.total')"></span><span x-text="$currency(selected.total)"></span></div>
                                <template x-if="selected.payment === 'cash'">
                                    <div>
                                        <div class="flex justify-between text-muted"><span x-text="$t('sales.tendered')"></span><span class="text-body" x-text="$currency(selected.tendered)"></span></div>
                                        <div class="flex justify-between text-muted"><span x-text="$t('sales.change')"></span><span class="text-body" x-text="$currency(selected.change)"></span></div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function salesPage() {
                return {
                    query: '', payment: '', operator: '', days: 0,
                    page: 1, pageSize: 10,
                    selected: null,
                    get operators() { return [...new Set($store.pos.sales.map(s => s.operator))]; },
                    get filtered() {
                        return window.poHelpers.filterSales($store.pos.sales, { query: this.query, payment: this.payment, operator: this.operator, days: this.days });
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.filtered.length / this.pageSize)); },
                    get paged() {
                        const p = Math.min(this.page, this.totalPages);
                        return window.poHelpers.paginate(this.filtered, p, this.pageSize);
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
