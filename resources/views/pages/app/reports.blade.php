<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="reportsPage()">
        <x-app.page-header title="reports.title" subtitle="reports.subtitle" />

        {{-- KPIs --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-pos.kpi-card titleKey="reports.totalRevenue" value="$currency(totalRevenue)" icon="banknote" accent="brand" />
            <x-pos.kpi-card titleKey="reports.totalSales" value="$number(completed.length)" icon="receipt" accent="success" />
            <x-pos.kpi-card titleKey="reports.avgTicket" value="$currency(avgTicket)" icon="cart" accent="info" />
            <x-pos.kpi-card titleKey="reports.itemsSold" value="$number(itemsSold)" icon="box" accent="warning" />
        </div>

        <div class="mt-6 surface-card rounded-2xl border p-5">
            <h3 class="mb-4 font-semibold text-heading" x-text="$t('reports.salesByDay')"></h3>
            <div x-ref="dayChart"></div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="mb-4 font-semibold text-heading" x-text="$t('reports.salesByCategory')"></h3>
                <div x-ref="catChart"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="mb-4 font-semibold text-heading" x-text="$t('reports.salesByPayment')"></h3>
                <div x-ref="payChart"></div>
            </div>
        </div>

        <div class="mt-6 surface-card overflow-hidden rounded-2xl border">
            <h3 class="border-b border-themed p-5 font-semibold text-heading" x-text="$t('reports.topProducts')"></h3>
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-themed text-muted">
                        <th class="px-5 py-3 font-medium" x-text="$t('reports.product')"></th>
                        <th class="px-5 py-3 text-right font-medium" x-text="$t('reports.qty')"></th>
                        <th class="px-5 py-3 text-right font-medium" x-text="$t('reports.revenue')"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(b, i) in top" :key="b.productId">
                        <tr class="border-b border-themed last:border-0">
                            <td class="px-5 py-3">
                                <span class="mr-2 inline-flex h-6 w-6 items-center justify-center rounded-full bg-brand-50 text-xs font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="i + 1"></span>
                                <span class="font-medium text-heading" x-text="b.name"></span>
                            </td>
                            <td class="px-5 py-3 text-right text-body" x-text="$number(b.qty)"></td>
                            <td class="px-5 py-3 text-right font-semibold text-heading" x-text="$currency(b.revenue)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            function reportsPage() {
                return {
                    get completed() { return $store.pos.sales.filter(s => s.status === 'completed'); },
                    get totalRevenue() { return this.completed.reduce((s, x) => s + x.total, 0); },
                    get itemsSold() { return this.completed.reduce((s, x) => s + x.items.reduce((q, i) => q + i.qty, 0), 0); },
                    get avgTicket() { return this.completed.length ? this.totalRevenue / this.completed.length : 0; },
                    get top() { return window.poHelpers.bestSellers($store.pos.sales, 8); },
                    chartBase() {
                        const dark = $store.ui.darkMode;
                        const fg = dark ? '#98a2b3' : '#667085';
                        const grid = dark ? '#1f2937' : '#e4e7ec';
                        return {
                            chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                            grid: { borderColor: grid, strokeDashArray: 4 },
                            tooltip: { theme: dark ? 'dark' : 'light' },
                            legend: { labels: { colors: fg } },
                            dataLabels: { enabled: false },
                        };
                    },
                    init() {
                        const base = this.chartBase();
                        const series = window.poHelpers.salesSeries($store.pos.sales, 14);
                        const cats = window.poHelpers.byCategory($store.pos.sales, $store.pos.products, $store.pos.categories);
                        const payments = window.poHelpers.byPayment($store.pos.sales);

                        new ApexCharts(this.$refs.dayChart, {
                            ...base,
                            chart: { ...base.chart, type: 'bar', height: 320 },
                            colors: ['#465fff'],
                            plotOptions: { bar: { borderRadius: 5, columnWidth: '55%' } },
                            xaxis: { categories: series.map(p => p.date.slice(5)) },
                            yaxis: { labels: { formatter: (v) => window.poHelpers.formatCurrency(v) } },
                            tooltip: { ...base.tooltip, y: { formatter: (v) => window.poHelpers.formatCurrency(v) } },
                            series: [{ name: $t('reports.revenue'), data: series.map(p => p.total) }],
                        }).render();

                        new ApexCharts(this.$refs.catChart, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 320 },
                            labels: cats.map(c => c.category.name),
                            colors: cats.map(c => c.category.color),
                            legend: { ...base.legend, position: 'bottom' },
                            tooltip: { ...base.tooltip, y: { formatter: (v) => window.poHelpers.formatCurrency(v) } },
                            series: cats.map(c => c.total),
                        }).render();

                        new ApexCharts(this.$refs.payChart, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 320 },
                            labels: payments.map(p => $t('payment.' + p.payment)),
                            colors: ['#12b76a', '#465fff', '#f79009'],
                            legend: { ...base.legend, position: 'bottom' },
                            plotOptions: { pie: { donut: { size: '62%' } } },
                            tooltip: { ...base.tooltip, y: { formatter: (v) => window.poHelpers.formatCurrency(v) } },
                            series: payments.map(p => p.total),
                        }).render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
