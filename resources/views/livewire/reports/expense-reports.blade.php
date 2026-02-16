<div class="max-w-7xl mx-auto space-y-6 px-4 sm:px-0">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Expense Reports</h1>
            <div class="text-sm opacity-60">Track business spending and outflows</div>
        </div>
        <button wire:click="exportCsv" class="btn btn-outline btn-sm gap-2">
            <span class="icon-[tabler--download] size-4"></span>
            Export CSV
        </button>
    </div>

    <!-- Filters -->
    <div class="card bg-base-100 shadow-sm max-w-xl mx-auto border border-base-200">
        <div class="card-body py-4">
            <div class="flex flex-wrap justify-center items-end gap-4">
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
                        <span class="label-text font-medium opacity-70">From</span>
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
                        <span class="label-text font-medium opacity-70">To</span>
                    </label>
                    <div class="relative w-full sm:w-48">
                        <span
                            class="icon-[tabler--calendar-stats] absolute left-3 top-1/2 -translate-y-1/2 size-4 opacity-40 z-10 pointer-events-none"></span>
                        <input x-ref="endPicker" type="text" readonly
                            class="input input-bordered input-sm w-full pl-9 cursor-pointer focus:border-primary" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats stats-vertical lg:stats-horizontal shadow-base-300/10 shadow-md bg-base-100 w-full mb-6">
        <!-- Total Expenses -->
        <div class="stat">
            <div class="stat-figure">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-error/10 text-error">
                    <span class="icon-[tabler--receipt] size-6"></span>
                </div>
            </div>
            <div class="stat-title uppercase text-xs font-bold opacity-60">Total Expenses</div>
            <div class="stat-value text-error text-2xl font-black">₵{{ number_format($totalExpenses, 2) }}</div>
            <div class="stat-desc">Total business spending</div>
        </div>

        <!-- Avg Daily Expense -->
        <div class="stat">
            <div class="stat-figure">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-info/10 text-info">
                    <span class="icon-[tabler--calculator] size-6"></span>
                </div>
            </div>
            <div class="stat-title uppercase text-xs font-bold opacity-60">Avg. Daily Expense</div>
            <div class="stat-value text-info text-2xl font-black">₵{{ number_format($averageDailyExpense, 2) }}</div>
            <div class="stat-desc">Average per day spending</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Chart -->
        <div class="card bg-base-100 shadow-sm border border-base-200 lg:col-span-1">
            <div class="card-header bg-transparent border-none p-6 pb-0">
                <h3 class="card-title text-lg font-bold">Expenses by Category</h3>
            </div>
            <div class="card-body flex items-center justify-center">
                <div id="expenseCategoryChart" class="w-full h-80"></div>
            </div>
        </div>

        <!-- Detailed Table -->
        <div class="card bg-base-100 shadow-sm border border-base-200 lg:col-span-2">
            <div class="card-body p-0">
                <div class="overflow-x-auto">
                    <table class="table table-zebra">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Ref</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expenses as $expense)
                                <tr>
                                    <td class="font-mono text-xs">{{ $expense->expense_date->format('M d, Y') }}</td>
                                    <td><span
                                            class="badge badge-sm badge-soft badge-primary">{{ $expense->category->label() ?? ucfirst($expense->category) }}</span>
                                    </td>
                                    <td class="max-w-xs truncate" title="{{ $expense->description }}">
                                        {{ $expense->description }}
                                    </td>
                                    <td class="font-bold text-error">₵{{ number_format($expense->amount, 2) }}</td>
                                    <td class="font-mono text-xs opacity-60">{{ $expense->reference_number ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-10 opacity-50">No expenses found for the selected
                                        period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if($expenses->hasPages())
        <div class="pb-6">
            {{ $expenses->links() }}
        </div>
    @endif
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            let chart;

            const initChart = () => {
                const labels = @json($chartLabels);
                const series = @json($chartSeries);

                if (chart) chart.destroy();

                if (series.length === 0) {
                    document.querySelector("#expenseCategoryChart").innerHTML = '<div class="text-center opacity-50 text-sm">No data to display</div>';
                    return;
                }

                const options = {
                    series: series,
                    labels: labels,
                    chart: { type: 'donut', height: 320, fontFamily: 'inherit' },
                    colors: ['#ef4444', '#f97316', '#eab308', '#84cc16', '#3b82f6'],
                    dataLabels: { enabled: false },
                    legend: { position: 'bottom' },
                    tooltip: { theme: 'light', y: { formatter: (val) => '₵' + val } }
                };

                chart = new ApexCharts(document.querySelector("#expenseCategoryChart"), options);
                chart.render();
            };

            initChart();

            Livewire.hook('morph.updated', ({ el, component }) => {
                initChart();
            });
        });
    </script>
@endpush