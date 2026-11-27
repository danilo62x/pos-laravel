<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="dashboardPage()">
        <x-app.page-header title="dashboard.title" subtitle="dashboard.subtitle">
            <x-slot:action>
                <a href="{{ route('app.pdv') }}" class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="cash-register" :size="18" />
                    <span x-text="$t('appNav.pdv')"></span>
                </a>
            </x-slot:action>
        </x-app.page-header>

        {{-- KPIs --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-pos.kpi-card titleKey="dashboard.kpi.daySales" value="$currency(metrics.daySales)" icon="banknote" accent="brand" trend="up" trendValue="12%" />
            <x-pos.kpi-card titleKey="dashboard.kpi.avgTicket" value="$currency(metrics.avgTicket)" icon="receipt" accent="success" trend="up" trendValue="4%" />
            <x-pos.kpi-card titleKey="dashboard.kpi.saleCount" value="$number(metrics.saleCount)" icon="cart" accent="info" />
            <x-pos.kpi-card titleKey="dashboard.kpi.itemsSold" value="$number(metrics.itemsSold)" icon="box" accent="warning" />
        </div>

        {{-- Charts --}}
        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 lg:col-span-2">
                <div class="mb-4">
                    <h3 class="font-semibold text-heading" x-text="$t('dashboard.salesChart')"></h3>
                    <p class="text-xs text-muted" x-text="$t('dashboard.salesChartSub')"></p>
                </div>
                <div x-ref="areaChart"></div>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <div class="mb-4">
                    <h3 class="font-semibold text-heading" x-text="$t('dashboard.bestSellers')"></h3>
                    <p class="text-xs text-muted" x-text="$t('dashboard.bestSellersSub')"></p>
                </div>
                <div x-ref="barChart"></div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            {{-- Low stock --}}
            <div class="surface-card rounded-2xl border p-5">
                <div class="mb-2 flex items-center justify-between">
                    <h3 class="font-semibold text-heading" x-text="$t('dashboard.lowStock')"></h3>
                    <a href="{{ route('app.products') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('dashboard.viewAll')"></a>
                </div>
                <p class="mb-2 text-xs text-muted" x-text="$t('dashboard.lowStockSub')"></p>
                <template x-if="low.length > 0">
                    <div class="divide-y divide-themed">
                        <template x-for="p in low" :key="p.id">
                            <div class="flex items-center gap-3 py-3">
                                <img :src="p.image" alt="" class="h-11 w-11 shrink-0 rounded-lg object-cover" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-heading" x-text="p.name"></p>
                                    <p class="text-xs text-muted" x-text="p.sku"></p>
                                </div>
                                <div class="hidden sm:block"><x-pos.stock-badge product="p" /></div>
                                <span class="w-20 text-right text-sm font-semibold text-heading" x-text="$currency(p.price)"></span>
                            </div>
                        </template>
                    </div>
                </template>
                <template x-if="low.length === 0">
                    <div class="flex flex-col items-center py-10 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-success-50 text-success-600 dark:bg-success-500/15"><x-icon name="check-circle" :size="24" /></span>
                        <p class="mt-3 text-sm font-medium text-heading" x-text="$t('dashboard.allGood')"></p>
                        <p class="mt-1 text-xs text-muted" x-text="$t('dashboard.allGoodDesc')"></p>
                    </div>
                </template>
            </div>

            {{-- Recent sales --}}
            <div class="surface-card rounded-2xl border p-5">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="font-semibold text-heading" x-text="$t('dashboard.recentSales')"></h3>
                    <a href="{{ route('app.sales') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('dashboard.viewAll')"></a>
                </div>
                <div class="divide-y divide-themed">
                    <template x-for="s in recent" :key="s.id">
                        <div class="flex items-center gap-3 py-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="receipt" :size="18" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="s.code"></p>
                                <p class="text-xs text-muted" x-text="$time(s.createdAt) + ' · ' + s.operator"></p>
                            </div>
                            <x-pos.payment-pill payment="s.payment" />
                            <span class="w-24 text-right text-sm font-semibold text-heading" x-text="$currency(s.total)"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardPage() {
                return {
                    areaC: null, barC: null,
                    get metrics() { return window.poHelpers.computeMetrics($store.pos.sales); },
                    get low() { return window.poHelpers.lowStock($store.pos.products).slice(0, 5); },
                    get recent() { return $store.pos.sales.slice(0, 6); },
                    chartBase() {
                        const dark = $store.ui.darkMode;
                        const fg = dark ? '#98a2b3' : '#667085';
                        const grid = dark ? '#1f2937' : '#e4e7ec';
                        return {
                            chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                            grid: { borderColor: grid, strokeDashArray: 4 },
                            tooltip: { theme: dark ? 'dark' : 'light' },
                            dataLabels: { enabled: false },
                            stroke: { curve: 'smooth', width: 2 },
                        };
                    },
                    init() {
                        const series = window.poHelpers.salesSeries($store.pos.sales, 14);
                        const top = window.poHelpers.bestSellers($store.pos.sales, 5);
                        const base = this.chartBase();

                        this.areaC = new ApexCharts(this.$refs.areaChart, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 300 },
                            colors: ['#465fff'],
                            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } },
                            xaxis: { categories: series.map(p => p.date.slice(5)), labels: { rotate: 0, hideOverlappingLabels: true }, tooltip: { enabled: false } },
                            yaxis: { labels: { formatter: (v) => window.poHelpers.formatCurrency(v) } },
                            tooltip: { ...base.tooltip, y: { formatter: (v) => window.poHelpers.formatCurrency(v) } },
                            series: [{ name: $t('dashboard.kpi.daySales'), data: series.map(p => p.total) }],
                        });
                        this.areaC.render();

                        this.barC = new ApexCharts(this.$refs.barChart, {
                            ...base,
                            chart: { ...base.chart, type: 'bar', height: 300 },
                            colors: ['#465fff'],
                            plotOptions: { bar: { horizontal: true, borderRadius: 6, barHeight: '60%' } },
                            xaxis: { categories: top.map(b => b.name) },
                            tooltip: { ...base.tooltip, y: { formatter: (v) => window.poHelpers.formatNumber(v) } },
                            series: [{ name: $t('reports.qty'), data: top.map(b => b.qty) }],
                        });
                        this.barC.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
