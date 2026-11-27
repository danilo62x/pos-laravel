@props([
    'product' => 'p',
])
{{-- Stock pill that highlights out-of-stock / low-stock products.
     `product` is an Alpine expression (evaluated in the surrounding scope)
     resolving to a product object — e.g. the `p` of an enclosing x-for. --}}
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="({{ $product }}).stock === 0
        ? 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'
        : (({{ $product }}).stock <= ({{ $product }}).minStock
            ? 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500'
            : 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500')">
    <span class="h-1.5 w-1.5 rounded-full"
        :class="({{ $product }}).stock === 0 ? 'bg-error-500' : (({{ $product }}).stock <= ({{ $product }}).minStock ? 'bg-warning-500' : 'bg-success-500')"></span>
    <span x-text="({{ $product }}).stock + ' ' + ({{ $product }}).unit + ' · ' + (({{ $product }}).stock === 0 ? $t('products.outOfStock') : (({{ $product }}).stock <= ({{ $product }}).minStock ? $t('products.low') : $t('products.ok')))"></span>
</span>
