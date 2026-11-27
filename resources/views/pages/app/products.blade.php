<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="productsPage()">
        <x-app.page-header title="products.title" subtitle="products.subtitle">
            <x-slot:action>
                <button type="button" @click="openNew()" class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="18" /> <span x-text="$t('products.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        {{-- Filters --}}
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <div class="relative">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                <input x-model="query" :placeholder="$t('common.search')" class="h-10 w-56 rounded-lg border border-themed surface-card pl-9 pr-3 text-sm text-body focus-ring" />
            </div>
            <select x-model="categoryId" class="h-10 rounded-lg border border-themed surface-card px-3 text-sm text-body focus-ring">
                <option value="" x-text="$t('common.all')"></option>
                <template x-for="c in $store.pos.categories" :key="c.id"><option :value="c.id" x-text="c.name"></option></template>
            </select>
            <label class="flex cursor-pointer items-center gap-2 text-sm text-body">
                <input type="checkbox" x-model="lowOnly" class="h-4 w-4 rounded border-themed accent-brand-500" />
                <span x-text="$t('products.lowStockOnly')"></span>
            </label>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('products.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('products.category')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('products.price')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('products.stock')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="p in paged" :key="p.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="p.image" alt="" class="h-9 w-9 rounded-lg object-cover" />
                                        <div>
                                            <p class="font-medium text-heading" x-text="p.name"></p>
                                            <p class="text-xs text-muted" x-text="p.sku + ' · ' + p.barcode"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$store.pos.categoryName(p.categoryId)"></td>
                                <td class="px-5 py-3 font-medium text-heading" x-text="$currency(p.price)"></td>
                                <td class="px-5 py-3"><x-pos.stock-badge product="p" /></td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" @click="openAdjust(p)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-brand-600" :title="$t('products.adjustStock')"><x-icon name="box" :size="15" /></button>
                                        <button type="button" @click="openEdit(p)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-brand-600" :title="$t('common.edit')"><x-icon name="edit" :size="15" /></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template x-if="filtered.length === 0">
                            <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('products.empty')"></td></tr>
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

        {{-- Create / edit modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" x-show="modalOpen" x-transition>
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="editing ? $t('products.edit') : $t('products.new')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form @submit.prevent="save()" class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('products.name')"></label>
                        <input required x-model="form.name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('products.sku')"></label><input required x-model="form.sku" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                        <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('products.barcode')"></label><input required x-model="form.barcode" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('products.category')"></label>
                            <select x-model.number="form.categoryId" class="focus-ring h-11 w-full rounded-lg border border-themed surface-card px-3 text-sm text-body">
                                <template x-for="c in $store.pos.categories" :key="c.id"><option :value="c.id" x-text="c.name"></option></template>
                            </select>
                        </div>
                        <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('products.unit')"></label><input x-model="form.unit" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('products.price')"></label><input required type="number" step="0.01" x-model.number="form.price" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                        <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('products.cost')"></label><input required type="number" step="0.01" x-model.number="form.cost" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('products.stock')"></label><input required type="number" x-model.number="form.stock" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                        <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('products.minStock')"></label><input required type="number" x-model.number="form.minStock" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2.5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Adjust stock modal --}}
        <div x-show="adjusting" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="adjusting = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="adjusting = null"></div>
            <div class="surface-card relative w-full max-w-sm rounded-2xl border p-6 shadow-theme-xl" x-show="adjusting" x-transition>
                <template x-if="adjusting">
                    <div>
                        <div class="mb-4">
                            <h3 class="text-lg font-semibold text-heading" x-text="$t('products.adjustStock')"></h3>
                            <p class="text-xs text-muted" x-text="adjusting.name"></p>
                        </div>
                        <p class="mb-3 text-sm text-muted" x-text="$t('products.adjustHint')"></p>
                        <input type="number" x-model="adjustValue" placeholder="0" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                        <div class="mt-5 flex justify-end gap-2">
                            <button type="button" @click="adjusting = null" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                            <button type="button" @click="confirmAdjust()" class="rounded-lg bg-brand-500 px-5 py-2 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.confirm')"></button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function productsPage() {
                return {
                    query: '', categoryId: '', lowOnly: false,
                    page: 1, pageSize: 10,
                    modalOpen: false, editing: null, form: {},
                    adjusting: null, adjustValue: '',
                    blank() {
                        return { name: '', sku: '', barcode: '', categoryId: $store.pos.categories[0]?.id ?? 1, price: 0, cost: 0, stock: 0, minStock: 0, unit: 'un' };
                    },
                    get filtered() {
                        return window.poHelpers.filterProducts($store.pos.products, { query: this.query, categoryId: this.categoryId ? Number(this.categoryId) : null, lowStockOnly: this.lowOnly });
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.filtered.length / this.pageSize)); },
                    get paged() {
                        const p = Math.min(this.page, this.totalPages);
                        return window.poHelpers.paginate(this.filtered, p, this.pageSize);
                    },
                    openNew() { this.editing = null; this.form = this.blank(); this.modalOpen = true; },
                    openEdit(p) {
                        this.editing = p;
                        this.form = { name: p.name, sku: p.sku, barcode: p.barcode, categoryId: p.categoryId, price: p.price, cost: p.cost, stock: p.stock, minStock: p.minStock, unit: p.unit };
                        this.modalOpen = true;
                    },
                    save() {
                        const values = { ...this.form, categoryId: Number(this.form.categoryId) };
                        if (this.editing) $store.pos.updateProduct(this.editing.id, values);
                        else $store.pos.addProduct({ ...values, active: true });
                        $store.ui.notifySuccess($t('products.saved'));
                        this.modalOpen = false;
                    },
                    openAdjust(p) { this.adjusting = p; this.adjustValue = ''; },
                    confirmAdjust() {
                        $store.pos.adjustStock(this.adjusting.id, Math.round(Number(this.adjustValue) || 0));
                        $store.ui.notifySuccess($t('products.stockAdjusted'));
                        this.adjusting = null; this.adjustValue = '';
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
