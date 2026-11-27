<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="suppliersPage()">
        <x-app.page-header title="suppliers.title" subtitle="suppliers.subtitle">
            <x-slot:action>
                <button type="button" @click="openNew()" class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="18" /> <span x-text="$t('suppliers.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('suppliers.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('suppliers.contact')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('suppliers.email')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('suppliers.phone')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('suppliers.city')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('suppliers.products')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="s in paged" :key="s.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="truck" :size="18" /></span>
                                        <span class="font-medium text-heading" x-text="s.name"></span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-body" x-text="s.contact"></td>
                                <td class="px-5 py-3 text-muted" x-text="s.email"></td>
                                <td class="px-5 py-3 text-muted" x-text="s.phone"></td>
                                <td class="px-5 py-3 text-muted" x-text="s.city"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300" x-text="s.products"></span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="openEdit(s)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-brand-600" :title="$t('common.edit')"><x-icon name="edit" :size="15" /></button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="$store.pos.suppliers.length === 0">
                            <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('suppliers.empty')"></td></tr>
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
        <div x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="open = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="open = false"></div>
            <div class="surface-card relative w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" x-show="open" x-transition>
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="editing ? $t('suppliers.edit') : $t('suppliers.new')"></h3>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form @submit.prevent="save()" class="space-y-4">
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('suppliers.name')"></label><input required x-model="form.name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('suppliers.contact')"></label><input required x-model="form.contact" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                        <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('suppliers.phone')"></label><input required x-model="form.phone" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                    </div>
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('suppliers.email')"></label><input required type="email" x-model="form.email" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('suppliers.city')"></label><input x-model="form.city" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                        <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('suppliers.products')"></label><input type="number" x-model.number="form.products" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="open = false" class="rounded-lg border border-themed px-4 py-2.5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function suppliersPage() {
                return {
                    page: 1, pageSize: 10,
                    open: false, editing: null, form: {},
                    get totalPages() { return Math.max(1, Math.ceil($store.pos.suppliers.length / this.pageSize)); },
                    get paged() {
                        const p = Math.min(this.page, this.totalPages);
                        return window.poHelpers.paginate($store.pos.suppliers, p, this.pageSize);
                    },
                    openNew() { this.editing = null; this.form = { name: '', contact: '', email: '', phone: '', city: '', products: 0 }; this.open = true; },
                    openEdit(s) { this.editing = s; this.form = { name: s.name, contact: s.contact, email: s.email, phone: s.phone, city: s.city, products: s.products }; this.open = true; },
                    save() {
                        const values = { ...this.form, products: Number(this.form.products) };
                        if (this.editing) $store.pos.updateSupplier(this.editing.id, values);
                        else $store.pos.addSupplier(values);
                        $store.ui.notifySuccess($t('suppliers.saved'));
                        this.open = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
