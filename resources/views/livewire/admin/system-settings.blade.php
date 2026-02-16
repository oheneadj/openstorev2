<div class="space-y-6 max-w-7xl mx-auto px-4 sm:px-0">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">System Settings</h1>
            <p class="text-sm opacity-60 mt-1">Manage global platform configurations and feature toggles.</p>
        </div>
        <div class="flex items-center gap-3">
            <button wire:click="save" class="btn btn-primary shadow-lg shadow-brand-500/20 px-8 font-black">
                <span wire:loading.remove wire:target="save" class="flex items-center gap-2">
                    <span class="icon-[tabler--device-floppy] size-5"></span>
                    Save Changes
                </span>
                <span wire:loading wire:target="save" class="loading loading-spinner loading-xs"></span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column: General & Security --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Platform Control Group --}}
            <div class="card bg-base-100 shadow-sm border border-base-200 overflow-hidden">
                <div class="card-body">
                    <h3 class="card-title text-base flex items-center gap-2">
                        <span class="icon-[tabler--settings-automation] size-5 text-primary"></span>
                        General Controls
                    </h3>
                    <div class="divide-y divide-base-200">
                        {{-- Registration Toggle --}}
                        <div class="p-6 flex items-center justify-between hover:bg-base-50 transition-colors">
                            <div class="flex-1 pr-4">
                                <h4 class="font-bold text-base-content">User Registration</h4>
                                <p class="text-xs text-base-content/60 mt-0.5">Allow new people to register an account
                                    on the platform.</p>
                            </div>
                            <input type="checkbox" wire:model="registration_enabled"
                                class="toggle toggle-primary toggle-lg" />
                        </div>

                        {{-- Maintenance Mode Toggle --}}
                        <div class="p-6 flex items-center justify-between hover:bg-base-50 transition-colors">
                            <div class="flex-1 pr-4">
                                <h4 class="font-bold text-base-content">Maintenance Mode</h4>
                                <p class="text-xs text-base-content/60 mt-0.5">Disable access to the entire platform for
                                    maintenance.</p>
                            </div>
                            <input type="checkbox" wire:model="maintenance_mode"
                                class="toggle toggle-error toggle-lg" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Security Group --}}
            <div class="card bg-base-100 shadow-sm border border-base-200 overflow-hidden">
                <div class="card-body">
                    <h3 class="card-title text-base flex items-center gap-2">
                        <span class="icon-[tabler--shield-lock] size-5 text-purple-600"></span>
                        Security & Compliance
                    </h3>
                    <div class="divide-y divide-base-200">
                        {{-- Phone Verification Toggle --}}
                        <div class="p-6 flex items-center justify-between hover:bg-base-50 transition-colors">
                            <div class="flex-1 pr-4">
                                <h4 class="font-bold text-base-content">Force Phone Verification</h4>
                                <p class="text-xs text-base-content/60 mt-0.5">Merchants must verify their phone number
                                    before creating a business.</p>
                            </div>
                            <input type="checkbox" wire:model="phone_verification_required"
                                class="toggle toggle-secondary toggle-lg" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Finance & Info --}}
        <div class="space-y-6">
            {{-- Financial Settings --}}
            <div class="card bg-base-100 shadow-sm border border-base-200 overflow-hidden">
                <div class="card-body">
                    <h3 class="card-title text-base flex items-center gap-2">
                        <span class="icon-[tabler--coin] size-5 text-emerald-600"></span>
                        Financials
                    </h3>
                    <div class="form-control w-full">
                        <label class="label">
                            <span class="label-text font-bold">Default Platform Tax Rate (%)</span>
                        </label>
                        <div class="relative">
                            <input type="number" step="0.01" wire:model="global_tax_rate"
                                class="input input-bordered w-full pr-12 focus:border-emerald-500" placeholder="0.00" />
                            <div
                                class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none font-bold text-base-content/40">
                                %
                            </div>
                        </div>
                        <label class="label">
                            <span class="label-text-alt text-base-content/50">This applies as the default if a business
                                hasn't set their own.</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Help Card --}}
            <div class="card bg-brand-950 p-6 text-white relative overflow-hidden shadow-2xl">
                <span
                    class="icon-[tabler--info-circle] absolute -top-4 -right-4 size-32 text-white/5 -rotate-12"></span>
                <h3 class="text-xl font-black mb-2">Need Help?</h3>
                <p class="text-sm text-brand-200/80 leading-relaxed mb-6">
                    Global settings apply across all businesses. Changing these can impact thousands of users instantly.
                </p>
                <div class="flex items-center gap-2 text-xs font-black uppercase tracking-widest text-brand-400">
                    <span class="icon-[tabler--alert-triangle] size-4"></span>
                    Use with caution
                </div>
            </div>
        </div>
    </div>
</div>