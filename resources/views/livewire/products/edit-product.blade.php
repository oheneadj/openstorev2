<div class="max-w-3xl mx-auto px-4 sm:px-0">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-base-content leading-tight">Edit Product:
                {{ $product->name }}
            </h1>
            <p class="text-base-content/60 mt-1 text-sm sm:text-base">Update your product details and inventory.</p>
        </div>
        <div>
            <a href="{{ route('products.index', ['tenant' => auth()->user()->currentBusiness->slug]) }}"
                class="btn btn-ghost btn-sm sm:btn-md">Cancel</a>
        </div>
    </div>

    <form wire:submit="save" class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-4 sm:p-8 gap-6 sm:gap-8">

            {{-- Basic Info Section --}}
            <section>
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z"
                                clip-rule="evenodd" />
                        </svg>
                    </span>
                    Basic Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Name --}}
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Product Name</span></label>
                        <input wire:model="name" type="text"
                            class="input input-bordered @error('name') input-error @enderror" />
                        @error('name') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- SKU --}}
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">SKU</span></label>
                        <div class="join w-full">
                            <input wire:model="sku" type="text" placeholder="Auto-generated"
                                class="input readonly input-bordered join-item w-full @error('sku') input-error @enderror"
                                readonly />
                            <button type="button" wire:click="generateSku" class="btn btn-primary join-item"
                                title="Regenerate SKU">
                                <span class="icon-[tabler--refresh] size-5"></span>
                            </button>
                        </div>
                        <label class="label"><span class="label-text-alt text-base-content/60">Auto-generated based on
                                Type and Material</span></label>
                        @error('sku') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-medium">Description</span></label>
                        <textarea wire:model="description" class="textarea textarea-bordered h-32 text-base"
                            placeholder="Detailed product description..."></textarea>
                        @error('description') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>

            <div class="divider my-0"></div>

            {{-- Specifications Section --}}
            <section>
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-secondary/10 text-secondary flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                            <path fill-rule="evenodd"
                                d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z"
                                clip-rule="evenodd" />
                        </svg>
                    </span>
                    Specifications
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Category Select --}}
                    <div class="form-control">
                        <label class="label"><span class="label-text">Category</span></label>
                        <select wire:model.live="category_id" class="select select-bordered w-full">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Material Enum --}}
                    <div class="form-control">
                        <label class="label"><span class="label-text">Material</span></label>
                        <select wire:model.live="material" class="select select-bordered w-full">
                            <option value="">None / Mixed</option>
                            @foreach(\App\Enums\ProductMaterial::cases() as $material)
                                <option value="{{ $material->value }}">{{ $material->label() }}</option>
                            @endforeach
                        </select>
                        @error('material') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>

            <div class="divider my-0"></div>

            {{-- Attributes Section --}}
            <section>
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-info/10 text-info flex items-center justify-center">
                        <span class="icon-[tabler--list-details] size-5"></span>
                    </span>
                    Product Attributes
                </h3>
                <div class="space-y-3">
                    @foreach($productAttributes as $index => $attribute)
                        <div class="flex items-end gap-3 animate-in fade-in slide-in-from-top-2 duration-300">
                            <div class="form-control flex-1">
                                <label class="label py-1"><span
                                        class="label-text font-medium text-xs uppercase tracking-wider opacity-70">Name</span></label>
                                <input wire:model="productAttributes.{{ $index }}.key" type="text" placeholder="e.g. Color"
                                    class="input input-bordered input-sm w-full" />
                            </div>
                            <div class="form-control flex-1">
                                <label class="label py-1"><span
                                        class="label-text font-medium text-xs uppercase tracking-wider opacity-70">Value</span></label>
                                <input wire:model="productAttributes.{{ $index }}.value" type="text" placeholder="e.g. Red"
                                    class="input input-bordered input-sm w-full" />
                            </div>
                            <button type="button" wire:click="removeProductAttribute({{ $index }})"
                                class="btn btn-ghost btn-sm text-error hover:bg-error/10" {{ count($productAttributes) <= 1 ? 'disabled' : '' }}>
                                <span class="icon-[tabler--trash] size-4"></span>
                            </button>
                        </div>
                    @endforeach

                    <button type="button" wire:click="addProductAttribute"
                        class="btn btn-ghost btn-sm gap-2 text-primary hover:bg-primary/10 mt-2">
                        <span class="icon-[tabler--plus] size-4"></span>
                        Add Attribute
                    </button>
                </div>
            </section>

            <div class="divider my-0"></div>

            {{-- Pricing & Inventory Section --}}
            <section>
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-accent/10 text-accent flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                            <path
                                d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                    </span>
                    Pricing & Inventory
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Cost Price --}}
                    <div class="form-control">
                        <label class="label"><span class="label-text">Cost Price</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 opacity-50">₵</span>
                            <input wire:model="cost_price" type="number" step="0.01"
                                class="input input-bordered w-full pl-7 @error('cost_price') input-error @enderror" />
                        </div>
                        @error('cost_price') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Selling Price --}}
                    <div class="form-control">
                        <label class="label"><span class="label-text">Selling Price</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 opacity-50">₵</span>
                            <input wire:model="selling_price" type="number" step="0.01"
                                class="input input-bordered w-full pl-7 @error('selling_price') input-error @enderror" />
                        </div>
                        @error('selling_price') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Stock --}}
                    <div class="form-control">
                        <label class="label"><span class="label-text">Quantity In Stock</span></label>
                        <input wire:model="quantity_in_stock" type="number"
                            class="input input-bordered w-full @error('quantity_in_stock') input-error @enderror" />
                        @error('quantity_in_stock') <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </section>

            <div class="divider my-0"></div>

            {{-- Media Section --}}
            <section>
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-neutral/10 text-neutral flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                            <path fill-rule="evenodd"
                                d="M1 5.25A2.25 2.25 0 013.25 3h13.5A2.25 2.25 0 0119 5.25v9.5A2.25 2.25 0 0116.75 17H3.25A2.25 2.25 0 011 14.75v-9.5zm1.5 5.81v3.69c0 .414.336.75.75.75h13.5a.75.75 0 00.75-.75v-2.69l-2.22-2.219a.75.75 0 00-1.06 0l-1.91 1.909.47.47a.75.75 0 11-1.06 1.06L6 8.06l-3.5 3z"
                                clip-rule="evenodd" />
                        </svg>
                    </span>
                    Product Media
                </h3>
                <div class="grid grid-cols-1 gap-8 items-start">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium text-base-content/70">Upload New
                                Photo</span></label>
                        <x-filepond wire:model="photo" />
                        @if ($photo)
                            <div class="mt-4 p-4 border border-primary/20 rounded-xl bg-primary/5">
                                <p class="text-xs font-bold text-primary uppercase tracking-wider mb-2">New Photo Preview
                                </p>
                                <img src="{{ $photo->temporaryUrl() }}"
                                    class="w-full aspect-square object-cover rounded-lg shadow-md" />
                            </div>
                        @endif
                        @error('photo') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    @if ($existingPhoto)
                        <div class="form-control">
                            <label class="label"><span class="label-text font-medium text-base-content/70">Current Product
                                    Photo</span></label>
                            <div class="p-4 border border-base-200 rounded-xl bg-base-100 flex items-center justify-center">
                                <img src="{{ Storage::url($existingPhoto) }}"
                                    class="w-full aspect-square object-cover rounded-lg shadow-sm" />
                            </div>
                            <p class="text-xs text-center mt-2 opacity-50 italic text-base-content">This photo will be
                                replaced if you upload a new one.</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </form>

    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-8">
        <div>
            <button type="button" x-data @click="$dispatch('open-delete-modal')"
                class="btn btn-error btn-sm sm:btn-md text-white ">
                <span class="icon-[tabler--trash] size-5 mr-1"></span>
                {{ __('Delete Product') }}
            </button>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('products.index', ['tenant' => auth()->user()->currentBusiness->slug]) }}"
                class="btn btn-ghost btn-sm sm:btn-md">Cancel</a>
            <button type="button" wire:click="save" class="btn btn-primary btn-sm sm:btn-md" x-data
                x-bind:disabled="$store.filepondUploads.isUploading">
                <span class="icon-[tabler--check] size-5 mr-1" x-show="!$store.filepondUploads.isUploading"></span>
                <span class="loading loading-spinner loading-xs mr-1"
                    x-show="$store.filepondUploads.isUploading"></span>
                {{ __('Update Product') }}
            </button>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div x-data="{ open: false }" x-on:open-delete-modal.window="open = true" x-show="open" x-cloak
        style="display: none;"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm transition-opacity"
        @keydown.escape.window="open = false">
        <div class="card bg-base-100 w-full max-w-sm shadow-2xl scale-100 transform transition-transform"
            @click.away="open = false" x-show="open" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95">
            <div class="card-body text-center p-8">
                <div class="flex justify-center mb-6">
                    <div class="p-4 rounded-full bg-error/10 text-error animate-bounce">
                        <span class="icon-[tabler--alert-circle] size-12"></span>
                    </div>
                </div>
                <h3 class="text-2xl font-bold text-base-content">{{ __('Are you sure?') }}</h3>
                <p class="py-4 text-base-content/60">
                    {{ __('You are about to delete') }} <span
                        class="font-bold text-base-content italic">{{ $product->name }}</span>.
                    {{ __('This action is permanent and cannot be reversed.') }}
                </p>
                <div class="card-actions flex-col gap-3 mt-4">
                    <button @click="$wire.deleteProduct()"
                        class="btn btn-error w-full text-white shadow-lg shadow-error/20">
                        {{ __('Yes, Delete Product') }}
                    </button>
                    <button @click="open = false" class="btn btn-ghost w-full">
                        {{ __('Cancel') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>