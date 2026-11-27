<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($tabs = [
        ['key' => 'profile', 'icon' => 'user'],
        ['key' => 'store', 'icon' => 'store'],
        ['key' => 'fiscal', 'icon' => 'printer'],
        ['key' => 'notifications', 'icon' => 'bell'],
    ])
    <div x-data="settingsPage()">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle" />

        <div class="surface-card rounded-2xl border p-5 md:p-6">
            {{-- Tab bar --}}
            <div class="mb-6 flex flex-wrap gap-1 border-b border-themed">
                @foreach ($tabs as $i => $tab)
                    <button type="button" @click="tab = {{ $i }}"
                        class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === {{ $i }} ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-heading'">
                        <x-icon name="{{ $tab['icon'] }}" :size="16" />
                        <span x-text="$t('settings.tabs.{{ $tab['key'] }}')"></span>
                    </button>
                @endforeach
            </div>

            {{-- Profile --}}
            <div x-show="tab === 0" class="max-w-xl space-y-4">
                <h3 class="font-semibold text-heading" x-text="$t('settings.profile.title')"></h3>
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label><input x-model="profile.name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label><input type="email" x-model="profile.email" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.role')"></label><input x-model="profile.role" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                <button type="button" @click="$store.auth.updateProfile(profile); $store.ui.notifySuccess($t('settings.profile.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>

            {{-- Store --}}
            <div x-show="tab === 1" x-cloak class="max-w-xl space-y-4">
                <h3 class="font-semibold text-heading" x-text="$t('settings.store.title')"></h3>
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.store.name')"></label><input x-model="store.name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.store.cnpj')"></label><input x-model="store.cnpj" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.store.phone')"></label><input x-model="store.phone" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                </div>
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.store.address')"></label><input x-model="store.address" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.store.currency')"></label>
                    <select x-model="store.currency" class="focus-ring h-11 w-full rounded-lg border border-themed surface-card px-3 text-sm text-body">
                        <option value="BRL">BRL — Real</option>
                        <option value="USD">USD — Dollar</option>
                        <option value="EUR">EUR — Euro</option>
                    </select>
                </div>
                <button type="button" @click="$store.ui.notifySuccess($t('settings.store.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>

            {{-- Fiscal --}}
            <div x-show="tab === 2" x-cloak class="max-w-xl space-y-5">
                <h3 class="font-semibold text-heading" x-text="$t('settings.fiscal.title')"></h3>
                <div class="flex items-start justify-between gap-4 rounded-xl border border-themed p-4">
                    <div><p class="text-sm font-medium text-heading" x-text="$t('settings.fiscal.printer')"></p><p class="mt-0.5 text-xs text-muted" x-text="$t('settings.fiscal.printerDesc')"></p></div>
                    <button type="button" @click="fiscal.printer = !fiscal.printer" class="relative h-6 w-11 shrink-0 rounded-full transition" :class="fiscal.printer ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'"><span class="absolute top-0.5 h-5 w-5 rounded-full bg-white transition-all" :class="fiscal.printer ? 'left-[22px]' : 'left-0.5'"></span></button>
                </div>
                <div class="flex items-start justify-between gap-4 rounded-xl border border-themed p-4">
                    <div><p class="text-sm font-medium text-heading" x-text="$t('settings.fiscal.fiscalNote')"></p><p class="mt-0.5 text-xs text-muted" x-text="$t('settings.fiscal.fiscalNoteDesc')"></p></div>
                    <button type="button" @click="fiscal.note = !fiscal.note" class="relative h-6 w-11 shrink-0 rounded-full transition" :class="fiscal.note ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'"><span class="absolute top-0.5 h-5 w-5 rounded-full bg-white transition-all" :class="fiscal.note ? 'left-[22px]' : 'left-0.5'"></span></button>
                </div>
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.fiscal.footer')"></label><input x-model="fiscal.footer" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" /></div>
                <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>

            {{-- Notifications --}}
            <div x-show="tab === 3" x-cloak class="max-w-xl space-y-5">
                <h3 class="font-semibold text-heading" x-text="$t('settings.notifications.title')"></h3>
                <div class="flex items-start justify-between gap-4 rounded-xl border border-themed p-4">
                    <div><p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.lowStock')"></p><p class="mt-0.5 text-xs text-muted" x-text="$t('settings.notifications.lowStockDesc')"></p></div>
                    <button type="button" @click="notif.lowStock = !notif.lowStock" class="relative h-6 w-11 shrink-0 rounded-full transition" :class="notif.lowStock ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'"><span class="absolute top-0.5 h-5 w-5 rounded-full bg-white transition-all" :class="notif.lowStock ? 'left-[22px]' : 'left-0.5'"></span></button>
                </div>
                <div class="flex items-start justify-between gap-4 rounded-xl border border-themed p-4">
                    <div><p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.dailySummary')"></p><p class="mt-0.5 text-xs text-muted" x-text="$t('settings.notifications.dailySummaryDesc')"></p></div>
                    <button type="button" @click="notif.daily = !notif.daily" class="relative h-6 w-11 shrink-0 rounded-full transition" :class="notif.daily ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'"><span class="absolute top-0.5 h-5 w-5 rounded-full bg-white transition-all" :class="notif.daily ? 'left-[22px]' : 'left-0.5'"></span></button>
                </div>
                <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 0,
                    profile: {
                        name: $store.auth.user?.name ?? '',
                        email: $store.auth.user?.email ?? '',
                        role: $store.auth.user?.role ?? '',
                    },
                    store: { name: 'Loja Centro', cnpj: '12.345.678/0001-90', phone: '(11) 4002-8922', address: 'Av. Paulista, 1000', currency: 'BRL' },
                    fiscal: { printer: true, note: false, footer: 'Obrigado pela preferência!' },
                    notif: { lowStock: true, daily: true },
                };
            }
        </script>
    @endpush
</x-layout.app>
