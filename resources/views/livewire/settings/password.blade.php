<section class="animate-in fade-in slide-in-from-bottom-4 duration-700 delay-75">
    <x-settings.layout :heading="__('Update Password')" :subheading="__('Ensure your account is using a long, random password to stay secure.')">
        <div class="card max-w-lg">
            <div class="card-body">
                <form method="POST" wire:submit="updatePassword" class="space-y-6">
                    <div class="space-y-6">
                        <div class="form-control w-full">
                            <label class="label">
                                <span
                                    class="label-text font-bold text-base-content/70">{{ __('Current Password') }}</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-base-content/40">
                                    <span class="icon-[tabler--lock-open] size-5"></span>
                                </span>
                                <input wire:model="current_password" type="password" required
                                    autocomplete="current-password"
                                    class="input input-bordered w-full pl-11 bg-base-200/30 border-base-200 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/5 transition-all" />
                            </div>
                        </div>

                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-bold text-base-content/70">{{ __('New Password') }}</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-base-content/40">
                                    <span class="icon-[tabler--lock] size-5"></span>
                                </span>
                                <input wire:model="password" type="password" required autocomplete="new-password"
                                    class="input input-bordered w-full pl-11 bg-base-200/30 border-base-200 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/5 transition-all" />
                            </div>
                        </div>

                        <div class="form-control w-full">
                            <label class="label">
                                <span
                                    class="label-text font-bold text-base-content/70">{{ __('Confirm New Password') }}</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-base-content/40">
                                    <span class="icon-[tabler--shield-lock] size-5"></span>
                                </span>
                                <input wire:model="password_confirmation" type="password" required
                                    autocomplete="new-password"
                                    class="input input-bordered w-full pl-11 bg-base-200/30 border-base-200 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/5 transition-all" />
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-6 border-t border-base-200 mt-8">
                            <div class="flex items-center">
                                <x-action-message class="text-success font-bold flex items-center gap-2"
                                    on="password-updated">
                                    <span class="icon-[tabler--check] size-5"></span>
                                    {{ __('Password Updated.') }}
                                </x-action-message>
                            </div>
                            <button type="submit"
                                class="btn btn-primary hover:bg-brand-600 border-none px-8 shadow shadow-brand-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                                {{ __('Update Password') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-settings.layout>
</section>