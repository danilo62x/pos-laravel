<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="cashPage()">
        <x-app.page-header title="cash.title" subtitle="cash.subtitle">
            <x-slot:action>
                <template x-if="$store.cash.isOpen">
                    <div class="flex gap-2">
                        <button type="button" @click="openMove('suprimento')" class="flex h-11 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="arrow-up" :size="16" /> <span x-text="$t('cash.suprimento')"></span>
                        </button>
                        <button type="button" @click="openMove('sangria')" class="flex h-11 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="arrow-down" :size="16" /> <span x-text="$t('cash.sangria')"></span>
                        </button>
                        <button type="button" @click="closeModal = true" class="flex h-11 items-center gap-2 rounded-lg bg-error-500 px-4 text-sm font-medium text-white transition hover:bg-error-600" x-text="$t('cash.closeCta')"></button>
                    </div>
                </template>
                <template x-if="!$store.cash.isOpen">
                    <button type="button" @click="openModal = true" class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="banknote" :size="18" /> <span x-text="$t('cash.openCta')"></span>
                    </button>
                </template>
            </x-slot:action>
        </x-app.page-header>

        <div class="grid gap-6 lg:grid-cols-3">
            {{-- Session card --}}
            <div class="lg:col-span-2">
                <template x-if="!$store.cash.session">
                    <div class="surface-card rounded-2xl border p-6 text-center">
                        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-500 dark:bg-gray-800"><x-icon name="banknote" :size="26" /></span>
                        <h3 class="mt-4 font-semibold text-heading" x-text="$t('cash.closedTitle')"></h3>
                        <p class="mt-1 text-sm text-muted" x-text="$t('cash.closedDesc')"></p>
                    </div>
                </template>
                <template x-if="$store.cash.session">
                    <div class="surface-card rounded-2xl border p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15"><x-icon name="banknote" :size="22" /></span>
                                <div>
                                    <h3 class="font-semibold text-heading" x-text="$t('cash.sessionTitle')"></h3>
                                    <p class="text-xs text-muted" x-text="$t('cash.openedAt') + ' ' + $datetime($store.cash.session.openedAt) + ' · ' + $store.cash.session.operator"></p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-success-50 px-3 py-1 text-xs font-medium text-success-700 dark:bg-success-500/15 dark:text-success-500">
                                <span class="h-1.5 w-1.5 rounded-full bg-success-500"></span> <span x-text="$t('cash.statusOpen')"></span>
                            </span>
                        </div>
                        <dl class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3">
                            <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-800/50"><dt class="text-xs text-muted" x-text="$t('cash.opening')"></dt><dd class="mt-1 text-lg font-bold text-heading" x-text="$currency($store.cash.session.openingAmount)"></dd></div>
                            <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-800/50"><dt class="text-xs text-muted" x-text="$t('cash.salesTotal')"></dt><dd class="mt-1 text-lg font-bold text-success-600" x-text="$currency($store.cash.totalSales())"></dd></div>
                            <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-800/50"><dt class="text-xs text-muted" x-text="$t('cash.suprimentos')"></dt><dd class="mt-1 text-lg font-bold text-heading" x-text="$currency(suprimentos)"></dd></div>
                            <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-800/50"><dt class="text-xs text-muted" x-text="$t('cash.sangrias')"></dt><dd class="mt-1 text-lg font-bold text-error-500" x-text="'- ' + $currency(sangrias)"></dd></div>
                            <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-800/50"><dt class="text-xs text-muted" x-text="$t('cash.expected')"></dt><dd class="mt-1 text-lg font-bold text-brand-600" x-text="$currency($store.cash.expectedCash())"></dd></div>
                        </dl>
                    </div>
                </template>
            </div>

            {{-- Movements --}}
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="mb-4 font-semibold text-heading" x-text="$t('cash.movements')"></h3>
                <template x-if="$store.cash.session && $store.cash.session.movements.length > 0">
                    <ul class="-my-2 divide-y divide-themed">
                        <template x-for="m in [...$store.cash.session.movements].reverse()" :key="m.id">
                            <li class="flex items-center gap-3 py-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg"
                                    :class="m.type === 'sangria' ? 'bg-error-50 text-error-500 dark:bg-error-500/15' : 'bg-success-50 text-success-600 dark:bg-success-500/15'">
                                    <template x-if="m.type === 'sangria'"><x-icon name="arrow-down" :size="16" /></template>
                                    <template x-if="m.type === 'suprimento'"><x-icon name="arrow-up" :size="16" /></template>
                                    <template x-if="m.type === 'sale'"><x-icon name="receipt" :size="16" /></template>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium text-heading" x-text="$t('cash.movementType.' + m.type)"></p>
                                    <p class="text-xs text-muted" x-text="$time(m.createdAt) + (m.note ? ' · ' + m.note : '')"></p>
                                </div>
                                <span class="text-sm font-semibold" :class="m.type === 'sangria' ? 'text-error-500' : 'text-success-600'" x-text="(m.type === 'sangria' ? '- ' : '+ ') + $currency(m.amount)"></span>
                            </li>
                        </template>
                    </ul>
                </template>
                <template x-if="!$store.cash.session || $store.cash.session.movements.length === 0">
                    <div class="flex flex-col items-center py-10 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800"><x-icon name="banknote" :size="24" /></span>
                        <p class="mt-3 text-sm text-muted" x-text="$t('cash.noMovements')"></p>
                    </div>
                </template>
            </div>
        </div>

        {{-- Open modal --}}
        <div x-show="openModal" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="openModal = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="openModal = false"></div>
            <div class="surface-card relative w-full max-w-sm rounded-2xl border p-6 shadow-theme-xl" x-show="openModal" x-transition>
                <h3 class="mb-4 text-lg font-semibold text-heading" x-text="$t('cash.openTitle')"></h3>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('cash.openingAmount')"></label>
                <input type="number" x-model="openingAmount" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" @click="openModal = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="doOpen()" class="rounded-lg bg-brand-500 px-5 py-2 text-sm font-medium text-white" x-text="$t('cash.openCta')"></button>
                </div>
            </div>
        </div>

        {{-- Close modal --}}
        <div x-show="closeModal" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="closeModal = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="closeModal = false"></div>
            <div class="surface-card relative w-full max-w-sm rounded-2xl border p-6 shadow-theme-xl" x-show="closeModal" x-transition>
                <h3 class="mb-4 text-lg font-semibold text-heading" x-text="$t('cash.closeTitle')"></h3>
                <div class="mb-4 flex items-center justify-between rounded-lg bg-gray-50 px-4 py-3 text-sm dark:bg-gray-800/50">
                    <span class="text-muted" x-text="$t('cash.expected')"></span>
                    <span class="font-semibold text-heading" x-text="$currency($store.cash.expectedCash())"></span>
                </div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('cash.closingAmount')"></label>
                <input type="number" x-model="closingAmount" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" @click="closeModal = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="doClose()" class="rounded-lg bg-error-500 px-5 py-2 text-sm font-medium text-white" x-text="$t('cash.closeCta')"></button>
                </div>
            </div>
        </div>

        {{-- Movement modal --}}
        <div x-show="moveModal" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="moveModal = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="moveModal = null"></div>
            <div class="surface-card relative w-full max-w-sm rounded-2xl border p-6 shadow-theme-xl" x-show="moveModal" x-transition>
                <h3 class="mb-4 text-lg font-semibold text-heading" x-text="moveModal === 'sangria' ? $t('cash.sangria') : $t('cash.suprimento')"></h3>
                <div class="space-y-3">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('cash.amount')"></label>
                        <input type="number" x-model="moveAmount" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('cash.note')"></label>
                        <input x-model="moveNote" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" @click="moveModal = null" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="doMove()" class="rounded-lg bg-brand-500 px-5 py-2 text-sm font-medium text-white" x-text="$t('common.confirm')"></button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function cashPage() {
                return {
                    openModal: false, closeModal: false, moveModal: null,
                    openingAmount: '200', closingAmount: '', moveAmount: '', moveNote: '',
                    get operator() { return $store.auth.user?.name ?? 'Operador'; },
                    get suprimentos() {
                        const s = $store.cash.session;
                        return s ? s.movements.filter(m => m.type === 'suprimento').reduce((a, m) => a + m.amount, 0) : 0;
                    },
                    get sangrias() {
                        const s = $store.cash.session;
                        return s ? s.movements.filter(m => m.type === 'sangria').reduce((a, m) => a + m.amount, 0) : 0;
                    },
                    doOpen() {
                        $store.cash.openSession(Number(this.openingAmount) || 0, this.operator);
                        $store.ui.notifySuccess($t('cash.opened'));
                        this.openModal = false;
                    },
                    doClose() {
                        $store.cash.closeSession(Number(this.closingAmount) || 0);
                        $store.ui.notifySuccess($t('cash.closed'));
                        this.closeModal = false; this.closingAmount = '';
                    },
                    openMove(type) { this.moveModal = type; this.moveAmount = ''; this.moveNote = ''; },
                    doMove() {
                        $store.cash.addMovement(this.moveModal, Number(this.moveAmount) || 0, this.moveNote);
                        $store.ui.notifySuccess($t('cash.movementAdded'));
                        this.moveModal = null; this.moveAmount = ''; this.moveNote = '';
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
