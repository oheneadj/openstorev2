<section class="space-y-6">
    <div x-data="{ modalOpen: false }">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="max-w-xl">
                <p class="text-sm text-base-content/60 leading-relaxed font-medium">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
                </p>
            </div>
            <button
                class="btn btn-error btn-ghost hover:bg-error hover:text-white border-error/20 rounded-xl px-6 transition-all"
                @click="modalOpen = true">
                {{ __('Delete account') }}
            </button>
        </div>

        {{-- Modal --}}
        <div x-show="modalOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-6"
            role="dialog" aria-modal="true" style="display: none;">

            <!-- Backdrop -->
            <div class="fixed inset-0 bg-base-900/60 backdrop-blur-sm transition-opacity" @click="modalOpen = false">
            </div>

            <!-- Modal Panel -->
            <div x-show="modalOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                class="relative transform overflow-hidden rounded-3xl bg-base-100 text-left shadow-2xl transition-all sm:w-full sm:max-w-lg border border-base-200">

                <div class="p-8">
                    <form method="POST" wire:submit="deleteUser">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="p-3 rounded-2xl bg-error/10 text-error">
                                <span class="icon-[tabler--alert-triangle] size-8"></span>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-2xl text-base-content leading-tight">
                                    {{ __('Delete Account?') }}
                                </h3>
                                <p class="text-sm text-base-content/60 font-medium">
                                    {{ __('This action is irreversible.') }}
                                </p>
                            </div>
                        </div>

                        <p class="mb-8 text-base text-base-content/70 leading-relaxed">
                            {{ __('Please enter your password to confirm you would like to permanently delete your account.') }}
                        </p>

                        <div class="form-control w-full space-y-2">
                            <label class="label">
                                <span class="label-text font-bold text-base-content/70">{{ __('Password') }}</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-base-content/40">
                                    <span class="icon-[tabler--lock] size-5"></span>
                                </span>
                                <input wire:model="password" type="password"
                                    class="input input-bordered w-full pl-11 bg-base-200/30 border-base-200 focus:border-error focus:ring-4 focus:ring-error/5 transition-all"
                                    placeholder="••••••••" />
                            </div>
                        </div>

                        <div class="mt-10 flex flex-col-reverse sm:flex-row justify-end gap-3">
                            <button type="button" class="btn btn-ghost rounded-xl px-8 font-bold"
                                @click="modalOpen = false">
                                {{ __('Cancel') }}
                            </button>
                            <button type="submit"
                                class="btn btn-error bg-error hover:bg-error-600 border-none px-8 rounded-xl shadow-lg shadow-error/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                                {{ __('Confirm Deletion') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>