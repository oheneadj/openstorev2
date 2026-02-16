<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OpenStores - The Operating System for Modern Retail</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-base-100 text-base-content antialiased">

    <!-- Navbar -->
    <nav class="fixed top-0 w-full z-50 bg-base-100/80 backdrop-blur-md border-b border-base-200">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 group">
                <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white
                            group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-primary/30">
                    <span class="icon-[tabler--building-store] size-6"></span>
                </div>
                <span class="font-bold text-xl tracking-tight">OpenStores</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-base-content/70">
                <a href="#features" class="hover:text-primary transition-colors">Features</a>
                <a href="#pricing" class="hover:text-primary transition-colors">Pricing</a>
                <a href="#about" class="hover:text-primary transition-colors">About</a>
            </div>

            <!-- Auth Buttons -->
            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-sm">
                            Dashboard <span class="icon-[tabler--arrow-right]"></span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-sm font-medium hover:text-primary transition-colors hidden sm:block">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                                Get Started
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <!-- Background Decor -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-7xl pointer-events-none">
            <div
                class="absolute top-20 left-10 w-72 h-72 bg-primary/10 rounded-full blur-3xl mix-blend-multiply animate-blob">
            </div>
            <div
                class="absolute top-20 right-10 w-72 h-72 bg-secondary/10 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-2000">
            </div>
            <div
                class="absolute -bottom-8 left-1/2 w-72 h-72 bg-accent/10 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-4000">
            </div>
        </div>

        <div class="container mx-auto px-6 text-center relative z-10">
            <div
                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-base-200/50 border border-base-300 text-xs font-medium mb-8 animate-fade-in-up">
                <span class="w-2 h-2 rounded-full bg-success"></span>
                v2.0 is now live
            </div>

            <h1 class="text-5xl lg:text-7xl font-bold tracking-tight mb-8 leading-[1.1] max-w-4xl mx-auto">
                The Operating System for <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">Modern
                    Retail</span>
            </h1>

            <p class="text-lg lg:text-xl text-base-content/60 mb-10 max-w-2xl mx-auto leading-relaxed">
                Manage your inventory, sales, customers, and employees in one beautiful dashboard.
                Built for businesses that want to scale without the complexity.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('register') }}"
                    class="btn btn-primary btn-lg h-14 px-8 shadow-xl shadow-primary/20 hover:scale-105 transition-transform">
                    Start Free Trial
                    <span class="icon-[tabler--bolt]"></span>
                </a>
                <a href="#demo" class="btn btn-neutral btn-outline btn-lg h-14 px-8 hover:bg-base-200">
                    <span class="icon-[tabler--player-play]"></span>
                    Watch Demo
                </a>
            </div>

            <!-- Dashboard Preview -->
            <div class="mt-20 relative mx-auto max-w-6xl">
                <div class="absolute -inset-1 bg-gradient-to-r from-primary to-secondary rounded-2xl blur opacity-20">
                </div>
                <div
                    class="relative rounded-xl border border-base-300 bg-base-100 shadow-2xl overflow-hidden aspect-[16/9] group">
                    <!-- Top Bar Mockup -->
                    <div class="h-10 border-b border-base-200 bg-base-50 flex items-center px-4 gap-2">
                        <div class="flex gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-error/40"></div>
                            <div class="w-3 h-3 rounded-full bg-warning/40"></div>
                            <div class="w-3 h-3 rounded-full bg-success/40"></div>
                        </div>
                    </div>
                    <!-- Placeholder Content (Replace with real screenshot if available) -->
                    <div
                        class="w-full h-full bg-base-100 flex items-center justify-center text-base-content/20 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:16px_16px]">
                        <div class="flex flex-col items-center">
                            <div class="size-20 bg-base-200 rounded-full flex items-center justify-center mb-4">
                                <span class="icon-[tabler--layout-dashboard] size-10"></span>
                            </div>
                            <span class="font-medium">Dashboard Preview</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-base-200/30">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-bold mb-4">Everything you need to run your store</h2>
                <p class="text-base-content/60">Stop juggling multiple spreadsheets and disjointed tools. OpenStores
                    brings everything together.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/20 transition-all duration-300 group">
                    <div class="card-body">
                        <div
                            class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <span class="icon-[tabler--device-ipad] size-6"></span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Smart POS</h3>
                        <p class="text-sm text-base-content/70">
                            A blazing fast Point of Sale system that works on any device. Process sales, handle returns,
                            and print receipts in seconds.
                        </p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div
                    class="card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/20 transition-all duration-300 group">
                    <div class="card-body">
                        <div
                            class="w-12 h-12 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <span class="icon-[tabler--package] size-6"></span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Inventory Control</h3>
                        <p class="text-sm text-base-content/70">
                            Real-time tracking of stock levels, low stock alerts, and automatic reordering suggestions.
                            Never run out of bestsellers.
                        </p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div
                    class="card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/20 transition-all duration-300 group">
                    <div class="card-body">
                        <div
                            class="w-12 h-12 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <span class="icon-[tabler--chart-dots] size-6"></span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Advanced Analytics</h3>
                        <p class="text-sm text-base-content/70">
                            Make data-driven decisions with clear reports on sales trends, employee performance, and
                            profit margins.
                        </p>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div
                    class="card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/20 transition-all duration-300 group">
                    <div class="card-body">
                        <div
                            class="w-12 h-12 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <span class="icon-[tabler--users] size-6"></span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Multi-Business</h3>
                        <p class="text-sm text-base-content/70">
                            Run multiple stores or businesses from a single account. Switch between contexts instantly.
                        </p>
                    </div>
                </div>

                <!-- Feature 5 -->
                <div
                    class="card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/20 transition-all duration-300 group">
                    <div class="card-body">
                        <div
                            class="w-12 h-12 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <span class="icon-[tabler--receipt] size-6"></span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Expense Tracking</h3>
                        <p class="text-sm text-base-content/70">
                            Log expenses and manage budgets effortless. Know exactly where your money is going.
                        </p>
                    </div>
                </div>

                <!-- Feature 6 -->
                <div
                    class="card bg-base-100 border border-base-200 shadow-sm hover:shadow-xl hover:border-primary/20 transition-all duration-300 group">
                    <div class="card-body">
                        <div
                            class="w-12 h-12 rounded-lg bg-cyan-100 text-cyan-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <span class="icon-[tabler--cloud-upload] size-6"></span>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Cloud Backup</h3>
                        <p class="text-sm text-base-content/70">
                            Automated daily backups ensure your data is always safe and recoverable. Sleep soundly.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 border-y border-base-200 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-base-200">
                <div>
                    <div class="text-4xl font-bold text-primary mb-1">10k+</div>
                    <div class="text-sm text-base-content/60 font-medium">Active Products</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-primary mb-1">500+</div>
                    <div class="text-sm text-base-content/60 font-medium">Businesses</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-primary mb-1">99.9%</div>
                    <div class="text-sm text-base-content/60 font-medium">Uptime</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-primary mb-1">24/7</div>
                    <div class="text-sm text-base-content/60 font-medium">Support</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-base-900 text-base-content/40 py-12 border-t border-base-200">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div
                    class="flex items-center gap-2 grayscale opacity-70 hover:grayscale-0 hover:opacity-100 transition-all">
                    <div class="w-8 h-8 bg-current rounded-lg flex items-center justify-center text-base-100">
                        <span class="icon-[tabler--building-store] size-5"></span>
                    </div>
                    <span class="font-bold text-lg text-base-content tracking-tight">OpenStores</span>
                </div>

                <div class="flex gap-6 text-sm">
                    <a href="#" class="hover:text-primary transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-primary transition-colors">Terms of Service</a>
                    <a href="#" class="hover:text-primary transition-colors">Contact</a>
                </div>

                <div class="text-sm">
                    &copy; {{ date('Y') }} OpenStores Inc. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

</body>

</html>