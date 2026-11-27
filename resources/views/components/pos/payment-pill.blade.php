@props([
    'payment' => 's.payment',
])
{{-- `payment` is an Alpine expression resolving to a payment method string. --}}
<span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300"
    x-text="$t('payment.' + ({{ $payment }}))"></span>
