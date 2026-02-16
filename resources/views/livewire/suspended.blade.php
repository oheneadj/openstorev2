<div class="card bg-base-100 w-full p-1">
    <div class="card-body text-center space-y-6">
        <x-auth-header :title="__('Access Restricted')" :description="__('Your account has been suspended globally by the system administrator.')" />

        <div class="flex justify-center text-error mb-4">
            <span class="icon-[tabler--alert-octagon] size-24 animate-pulse"></span>
        </div>

        <div class="bg-error/5 border border-error/10 p-4 rounded-lg text-left">
            <div class="text-xs font-bold text-error uppercase tracking-widest mb-1">{{ __('Reason for Suspension') }}
            </div>
            <div class="text-base font-medium ">{{ $reason }}</div>
        </div>

        <p class="text-sm opacity-60 ">{{ __('If you believe this is an error, please contact support.') }}</p>

        <div class="card-actions justify-center">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm gap-2">
                    <span class="icon-[tabler--logout] size-4"></span>
                    {{ __('Sign Out') }}
                </button>
            </form>
        </div>
    </div>
</div>