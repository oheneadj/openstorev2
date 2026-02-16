<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}"
                class="btn btn-circle btn-ghost">
                <span class="icon-[tabler--arrow-left] size-6"></span>
            </a>
            <div>
                <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                <div class="text-sm opacity-60">
                    {{ $user->email }}
                    @if($user->phone)
                        • {{ $user->phone }}
                    @endif
                    • Joined {{ $user->created_at->format('M d, Y') }}
                </div>
            </div>
        </div>

        <div class="flex gap-2">
            @if(auth()->user()->canImpersonate() && !$user->hasRole('super_admin') && auth()->id() !== $user->id)
                <button wire:click="impersonate({{ $user->id }})" class="btn btn-warning gap-2">
                    <span class="icon-[tabler--user-share] size-5"></span>
                    Login As User
                </button>
            @endif
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats stats-vertical lg:stats-horizontal shadow-base-300/10 shadow-md bg-base-100 w-full">
        
        <!-- Revenue -->
        <div class="stat">
            <div class="stat-figure">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-warning/10 text-warning">
                    <span class="icon-[tabler--currency-dollar] size-6"></span>
                </div>
            </div>
            <div class="stat-title">Total Revenue</div>
            <div class="stat-value text-warning">{{ Number::currency($totalRevenue) }}</div>
            <div class="stat-desc">{{ $user->sales_count }} Sales</div>
        </div>

        <!-- Products -->
        <div class="stat">
            <div class="stat-figure">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 text-primary">
                    <span class="icon-[tabler--package] size-6"></span>
                </div>
            </div>
            <div class="stat-title">Products</div>
            <div class="stat-value text-primary">{{ $user->products_count }}</div>
            <div class="stat-desc">{{ $user->categories_count }} Categories</div>
        </div>

        <!-- Customers -->
        <div class="stat">
            <div class="stat-figure">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-secondary/10 text-secondary">
                    <span class="icon-[tabler--users] size-6"></span>
                </div>
            </div>
            <div class="stat-title">Customers</div>
            <div class="stat-value text-secondary">{{ $user->customers_count }}</div>
            <div class="stat-desc">Active Customers</div>
        </div>

        <!-- Businesses -->
        <div class="stat">
            <div class="stat-figure">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-info/10 text-info">
                    <span class="icon-[tabler--building-store] size-6"></span>
                </div>
            </div>
            <div class="stat-title">Businesses</div>
            <div class="stat-value text-info">{{ $user->businesses_count }}</div>
            <div class="stat-desc">Member of {{ $user->businesses_count }} Stores</div>
        </div>

    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Revenue Overview Chart -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body">
                <h3 class="card-title text-base-content text-lg font-bold">Revenue Overview</h3>
                <p class="text-base-content/50 text-sm">Monthly revenue comparison (Current vs Last Year)</p>
                <div id="userRevenueChart" class="w-full h-80"></div>
            </div>
        </div>

        <!-- Business List -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body">
                <h3 class="card-title text-base-content text-lg font-bold">Business Associations</h3>
                <div class="space-y-4">
                    @forelse($user->businesses as $business)
                        <div class="flex items-center justify-between p-3 bg-base-200 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="avatar placeholder">
                                    <div class="bg-primary text-primary-content w-10 rounded-lg">
                                        <span class="text-xs uppercase font-bold">{{ substr($business->name, 0, 2) }}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="font-bold">{{ $business->name }}</div>
                                    <div class="text-xs opacity-50">{{ $business->slug }}</div>
                                </div>
                            </div>
                            <span class="badge badge-outline badge-sm uppercase font-bold tracking-widest px-2">
                                {{ $business->pivot->role ?? 'member' }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-8 opacity-50 italic">No business associations found.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Log -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-0">
            <div class="flex items-center justify-between p-4 border-b border-base-200">
                <h3 class="card-title text-lg font-bold">Recent Activity</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="table">
                    <thead class="bg-base-200">
                        <tr>
                            <th class="w-40">Time</th>
                            <th class="w-24">Event</th>
                            <th>Description</th>
                            <th>Subject</th>
                            <th class="w-20">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $activity)
                            <tr class="hover:bg-base-200/30 transition-colors">
                                <td class="text-xs font-mono opacity-70">
                                    {{ $activity->created_at->format('M d, H:i:s') }}
                                </td>
                                <td>
                                    @php
                                        $eventType = $activity->event ?? $activity->log_name;
                                        $badgeClass = match($eventType) {
                                            'created' => 'badge-success',
                                            'updated' => 'badge-info',
                                            'deleted' => 'badge-error',
                                            'auth' => 'badge-warning',
                                            'route_access' => 'badge-ghost',
                                            default => 'badge-neutral'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }} badge-sm bg-opacity-10 dark:bg-opacity-20 border-none font-bold uppercase text-[10px]">
                                        {{ $eventType }}
                                    </span>
                                </td>
                                <td class="max-w-xs truncate" title="{{ $activity->description }}">
                                    {{ $activity->description }}
                                </td>
                                <td class="text-xs opacity-70">
                                    @if($activity->subject_type)
                                        <span class="font-mono">{{ class_basename($activity->subject_type) }}</span>
                                        <span class="opacity-50">#{{ $activity->subject_id }}</span>
                                    @else
                                        <span class="opacity-30">-</span>
                                    @endif
                                </td>
                                <td>
                                    <button wire:click="viewActivity({{ $activity->id }})" class="btn btn-ghost btn-xs">
                                        View
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-base-content/50">
                                    No recent activity found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-base-200">
                {{ $activities->links() }}
            </div>
        </div>
    </div>

    <!-- Activity Details Modal -->
    @if($showActivityModal && $selectedActivity)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-brand-950/60 backdrop-blur-sm transition-opacity"
             wire:click.self="closeActivityModal">
            <div class="card bg-base-100 w-full max-w-2xl shadow-2xl scale-100 transform transition-transform max-h-[90vh] flex flex-col">
                <div class="card-header p-4 border-b border-base-200 flex justify-between items-center bg-base-200/50 rounded-t-xl">
                    <h3 class="font-bold text-lg flex items-center gap-2">
                        Activity Details
                    </h3>
                    <button wire:click="closeActivityModal" class="btn btn-ghost btn-sm btn-circle">
                        <span class="icon-[tabler--x] size-5"></span>
                    </button>
                </div>
                
                <div class="card-body overflow-y-auto p-0">
                    <div class="p-4 space-y-4">
                        <!-- Metadata Grid -->
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div class="p-3 bg-base-200 rounded-lg">
                                <div class="opacity-60 text-xs uppercase mb-1">Time</div>
                                <div class="font-mono">{{ $selectedActivity->created_at->format('Y-m-d H:i:s') }}</div>
                            </div>
                            <div class="p-3 bg-base-200 rounded-lg">
                                <div class="opacity-60 text-xs uppercase mb-1">Event Type</div>
                                <div class="font-medium uppercase">{{ $selectedActivity->event }}</div>
                            </div>
                            <div class="p-3 bg-base-200 rounded-lg col-span-2">
                                <div class="opacity-60 text-xs uppercase mb-1">Description</div>
                                <div>{{ $selectedActivity->description }}</div>
                            </div>
                        </div>

                        <!-- Properties (Custom Data) -->
                        @if($selectedActivity->properties && $selectedActivity->properties->except(['old', 'attributes'])->isNotEmpty())
                            <div class="divider text-xs opacity-50">Additional Properties</div>
                            <div class="bg-base-300 rounded-lg p-3 font-mono text-xs overflow-x-auto">
                                <pre class="text-base-content">{{ json_encode($selectedActivity->properties->except(['old', 'attributes']), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            </div>
                        @endif

                        <!-- Changes (Old vs New) -->
                        @if($selectedActivity->properties->has('attributes') || $selectedActivity->properties->has('old'))
                            <div class="divider text-xs opacity-50">Changes</div>
                            <div class="grid grid-cols-2 gap-4">
                                @if($selectedActivity->properties->has('old'))
                                    <div class="space-y-2">
                                        <div class="badge badge-neutral badge-sm">Old Values</div>
                                        <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-3 font-mono text-xs overflow-x-auto">
                                            <pre class="text-red-700 dark:text-red-200">{{ json_encode($selectedActivity->properties['old'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                        </div>
                                    </div>
                                @endif
                                
                                @if($selectedActivity->properties->has('attributes'))
                                    <div class="space-y-2">
                                        <div class="badge badge-success badge-sm">New Values</div>
                                        <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-3 font-mono text-xs overflow-x-auto">
                                            <pre class="text-green-700 dark:text-green-200">{{ json_encode($selectedActivity->properties['attributes'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const initUserCharts = () => {
                    if (typeof window.buildChart !== 'function') {
                        setTimeout(initUserCharts, 300);
                        return;
                    }

                    // 1. Revenue Overview (Area Chart)
                    const revenueData = @json($revenueData);
                    const revenueLastYearData = @json($revenueLastYearData);
                    const categories = @json($chartCategories);

                    window.buildChart('#userRevenueChart', () => ({
                        series: [
                            { name: 'Current Year', data: revenueData },
                            { name: 'Last Year', data: revenueLastYearData }
                        ],
                        chart: {
                            type: 'area',
                            height: 320,
                            toolbar: { show: false },
                            animations: { enabled: true },
                            fontFamily: 'inherit'
                        },
                        colors: ['#4f46e5', '#9ca3af'],
                        fill: {
                            type: 'gradient',
                            gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 100] }
                        },
                        dataLabels: { enabled: false },
                        stroke: { curve: 'smooth', width: 2 },
                        xaxis: {
                            categories: categories,
                            labels: { style: { colors: '#9ca3af', fontFamily: 'inherit' } },
                            axisBorder: { show: false },
                            axisTicks: { show: false }
                        },
                        yaxis: {
                            labels: { style: { colors: '#9ca3af', fontFamily: 'inherit' }, formatter: (val) => '₵' + val }
                        },
                        grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
                        tooltip: { theme: 'light' }
                    }));

                    // 2. Top Products (Bar Chart - Horizontal for better readability of names)
                    const productLabels = @json($topProductsChartLabels);
                    const productData = @json($topProductsChartData);

                    if (productData && productData.length > 0) {
                        window.buildChart('#productProfitChart', () => ({
                            series: [{ name: 'Profit', data: productData }],
                            chart: { type: 'bar', height: 320, toolbar: { show: false }, fontFamily: 'inherit' },
                            colors: ['#4f46e5'],
                            plotOptions: {
                                bar: {
                                    horizontal: true,
                                    borderRadius: 4,
                                    barHeight: '50%',
                                    distributed: true
                                }
                            },
                            dataLabels: { enabled: false },
                            xaxis: {
                                categories: productLabels,
                                labels: { style: { colors: '#9ca3af', fontFamily: 'inherit' }, formatter: (val) => '₵' + val },
                                axisBorder: { show: false },
                                axisTicks: { show: false }
                            },
                            yaxis: {
                                labels: { style: { colors: '#6b7280', fontWeight: 500, fontFamily: 'inherit' } }
                            },
                            grid: { borderColor: '#f3f4f6', strokeDashArray: 4, xaxis: { lines: { show: true } } },
                            tooltip: { theme: 'light', y: { formatter: (val) => '₵' + val } },
                            legend: { show: false } // Hide legend since it's distributed colors
                        }));
                    }
                };

                initUserCharts();
            });
        </script>
    @endpush
</div>