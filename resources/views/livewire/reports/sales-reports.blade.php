<div class="max-w-6xl mx-auto space-y-6 px-4 sm:px-0">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Sales Reports</h1>
            <div class="text-sm opacity-60">Analyze sales performance and revenue</div>
        </div>
        <button wire:click="exportCsv" class="btn btn-outline btn-sm gap-2">
            <span class="icon-[tabler--download] size-4"></span>
            Export CSV
        </button>
    </div>

    <!-- Filters -->
    <div class="card bg-base-100 shadow-sm max-w-2xl mx-auto border border-base-200">
        <div class="card-body py-4">
            <div class="flex flex-wrap justify-center items-end gap-6">
                {{-- Start Date --}}
                <div class="form-control w-full sm:w-auto" x-data="{
                        init() {
                            flatpickr($refs.startPicker, {
                                dateFormat: 'Y-m-d',
                                defaultDate: '{{ $startDate }}',
                                monthSelectorType: 'static',
                                onChange: (selectedDates, dateStr) => {
                                    $wire.set('startDate', dateStr);
                                }
                            });
                        }
                    }">
                    <label class="label pt-0 pb-1">
                        <span class="label-text font-medium opacity-70">Start Date</span>
                    </label>
                    <div class="relative w-full sm:w-48">
                        <span
                            class="icon-[tabler--calendar-event] absolute left-3 top-1/2 -translate-y-1/2 size-4 opacity-40 z-10 pointer-events-none"></span>
                        <input x-ref="startPicker" type="text" readonly
                            class="input input-bordered input-sm w-full pl-9 cursor-pointer focus:border-primary" />
                    </div>
                </div>

                {{-- End Date --}}
                <div class="form-control w-full sm:w-auto" x-data="{
                        init() {
                            flatpickr($refs.endPicker, {
                                dateFormat: 'Y-m-d',
                                defaultDate: '{{ $endDate }}',
                                monthSelectorType: 'static',
                                onChange: (selectedDates, dateStr) => {
                                    $wire.set('endDate', dateStr);
                                }
                            });
                        }
                    }">
                    <label class="label pt-0 pb-1">
                        <span class="label-text font-medium opacity-70">End Date</span>
                    </label>
                    <div class="relative w-full sm:w-48">
                        <span
                            class="icon-[tabler--calendar-stats] absolute left-3 top-1/2 -translate-y-1/2 size-4 opacity-40 z-10 pointer-events-none"></span>
                        <input x-ref="endPicker" type="text" readonly
                            class="input input-bordered input-sm w-full pl-9 cursor-pointer focus:border-primary" />
                    </div>
                </div>

                {{-- Payment Status --}}
                <div class="form-control w-full sm:w-auto min-w-[160px]">
                    <label class="label pt-0 pb-1">
                        <span class="label-text font-medium opacity-70">Payment Status</span>
                    </label>
                    <select wire:model.live="paymentStatus" class="select select-bordered select-sm w-full">
                        <option value="">All Statuses</option>
                        @foreach($paymentStatuses as $status)
                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats stats-vertical lg:stats-horizontal shadow-base-300/10 shadow-md bg-base-100 w-full mb-6">
        <!-- Total Revenue -->
        <div class="stat">
            <div class="stat-figure">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 text-primary">
                    <span class="icon-[tabler--currency-dollar] size-6"></span>
                </div>
            </div>
            <div class="stat-title uppercase text-xs font-bold opacity-60">Total Revenue</div>
            <div class="stat-value text-primary text-2xl font-black">₵{{ number_format($totalEarnings, 2) }}</div>
            <div class="stat-desc">Total sales amount</div>
        </div>

        <!-- Sales Count -->
        <div class="stat">
            <div class="stat-figure">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-secondary/10 text-secondary">
                    <span class="icon-[tabler--shopping-cart] size-6"></span>
                </div>
            </div>
            <div class="stat-title uppercase text-xs font-bold opacity-60">Sales Count</div>
            <div class="stat-value text-secondary text-2xl font-black">{{ $salesCount }}</div>
            <div class="stat-desc">Number of transactions</div>
        </div>

        <!-- Outstanding -->
        <div class="stat">
            <div class="stat-figure">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-warning/10 text-warning">
                    <span class="icon-[tabler--alert-circle] size-6"></span>
                </div>
            </div>
            <div class="stat-title uppercase text-xs font-bold opacity-60">Outstanding</div>
            <div class="stat-value text-warning text-2xl font-black">₵{{ number_format($outstandingPayments, 2) }}</div>
            <div class="stat-desc">Unpaid balances</div>
        </div>

        <!-- Discounts -->
        <div class="stat">
            <div class="stat-figure">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-error/10 text-error">
                    <span class="icon-[tabler--tag] size-6"></span>
                </div>
            </div>
            <div class="stat-title uppercase text-xs font-bold opacity-60">Discounts Given</div>
            <div class="stat-value text-error text-2xl font-black">₵{{ number_format($discountGiven, 2) }}</div>
            <div class="stat-desc">Total discounts applied</div>
        </div>
    </div>

    <!-- Charts -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-header bg-transparent border-none p-6 pb-0">
            <h3 class="card-title text-lg font-bold">Sales Trend</h3>
        </div>
        <div class="card-body">
            <div id="salesTrendChart" wire:ignore class="w-full h-80"></div>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td class="font-mono text-xs">{{ $sale->sale_date->format('M d, Y H:i') }}</td>
                                <td class="font-mono font-bold text-primary">#{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}
                                </td>
                                <td>{{ $sale->customer->name ?? 'Walk-in' }}</td>
                                <td><span
                                        class="badge badge-sm badge-soft badge-{{ $sale->payment_status->color() }}">{{ $sale->payment_status->label() }}</span>
                                </td>
                                <td class="font-bold">₵{{ number_format($sale->total_amount, 2) }}</td>
                                <td class="opacity-70">₵{{ number_format($sale->amount_paid, 2) }}</td>
                                <td
                                    class="font-bold {{ $sale->total_amount - $sale->amount_paid > 0 ? 'text-error' : 'text-success' }}">
                                    ₵{{ number_format($sale->total_amount - $sale->amount_paid, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-10 opacity-50">No sales found for the selected period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($sales->hasPages())
        <div class="pb-6">
            {{ $sales->links() }}
        </div>
    @endif
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            let chart;

            const initChart = () => {
                const categories = @json($chartCategories);
                const series = @json($chartSeries);

                if (chart) chart.destroy();

                const options = {
                    series: [{ name: 'Sales', data: series }],
                    chart: { type: 'area', height: 320, toolbar: { show: false }, fontFamily: 'inherit' },
                    colors: ['#4f46e5'],
                    fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 100] } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                    xaxis: { categories: categories, labels: { style: { colors: '#9ca3af' } }, axisBorder: { show: false }, axisTicks: { show: false } },
                    yaxis: { labels: { style: { colors: '#9ca3af' } } },
                    grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
                    tooltip: { theme: 'light' }
                };

                chart = new ApexCharts(document.querySelector("#salesTrendChart"), options);
                chart.render();
            };

            initChart();

            Livewire.on('chart-update', () => { // Or just rely on re-init if using wire:navigate or full re-renders
                // Since filtering triggers re-render, we might need to re-init chart.
                // Best practice with Livewire v3 involves hooking into updates.
                // For simplicity, we re-run init on updated hook or just let Livewire handle DOM diffing (charts need manual handling usually).
                // However, without wire:ignore, the chart container might be wiped.
                // Let's assume full page re-render for simplicity or rely on a dispatched event.
                // Actually, the script runs on load. If Livewire updates, the push stack doesn't re-run.
                // We need a hook.
            });

            Livewire.hook('morph.updated', ({ el, component }) => {
                // Re-init chart if data changed. But ideally we update series.
                initChart();
            });
        });
    </script>
@endpush