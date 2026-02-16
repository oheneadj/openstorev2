<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Super Admin - ' . config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @notifyCss
</head>

<body class="font-sans antialiased text-base-content bg-gray-100" x-data="{ 
    sidebarOpen: false,
    slideOverOpen: false, 
    activeTab: 'stores',
    toggleSlideOver(tab) {
        this.activeTab = tab;
        this.slideOverOpen = !this.slideOverOpen;
    }
}" @open-slide-over.window="slideOverOpen = true; activeTab = $event.detail.tab" x-cloak>

    @include('components.layouts.loading-overlay')
    <div class="flex h-screen overflow-hidden bg-gray-100">
        <!-- Admin Slide Over -->
        @include('components.layouts.slide-over')

        <!-- Admin Sidebar -->
        @include('components.layouts.admin-sidebar')

        <div class="relative flex flex-col flex-1 overflow-y-auto">
            <!-- Navbar -->
            @include('components.layouts.topbar', ['header' => $header ?? null, 'hideBusiness' => true])

            <!-- Main Content -->
            <main class="w-full grow p-6 pb-24 lg:pb-6 relative">
                <x-notify::notify />
                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('modals')
    @stack('scripts')
    @livewireScripts
    @notifyJs
</body>

</html>