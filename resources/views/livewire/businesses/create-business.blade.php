<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Create New Business</h1>
            <div class="text-sm opacity-60">Set up a new store or business entity</div>
        </div>
        @if(auth()->user()->currentBusiness)
            <a href="{{ route('dashboard', ['tenant' => auth()->user()->currentBusiness->slug]) }}"
                class="btn btn-ghost">Cancel</a>
        @else
            <a href="{{ url('/') }}" class="btn btn-ghost">Cancel</a>
        @endif
    </div>

    <div class="card bg-base-100 border border-base-200">
        <form wire:submit="save" class="card-body">
            <!-- Business Name -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-bold">Business Name</span>
                </label>
                <input wire:model.live.debounce.500ms="name" type="text" placeholder="e.g. My Jewelry Store"
                    class="input input-bordered w-full @error('name') input-error @enderror" />
                @error('name') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Slug (Auto-generated) -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-bold">Store Link (Slug)</span>
                </label>
                <div class="join">
                    <span class="btn btn-disabled join-item lowercase">/</span>
                    <input wire:model="slug" type="text" placeholder="my-jewelry-store"
                        class="input input-bordered join-item w-full @error('slug') input-error @enderror" />
                </div>
                <div class="label">
                    <span class="label-text-alt opacity-60">This will be used in your store's URL.</span>
                </div>
                @error('slug') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Phone Number -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-bold">Phone Number</span>
                </label>
                <input wire:model="phone_number" type="tel" placeholder="e.g. +233 55 123 4567"
                    class="input input-bordered w-full @error('phone_number') input-error @enderror" />
                @error('phone_number') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Address -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-bold">Address / Location</span>
                </label>
                <textarea wire:model="address"
                    class="textarea textarea-bordered h-24 @error('address') textarea-error @enderror"
                    placeholder="Physical address or location description"></textarea>
                @error('address') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="card-actions justify-end mt-6">
                <button type="submit" class="btn btn-primary">
                    <span wire:loading.remove>Create Business</span>
                    <span wire:loading class="loading loading-spinner loading-sm"></span>
                </button>
            </div>
        </form>
    </div>
</div>