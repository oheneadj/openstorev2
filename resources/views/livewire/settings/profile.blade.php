<section class="w-full space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
    <x-settings.layout :heading="__('Profile Settings')" :subheading="__('Update your personal information and contact details.')">
        <div class="grid grid-cols-1 gap-8">
            {{-- Profile Information Card --}}
            <div class="card">
                <div class="card-body">
                    <div
                        class="flex flex-col sm:flex-row gap-8 items-start sm:items-center mb-8 pb-8 border-b border-base-200">
                        <div class="flex flex-col items-center gap-4" x-data="{ 
                            init() {
                                const pond = FilePond.create($refs.input, {
                                    server: {
                                        process: (fieldName, file, metadata, load, error, progress, abort, transfer, options) => {
                                            $store.filepondUploads.increment();
                                            @this.upload('photo', file, (result) => {
                                                $store.filepondUploads.decrement();
                                                load(result);
                                            }, (err) => {
                                                $store.filepondUploads.decrement();
                                                error(err);
                                            }, progress)
                                        },
                                        revert: (filename, load) => {
                                            @this.removeUpload('photo', filename, load)
                                        },
                                    },
                                    allowImagePreview: true,
                                    imagePreviewHeight: 170,
                                    imageCropAspectRatio: '1:1',
                                    imageResizeTargetWidth: 200,
                                    imageResizeTargetHeight: 200,
                                    stylePanelLayout: 'compact circle',
                                    styleLoadIndicatorPosition: 'center bottom',
                                    styleButtonRemoveItemPosition: 'center bottom',
                                });
                            }
                        }">
                            <div class="relative group">
                                <template x-if="!$wire.photo">
                                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}"
                                        class="w-24 h-24 rounded-full border-3 border-primary/20 object-cover group-hover:scale-105 transition-transform duration-300">
                                </template>

                                @if (auth()->user()->profile_photo_path)
                                    <button type="button" wire:click="deleteProfilePhoto"
                                        class="absolute -top-2 -right-2 bg-error text-white p-1 rounded-full shadow-lg border-2 border-base-100 hover:scale-110 transition-transform z-10"
                                        title="{{ __('Remove photo') }}">
                                        <span class="icon-[tabler--x] size-4"></span>
                                    </button>
                                @endif

                                <div class="absolute -bottom-2 -right-2 bg-base-100 p-1.5 rounded-lg shadow-lg border border-base-200 cursor-pointer hover:bg-base-200 transition-colors"
                                    @click="$refs.input.click()">
                                    <span class="icon-[tabler--camera] size-5 text-brand-500"></span>
                                </div>
                            </div>

                            <div class="hidden">
                                <input type="file" x-ref="input">
                            </div>

                            @error('photo')
                                <span class="text-error text-xs font-bold">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-base-content">{{ auth()->user()->name }}</h4>
                            <p class="text-base-content/60">{{ auth()->user()->email }}</p>
                            <div class="mt-3 flex gap-2">
                                <span
                                    class="badge badge-primary badge-sm bg-brand-500/10 text-brand-500 border-none font-medium px-3 py-3">
                                    {{ auth()->user()->getRoleNames()->first() ?? 'User' }}
                                </span>
                                <span class="badge badge-ghost badge-sm font-medium px-3 py-3">
                                    {{ __('Active') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <form wire:submit="updateProfileInformation" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-control w-full">
                                <label class="label">
                                    <span class="label-text font-bold text-base-content/70">{{ __('Full Name') }}</span>
                                </label>
                                <div class="relative">
                                    <span
                                        class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-base-content/40">
                                        <span class="icon-[tabler--user] size-5"></span>
                                    </span>
                                    <input wire:model="name" type="text" required autofocus autocomplete="name"
                                        class="input input-bordered w-full pl-11 bg-base-200/30 border-base-200 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/5 transition-all" />
                                </div>
                            </div>

                            <div class="form-control w-full">
                                <label class="label">
                                    <span
                                        class="label-text font-bold text-base-content/70">{{ __('Email Address') }}</span>
                                </label>
                                <div class="relative">
                                    <span
                                        class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-base-content/40">
                                        <span class="icon-[tabler--mail] size-5"></span>
                                    </span>
                                    <input wire:model="email" type="email" required autocomplete="email"
                                        class="input input-bordered w-full pl-11 bg-base-200/30 border-base-200 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/5 transition-all" />
                                </div>

                                @if ($this->hasUnverifiedEmail)
                                    <div class="mt-3 p-3 rounded-xl bg-warning/10 border border-warning/20">
                                        <p class="text-sm text-warning-content font-medium flex items-center gap-2">
                                            <span class="icon-[tabler--alert-circle] size-5"></span>
                                            {{ __('Your email address is unverified.') }}
                                            <button class="link link-warning font-bold no-underline hover:underline"
                                                wire:click.prevent="resendVerificationNotification">
                                                {{ __('Resend Email') }}
                                            </button>
                                        </p>

                                        @if (session('status') === 'verification-link-sent')
                                            <p class="mt-2 text-xs font-bold text-success animate-bounce">
                                                {{ __('A new verification link has been sent!') }}
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-6 border-t border-base-200">
                            <div class="flex items-center">
                                <x-action-message class="text-success font-bold flex items-center gap-2"
                                    on="profile-updated">
                                    <span class="icon-[tabler--check] size-5"></span>
                                    {{ __('Changes Saved.') }}
                                </x-action-message>
                            </div>
                            <button type="submit"
                                class="btn btn-primary hover:bg-brand-600 border-none px-8 shadow shadow-brand-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]"
                                x-data x-bind:disabled="$store.filepondUploads.isUploading">
                                <span class="loading loading-spinner loading-xs mr-2"
                                    x-show="$store.filepondUploads.isUploading"></span>
                                {{ __('Update Profile') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Danger Zone Card --}}
            @if ($this->showDeleteUser)
                <div class="bg-error/5 rounded-3xl border border-error/10 overflow-hidden">
                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 rounded-lg bg-error/10 text-error">
                                <span class="icon-[tabler--trash] size-6"></span>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-error">{{ __('Danger Zone') }}</h4>
                                <p class="text-sm text-error/60">
                                    {{ __('Permanently delete your account and all associated data.') }}
                                </p>
                            </div>
                        </div>
                        <livewire:settings.delete-user-form />
                    </div>
                </div>
            @endif
        </div>
    </x-settings.layout>
</section>