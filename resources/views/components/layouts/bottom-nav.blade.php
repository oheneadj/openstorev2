{{-- Bottom Navigation for Mobile --}}
<nav class="lg:hidden fixed bottom-0 left-0 right-0 z-50 bg-base-100 border-t border-base-200 shadow-lg">
    <div class="flex items-end justify-around h-16 px-2">
        {{-- Dashboard --}}
        <a href="{{ auth()->user()->currentBusiness ? route('dashboard', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
            class="flex flex-col items-center justify-center py-2 px-3 min-w-[60px] {{ request()->routeIs('dashboard') ? 'text-brand-600' : 'text-base-content/60 hover:text-base-content' }}">
            <span class="icon-[tabler--layout-dashboard] size-6 mb-1"></span>
            <span class="text-[10px] font-medium">Home</span>
        </a>

        {{-- Products --}}
        <a href="{{ auth()->user()->currentBusiness ? route('products.index', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
            class="flex flex-col items-center justify-center py-2 px-3 min-w-[60px] {{ request()->routeIs('products.*') ? 'text-brand-600' : 'text-base-content/60 hover:text-base-content' }}">
            <span class="icon-[tabler--package] size-6 mb-1"></span>
            <span class="text-[10px] font-medium">Products</span>
        </a>

        {{-- New Sale (Center/Primary - Floating Action Button) --}}
        <a href="{{ auth()->user()->currentBusiness ? route('sales.create', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
            class="flex items-center justify-center w-14 h-14 -mt-12 mb-4 bg-gradient-to-br from-primary/50 to-primary/100 text-white rounded-full shadow-xl hover:shadow-2xl transition-all hover:scale-105">
            <span class="icon-[tabler--plus] size-7"></span>
        </a>

        {{-- Sales --}}
        <a href="{{ auth()->user()->currentBusiness ? route('sales.index', ['tenant' => auth()->user()->currentBusiness->slug]) : '#' }}"
            class="flex flex-col items-center justify-center py-2 px-3 min-w-[60px] {{ request()->routeIs('sales.index') || request()->routeIs('sales.show') ? 'text-brand-600' : 'text-base-content/60 hover:text-base-content' }}">
            <span class="icon-[tabler--receipt] size-6 mb-1"></span>
            <span class="text-[10px] font-medium">Sales</span>
        </a>

        {{-- More (Menu) --}}
        <button type="button" @click.stop="$dispatch('open-sidebar')"
            class="flex flex-col items-center justify-center py-2 px-3 min-w-[60px] text-base-content/60 hover:text-base-content">
            <span class="icon-[tabler--menu-2] size-6 mb-1"></span>
            <span class="text-[10px] font-medium">Menu</span>
        </button>
    </div>
</nav>