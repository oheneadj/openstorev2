<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OpenStores - The Operating System for Modern Retail</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-slate-600 antialiased font-sans">

    <!-- Navbar -->
    <nav
        class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-xl border-b border-slate-100 transition-all duration-300">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 group">
                <div
                    class="w-10 h-10 bg-brand-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-brand-500/30 group-hover:scale-110 transition-transform duration-300">
                    <span class="icon-[tabler--building-store] size-6"></span>
                </div>
                <span class="font-bold text-xl tracking-tight text-slate-900">OpenStores</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-500">
                <a href="#features" class="hover:text-brand-600 transition-colors">Features</a>
                <a href="#testimonials" class="hover:text-brand-600 transition-colors">Testimonials</a>
                <a href="#about" class="hover:text-brand-600 transition-colors">About</a>
                <a href="#faq" class="hover:text-brand-600 transition-colors">FAQ</a>
            </div>

            <!-- Auth Buttons -->
            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-sm rounded-full px-6">
                            Dashboard <span class="icon-[tabler--arrow-right]"></span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-sm font-bold text-slate-600 hover:text-brand-600 transition-colors hidden sm:block">Log
                            in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="btn bg-brand-600 hover:bg-brand-700 text-white border-none btn-sm rounded-full px-6 shadow-lg shadow-brand-500/20 hover:shadow-brand-500/40 transition-all">
                                Get Started
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-32 overflow-hidden bg-white">
        <!-- Background Decor -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div
                class="absolute -top-[20%] left-1/2 -translate-x-1/2 w-[1200px] h-[600px] bg-gradient-to-b from-brand-50 to-transparent opacity-70 blur-3xl">
            </div>
            <!-- Grid Pattern -->
            <div
                class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)]">
            </div>
        </div>

        <div class="container mx-auto px-6 text-center relative z-10">
            <div
                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-50 border border-brand-100 text-xs font-bold text-brand-600 mb-8 shadow-sm hover:shadow-md transition-shadow cursor-default animate-fade-in-up">
                <span class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-500 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
                </span>
                New: AI-Powered Inventory Forecasting
            </div>

            <h1
                class="text-5xl lg:text-7xl font-extrabold tracking-tight mb-8 leading-[1.1] max-w-5xl mx-auto text-slate-900">
                The Operating System for <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-indigo-600">Modern Retail
                    Business</span>
            </h1>

            <p class="text-lg lg:text-xl text-slate-500 mb-10 max-w-2xl mx-auto leading-relaxed">
                Streamline your entire operation. From Point of Sale to inventory management, analytics, and customer
                loyalty — all in one beautiful dashboard.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-20">
                <a href="{{ route('register') }}"
                    class="btn bg-brand-600 hover:bg-brand-700 text-white border-none btn-lg h-14 px-8 rounded-full shadow-xl shadow-brand-500/20 hover:scale-105 hover:shadow-brand-500/30 transition-all duration-300">
                    Start 14-Day Free Trial
                    <span class="icon-[tabler--bolt]"></span>
                </a>
                <a href="#demo"
                    class="btn btn-ghost btn-lg h-14 px-8 rounded-full hover:bg-slate-50 text-slate-600 bg-white border border-slate-200 shadow-sm">
                    <span class="icon-[tabler--player-play]"></span>
                    Watch 2-Min Demo
                </a>
            </div>
        </div>
    </section>

    <!-- Social Proof -->
    <!-- Modern Social Proof -->
    <section class="py-12 border-y border-slate-100 bg-slate-50 relative overflow-hidden">
        <div class="container mx-auto px-6 mb-8 text-center">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Trusted by 500+ innovative retailers
            </p>
        </div>

        <div class="relative w-full overflow-hidden mask-linear-fade">
            <div class="flex gap-16 animate-infinite-scroll w-max hover:[animation-play-state:paused]">
                <!-- Logo Set 1 -->
                <div
                    class="flex items-center gap-16 grayscale opacity-40 hover:grayscale-0 hover:opacity-100 transition-all duration-500">
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--triangle-filled] text-blue-600"></span> ACME Corp</span>
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--circle-filled] text-purple-600"></span> Globex</span>
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--square-filled] text-emerald-600"></span> Soylent</span>
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--hexagon-filled] text-amber-600"></span> Umbrella</span>
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--diamond-filled] text-pink-600"></span> Stark Ind</span>
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--pentagon-filled] text-cyan-600"></span> Cyberdyne</span>
                </div>
                <!-- Logo Set 2 (Duplicate for seamless loop) -->
                <div class="flex items-center gap-16 grayscale opacity-40 hover:grayscale-0 hover:opacity-100 transition-all duration-500"
                    aria-hidden="true">
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--triangle-filled] text-blue-600"></span> ACME Corp</span>
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--circle-filled] text-purple-600"></span> Globex</span>
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--square-filled] text-emerald-600"></span> Soylent</span>
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--hexagon-filled] text-amber-600"></span> Umbrella</span>
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--diamond-filled] text-pink-600"></span> Stark Ind</span>
                    <span class="text-2xl font-black text-slate-800 flex items-center gap-2"><span
                            class="icon-[tabler--pentagon-filled] text-cyan-600"></span> Cyberdyne</span>
                </div>
            </div>
        </div>

        <style>
            @keyframes infinite-scroll {
                from {
                    transform: translateX(0);
                }

                to {
                    transform: translateX(-50%);
                }
            }

            .animate-infinite-scroll {
                animation: infinite-scroll 25s linear infinite;
            }

            /* Mask for fade effect on edges */
            .mask-linear-fade {
                mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
                -webkit-mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
            }
        </style>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <span
                    class="text-brand-600 font-bold tracking-wider uppercase text-xs border border-brand-100 bg-brand-50 px-3 py-1 rounded-full">Features</span>
                <h2 class="text-4xl font-extrabold mt-4 mb-6 text-slate-900">Everything you need to grow</h2>
                <p class="text-lg text-slate-500">Stop juggling multiple spreadsheets and disjointed tools. OpenStores
                    brings your entire retail operation into one cohesive system.</p>
            </div>

            <!-- Feature 1: POS -->
            <div class="flex flex-col lg:flex-row items-center gap-20 mb-32">
                <div class="lg:w-1/2 order-2 lg:order-1 relative">
                    <div
                        class="absolute inset-0 bg-gradient-to-tr from-blue-100 to-transparent rounded-[2rem] transform -rotate-2 scale-105">
                    </div>
                    <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?auto=format&fit=crop&q=80&w=1600"
                        alt="Point of Sale"
                        class="relative rounded-2xl shadow-2xl border border-slate-100 w-full transform rotate-1 hover:rotate-0 transition-transform duration-500">
                </div>
                <div class="lg:w-1/2 order-1 lg:order-2">
                    <div
                        class="w-12 h-12 bg-blue-600 text-white rounded-xl flex items-center justify-center mb-6 shadow-lg shadow-blue-500/30">
                        <span class="icon-[tabler--device-ipad] size-6"></span>
                    </div>
                    <h3 class="text-3xl font-bold mb-4 text-slate-900">Lightning Fast Point of Sale</h3>
                    <p class="text-slate-500 leading-relaxed mb-8 text-lg">
                        Process sales in seconds with our intuitive, touch-friendly interface. Works on iPad, Android
                        tablets, and desktop. Handle complex transactions, split payments, and returns without breaking
                        a sweat.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                                <span class="icon-[tabler--check] size-4"></span>
                            </div>
                            <span class="font-medium text-slate-700">Works offline</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                                <span class="icon-[tabler--check] size-4"></span>
                            </div>
                            <span class="font-medium text-slate-700">Barcode integration</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                                <span class="icon-[tabler--check] size-4"></span>
                            </div>
                            <span class="font-medium text-slate-700">Digital receipts</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                                <span class="icon-[tabler--check] size-4"></span>
                            </div>
                            <span class="font-medium text-slate-700">Gift cards</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feature 2: Analytics -->
            <div class="flex flex-col lg:flex-row items-center gap-20">
                <div class="lg:w-1/2">
                    <div
                        class="w-12 h-12 bg-purple-600 text-white rounded-xl flex items-center justify-center mb-6 shadow-lg shadow-purple-500/30">
                        <span class="icon-[tabler--chart-dots] size-6"></span>
                    </div>
                    <h3 class="text-3xl font-bold mb-4 text-slate-900">Real-time Analytics</h3>
                    <p class="text-slate-500 leading-relaxed mb-8 text-lg">
                        Know exactly how your business is performing. Track sales trends, identify top-performing
                        products, and monitor employee performance in real-time.
                    </p>
                    <div class="space-y-4">
                        <div class="flex gap-4">
                            <div class="mt-1"><span class="icon-[tabler--trending-up] text-brand-600 size-6"></span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Sales Reports</h4>
                                <p class="text-sm text-slate-500">Review revenue, profit, and costs daily, weekly, or
                                    monthly.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="mt-1"><span class="icon-[tabler--package] text-brand-600 size-6"></span></div>
                            <div>
                                <h4 class="font-bold text-slate-900">Inventory Valuation</h4>
                                <p class="text-sm text-slate-500">Know the exact value of your stock at any given
                                    moment.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 relative">
                    <div
                        class="absolute inset-0 bg-gradient-to-bl from-purple-100 to-transparent rounded-[2rem] transform rotate-2 scale-105">
                    </div>
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=1600"
                        alt="Analytics Dashboard"
                        class="relative rounded-2xl shadow-2xl border border-slate-100 w-full transform -rotate-1 hover:rotate-0 transition-transform duration-500">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-24 bg-slate-50 border-t border-slate-100">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span
                    class="text-brand-600 font-bold tracking-wider uppercase text-xs border border-brand-100 bg-brand-50 px-3 py-1 rounded-full">Testimonials</span>
                <h2 class="text-4xl font-extrabold mt-4 mb-6 text-slate-900">Loved by retailers everywhere</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 relative hover:-translate-y-1 transition-transform duration-300">
                    <div class="flex gap-1 mb-6 text-amber-400">
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-filled] size-4"></span>
                    </div>
                    <p class="text-slate-600 leading-relaxed mb-6">"OpenStores completely transformed how we manage our
                        inventory. We used to spend hours on spreadsheets, now it's automated. Best investment we made
                        this year."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=150"
                            alt="Sarah J." class="w-12 h-12 rounded-full object-cover ring-2 ring-slate-100">
                        <div>
                            <div class="font-bold text-slate-900">Sarah Jenkins</div>
                            <div class="text-xs text-slate-500 font-bold uppercase tracking-wide">Owner, Bloom Boutique
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 relative hover:-translate-y-1 transition-transform duration-300">
                    <div class="flex gap-1 mb-6 text-amber-400">
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-filled] size-4"></span>
                    </div>
                    <p class="text-slate-600 leading-relaxed mb-6">"The POS is incredibly fast. During our Black Friday
                        rush, we didn't experience a single glitch. The team loves using it because it's so intuitive."
                    </p>
                    <div class="flex items-center gap-4">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=150"
                            alt="David M." class="w-12 h-12 rounded-full object-cover ring-2 ring-slate-100">
                        <div>
                            <div class="font-bold text-slate-900">David Miller</div>
                            <div class="text-xs text-slate-500 font-bold uppercase tracking-wide">Manager, TechHub</div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 relative hover:-translate-y-1 transition-transform duration-300">
                    <div class="flex gap-1 mb-6 text-amber-400">
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-filled] size-4"></span>
                        <span class="icon-[tabler--star-half-filled] size-4"></span>
                    </div>
                    <p class="text-slate-600 leading-relaxed mb-6">"Multi-location support is a game changer. I can see
                        what's happening in all 3 of my coffee shops from my phone while I'm on vacation."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=150"
                            alt="Marcus T." class="w-12 h-12 rounded-full object-cover ring-2 ring-slate-100">
                        <div>
                            <div class="font-bold text-slate-900">Marcus Chen</div>
                            <div class="text-xs text-slate-500 font-bold uppercase tracking-wide">Founder, Coffee & Co.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center gap-16">
                <div class="md:w-1/2">
                    <div class="relative">
                        <div class="absolute -top-4 -left-4 w-24 h-24 bg-brand-100 rounded-full -z-10"></div>
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=1600"
                            alt="Our Team" class="rounded-3xl shadow-2xl">
                        <div
                            class="absolute -bottom-6 -right-6 bg-white p-6 rounded-2xl shadow-xl border border-slate-100 max-w-xs hidden lg:block">
                            <div class="text-4xl font-black text-brand-600 mb-1">10+</div>
                            <div class="text-sm font-medium text-slate-500">Years helping small businesses grow</div>
                        </div>
                    </div>
                </div>
                <div class="md:w-1/2">
                    <span
                        class="text-brand-600 font-bold tracking-wider uppercase text-xs border border-brand-100 bg-brand-50 px-3 py-1 rounded-full">About
                        Us</span>
                    <h2 class="text-4xl font-extrabold mt-4 mb-6 text-slate-900">Empowering the independent retailer
                    </h2>
                    <p class="text-lg text-slate-500 mb-6 leading-relaxed">
                        We started OpenStores with a simple mission: to give independent retailers the same powerful
                        tools that big box stores use, but at a fraction of the cost.
                    </p>
                    <p class="text-lg text-slate-500 mb-8 leading-relaxed">
                        We believe that technology should be an enabler, not a barrier. That's why we focus on design,
                        simplicity, and reliability above all else.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-bold text-xl mb-1 text-slate-900">Our Mission</h4>
                            <p class="text-sm text-slate-500">To democratize retail technology.</p>
                        </div>
                        <div>
                            <h4 class="font-bold text-xl mb-1 text-slate-900">Our Vision</h4>
                            <p class="text-sm text-slate-500">A world where every shop owner thrives.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold mb-4 text-slate-900">Frequency Asked Questions</h2>
                <p class="text-slate-500">Everything you need to know about the product and billing.</p>
            </div>

            <div class="grid gap-6">
                <!-- FAQ Item -->
                <div class="group border border-slate-200 rounded-2xl p-6 hover:border-brand-200 transition-colors cursor-pointer"
                    tabindex="0">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-lg text-slate-800">Is there a free trial?</h3>
                        <span
                            class="icon-[tabler--chevron-down] text-slate-400 group-focus-within:rotate-180 transition-transform"></span>
                    </div>
                    <p
                        class="text-slate-500 mt-0 max-h-0 overflow-hidden group-focus-within:max-h-24 group-focus-within:mt-4 transition-all duration-300">
                        Yes! We offer a full-featured 14-day free trial. No credit card required. You can upgrade to a
                        paid plan at any time.
                    </p>
                </div>

                <div class="group border border-slate-200 rounded-2xl p-6 hover:border-brand-200 transition-colors cursor-pointer"
                    tabindex="0">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-lg text-slate-800">Can I cancel anytime?</h3>
                        <span
                            class="icon-[tabler--chevron-down] text-slate-400 group-focus-within:rotate-180 transition-transform"></span>
                    </div>
                    <p
                        class="text-slate-500 mt-0 max-h-0 overflow-hidden group-focus-within:max-h-24 group-focus-within:mt-4 transition-all duration-300">
                        Absolutely. There are no long-term contracts or cancellation fees. You can cancel your
                        subscription from your dashboard at any time.
                    </p>
                </div>

                <div class="group border border-slate-200 rounded-2xl p-6 hover:border-brand-200 transition-colors cursor-pointer"
                    tabindex="0">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-lg text-slate-800">Do I need special hardware?</h3>
                        <span
                            class="icon-[tabler--chevron-down] text-slate-400 group-focus-within:rotate-180 transition-transform"></span>
                    </div>
                    <p
                        class="text-slate-500 mt-0 max-h-0 overflow-hidden group-focus-within:max-h-24 group-focus-within:mt-4 transition-all duration-300">
                        OpenStores works on any computer, tablet, or smartphone. We also support standard USB barcode
                        scanners and receipt printers.
                    </p>
                </div>

                <div class="group border border-slate-200 rounded-2xl p-6 hover:border-brand-200 transition-colors cursor-pointer"
                    tabindex="0">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-lg text-slate-800">Is my data safe?</h3>
                        <span
                            class="icon-[tabler--chevron-down] text-slate-400 group-focus-within:rotate-180 transition-transform"></span>
                    </div>
                    <p
                        class="text-slate-500 mt-0 max-h-0 overflow-hidden group-focus-within:max-h-24 group-focus-within:mt-4 transition-all duration-300">
                        Yes. We use bank-level encryption (256-bit SSL) to protect your data. We also perform automatic
                        daily backups to ensure your information is never lost.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pre-Footer CTA -->
    <section class="py-24 bg-brand-600 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10">
        </div>
        <div class="absolute -top-32 -right-32 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-6 relative z-10 text-center text-white">
            <h2 class="text-4xl lg:text-5xl font-extrabold mb-6">Ready to upgrade your business?</h2>
            <p class="text-xl text-brand-100 mb-10 max-w-2xl mx-auto">Join thousands of retailers who trust OpenStores
                to run their business. Get started in less than 2 minutes.</p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('register') }}"
                    class="btn bg-white text-brand-600 hover:bg-brand-50 border-none btn-lg h-14 px-8 rounded-full shadow-lg font-bold">
                    Get Started for Free
                </a>
                <a href="#contact"
                    class="btn btn-outline border-white text-white hover:bg-white hover:text-brand-600 btn-lg h-14 px-8 rounded-full">
                    Contact Sales
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-brand-950 text-slate-300 py-16 border-slate-200 text-sm">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <a href="/" class="flex items-center gap-2 mb-6 group">
                        <div
                            class="w-8 h-8 bg-brand-600 rounded-lg flex items-center justify-center text-white shadow-md">
                            <span class="icon-[tabler--building-store] size-5"></span>
                        </div>
                        <span class="font-bold text-xl tracking-tight text-white">OpenStores</span>
                    </a>
                    <p class="mb-6 leading-relaxed">The all-in-one operating system for modern retail businesses.
                        Designed to help you sell more.</p>
                    <div class="flex gap-4">
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center hover:bg-brand-600 hover:border-brand-600 hover:text-white transition-all shadow-sm text-slate-400">
                            <span class="icon-[tabler--brand-twitter] size-5"></span>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center hover:bg-brand-600 hover:border-brand-600 hover:text-white transition-all shadow-sm text-slate-400">
                            <span class="icon-[tabler--brand-linkedin] size-5"></span>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center hover:bg-brand-600 hover:border-brand-600 hover:text-white transition-all shadow-sm text-slate-400">
                            <span class="icon-[tabler--brand-instagram] size-5"></span>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-slate-900 mb-6 text-base">Product</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Point of Sale</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Inventory Management</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Analytics Reports</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Customer Loyalty</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-slate-900 mb-6 text-base">Company</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="hover:text-brand-600 transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Careers</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Contact Support</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-slate-900 mb-6 text-base">Legal</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Cookie Policy</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">Security</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-200 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>&copy; {{ date('Y') }} OpenStores Inc. All rights reserved.</div>
                <div class="flex gap-6">
                    <span
                        class="flex items-center gap-2 px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold border border-green-200">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-500 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                        Systems Operational
                    </span>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>