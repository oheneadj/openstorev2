<div class="max-w-7xl mx-auto space-y-6 px-4 sm:px-0">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold">System Health</h1>
        <div class="text-sm opacity-60">Monitor platform resources and service status</div>
    </div>

    <!-- Health Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Disk Usage -->
        <div
            class="p-6 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-800 text-white relative overflow-hidden group shadow-xl transition-all hover:scale-[1.02]">
            <span
                class="icon-[tabler--database-cog] absolute -bottom-4 -right-4 size-32 text-white/10 rotate-12 group-hover:scale-110 transition-transform"></span>

            <div class="relative z-10">
                <h4 class="font-black text-xs uppercase tracking-tighter opacity-70 mb-2">Disk Usage</h4>
                <div class="flex items-end gap-2 mb-1">
                    <span class="text-4xl font-black">{{ $health['disk']['percentage'] }}%</span>
                    <span class="text-sm font-medium opacity-80 mb-1">Used</span>
                </div>
                <div class="text-xs opacity-60 font-mono mb-4">{{ $health['disk']['used'] }} /
                    {{ $health['disk']['total'] }}
                </div>

                <div
                    class="flex items-center gap-2 text-xs font-bold uppercase p-2 bg-white/10 rounded-lg backdrop-blur-sm w-fit">
                    <span
                        class="w-2 h-2 rounded-full {{ $health['disk']['status'] === 'healthy' ? 'bg-success' : 'bg-warning' }} animate-pulse"></span>
                    <span>Status: {{ ucfirst($health['disk']['status']) }}</span>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-black/20">
                <div class="h-full bg-white/30" style="width: {{ $health['disk']['percentage'] }}%"></div>
            </div>
        </div>

        <!-- Database Status -->
        <div
            class="p-6 rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-800 text-white relative overflow-hidden group shadow-xl transition-all hover:scale-[1.02]">
            <span
                class="icon-[tabler--database] absolute -bottom-4 -right-4 size-32 text-white/10 rotate-12 group-hover:scale-110 transition-transform"></span>

            <div class="relative z-10">
                <h4 class="font-black text-xs uppercase tracking-tighter opacity-70 mb-2">Database Connection</h4>
                <div class="flex items-end gap-2 mb-4">
                    <span class="text-4xl font-black">{{ $health['services']['database'] ? 'Active' : 'Error' }}</span>
                </div>

                <div
                    class="flex items-center gap-2 text-xs font-bold uppercase p-2 bg-white/10 rounded-lg backdrop-blur-sm w-fit">
                    <span
                        class="w-2 h-2 rounded-full {{ $health['services']['database'] ? 'bg-success' : 'bg-error' }} animate-pulse"></span>
                    <span>Service: MySQL</span>
                </div>
            </div>
        </div>

        <!-- Cache Status -->
        <div
            class="p-6 rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-800 text-white relative overflow-hidden group shadow-xl transition-all hover:scale-[1.02]">
            <span
                class="icon-[tabler--bolt] absolute -bottom-4 -right-4 size-32 text-white/10 rotate-12 group-hover:scale-110 transition-transform"></span>

            <div class="relative z-10">
                <h4 class="font-black text-xs uppercase tracking-tighter opacity-70 mb-2">Cache Service</h4>
                <div class="flex items-end gap-2 mb-4">
                    <span class="text-4xl font-black">{{ $health['services']['cache'] ? 'Active' : 'Error' }}</span>
                </div>

                <div
                    class="flex items-center gap-2 text-xs font-bold uppercase p-2 bg-white/10 rounded-lg backdrop-blur-sm w-fit">
                    <span
                        class="w-2 h-2 rounded-full {{ $health['services']['cache'] ? 'bg-success' : 'bg-error' }} animate-pulse"></span>
                    <span>Service: Redis/File</span>
                </div>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Infrastructure Versions -->
        <div class="card bg-base-100 shadow-sm border border-base-200 lg:col-span-1">
            <div class="card-body">
                <h3 class="font-bold flex items-center gap-2 mb-4 text-base">
                    <span class="icon-[tabler--settings-automation] text-secondary"></span>
                    Software Infrastructure
                </h3>

                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-base-200/50 rounded-xl">
                        <div class="flex items-center gap-3">
                            <span class="icon-[tabler--brand-php] size-5 opacity-60"></span>
                            <span class="text-sm font-medium">PHP Version</span>
                        </div>
                        <span class="badge badge-ghost font-mono font-bold">{{ $health['versions']['php'] }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-base-200/50 rounded-xl">
                        <div class="flex items-center gap-3">
                            <span class="icon-[tabler--brand-laravel] size-5 opacity-60"></span>
                            <span class="text-sm font-medium">Laravel</span>
                        </div>
                        <span class="badge badge-ghost font-mono font-bold">v{{ $health['versions']['laravel'] }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-base-200/50 rounded-xl">
                        <div class="flex items-center gap-3">
                            <span class="icon-[tabler--server] size-5 opacity-60"></span>
                            <span class="text-sm font-medium">OS</span>
                        </div>
                        <span class="badge badge-ghost font-bold">{{ $health['versions']['os'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Insights & Load -->
        <div class="card bg-base-100 shadow-sm border border-base-200 lg:col-span-2 overflow-hidden">
            <div class="bg-base-200/30 p-4 border-b border-base-200 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="icon-[tabler--shield-check] text-primary"></span>
                    <span class="font-bold">Security & System Load</span>
                </div>
                <div class="badge badge-sm badge-neutral">Real-time</div>
            </div>

            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <h4 class="text-xs font-black uppercase tracking-wider opacity-40">Recent Security Events</h4>
                    <div class="space-y-3">
                        @php
                            $recentAuth = \Spatie\Activitylog\Models\Activity::where('log_name', 'auth')->latest()->take(3)->get();
                        @endphp
                        @forelse($recentAuth as $log)
                            <div class="flex items-start gap-3 text-sm group">
                                <div
                                    class="w-2 h-2 rounded-full bg-warning mt-1.5 shrink-0 group-hover:scale-125 transition-transform">
                                </div>
                                <div>
                                    <div class="font-bold text-base-content/80 group-hover:text-primary transition-colors">
                                        {{ $log->description }}
                                    </div>
                                    <div class="text-[10px] uppercase font-bold opacity-40 mt-0.5">
                                        {{ $log->created_at->diffForHumans() }} • BY
                                        {{ $log->causer?->name ?? 'System' }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-sm opacity-50 italic flex items-center gap-2">
                                <span class="icon-[tabler--check] text-success"></span>
                                No recent security incidents.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="text-xs font-black uppercase tracking-wider opacity-40">Platform Dimensions</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div
                            class="p-4 bg-base-200/50 rounded-2xl text-center border border-base-200 hover:border-primary/20 transition-colors">
                            <div class="text-3xl font-black text-base-content">{{ \App\Models\User::count() }}</div>
                            <div class="text-[10px] font-bold uppercase opacity-40">Total Users</div>
                        </div>
                        <div
                            class="p-4 bg-base-200/50 rounded-2xl text-center border border-base-200 hover:border-secondary/20 transition-colors">
                            <div class="text-3xl font-black text-base-content">{{ \App\Models\Business::count() }}</div>
                            <div class="text-[10px] font-bold uppercase opacity-40">Total Stores</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Monitoring Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <!-- Left Column: Operations & Performance -->
        <div class="space-y-6">
            <!-- Operational Health -->
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body p-5">
                    <h3 class="font-bold flex items-center gap-2 mb-4 text-sm uppercase tracking-wider opacity-70">
                        <span class="icon-[tabler--activity] text-primary"></span>
                        Operational Health
                    </h3>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <!-- Queue Status -->
                        <div class="p-4 bg-base-200/50 rounded-xl border border-base-200">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="icon-[tabler--stack-2] text-secondary"></span>
                                <span class="text-xs font-bold uppercase opacity-60">Job Queue</span>
                            </div>
                            <div class="text-2xl font-black">{{ $health['queues']['pending'] }}</div>
                            <div class="text-[10px] opacity-60">Pending Jobs</div>
                        </div>

                        <!-- Failed Jobs -->
                        <div
                            class="p-4 bg-red-50 dark:bg-red-900/10 rounded-xl border border-red-100 dark:border-red-900/30">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="icon-[tabler--alert-triangle] text-error"></span>
                                <span class="text-xs font-bold uppercase text-error">Failed Jobs</span>
                            </div>
                            <div class="text-2xl font-black text-error">{{ $health['queues']['failed'] }}</div>
                            <div class="text-[10px] text-error/60">Requires Attention</div>
                        </div>
                    </div>

                    <!-- Recent Error Logs -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase opacity-60">Recent Critical Errors</span>
                            <span class="badge badge-xs badge-ghost">{{ count($health['logs']) }}</span>
                        </div>
                        <div class="bg-black/90 rounded-lg p-3 font-mono text-[10px] text-green-400 overflow-x-auto">
                            @forelse($health['logs'] as $log)
                                <div class="mb-1 border-b border-white/10 pb-1 last:border-0 last:pb-0 whitespace-nowrap">
                                    > {{ $log }}
                                </div>
                            @empty
                                <div class="text-gray-500 italic">> No recent errors found in system log.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body p-5">
                    <h3 class="font-bold flex items-center gap-2 mb-4 text-sm uppercase tracking-wider opacity-70">
                        <span class="icon-[tabler--dashboard] text-warning"></span>
                        Performance Monitor
                    </h3>

                    <div role="tablist" class="tabs tabs-bordered w-full mb-4">
                        <input type="radio" name="perf_tabs" role="tab" class="tab" aria-label="Slow Requests"
                            checked />
                        <div role="tabpanel" class="tab-content p-4 bg-base-100 rounded-box">
                            <div class="overflow-x-auto">
                                <table class="table table-xs">
                                    <thead>
                                        <tr>
                                            <th>Method</th>
                                            <th>Path</th>
                                            <th class="text-right">Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($health['performance']['requests'] as $req)
                                            <tr>
                                                <td><span class="badge badge-xs badge-neutral">{{ $req->method }}</span>
                                                </td>
                                                <td class="font-mono opacity-70 truncate max-w-[200px]"
                                                    title="{{ $req->endpoint }}">
                                                    {{ Str::limit($req->endpoint, 40) }}
                                                </td>
                                                <td
                                                    class="text-right font-bold {{ $req->duration_ms > 2000 ? 'text-error' : 'text-warning' }}">
                                                    {{ number_format($req->duration_ms, 0) }}ms
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center opacity-50 py-4">No slow requests
                                                    recorded (>1s).</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <input type="radio" name="perf_tabs" role="tab" class="tab" aria-label="Slow Queries" />
                        <div role="tabpanel" class="tab-content p-4 bg-base-100 rounded-box">
                            <div class="overflow-x-auto">
                                <table class="table table-xs">
                                    <thead>
                                        <tr>
                                            <th>Query Snippet</th>
                                            <th class="text-right">Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($health['performance']['queries'] as $qry)
                                            <tr>
                                                <td class="font-mono text-[10px] opacity-70 truncate max-w-[250px]"
                                                    title="{{ json_decode($qry->context)->sql ?? '' }}">
                                                    {{ Str::limit(json_decode($qry->context)->sql ?? '', 60) }}
                                                </td>
                                                <td
                                                    class="text-right font-bold {{ $qry->duration_ms > 500 ? 'text-error' : 'text-warning' }}">
                                                    {{ number_format($qry->duration_ms, 2) }}ms
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center opacity-50 py-4">No slow queries recorded
                                                    (>100ms).</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Database Backups -->
        <div class="card bg-base-100 shadow-sm border border-base-200 h-fit">
            <div class="card-body p-0">
                <div class="p-5 border-b border-base-200 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold flex items-center gap-2 text-sm uppercase tracking-wider opacity-70">
                            <span class="icon-[tabler--database-export] text-success"></span>
                            Database Backups
                        </h3>
                        <p class="text-xs opacity-50 mt-1">Manual & Automatic snapshots</p>
                    </div>
                </div>

                <!-- Backup Actions & Schedules -->
                <div x-data="{ activeTab: 'manual' }" class="p-6">
                    <!-- Custom Tabs -->
                    <div class="flex p-1 bg-base-200 rounded-xl mb-6">
                        <button @click="activeTab = 'manual'"
                            :class="{ 'bg-white shadow-sm text-primary font-bold': activeTab === 'manual', 'text-base-content/60 hover:text-base-content': activeTab !== 'manual' }"
                            class="flex-1 py-2 rounded-lg text-sm transition-all flex items-center justify-center gap-2">
                            <span class="icon-[tabler--hand-click]"></span>
                            Manual
                        </button>
                        <button @click="activeTab = 'schedule'"
                            :class="{ 'bg-white shadow-sm text-primary font-bold': activeTab === 'schedule', 'text-base-content/60 hover:text-base-content': activeTab !== 'schedule' }"
                            class="flex-1 py-2 rounded-lg text-sm transition-all flex items-center justify-center gap-2">
                            <span class="icon-[tabler--calendar-time]"></span>
                            Schedule
                        </button>
                    </div>

                    <!-- Manual Tab -->
                    <div x-show="activeTab === 'manual'" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="text-center py-4">
                            <div
                                class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="icon-[tabler--database-export] size-8"></span>
                            </div>
                            <h4 class="font-bold text-lg mb-1">Create Instant Backup</h4>
                            <p class="text-sm opacity-60 mb-6 max-w-xs mx-auto">Trigger an immediate snapshot of your
                                database. The process runs in the background.</p>

                            <button wire:click="createBackup" wire:loading.attr="disabled"
                                class="btn btn-primary w-full max-w-xs shadow-lg shadow-primary/20">
                                <span wire:loading.remove wire:target="createBackup" class="flex items-center gap-2">
                                    <span class="icon-[tabler--player-play]"></span> Start Backup Process
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- Schedule Tab -->
                    <div x-show="activeTab === 'schedule'" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0">
                        <form wire:submit.prevent="saveSchedule" class="space-y-5">
                            <!-- Type Selector -->
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer relative group">
                                    <input type="radio" wire:model.live="scheduleType" value="once"
                                        class="peer sr-only" />
                                    <div
                                        class="p-3 rounded-xl border border-base-200 bg-base-100 peer-checked:border-primary peer-checked:bg-primary/5 transition-all text-center hover:border-primary/50">
                                        <div
                                            class="text-xs font-bold uppercase tracking-wider mb-1 opacity-60 peer-checked:opacity-100 peer-checked:text-primary">
                                            One-time</div>
                                        <div class="flex justify-center"><span
                                                class="icon-[tabler--clock-exclamation] size-5 peer-checked:text-primary"></span>
                                        </div>
                                    </div>
                                </label>
                                <label class="cursor-pointer relative group">
                                    <input type="radio" wire:model.live="scheduleType" value="recurring"
                                        class="peer sr-only" />
                                    <div
                                        class="p-3 rounded-xl border border-base-200 bg-base-100 peer-checked:border-primary peer-checked:bg-primary/5 transition-all text-center hover:border-primary/50">
                                        <div
                                            class="text-xs font-bold uppercase tracking-wider mb-1 opacity-60 peer-checked:opacity-100 peer-checked:text-primary">
                                            Recurring</div>
                                        <div class="flex justify-center"><span
                                                class="icon-[tabler--rotate-clockwise] size-5 peer-checked:text-primary"></span>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            @if($scheduleType === 'once')
                                <div class="form-control">
                                    <label class="label"><span class="label-text font-bold text-xs uppercase opacity-70">Run
                                            At (Date & Time)</span></label>
                                    <div class="relative">
                                        <span
                                            class="icon-[tabler--calendar-event] absolute left-3 top-1/2 -translate-y-1/2 opacity-50"></span>
                                        <input type="datetime-local" wire:model="scheduleDate"
                                            class="input input-bordered w-full pl-10 bg-base-200/50 focus:bg-base-100 transition-colors" />
                                    </div>
                                    @error('scheduleDate') <span class="text-error text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            @else
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="form-control">
                                        <label class="label"><span
                                                class="label-text font-bold text-xs uppercase opacity-70">Frequency</span></label>
                                        <select wire:model="scheduleFrequency"
                                            class="select select-bordered w-full bg-base-200/50 focus:bg-base-100 transition-colors">
                                            <option value="daily">Daily</option>
                                            <option value="weekly">Weekly</option>
                                            <option value="monthly">Monthly</option>
                                        </select>
                                    </div>
                                    <div class="form-control">
                                        <label class="label"><span
                                                class="label-text font-bold text-xs uppercase opacity-70">Time</span></label>
                                        <div class="relative">
                                            <span
                                                class="icon-[tabler--clock] absolute left-3 top-1/2 -translate-y-1/2 opacity-50"></span>
                                            <input type="time" wire:model="scheduleTime"
                                                class="input input-bordered w-full pl-10 bg-base-200/50 focus:bg-base-100 transition-colors" />
                                        </div>
                                        @error('scheduleTime') <span class="text-error text-xs mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            <button type="submit" class="btn btn-secondary btn-block">
                                <span class="icon-[tabler--plus]"></span> Add Schedule
                            </button>
                        </form>

                        <!-- Active Schedules List -->
                        @if($health['schedules']->isNotEmpty())
                            <div class="mt-8 pt-6 border-t border-base-200">
                                <h5 class="font-black text-xs uppercase opacity-40 mb-3 flex items-center gap-2">
                                    Active Schedules
                                    <span class="badge badge-xs badge-neutral">{{ $health['schedules']->count() }}</span>
                                </h5>
                                <div class="space-y-2 max-h-[200px] overflow-y-auto pr-1 custom-scrollbar">
                                    @foreach($health['schedules'] as $schedule)
                                        <div
                                            class="flex items-center justify-between p-3 bg-base-200/50 rounded-xl border border-transparent hover:border-base-300 transition-colors group">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg flex items-center justify-center {{ $schedule->frequency === 'once' ? 'bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400' : 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400' }}">
                                                    <span
                                                        class="icon-[tabler--{{ $schedule->frequency === 'once' ? 'clock' : 'repeat' }}] size-4"></span>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-sm flex items-center gap-2">
                                                        {{ ucfirst($schedule->frequency) }}
                                                        @if(!$schedule->is_active) <span
                                                        class="badge badge-xs badge-warning">Inactive</span> @endif
                                                    </div>
                                                    <div class="text-xs opacity-60 font-mono">
                                                        @if($schedule->frequency === 'once')
                                                            {{ $schedule->scheduled_at->format('M d, H:i') }}
                                                        @else
                                                            At {{ \Carbon\Carbon::parse($schedule->time)->format('H:i') }}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <button wire:confirm="Delete this schedule?"
                                                wire:click="deleteSchedule({{ $schedule->id }})"
                                                class="btn btn-xs btn-square btn-ghost text-error opacity-0 group-hover:opacity-100 transition-opacity">
                                                <span class="icon-[tabler--trash] size-4"></span>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="overflow-x-auto max-h-[500px] overflow-y-auto">
                    <table class="table w-full">
                        <thead class="bg-base-200/50">
                            <tr>
                                <th>Filename</th>
                                <th>Size</th>
                                <th>Date</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($health['backups'] as $backup)
                                <tr class="hover:bg-base-200/50 transition-colors">
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <span class="icon-[tabler--file-database] text-base-content/40 size-5"></span>
                                            <span class="font-mono text-xs font-bold">{{ $backup['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="text-xs opacity-70">{{ $backup['size'] }}</td>
                                    <td class="text-xs opacity-70">{{ $backup['created_at'] }}</td>
                                    <td class="text-right">
                                        <div class="join">
                                            <button wire:click="downloadBackup('{{ $backup['name'] }}')"
                                                class="btn btn-xs btn-ghost join-item text-white" title="Download">
                                                <span class="icon-[tabler--download]"></span>
                                            </button>
                                            <button wire:confirm="Are you sure you want to delete this backup?"
                                                wire:click="deleteBackup('{{ $backup['name'] }}')"
                                                class="btn btn-xs btn-ghost join-item text-error" title="Delete">
                                                <span class="icon-[tabler--trash]"></span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-8 opacity-50">
                                        <div class="flex flex-col items-center gap-2">
                                            <span class="icon-[tabler--database-off] size-8 opacity-20"></span>
                                            <span>No backups available. Create one to get started.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>