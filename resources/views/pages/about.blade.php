<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($values = [['key' => 'speed', 'icon' => 'zap'], ['key' => 'trust', 'icon' => 'shield-check'], ['key' => 'care', 'icon' => 'star']])
    <div class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-title-md font-bold text-heading" x-text="$t('about.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('about.subtitle')"></p>
        </div>

        <div class="mt-10 space-y-4 text-body">
            <p x-text="$t('about.body1')"></p>
            <p x-text="$t('about.body2')"></p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-3">
            @foreach ($values as $v)
                <div class="surface-card rounded-2xl border p-6 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $v['icon'] }}" :size="24" />
                    </span>
                    <h3 class="mt-4 font-semibold text-heading" x-text="$t('about.values.{{ $v['key'] }}.title')"></h3>
                    <p class="mt-2 text-sm text-muted" x-text="$t('about.values.{{ $v['key'] }}.desc')"></p>
                </div>
            @endforeach
        </div>
    </div>
</x-layout.public>
