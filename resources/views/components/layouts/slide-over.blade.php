<div x-show="slideOverOpen" class="relative z-[60]" aria-labelledby="slide-over-title" role="dialog" aria-modal="true"
    x-cloak>
    <!-- Background backdrop -->
    <div x-show="slideOverOpen" x-transition:enter="ease-in-out duration-500" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-500"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="slideOverOpen = false"
        class="fixed inset-0 bg-base-content/10 backdrop-blur-md transition-opacity"></div>

    <div class="fixed inset-0 overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-6">
                <div x-show="slideOverOpen"
                    x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="pointer-events-auto w-screen max-w-md">
                    <div class="flex h-full flex-col bg-base-100 shadow-2xl border-l border-base-200/50">

                        <!-- Header Section -->
                        <div class="px-6 py-6 border-b border-base-200/60 bg-base-100/80 backdrop-blur-sm sticky top-0 z-10">
                            <div class="flex items-center justify-between mb-6">
                                <h2 class="text-xl font-extrabold tracking-tight text-base-content" id="slide-over-title">
                                    <span x-text="activeTab === 'stores' ? 'Switch Store' : 'Notifications'"></span>
                                </h2>
                                <button type="button" @click="slideOverOpen = false"
                                    class="w-10 h-10 rounded-full flex items-center justify-center bg-base-200 text-base-content/70 hover:bg-primary hover:text-white hover:rotate-90 transition-all duration-300 focus:outline-none">
                                    <span class="sr-only">Close panel</span>
                                    <span class="icon-[tabler--x] size-5"></span>
                                </button>
                            </div>

                            <!-- Modern Pill-style Switcher -->
                            <div class="p-1.5 bg-base-200 rounded-xl flex items-center gap-1 group/switcher">
                                <button @click="activeTab = 'stores'"
                                    class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg text-sm font-semibold transition-all duration-300"
                                    :class="activeTab === 'stores' ? 'bg-white shadow-sm text-primary' : 'text-base-content/60 hover:text-primary hover:bg-primary/20'">
                                    <span class="icon-[tabler--building-store] size-4"></span>
                                    <span>Stores</span>
                                </button>
                                <button @click="activeTab = 'notifications'"
                                    class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg text-sm font-semibold transition-all duration-300"
                                    :class="activeTab === 'notifications' ? 'bg-white shadow-sm text-primary' : 'text-base-content/60 hover:text-primary hover:bg-primary/20'">
                                    <span class="icon-[tabler--bell] size-4"></span>
                                    <span>Activity</span>
                                </button>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="relative flex-1 overflow-y-scroll no-scrollbar px-6 py-6">

                            <!-- Stores Tab Content -->
                            <div x-show="activeTab === 'stores'" 
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 translate-y-4"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="space-y-3">
                                
                                @foreach(auth()->user()->businesses as $business)
                                    <a href="{{ route('businesses.switch', $business) }}"
                                        @click="$dispatch('loading-start', { message: 'Switching Store...' })"
                                        class="flex items-center justify-between p-4 rounded-2xl border transition-all duration-300 group
                                               {{ auth()->user()->current_business_id == $business->id 
                                                  ? 'bg-primary/5 border-primary/40 shadow-sm' 
                                                  : 'bg-base-100 border-base-200/70 hover:border-primary/50 hover:shadow-md hover:-translate-y-0.5' }}">
                                        
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-xl flex items-center justify-center transition-all duration-300
                                                        {{ auth()->user()->current_business_id == $business->id 
                                                           ? 'bg-primary text-white' 
                                                           : 'bg-base-200 text-base-content/60 group-hover:bg-primary/10 group-hover:text-primary' }}">
                                                <span class="icon-[tabler--building-store] size-6"></span>
                                            </div>
                                            
                                            <div>
                                                <div class="font-bold text-base transition-colors
                                                            {{ auth()->user()->current_business_id == $business->id ? 'text-primary' : 'text-base-content' }}">
                                                    {{ $business->name }}
                                                </div>
                                                <div class="text-[11px] font-medium uppercase tracking-wider text-base-content/40 mt-0.5">
                                                    {{ $business->pivot->role ?? 'Member' }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-2">
                                            @if(auth()->user()->current_business_id == $business->id)
                                                <div class="badge badge-primary badge-sm px-2 py-3 rounded-lg gap-1 border-none font-bold italic">
                                                    ACTIVE
                                                </div>
                                            @else
                                                <span class="icon-[tabler--chevron-right] size-4 text-base-content/20 group-hover:text-primary transition-all group-hover:translate-x-1"></span>
                                            @endif
                                        </div>
                                    </a>
                                @endforeach

                                <div class="pt-6">
                                    <a href="{{ route('businesses.create') }}"
                                        class="btn btn-primary w-full h-14 rounded-2xl gap-3 shadow-lg shadow-primary/20 hover:shadow-primary/30 active:scale-[0.98] transition-all">
                                        <span class="icon-[tabler--plus] size-5"></span>
                                        <span class="font-bold">Register New Business</span>
                                    </a>
                                    <p class="text-[11px] text-center text-base-content/40 mt-4 font-medium italic">
                                        Need a separate workspace for another entity?
                                    </p>
                                </div>
                            </div>

                            <!-- Notifications Tab Content -->
                            <div x-show="activeTab === 'notifications'" 
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 translate-y-4"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="space-y-4"
                                id="slide-over-notifications-content">
                                <!-- Content teleported by Livewire component -->
                            </div>

                        </div>
                        
                        <!-- Footer Section (Optional branding/stats) -->
                        <div class="px-6 py-4 border-t border-base-200/50 bg-base-200/20 text-center">
                            <span class="text-[10px] font-bold text-base-content/30 uppercase tracking-[0.2em]">OpenStores Architecture</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>