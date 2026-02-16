<div class="space-y-6 max-w-7xl mx-auto">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stats stats-vertical lg:stats-horizontal shadow bg-base-100 border border-base-200 w-full">
            <div class="stat">
                <div
                    class="flex items-center justify-center stat-figure text-primary bg-primary/10 w-10 h-10 rounded-full">
                    <span class="icon-[tabler--currency-dollar] size-6"></span>
                </div>
                <div class="stat-title">Platform Revenue (GTV)</div>
                <div class="stat-value text-primary">₵{{ number_format($stats['global_sales'], 2) }}</div>
                <div class="stat-desc {{ $stats['revenue_growth'] >= 0 ? 'text-success' : 'text-error' }}">
                    {{ $stats['revenue_growth'] >= 0 ? '↗︎' : '↘︎' }}
                    {{ number_format(abs($stats['revenue_growth']), 1) }}% vs last month
                </div>
            </div>
        </div>

        <div class="stats stats-vertical lg:stats-horizontal shadow bg-base-100 border border-base-200 w-full">
            <div class="stat">
                <div
                    class="flex items-center justify-center stat-figure text-secondary bg-secondary/10 w-10 h-10 rounded-full">
                    <span class="icon-[tabler--building-store] size-6"></span>
                </div>
                <div class="stat-title">Total Businesses</div>
                <div class="stat-value text-secondary">{{ $stats['total_businesses'] }}</div>
                <div class="stat-desc text-success">↗︎ {{ number_format($stats['business_growth'], 1) }}% vs last month
                </div>
            </div>
        </div>

        <div class="stats stats-vertical lg:stats-horizontal shadow bg-base-100 border border-base-200 w-full">
            <div class="stat">
                <div
                    class="flex items-center justify-center stat-figure text-accent bg-accent/10 w-10 h-10 rounded-full">
                    <span class="icon-[tabler--users] size-6"></span>
                </div>
                <div class="stat-title">Total Platform Users</div>
                <div class="stat-value text-accent">{{ $stats['total_users'] }}</div>
                <div class="stat-desc">Registered users globally</div>
            </div>
        </div>

        <div class="stats stats-vertical lg:stats-horizontal shadow bg-base-100 border border-base-200 w-full">
            <div class="stat">
                <div
                    class="flex items-center justify-center stat-figure text-warning bg-warning/10 w-10 h-10 rounded-full">
                    <span class="icon-[tabler--receipt] size-6"></span>
                </div>
                <div class="stat-title">Avg. Transaction (ATV)</div>
                <div class="stat-value text-warning">₵{{ number_format($stats['atv'], 2) }}</div>
                <div class="stat-desc">Global platform average</div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Chart -->
        <div class="card bg-base-100 shadow border border-base-200 lg:col-span-2">
            <div class="card-body">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="card-title text-base font-bold">Platform Growth Overview</h3>
                    <div class="join">
                        <button class="join-item btn btn-xs btn-active">Yearly</button>
                    </div>
                </div>
                <div id="revenueChart" class="w-full h-80" data-series='@json($revenueChartData)'
                    data-categories='@json($revenueChartCategories)'></div>
            </div>
        </div>

        <!-- User Acquisition Chart -->
        <div class="card bg-base-100 shadow border border-base-200">
            <div class="card-body">
                <h3 class="card-title mb-4 text-base font-bold">User Acquisition</h3>
                <div id="trafficChart" class="w-full h-64 flex justify-center items-center"
                    data-series='@json($customerChartData)'></div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Onboarding Row -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Quick Actions Card -->
        <div class="card bg-base-100 shadow border border-base-200 lg:col-span-1">
            <div class="card-body">
                <h3 class="card-title mb-4 text-sm font-black uppercase tracking-widest text-base-content/50">Quick
                    Actions</h3>
                <div class="flex flex-col gap-2">
                    <a href="{{ route('admin.businesses.index', ['filter' => 'pending']) }}"
                        class="btn border-0 bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white w-full justify-start gap-3 rounded-xl shadow-lg shadow-brand-600/20">
                        <span class="icon-[tabler--shield-check] size-4"></span>
                        Verify Stores
                        <span
                            class="badge badge-xs badge-white/20 text-white ml-auto border-0">{{ $stats['pending_verifications'] }}</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                        class="btn bg-gradient-to-r from-brand-600 to-brand-700 w-full justify-start gap-3 rounded-xl border border-base-200 hover:border-brand-200 hover:bg-brand-50 text-white transition-all group">
                        <span
                            class="icon-[tabler--users] size-4 text-white/40 group-hover:text-white transition-colors"></span>
                        Manage Users
                    </a>
                    <a href="{{ route('admin.broadcasts') }}"
                        class="btn bg-gradient-to-r from-brand-600 to-brand-700 w-full justify-start gap-3 rounded-xl border border-base-200 hover:border-brand-200 hover:bg-brand-50 text-white transition-all group">
                        <span
                            class="icon-[tabler--broadcast] size-4 text-white/40 group-hover:text-white transition-colors"></span>
                        Global Broadcasts
                    </a>
                    <a href="{{ route('admin.activities') }}"
                        class="btn bg-gradient-to-r from-brand-600 to-brand-700 w-full justify-start gap-3 rounded-xl border border-base-200 hover:border-brand-200 hover:bg-brand-50 text-white transition-all group">
                        <span
                            class="icon-[tabler--activity-heartbeat] size-4 text-white/40 group-hover:text-white transition-colors"></span>
                        Audit Logs
                    </a>
                    <a href="{{ route('admin.health') }}"
                        class="btn bg-gradient-to-r from-brand-700 to-brand-500 w-full justify-start gap-3 rounded-xl border border-base-200 hover:border-brand-200 hover:bg-brand-50 text-white transition-all group">
                        <span
                            class="icon-[tabler--pulse] size-4 text-white/40 group-hover:text-white transition-colors"></span>
                        System Health
                    </a>
                </div>
                <div
                    class="mt-auto p-4 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-800 text-white relative overflow-hidden group shadow-xl">
                    <span
                        class="icon-[tabler--database-cog] absolute -bottom-4 -right-4 size-24 text-white/10 rotate-12 group-hover:scale-110 transition-transform"></span>
                    <h4 class="font-black text-xs uppercase tracking-tighter opacity-70">Disk Usage</h4>
                    <div class="text-2xl font-black mt-1">{{ $diskPercentage }}% Used</div>
                    <div class="mt-2 text-[10px] uppercase font-bold flex items-center gap-1">
                        <span
                            class="w-1.5 h-1.5 rounded-full {{ $diskPercentage < 85 ? 'bg-success' : 'bg-warning' }} animate-pulse"></span>
                        Status: {{ $diskPercentage < 85 ? 'Healthy' : 'Check Logs' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Businesses -->
        <div class="card bg-base-100 shadow border border-base-200 lg:col-span-3">
            <div class="card-body">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="card-title text-base font-bold">Recent Onboarding</h3>
                    <a href="{{ route('admin.businesses.index') }}" class="btn btn-xs btn-ghost">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead>
                            <tr>
                                <th>Business Name</th>
                                <th>Owner</th>
                                <th>Date Joined</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recent_businesses as $business)
                                <tr>
                                    <td class="font-bold text-base">{{ $business->name }}</td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="avatar placeholder">
                                                <div class="bg-neutral text-neutral-content rounded-full w-8">
                                                    <span
                                                        class="text-xs font-bold uppercase">{{ substr($business->owner->name ?? '?', 0, 1) }}{{ substr($business->owner->name ?? '?', -1) }}</span>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="font-bold text-sm">{{ $business->owner->name ?? 'Unknown' }}
                                                </div>
                                                <div class="text-xs opacity-50">{{ $business->owner->email ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $business->created_at->format('M d, Y') }}</td>
                                    <td>
                                        @if($business->is_approved)
                                            <span class="badge badge-success badge-soft font-bold">ACTIVE</span>
                                        @else
                                            <span class="badge badge-warning badge-soft font-bold">PENDING</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.businesses.show', $business) }}"
                                            class="btn btn-square btn-ghost btn-sm">
                                            <span class="icon-[tabler--eye] size-5"></span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>