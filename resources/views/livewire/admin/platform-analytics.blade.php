<div class="max-w-7xl mx-auto space-y-6 px-4 sm:px-0">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Platform Analytics</h1>
            <div class="text-sm opacity-60">
            </div>
        </div>

        <div class="join bg-brand-100 shadow-sm border border-brand-200 p-1 rounded-xl">
            <button wire:click="setTimeframe('month')"
                class="join-item btn btn-sm {{ $timeframe === 'month' ? 'bg-brand-600' : 'btn-ghost' }} px-4">This
                Month</button>
            <button wire:click="setTimeframe('year')"
                class="join-item btn btn-sm {{ $timeframe === 'year' ? 'bg-brand-600' : 'btn-ghost' }} px-4">Yearly</button>
            <button wire:click="setTimeframe('all')"
                class="join-item btn btn-sm {{ $timeframe === 'all' ? 'bg-brand-600' : 'btn-ghost' }} px-4">All
                Time</button>
        </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body">
                <div
                    class="flex items-center gap-3 text-primary mb-2 text-sm font-black uppercase tracking-widest opacity-60">
                    <span class="icon-[tabler--chart-line] size-4"></span>
                    Gross Transaction Value
                </div>
                <div class="text-3xl font-black">₵{{ number_format($data['gtv'], 2) }}</div>
                <div class="mt-4 flex items-center gap-2 text-xs">
                    <span class="badge badge-success badge-xs"></span>
                    <span>{{ $data['transactions'] }} total transactions</span>
                </div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body">
                <div
                    class="flex items-center gap-3 text-secondary mb-2 text-sm font-black uppercase tracking-widest opacity-60">
                    <span class="icon-[tabler--receipt-2] size-4"></span>
                    Average Transaction
                </div>
                <div class="text-3xl font-black">₵{{ number_format($data['atv'], 2) }}</div>
                <div class="mt-4 text-xs opacity-60">Platform-wide ATV average</div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body">
                <div
                    class="flex items-center gap-3 text-accent mb-2 text-sm font-black uppercase tracking-widest opacity-60">
                    <span class="icon-[tabler--users-group] size-4"></span>
                    Revenue Concentration
                </div>
                <div class="text-3xl font-black">{{ $data['concentration'] }}%</div>
                <div class="mt-1 text-xs opacity-60">Captured by top 10 merchants</div>
                <progress class="progress progress-accent w-full mt-3" value="{{ $data['concentration'] }}"
                    max="100"></progress>
            </div>
        </div>
    </div>

    <!-- Charts & Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Trend -->
        <div class="card bg-base-100 shadow-sm border border-base-200 lg:col-span-2">
            <div class="card-body">
                <h3 class="font-bold flex items-center gap-2 mb-6">
                    <span class="icon-[tabler--trending-up] text-primary"></span>
                    Platform GTV Trend (Last 6 Months)
                </h3>
                <div id="analyticsChart" class="w-full h-80" data-series='@json($data['chart_data'])'
                    data-categories='@json($data['chart_categories'])'></div>
            </div>
        </div>

        <!-- Top Merchants List -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-0">
                <div class="p-6 pb-2">
                    <h3 class="font-bold flex items-center gap-2">
                        <span class="icon-[tabler--medal] text-warning"></span>
                        Top Performing Merchants
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="table table-sm">
                        <thead>
                            <tr class="bg-base-200/50">
                                <th>Merchant</th>
                                <th class="text-right">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['top_merchants'] as $merchant)
                                <tr class="hover:bg-base-200 transition-colors">
                                    <td class="font-medium text-xs">{{ $merchant->name }}</td>
                                    <td class="text-right font-mono font-bold text-xs text-primary">
                                        ₵{{ number_format($merchant->total_revenue, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    const chartEl = document.getElementById('analyticsChart');
    const seriesData = JSON.parse(chartEl.dataset.series);
    const categories = JSON.parse(chartEl.dataset.categories);

    const options = {
        series: [{
            name: 'GTV',
            data: seriesData
        }],
        chart: {
            type: 'area',
            height: 320,
            toolbar: { show: false },
            fontFamily: 'inherit',
            zoom: { enabled: false }
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 3 },
        colors: ['#4f46e5'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.45,
                opacityTo: 0.05,
                stops: [20, 100]
            }
        },
        xaxis: {
            categories: categories,
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            labels: {
                formatter: function (val) {
                    return '₵' + val.toLocaleString();
                }
            }
        },
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 4,
        },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function (val) {
                    return '₵' + val.toLocaleString();
                }
            }
        }
    };

    const chart = new ApexCharts(chartEl, options);
    chart.render();
</script>
@endscript