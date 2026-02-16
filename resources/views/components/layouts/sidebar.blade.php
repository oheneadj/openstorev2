<div x-data="{ isOpen: false }" @open-sidebar.window="isOpen = true" @close-sidebar.window="isOpen = false">

    {{-- Mobile Backdrop --}}
    <div x-show="isOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="isOpen = false"
        class="fixed inset-0 bg-brand-950/60 backdrop-blur-sm z-[55] lg:hidden" x-cloak>
    </div>

    <aside id="application-sidebar"
        class="fixed top-0 start-0 bottom-0 z-[60] w-72 bg-brand-600 transition-all duration-300 transform lg:translate-x-0 lg:static lg:flex flex-col h-full border-r border-white/5"
        :class="isOpen ? 'translate-x-0 flex' : '-translate-x-full hidden lg:flex'" @click.away="isOpen = false"
        x-cloak>

        {{-- Brand (Fixed Header) --}}
        <div
            class="h-24 flex-none flex items-center justify-between px-6 border-b border-white/5 bg-brand-600 backdrop-blur-xl sticky top-0 z-10">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-400 to-brand-700 text-white flex items-center justify-center font-black text-2xl shadow-2xl shadow-brand-500/20 ring-4 ring-white/5">
                    {{ substr(optional(auth()->user()->currentBusiness)->name ?? 'O', 0, 1) }}
                </div>
                <div class="flex flex-col">
                    <span class="text-xl font-black tracking-tighter leading-none text-white truncate max-w-[140px]"
                        title="{{ optional(auth()->user()->currentBusiness)->name ?? 'OpenStores' }}">
                        {{ optional(auth()->user()->currentBusiness)->name ?? 'OpenStores' }}
                    </span>
                    <span
                        class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/40 mt-1.5 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Business Management
                    </span>
                </div>
            </div>

            {{-- Close Button (Mobile Only) --}}
            <button type="button" @click="isOpen = false"
                class="lg:hidden h-10 w-10 flex items-center justify-center rounded-xl bg-white/5 text-white/50 hover:bg-brand-500 hover:text-white transition-all duration-300"
                aria-label="Close sidebar">
                <span class="icon-[tabler--x] size-5"></span>
            </button>
        </div>

        {{-- Menu (Scrollable Area) --}}
        <div class="flex-1 overflow-y-auto py-8 px-4 no-scrollbar space-y-8">
            {{-- Main Section --}}
            <div class="space-y-1">
                @php
                    $isDashboard = request()->routeIs('dashboard');
                    $isBusiness = request()->routeIs('businesses.edit');
                @endphp
                <a href="{{ auth()->user()->currentBusiness ? route('dashboard', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
                    class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                    {{ $isDashboard
    ? 'bg-gradient-to-r from-brand-700 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white hover:bg-brand-700 hover:text-white' }}">
                    <span
                        class="icon-[tabler--layout-dashboard] size-5 {{ $isDashboard ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                    <span class="font-bold tracking-tight">Dashboard</span>
                    @if($isDashboard)
                        <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                    @endif
                </a>

                <a href="{{ auth()->user()->currentBusiness ? route('businesses.edit', ['business' => auth()->user()->currentBusiness, 'tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
                    class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                    {{ $isBusiness
    ? 'bg-gradient-to-r from-brand-700 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white hover:bg-brand-700 hover:text-white' }}">
                    <span
                        class="icon-[tabler--building-store] size-5 {{ $isBusiness ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                    <span class="font-bold tracking-tight">My Business</span>
                    @if($isBusiness)
                        <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                    @endif
                </a>
            </div>

            {{-- Inventory Section --}}
            <div class="space-y-2">
                <h3 class="text-[0.6rem] font-black uppercase tracking-[0.25em] text-white/30 px-4 mb-4">Inventory &
                    Warehouse</h3>
                <div class="space-y-1">
                    @php
                        $isProducts = request()->routeIs('products.*');
                        $isCategories = request()->routeIs('categories.*');
                    @endphp
                    <a href="{{ auth()->user()->currentBusiness ? route('products.index', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
                        class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isProducts
    ? 'bg-gradient-to-r from-brand-700 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white hover:bg-brand-700 hover:text-white' }}">
                        <span
                            class="icon-[tabler--package] size-5 {{ $isProducts ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Products</span>
                        @if($isProducts)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                        @if(isset($lowStockCount) && $lowStockCount > 0)
                            <span
                                class="ml-auto w-5 h-5 flex items-center justify-center rounded-full bg-red-500 text-[10px] font-black text-white animate-pulse shadow-lg shadow-red-500/30">
                                {{ $lowStockCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ auth()->user()->currentBusiness ? route('categories.index', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
                        class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isCategories
    ? 'bg-gradient-to-r from-brand-700 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white hover:bg-brand-700 hover:text-white' }}">
                        <span
                            class="icon-[tabler--category] size-5 {{ $isCategories ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Categories</span>
                        @if($isCategories)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                </div>
            </div>

            {{-- Commercial Section --}}
            <div class="space-y-2">
                <h3 class="text-[0.6rem] font-black uppercase tracking-[0.25em] text-white/30 px-4 mb-4">Commercial
                    Operations</h3>
                <div class="space-y-1">
                    @php
                        $isPOS = request()->routeIs('sales.create');
                        $isSales = request()->routeIs('sales.index') || request()->routeIs('sales.show');
                        $isCustomers = request()->routeIs('customers.*');
                    @endphp
                    <a href="{{ auth()->user()->currentBusiness ? route('sales.create', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
                        class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 mb-3 relative overflow-hidden
                        {{ $isPOS
    ? 'bg-gradient-to-r from-brand-700 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white hover:bg-brand-700 hover:text-white' }}">
                        <span
                            class="icon-[tabler--plus] size-5 {{ $isPOS ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">New Sale (POS)</span>
                        @if($isPOS)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                    <a href="{{ auth()->user()->currentBusiness ? route('sales.index', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
                        class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isSales
    ? 'bg-gradient-to-r from-brand-700 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white hover:bg-brand-700 hover:text-white' }}">
                        <span
                            class="icon-[tabler--file-invoice] size-5 {{ $isSales ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Sales History</span>
                        @if($isSales)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                    <a href="{{ auth()->user()->currentBusiness ? route('customers.index', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
                        class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isCustomers
    ? 'bg-gradient-to-r from-brand-700 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white hover:bg-brand-700 hover:text-white' }}">
                        <span
                            class="icon-[tabler--users-group] size-5 {{ $isCustomers ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Customers</span>
                        @if($isCustomers)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                        @if(isset($totalCustomers))
                            <span
                                class="ml-auto text-[10px] font-black text-white bg-white/10 px-2 py-0.5 rounded-full">{{ $totalCustomers }}</span>
                        @endif
                    </a>
                </div>
            </div>

            {{-- Financials Section --}}
            <div class="space-y-2">
                <h3 class="text-[0.6rem] font-black uppercase tracking-[0.25em] text-white/30 px-4 mb-4">Financials &
                    Reports</h3>
                <div class="space-y-1">
                    @php
                        $isPayments = request()->routeIs('payments.*');
                        $isExpenses = request()->routeIs('expenses.*');
                        $isSalesReport = request()->routeIs('reports.sales');
                        $isExpenseReport = request()->routeIs('reports.expenses');
                    @endphp
                    <a href="{{ auth()->user()->currentBusiness ? route('payments.index', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
                        class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isPayments
    ? 'bg-gradient-to-r from-brand-700 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white hover:bg-brand-700 hover:text-white' }}">
                        <span
                            class="icon-[tabler--credit-card] size-5 {{ $isPayments ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Payments</span>
                        @if($isPayments)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                    <a href="{{ auth()->user()->currentBusiness ? route('expenses.index', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
                        class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isExpenses
    ? 'bg-gradient-to-r from-brand-700 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white hover:bg-brand-700 hover:text-white' }}">
                        <span
                            class="icon-[tabler--receipt] size-5 {{ $isExpenses ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Expenses</span>
                        @if($isExpenses)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                    <a href="{{ auth()->user()->currentBusiness ? route('reports.sales', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
                        class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isSalesReport
    ? 'bg-gradient-to-r from-brand-700 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white hover:bg-brand-700 hover:text-white' }}">
                        <span
                            class="icon-[tabler--chart-bar] size-5 {{ $isSalesReport ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Sales Analysis</span>
                        @if($isSalesReport)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                    <a href="{{ auth()->user()->currentBusiness ? route('reports.expenses', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
                        class="group flex items-center gap-3.5 px-4 py-3.5 rounded-2xl transition-all duration-300 relative overflow-hidden
                        {{ $isExpenseReport
    ? 'bg-gradient-to-r from-brand-700 to-brand-600 text-white shadow-xl shadow-brand-500/20'
    : 'text-white hover:bg-brand-700 hover:text-white' }}">
                        <span
                            class="icon-[tabler--chart-pie] size-5 {{ $isExpenseReport ? 'scale-110' : 'group-hover:scale-110' }} transition-transform duration-300"></span>
                        <span class="font-bold tracking-tight">Expense Audit</span>
                        @if($isExpenseReport)
                            <div class="absolute right-0 top-0 bottom-0 w-1 bg-white/20"></div>
                        @endif
                    </a>
                </div>
            </div>

            @role('super_admin')
            {{-- Admin Control --}}
            <div class="pt-4 border-t border-white/5">
                <a href="{{ route('admin.dashboard') }}"
                    @click="$dispatch('loading-start', { message: 'Entering Admin Panel...' })"
                    class="flex items-center justify-center gap-3 w-full py-4 bg-brand-500 hover:bg-brand-400 group transition-all duration-500 rounded-2xl border border-white/5 hover:border-brand-400 shadow-lg">
                    <span
                        class="icon-[tabler--shield-check] size-5 text-white/50 group-hover:text-white group-hover:rotate-12 transition-all duration-500"></span>
                    <span
                        class="font-black uppercase text-[10px] tracking-[0.2em] text-white group-hover:text-white transition-colors">Open
                        Admin Console</span>
                </a>
            </div>
            @endrole
        </div>

        {{-- Quick Analytics Card (Fixed Footer) --}}
        <div class="flex-none p-4 border-t border-white/5 bg-brand-600 backdrop-blur-md z-10">
            <div class="bg-gradient-to-br from-brand-900 to-brand-900 rounded-2xl p-4 border border-white/10">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <div class="text-[10px] font-black text-white/40 uppercase tracking-widest">Today Sales
                        </div>
                        <div
                            class="text-lg font-black text-transparent bg-clip-text bg-gradient-to-r from-white to-white/50">
                            {{ $todaySales ?? '₵0.00' }}
                        </div>
                    </div>
                    <div class="space-y-1 text-right">
                        <div class="text-[10px] font-black text-red-300/100 uppercase tracking-widest">Pending</div>
                        <div
                            class="text-lg font-black text-transparent bg-clip-text bg-gradient-to-l from-red-400 to-red-300">
                            {{ $pendingPayments ?? '0' }}
                        </div>
                    </div>
                </div>

                {{-- Platform Status --}}
                <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="icon-[tabler--activity] size-3 text-emerald-500"></span>
                        <span class="text-[9px] font-bold text-white/100 uppercase tracking-[0.15em]">System
                            Vital</span>
                    </div>
                    <div class="flex gap-1">
                        <div class="w-1 h-1 rounded-full bg-emerald-500 animate-pulse"></div>
                        <div class="w-1 h-1 rounded-full bg-emerald-500/50 delay-75 animate-pulse"></div>
                    </div>
                </div>
            </div>
        </div>
    </aside>
</div>