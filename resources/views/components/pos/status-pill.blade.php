@props([
    'status' => 's.status',
])
{{-- `status` is an Alpine expression resolving to a sale status string. --}}
<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
    :class="({{ $status }}) === 'completed'
        ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500'
        : 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'"
    x-text="$t('sales.status.' + ({{ $status }}))"></span>
