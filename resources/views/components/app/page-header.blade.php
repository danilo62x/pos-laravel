@props([
    'title' => '',
    'subtitle' => null,
])
{{-- $title / $subtitle are i18n keys resolved reactively via $t. --}}
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-heading" x-text="$t('{{ $title }}')"></h1>
        @if ($subtitle)
            <p class="mt-1 text-sm text-muted" x-text="$t('{{ $subtitle }}')"></p>
        @endif
    </div>
    @isset($action)
        <div class="shrink-0">{{ $action }}</div>
    @endisset
</div>
