<div x-data="{ isOpen: false }" @open-sidebar.window="isOpen = true" @close-sidebar.window="isOpen = false">

    {{-- Mobile Backdrop --}}
    <div x-show="isOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="isOpen = false"
        class="fixed inset-0 bg-brand-950/60 backdrop-blur-sm z-[55] lg:hidden" x-cloak>
    </div>

    <aside id="admin-sidebar"
        class="fixed top-0 start-0 bottom-0 z-[60] w-72 bg-brand-950 transition-all duration-300 transform lg:translate-x-0 lg:static lg:flex flex-col h-full border-r border-white/5"
        :class="isOpen ? 'translate-x-0 flex' : '-translate-x-full hidden lg:flex'" @click.away="isOpen = false"
        x-cloak>

        {{-- Brand (Fixed Header) --}}
        <div
            class="h-24 flex-none flex items-center justify-between px-6 border-b border-white/5 bg-brand-950/50 backdrop-blur-xl sticky top-0 z-10">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white flex items-center justify-center font-black text-2xl shadow-2xl shadow-brand-500/20 ring-4 ring-white/5">
                    S
                </div>
                <div class="flex flex-col">
                    <span class="text-xl font-black tracking-tighter leading-none text-white truncate max-w-[140px]">
                        Super Admin
                    </span>
                    <span
                        class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/40 mt-1.5 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-500 animate-pulse"></span>
                        PLATFORM CONTROL
                    </span>
                </div>
            </div>

            {{-- Close Button (Mobile Only) --}}
            <button type="button" @click="isOpen = false"
                class="lg:hidden h-10 w-10 flex items-center justify-center rounded-xl bg-white/5 text-brand-300 hover:bg-brand-500 hover:text-white transition-all duration-300"
                aria-label="Close sidebar">
                <span class="icon-[tabler--x] size-5"></span>
            </button>
        </div>

        {{-- Menu (Scrollable Area) --}}
        <div class="flex-1 overflow-y-auto py-8 px-4 no-scrollbar space-y-8">
            {{-- Main Section --}}
            <div class="space-y-1">
                @php
                    $isAdminDashboard = request()->routeIs('admin.dashboard');
                @endphp
                <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                    {{ $isAdminDashboard
    ? 'bg-gradient-to-r from-brand-500 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                    <span
                        class="icon-[tabler--layout-dashboard] size-5 {{ $isAdminDashboard ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                    <span class="font-bold tracking-tight">Admin Dashboard</span>
                    @if($isAdminDashboard)
                        <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                    @endif
                </a>
            </div>

            {{-- Platform Management --}}
            <div class="space-y-2">
                <h3 class="text-[0.6rem] font-black uppercase tracking-[0.25em] text-white/30 px-4 mb-4">Platform
                    Governance</h3>
                <div class="space-y-1">
                    @php
                        $isAnalytics = request()->routeIs('admin.analytics');
                        $isBusinesses = request()->routeIs('admin.businesses.*');
                        $isUsers = request()->routeIs('admin.users.*');
                    @endphp
                    <a href="{{ route('admin.analytics') }}" class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isAnalytics
    ? 'bg-gradient-to-r from-brand-500 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                        <span
                            class="icon-[tabler--chart-pie] size-5 {{ $isAnalytics ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Financial Analytics</span>
                        @if($isAnalytics)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                    <a href="{{ route('admin.businesses.index') }}" class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isBusinesses
    ? 'bg-gradient-to-r from-brand-500 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                        <span
                            class="icon-[tabler--building-store] size-5 {{ $isBusinesses ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Businesses</span>
                        @if($isBusinesses)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isUsers
    ? 'bg-gradient-to-r from-brand-500 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                        <span
                            class="icon-[tabler--users] size-5 {{ $isUsers ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Global Users</span>
                        @if($isUsers)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                </div>
            </div>

            {{-- System & Security --}}
            <div class="space-y-2">
                <h3 class="text-[0.6rem] font-black uppercase tracking-[0.25em] text-white/30 px-4 mb-4">System
                    Infrastructure</h3>
                <div class="space-y-1">
                    @php
                        $isSettings = request()->routeIs('admin.settings');
                        $isBroadcasts = request()->routeIs('admin.broadcasts');
                        $isActivities = request()->routeIs('admin.activities');
                        $isHealth = request()->routeIs('admin.health');
                    @endphp
                    <a href="{{ route('admin.settings') }}" class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isSettings
    ? 'bg-gradient-to-r from-brand-500 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                        <span
                            class="icon-[tabler--settings] size-5 {{ $isSettings ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">System Settings</span>
                        @if($isSettings)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                    <a href="{{ route('admin.broadcasts') }}" class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isBroadcasts
    ? 'bg-gradient-to-r from-brand-500 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                        <span
                            class="icon-[tabler--speakerphone] size-5 {{ $isBroadcasts ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Global Broadcasts</span>
                        @if($isBroadcasts)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                    <a href="{{ route('admin.activities') }}" class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isActivities
    ? 'bg-gradient-to-r from-brand-500 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                        <span
                            class="icon-[tabler--activity-heartbeat] size-5 {{ $isActivities ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Audit Logs</span>
                        @if($isActivities)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                    <a href="{{ route('admin.health') }}" class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isHealth
    ? 'bg-gradient-to-r from-brand-500 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                        <span
                            class="icon-[tabler--heart-broken] size-5 {{ $isHealth ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">System Health</span>
                        @if($isHealth)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                </div>
            </div>
        </div>

        {{-- Footer Section --}}
        <div class="flex-none p-4 border-t border-white/5 bg-brand-950/80 backdrop-blur-md z-10">
            <div class="bg-gradient-to-br from-white/5 to-transparent rounded-2xl p-4 border border-white/10 mb-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <div class="text-[10px] font-black text-brand-300/40 uppercase tracking-widest">Global GTV
                        </div>
                        <div
                            class="text-lg font-black text-transparent bg-clip-text bg-gradient-to-r from-white to-brand-300">
                            {{ $totalGtv ?? '₵1.2M' }}
                        </div>
                    </div>
                    <div class="space-y-1 text-right">
                        <div class="text-[10px] font-black text-brand-400/40 uppercase tracking-widest">Active Shops
                        </div>
                        <div
                            class="text-lg font-black text-transparent bg-clip-text bg-gradient-to-l from-brand-400 to-brand-300">
                            {{ $totalBusinessesCount ?? '48' }}
                        </div>
                    </div>
                </div>

                {{-- Platform Status --}}
                <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="icon-[tabler--server] size-3 text-brand-500"></span>
                        <span class="text-[9px] font-bold text-white/20 uppercase tracking-[0.15em]">Nodes Active</span>
                    </div>
                    <div class="flex gap-1">
                        <div class="w-1 h-1 rounded-full bg-brand-500 animate-pulse"></div>
                        <div class="w-1 h-1 rounded-full bg-brand-400 animate-pulse delay-75"></div>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.switch-view') }}"
                @click="$dispatch('loading-start', { message: 'Entering Business View...' })"
                class="flex items-center justify-center gap-3 text-white w-full py-4 bg-brand-500 hover:bg-brand-600 group transition-all duration-500 rounded-xl border border-white/5 hover:border-brand-400 shadow-lg">
                <span
                    class="icon-[tabler--building-store] size-5 text-white/50 group-hover:text-white transition-all duration-500"></span>
                <span
                    class="font-black uppercase text-[10px] tracking-[0.2em] text-white/50 group-hover:text-white transition-colors">Business
                    View</span>
            </a>
        </div>
    </aside>
</div>