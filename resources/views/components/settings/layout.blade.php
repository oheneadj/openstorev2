<div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row gap-8 lg:gap-12">
        {{-- Navigation Sidebar --}}
        <aside class="w-full md:w-64 lg:w-72 flex-shrink-0">
            <div class="sticky top-24 space-y-6">
                <div>
                    <h3 class="text-lg font-bold text-base-content">{{ __('Workspace Settings') }}</h3>
                    <p class="text-sm text-base-content/60 mt-1">{{ __('Manage your account and preferences.') }}</p>
                </div>

                <nav
                    class="flex border-2 border-gray-200 flex-row md:flex-col overflow-x-auto md:overflow-visible items-center md:items-stretch gap-1.5 p-1.5 bg-base-200/50 rounded md:bg-transparent md:p-0 no-scrollbar">
                    @php
                        $navItems = [
                            ['route' => 'profile.edit', 'icon' => 'tabler--user', 'label' => __('Profile')],
                            ['route' => 'user-password.edit', 'icon' => 'tabler--lock', 'label' => __('Password')],
                            ['route' => 'appearance.edit', 'icon' => 'tabler--palette', 'label' => __('Appearance')],
                        ];

                        if (Laravel\Fortify\Features::canManageTwoFactorAuthentication()) {
                            array_splice($navItems, 2, 0, [['route' => 'two-factor.show', 'icon' => 'tabler--shield-check', 'label' => __('2FA')]]);
                        }
                    @endphp

                    @foreach($navItems as $item)
                                    @php $isActive = request()->routeIs($item['route']); @endphp
                                    <a href="{{ route($item['route'], ['tenant' => auth()->user()->currentBusiness->slug]) }}"
                                        wire:navigate class="flex items-center gap-2.5 px-4 py-2 text-sm font-bold rounded transition-all duration-300 group flex-shrink-0 md:flex-shrink
                                                                                                                                                                                                                                                                                                                                {{ $isActive
                        ? 'bg-primary text-white shadow-primary/20'
                        : 'text-base-content/60 hover:bg-primary/50 hover:text-white' }}">
                                        <span
                                            class="icon-[{{ $item['icon'] }}] size-5 {{ $isActive ? 'text-white' : 'text-base-content/30 group-hover:text-primary' }} transition-colors"></span>
                                        {{ $item['label'] }}
                                        @if($isActive)
                                            <span class="hidden md:block ms-auto size-1.5 rounded-full bg-white animate-pulse"></span>
                                        @endif
                                    </a>
                    @endforeach
                </nav>

                <style>
                    .no-scrollbar::-webkit-scrollbar {
                        display: none;
                    }

                    .no-scrollbar {
                        -ms-overflow-style: none;
                        scrollbar-width: none;
                    }
                </style>
            </div>
        </aside>

        {{-- Content Area --}}
        <main class="flex-1 min-w-0">
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold tracking-tight text-base-content">{{ $heading ?? '' }}</h1>
                @if(isset($subheading))
                    <p class="mt-2 text-base text-base-content/60">{{ $subheading }}</p>
                @endif
            </div>

            <div class="w-full">
                {{ $slot }}
            </div>
        </main>
    </div>
</div>