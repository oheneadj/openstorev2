<div class="max-w-md mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center size-16 rounded-full bg-brand-100 text-brand-600 mb-4">
            <span class="icon-[tabler--device-mobile-message] size-8"></span>
        </div>
        <h1 class="text-3xl font-extrabold text-base-content tracking-tight">Verify your phone</h1>
        <p class="mt-2 text-sm text-base-content/60">
            We've sent a 6-digit verification code to
            <span class="font-medium text-base-content">{{ $business->phone_number }}</span>
        </p>
    </div>

    <div class="card bg-base-100 border border-base-200">
        <form wire:submit="verify" class="card-body gap-6">
            @if (session('status'))
                <div class="alert alert-success shadow-none rounded-lg py-2">
                    <span class="icon-[tabler--circle-check] size-5"></span>
                    <span class="text-sm font-medium">{{ session('status') }}</span>
                </div>
            @endif

            <div class="form-control">
                <label class="label justify-center">
                    <span class="label-text font-bold uppercase tracking-wider text-[10px] opacity-60">Verification
                        Code</span>
                </label>
                <input wire:model="otp" type="text" maxlength="6" placeholder="000000"
                    class="input input-bordered input-lg text-center text-3xl tracking-[0.5em] @error('otp') input-error @enderror"
                    autofocus />
                @error('otp') <span class="text-error text-xs mt-2 text-center">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-full normal-case shadow-lg shadow-brand-500/20">
                <span class="text-sm md:text-base" wire:loading.remove>Verify Phone Number</span>
                <span wire:loading class="loading loading-spinner loading-md"></span>
            </button>

            <div class="text-center"
                x-data="otpTimer({{ session()->has('last_otp_sent_at') ? session('last_otp_sent_at')->timestamp : 0 }})"
                @otp-sent.window="startTimer($event.detail.cooldown)">
                <p class="text-sm text-base-content/60">
                    Didn't receive the code?
                    <button type="button" wire:click="resend" wire:loading.attr="disabled" :disabled="timer > 0"
                        class="link font-semibold no-underline"
                        :class="{ 'opacity-50 cursor-not-allowed pointer-events-none text-base-content/40': timer > 0, 'link-primary hover:underline': timer === 0 }">
                        <span x-show="timer <= 0">Resend Code</span>
                        <span x-show="timer > 0" x-cloak>Resend in <span x-text="formattedTime"></span></span>
                    </button>
                </p>
                <div wire:loading wire:target="resend" class="mt-2">
                    <span class="loading loading-dots loading-xs"></span>
                </div>
            </div>

            @push('scripts')
                <script>
                    document.addEventListener('alpine:init', () => {
                        Alpine.data('otpTimer', (serverLastSent) => ({
                            timer: 0,
                            interval: null,

                            get formattedTime() {
                                const m = Math.floor(this.timer / 60);
                                const s = this.timer % 60;
                                return `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
                            },

                            init() {
                                if (serverLastSent > 0) {
                                    const now = Math.floor(Date.now() / 1000);
                                    const diff = now - serverLastSent;
                                    // Handle clock skew or valid cooldown
                                    if (diff < 60) {
                                        this.startTimer(60 - diff);
                                    }
                                }
                            },

                            startTimer(seconds) {
                                this.stopTimer();
                                this.timer = seconds;
                                this.interval = setInterval(() => {
                                    if (this.timer > 0) {
                                        this.timer--;
                                    } else {
                                        this.stopTimer();
                                    }
                                }, 1000);
                            },

                            stopTimer() {
                                if (this.interval) {
                                    clearInterval(this.interval);
                                    this.interval = null;
                                }
                            }
                        }));
                    });
                </script>
            @endpush
        </form>
    </div>

    <div class="text-center mt-8">
        <a href="{{ route('businesses.edit', ['tenant' => $business->slug, 'business' => $business]) }}"
            class="inline-flex items-center text-sm font-medium text-base-content/60 hover:text-base-content transition-colors group">
            <span class="icon-[tabler--arrow-left] size-4 mr-1 group-hover:-translate-x-1 transition-transform"></span>
            Use a different phone number
        </a>
    </div>
</div>