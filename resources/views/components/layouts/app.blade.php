<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @notifyCss
</head>

<body class="font-sans antialiased text-base-content bg-gray-100" x-data="{ 
        slideOverOpen: false, 
        activeTab: 'stores',
        toggleSlideOver(tab) {
            this.activeTab = tab;
            this.slideOverOpen = !this.slideOverOpen;
        }
    }" @open-slide-over.window="slideOverOpen = true; activeTab = $event.detail.tab" x-cloak>

    @include('components.layouts.loading-overlay')
    @include('components.layouts.slide-over')

    <div class="flex h-screen overflow-hidden bg-gray-100">
        <!-- Sidebar -->
        @include('components.layouts.sidebar')

        <div class="relative flex flex-col flex-1 overflow-y-auto">
            <!-- Navbar -->
            @include('components.layouts.topbar', ['header' => $header ?? null])

            <!-- Main Content -->
            <main class="w-full grow p-6 pb-24 lg:pb-6 relative">
                @php
                    $currentBusiness = auth()->user()->currentBusiness;
                    $status = $currentBusiness?->verification_status;
                    $isUnverified = $status === \App\Models\Business::STATUS_UNVERIFIED;
                    $isPending = $status === \App\Models\Business::STATUS_PENDING;
                @endphp

                {{-- Global Broadcasts --}}
                @php
                    $activeBroadcasts = \App\Models\Broadcast::active()->get();
                @endphp

                @foreach($activeBroadcasts as $broadcast)
                    <div
                        class="flex justify-between items-center max-w-5xl mx-auto mb-6 rounded-2xl border-none py-4 px-6 shadow-sm gap-4 transition-all
                                    @if($broadcast->type === 'error') bg-gradient-to-r from-red-100 to-rose-200 text-red-900 border-l-4 border-red-500 @endif
                                    @if($broadcast->type === 'warning') bg-gradient-to-r from-amber-100 to-orange-200 text-amber-900 border-l-4 border-amber-500 @endif
                                    @if($broadcast->type === 'info') bg-gradient-to-r from-blue-100 to-indigo-200 text-blue-900 border-l-4 border-blue-500 @endif
                                    @if($broadcast->type === 'success') bg-gradient-to-r from-emerald-100 to-teal-200 text-emerald-900 border-l-4 border-emerald-500 @endif">

                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center
                                            @if($broadcast->type === 'error') bg-red-200/50 text-red-600 @endif
                                            @if($broadcast->type === 'warning') bg-amber-200/50 text-amber-600 @endif
                                            @if($broadcast->type === 'info') bg-blue-200/50 text-blue-600 @endif
                                            @if($broadcast->type === 'success') bg-emerald-200/50 text-emerald-600 @endif">
                                <span class="icon-[tabler--speakerphone] size-6"></span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-black text-sm uppercase tracking-tight">{{ $broadcast->title }}</span>
                                <span class="text-xs sm:text-sm font-medium opacity-90">{{ $broadcast->content }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($currentBusiness && ($isUnverified || $isPending))
                            <div
                                class="flex flex-col sm:flex-row justify-between items-center max-w-5xl mx-auto mb-6 rounded-lg border-none py-3 px-6 shadow-sm gap-4
                                                                                                                                                {{ $isPending ? 'bg-gradient-to-r from-blue-100 to-blue-200 text-blue-900' : 'bg-gradient-to-r from-amber-200 to-orange-100 text-amber-900' }}">

                                <div class="flex items-center gap-3">
                                    <span
                                        class="icon-[tabler--{{ $isPending ? 'loader' : 'info-circle' }}] size-6 {{ $isPending ? 'text-blue-600 animate-spin-slow' : 'text-amber-600' }}"></span>
                                    <div class="flex flex-col">
                                        <span
                                            class="font-bold text-sm">{{ $isPending ? 'Verification In Progress' : 'Action Required' }}</span>
                                        <span class="text-xs sm:text-sm opacity-90">
                                            {{ $isPending
                    ? 'Your documents are currently being reviewed by our team.'
                    : 'Verify your business to unlock all features and increase limits.' }}
                                        </span>
                                    </div>
                                </div>

                                <a href="{{ route('businesses.edit', ['tenant' => $currentBusiness->slug, 'business' => $currentBusiness]) }}?activeTab=verification"
                                    // turbo-link
                                    class="btn btn-sm w-full sm:w-auto normal-case border-none font-bold px-4 shadow-sm
                                                                                                                                                    {{ $isPending ? 'bg-blue-500 text-white hover:bg-blue-500' : 'bg-amber-300 hover:bg-amber-400 text-amber-900' }}">
                                    {{ $isPending ? 'Check Status' : 'Verify Now' }}
                                </a>
                            </div>
                @endif

                @if(auth()->user()->currentBusiness && auth()->user()->currentBusiness->verification_status === \App\Models\Business::STATUS_SUSPENDED)
                    <div
                        class="flex justify-between items-center max-w-5xl mx-auto alert alert-error mb-6 rounded-2xl border-none bg-gradient-to-r from-red-100 to-rose-200 text-red-800 py-4">
                        <div class="flex items-center gap-4">
                            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-red-100 text-red-600">
                                <span class="icon-[tabler--alert-triangle] size-6"></span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-red-900">Account Suspended</span>
                                <span
                                    class="text-xs font-medium text-red-800/80">{{ auth()->user()->currentBusiness->suspension_reason ?? 'Your access has been limited due to a policy violation.' }}</span>
                            </div>
                        </div>
                        <div class="hidden sm:block">
                            <span class="icon-[tabler--help] size-6 text-red-800 opacity-50"></span>
                        </div>
                    </div>
                @endif
                <x-notify::notify />
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Bottom Navigation (Mobile Only) -->
    @include('components.layouts.bottom-nav')

    @stack('modals')
    @stack('scripts')
    @livewireScripts
    @notifyJs
    <script>
        // FilePond plugin registration is handled in app.js
    </script>
</body>

</html>