<div class="bg-base-100 border-b border-base-content/10 lg:ps-72 sticky top-0 z-30 flex h-16">
    <div class="flex-1 w-full px-4">
        <nav class="flex items-center justify-between h-full py-2">
            {{-- Left Section --}}
            <div class="flex items-center gap-2">
                <button type="button" class="btn btn-primary btn-square btn-sm lg:hidden"
                    @click.stop="$dispatch('open-sidebar')">
                    <span class="icon-[tabler--menu-2] size-5"></span>
                </button>

                {{-- Page Title --}}

            </div>

            @if(app('impersonate')->isImpersonating())
                <div class="flex-1 flex justify-center">
                    <div
                        class="bg-warning/20 text-warning px-4 py-1 rounded-full text-sm font-medium flex items-center gap-2">
                        <span class="icon-[tabler--user-share] size-4"></span>
                        Impersonating: {{ auth()->user()->name }}
                        <a href="{{ route('impersonate.leave') }}" class="btn btn-xs btn-warning ms-2">Leave</a>
                    </div>
                </div>
            @endif

            {{-- Right Section --}}
            <div class="flex items-center gap-3">
                {{-- Search --}}
                <div class="hidden lg:flex items-center bg-base-200/50 rounded-lg px-3 py-2 gap-2">
                    <span class="icon-[tabler--search] text-base-content/60 size-4 shrink-0"></span>
                    <input type="search"
                        class="bg-transparent border-none outline-none text-sm w-40 focus:w-56 transition-all placeholder:text-base-content/50"
                        placeholder="Search...">
                </div>

                @if(!($hideBusiness ?? false))
                    {{-- Business Switcher Trigger --}}
                    <button @click="$dispatch('open-slide-over', { tab: 'stores' })"
                        class="btn bg-brand-500 hover:bg-brand-600 border-none text-white btn-sm px-2 sm:px-3 gap-1 sm:gap-2 shrink-0">
                        <span class="icon-[tabler--building-store] size-5"></span>
                        <div class="hidden sm:block text-left">
                            <div class="font-bold text-xs sm:text-sm leading-none max-w-[80px] sm:max-w-[120px] truncate">
                                {{ optional(auth()->user()->currentBusiness)->name ?? 'My Businesses' }}
                            </div>
                        </div>
                        <span class="icon-[tabler--chevron-down] size-4 opacity-50"></span>
                    </button>
                @endif

                {{-- Notifications Trigger --}}
                <livewire:notifications-dropdown />

                {{-- Profile Dropdown --}}
                <div x-data="{ open: false }" class="relative shrink-0">
                    <button @click="open = !open"
                        class="btn btn-ghost btn-circle btn-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 transition-all">
                        <div class="avatar placeholder">
                            <div
                                class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center border-2 border-base-100 shadow-sm transition-transform hover:scale-105">
                                <span
                                    class="text-xs font-bold text-white uppercase">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</span>
                            </div>
                        </div>
                    </button>

                    {{-- Dropdown Menu --}}
                    <div x-show="open" x-on:click.outside="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                        class="absolute right-0 mt-3 w-64 bg-base-100 rounded-2xl shadow-2xl border border-base-200 z-50 overflow-hidden"
                        style="display: none;">

                        {{-- User Header --}}
                        <div class="px-5 py-4 bg-base-200/30">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center shrink-0 shadow-sm">
                                    <span
                                        class="text-lg font-bold text-white">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-base-content font-bold text-sm truncate">
                                        {{ auth()->user()->name ?? 'User' }}
                                    </p>
                                    <p class="text-base-content/60 text-xs truncate">
                                        {{ auth()->user()->email ?? 'admin@ims.com' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Menu Links --}}
                        <div class="p-2">
                            <a href="{{ !auth()->user()->currentBusiness ? "#" : route('profile.edit', ['tenant' => auth()->user()?->currentBusiness?->slug]) ?? "#" }}"
                                class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl hover:bg-base-200 transition-colors group">
                                <span
                                    class="icon-[tabler--user] size-5 text-base-content/60 group-hover:text-brand-500 transition-colors"></span>
                                My Profile
                            </a>
                            <a href="{{ !auth()->user()->currentBusiness ? "#" : route('appearance.edit', ['tenant' => auth()->user()->currentBusiness?->slug]) }}"
                                class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl hover:bg-base-200 transition-colors group">
                                <span
                                    class="icon-[tabler--settings] size-5 text-base-content/60 group-hover:text-brand-500 transition-colors"></span>
                                Settings
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-xl hover:bg-base-200 transition-colors group">
                                <span
                                    class="icon-[tabler--help-circle] size-5 text-base-content/60 group-hover:text-brand-500 transition-colors"></span>
                                Help & Support
                            </a>
                        </div>

                        {{-- Logout --}}
                        <div class="p-2 border-t border-base-200 bg-base-50/50">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="flex items-center gap-3 w-full px-3 py-2.5 text-sm font-bold text-error rounded-xl hover:bg-error/10 transition-colors group">
                                    <span
                                        class="icon-[tabler--logout] size-5 group-hover:scale-110 transition-transform"></span>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</div>