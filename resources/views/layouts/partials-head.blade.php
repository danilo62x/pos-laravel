{{-- Shared <head> contents + window.PO bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}PDV — Vendas & Estoque</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors pos/react src/data + stores).
    window.PO = {
        categories: @json(\App\Support\PoData::categories()),
        products: @json(\App\Support\PoData::products()),
        suppliers: @json(\App\Support\PoData::suppliers()),
        sales: @json(\App\Support\PoData::sales()),
        cashSession: @json(\App\Support\PoData::cashSession()),
        user: @json(session('user')),
    };
</script>
@stack('head')
