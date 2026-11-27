<x-layout.blank :pageTitle="$pageTitle ?? null">
    <x-ui.auth-shell titleKey="auth.registerTitle" subtitleKey="auth.registerSubtitle">
        <x-slot:footer>
            <span x-text="$t('auth.hasAccount')"></span>
            <a href="{{ route('login') }}" class="font-medium text-brand-500 hover:text-brand-600" x-text="$t('auth.loginLink')"></a>
        </x-slot:footer>

        <form method="POST" action="{{ route('register.submit') }}" class="space-y-4"
            @submit="$store.auth.setUser({ id: 1, name: $refs.name.value, email: $refs.email.value, role: 'Operador de Caixa', store: $refs.store.value })">
            @csrf

            @error('global')
                <p class="rounded-lg bg-error-50 px-4 py-2 text-center text-sm text-error-600 dark:bg-error-500/15 dark:text-error-500">{{ $message }}</p>
            @enderror

            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.name')"></label>
                <input x-ref="name" name="name" required value="{{ old('name') }}"
                    class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                @error('name')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.store')"></label>
                <input x-ref="store" name="store" value="{{ old('store') }}"
                    class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.email')"></label>
                <input x-ref="email" name="email" required type="email" value="{{ old('email') }}"
                    class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                @error('email')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.password')"></label>
                <input name="password" required type="password" placeholder="••••••••"
                    class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                @error('password')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-body">
                <input type="checkbox" required class="h-4 w-4 rounded border-themed accent-brand-500" />
                <span x-text="$t('auth.terms')"></span>
            </label>
            <button type="submit"
                class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 focus-ring">
                <x-icon name="check" :size="18" />
                <span x-text="$t('auth.registerCta')"></span>
            </button>
        </form>
    </x-ui.auth-shell>
</x-layout.blank>
