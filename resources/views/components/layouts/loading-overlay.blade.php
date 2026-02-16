<div x-data="{ 
    loading: false, 
    message: 'Loading...',
    show(msg = 'Loading...') {
        this.message = msg;
        this.loading = true;
    },
    hide() {
        this.loading = false;
    }
}" x-show="loading" x-on:loading-start.window="show($event.detail.message)"
    x-on:livewire:navigating.window="show('Navigating...')" x-on:livewire:navigated.window="hide()"
    x-on:loading-stop.window="hide()" class="fixed inset-0 z-[100] flex items-center justify-center overflow-hidden"
    style="display: none;" x-cloak>
    <!-- Glass Backdrop -->
    <div class="absolute inset-0 bg-brand-950/40 backdrop-blur-md transition-opacity duration-300" x-show="loading"
        x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    </div>

    <!-- Content -->
    <div class="relative flex flex-col items-center gap-6 p-8 rounded-xl bg-base-100/10 border border-white/10 shadow-2xl transition-all duration-300"
        x-show="loading" x-transition:enter="ease-out duration-300 translate-y-4"
        x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="ease-in duration-200 -translate-y-4" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4">

        <!-- Spinner Container -->
        <div class="relative flex items-center justify-center">
            <!-- Outer Ring -->
            <div class="w-16 h-16 rounded-full border-4 border-white/20 border-t-brand-500 animate-spin"></div>

            <!-- Inner Pulsing Brand Icon -->
            <div class="absolute inset-0 flex items-center justify-center">
                <div
                    class="w-8 h-8 rounded-lg bg-brand-500 flex items-center justify-center animate-pulse shadow-lg shadow-brand-500/50">
                    <span class="text-white font-black text-xs">O</span>
                </div>
            </div>
        </div>

        <!-- Loading Text -->
        <div class="flex flex-col items-center gap-1 text-center">
            <span class="text-white text-lg font-black tracking-tight uppercase" x-text="message"></span>
            <span class="text-white text-[10px] font-bold uppercase tracking-[0.2em] animate-pulse">Please
                wait</span>
        </div>
    </div>
</div>