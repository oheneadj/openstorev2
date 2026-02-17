<x-layouts.auth>
    <div class="card bg-base-100 w-full p-1">
        <div class="card-body">
            <x-auth-header :title="__('Welcome back!')" :description="__('Sign in to access your account')" />

            <!-- Session Status -->
            <x-auth-session-status class="text-center" :status="session('status')" />

            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4 mt-4"
                x-data="{ showPassword: false }">
                @csrf

                <!-- Email Address -->
                <div class="form-control">
                    <label class="label"><span class="label-text font-bold">{{ __('Email') }}</span></label>
                    <label
                        class="input input-bordered flex items-center gap-2 focus-within:outline-none focus-within:border-brand-600">
                        <span class="icon-[tabler--mail] opacity-50"></span>
                        <input name="email" type="email" value="{{ old('email') }}" required autofocus
                            autocomplete="email" placeholder="you@example.com" class="grow" />
                    </label>
                    @error('email')
                        <span class="text-error text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-control">
                    <label class="flex items-centers label justify-between cursor-pointer">
                        <span class="label-text font-bold">{{ __('Password') }}</span>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" wire:navigate
                                class="label-text-alt link text-brand-600 no-underline hover:underline">
                                {{ __('Forgot password?') }}
                            </a>
                        @endif
                    </label>
                    <label
                        class="input input-bordered flex items-center gap-2 focus-within:outline-none focus-within:border-brand-600">
                        <span class="icon-[tabler--lock] opacity-50"></span>
                        <input :type="showPassword ? 'text' : 'password'" name="password" required
                            autocomplete="current-password" placeholder="••••••••" class="grow" />
                        <button type="button" @click="showPassword = !showPassword"
                            class="btn btn-xs btn-circle bg-brand-600 hover:bg-brand-700 text-white border-none opacity-70 hover:opacity-100">
                            <span x-show="!showPassword" class="icon-[tabler--eye]"></span>
                            <span x-show="showPassword" class="icon-[tabler--eye-off]" style="display: none;"></span>
                        </button>
                    </label>
                    @error('password')
                        <span class="text-error text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="form-control">
                    <label class="flex items-center label cursor-pointer justify-start gap-3">
                        <input name="remember" type="checkbox" class="checkbox checkbox-sm checkbox-primary" {{ old('remember') ? 'checked' : '' }} />
                        <span class="label-text font-medium">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <div class="form-control mt-4">
                    <button type="submit"
                        class="btn bg-brand-600 hover:bg-brand-700 text-white border-none btn-lg w-full shadow-lg shadow-brand-600/30"
                        data-test="login-button">
                        {{ __('Log in') }}
                        <span class="icon-[tabler--arrow-right]"></span>
                    </button>
                </div>
            </form>

            @if (Route::has('register'))

                <div class="text-center text-sm mt-4">
                    <span class="opacity-70">{{ __('Don\'t have an account?') }}</span>
                    <a target="_blank" href="{{ route('register') }}" wire:navigate
                        class="link text-brand-600 font-bold no-underline hover:underline ml-1">{{ __('Sign up') }}</a>
                </div>
            @endif
        </div>
    </div>
    <div class="text-center text-sm mt-4">
        <span class="opacity-70">{{ __('All rights reserved by') }}</span>
        <a target="_blank" href="https://donielgroup.com" wire:navigate
            class="link text-brand-600 font-bold no-underline hover:underline ml-1">{{ __('(c) Doniel Group') }}</a>
    </div>
</x-layouts.auth>