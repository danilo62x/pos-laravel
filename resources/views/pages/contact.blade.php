<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($info = [['icon' => 'mail', 'key' => 'contact.info.email'], ['icon' => 'phone', 'key' => 'contact.info.phone'], ['icon' => 'map-pin', 'key' => 'contact.info.address']])
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8"
        x-data="{ form: { name: '', email: '', subject: '', message: '' },
            submit() { $store.ui.notifySuccess($t('contact.sent')); this.form = { name: '', email: '', subject: '', message: '' }; } }">
        <div class="text-center">
            <h1 class="text-title-md font-bold text-heading" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-1">
                @foreach ($info as $i)
                    <div class="surface-card flex items-center gap-3 rounded-xl border p-4">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $i['icon'] }}" :size="18" />
                        </span>
                        <span class="text-sm text-body" x-text="$t('{{ $i['key'] }}')"></span>
                    </div>
                @endforeach
            </div>

            <form @submit.prevent="submit()" class="surface-card space-y-4 rounded-2xl border p-6 lg:col-span-2">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.name')"></label>
                        <input required x-model="form.name" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring surface-card" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.email')"></label>
                        <input required type="email" x-model="form.email" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring surface-card" />
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.subject')"></label>
                    <input x-model="form.subject" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring surface-card" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.message')"></label>
                    <textarea required rows="5" x-model="form.message" class="w-full rounded-lg border border-themed bg-card-bg px-3 py-2.5 text-sm text-body outline-none focus:border-brand-300 focus-ring surface-card"></textarea>
                </div>
                <button type="submit" class="flex h-11 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="mail" :size="16" />
                    <span x-text="$t('contact.send')"></span>
                </button>
            </form>
        </div>
    </div>
</x-layout.public>
