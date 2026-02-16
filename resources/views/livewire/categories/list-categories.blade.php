<div class="max-w-6xl mx-auto space-y-6 px-4 sm:px-0">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-base-content">Categories</h1>
            <div class="text-sm opacity-60">Manage product categories</div>
        </div>
        <div class="flex gap-2">
            <button wire:click="create" class="btn btn-primary btn-sm sm:btn-md sm:w-auto">
                <span class="icon-[tabler--plus] size-4 sm:size-5"></span>
                Add Category
            </button>
        </div>
    </div>

    <!-- Search Card -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body py-4">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                <div class="relative flex-1 group">
                    <span
                        class="absolute inset-y-0 left-0 pl-3 flex items-center text-base-content/40 group-focus-within:text-primary transition-colors">
                        <span class="icon-[tabler--search] size-5"></span>
                    </span>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search categories..."
                        class="input input-bordered w-full pl-10" />
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead class="bg-base-200">
                        <tr>
                            <th wire:click="sortBy('name')" class="cursor-pointer hover:bg-base-300">
                                <div class="flex items-center gap-1">
                                    Name
                                    @if($sortBy === 'name')
                                        <span
                                            class="icon-[tabler--chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }}] size-4"></span>
                                    @endif
                                </div>
                            </th>
                            <th wire:click="sortBy('slug')" class="cursor-pointer hover:bg-base-300">
                                <div class="flex items-center gap-1">
                                    Slug
                                    @if($sortBy === 'slug')
                                        <span
                                            class="icon-[tabler--chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }}] size-4"></span>
                                    @endif
                                </div>
                            </th>
                            <th>Parent</th>
                            <th>Description</th>
                            <th>Products</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="font-bold">
                                    {{ $category->name }}
                                    @if($category->is_default)
                                        <span class="badge badge-primary badge-xs ml-2">Default</span>
                                    @endif
                                </td>
                                <td>
                                    @if($category->parent)
                                        <span class="badge badge-sm badge-ghost">{{ $category->parent->name }}</span>
                                        <span class="icon-[tabler--arrow-right] size-3 opacity-50 mx-1"></span>
                                    @endif
                                </td>
                                <td class="font-mono text-sm opacity-70">{{ $category->slug }}</td>
                                <td class="text-sm opacity-80 truncate max-w-xs">{{ $category->description ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-soft badge-neutral">{{ $category->products_count ?? 0 }}</span>
                                </td>
                                <td>
                                    <div class="flex gap-2">
                                        <button wire:click="edit('{{ $category->ulid }}')"
                                            class="btn btn-ghost btn-sm text-white hover:bg-primary">
                                            <span class="icon-[tabler--pencil] size-4"></span>
                                        </button>
                                        <button class="btn btn-error btn-sm" @if($category->is_default) disabled @endif
                                            x-data
                                            x-on:click="$dispatch('open-delete-modal', { id: {{ $category->id }}, name: '{{ addslashes($category->name) }}' })">
                                            <span class="icon-[tabler--trash] size-4"></span>
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 opacity-50">
                                    No categories found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    {{ $categories->links() }}

    @if($showModal)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-all duration-300">
            <div class="card bg-base-100 w-full max-w-md shadow-xl overflow-hidden animate-in fade-in zoom-in duration-200">
                <div class="px-6 py-8">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-primary/10 text-primary">
                            <span class="icon-[tabler--{{ $isEditing ? 'pencil' : 'plus' }}] size-7"></span>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-base-content">
                                {{ $isEditing ? 'Edit Category' : 'Add Category' }}
                            </h3>
                            <p class="text-sm opacity-60 mt-0.5">Define your product classification.</p>
                        </div>
                    </div>

                    <form wire:submit="{{ $isEditing ? 'update' : 'store' }}" class="space-y-6">
                        <div class="form-control w-full">
                            <label class="label pb-1.5">
                                <span class="label-text font-bold text-base-content/70">Category Name</span>
                            </label>
                            <input wire:model="name" type="text" placeholder="e.g. Traditional Rings"
                                class="input input-bordered w-full  @error('name') input-error @enderror focus:ring-2 focus:ring-primary/20" />
                            @error('name') <span class="text-error text-xs font-medium mt-1.5 flex items-center gap-1"><span
                            class="icon-[tabler--alert-circle] size-3.5"></span>{{ $message }}</span> @enderror
                        </div>

                        <div class="form-control w-full">
                            <label class="label pb-1.5">
                                <span class="label-text font-bold text-base-content/70">Parent Category (Optional)</span>
                            </label>
                            <select wire:model="parent_id"
                                class="select select-bordered w-full focus:ring-2 focus:ring-primary/20">
                                <option value="">None (Top Level)</option>
                                @foreach($parents as $parent)
                                    <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                                @endforeach
                            </select>
                            @error('parent_id') <span
                                class="text-error text-xs font-medium mt-1.5 flex items-center gap-1"><span
                            class="icon-[tabler--alert-circle] size-3.5"></span>{{ $message }}</span> @enderror
                        </div>

                        <div class="form-control w-full">
                            <label class="label pb-1.5">
                                <span class="label-text font-bold text-base-content/70">Parent Category (Optional)</span>
                            </label>
                            <select wire:model="parent_id"
                                class="select select-bordered w-full focus:ring-2 focus:ring-primary/20">
                                <option value="">None (Top Level)</option>
                                @foreach($parents as $parent)
                                    <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                                @endforeach
                            </select>
                            @error('parent_id') <span
                                class="text-error text-xs font-medium mt-1.5 flex items-center gap-1"><span
                            class="icon-[tabler--alert-circle] size-3.5"></span>{{ $message }}</span> @enderror
                        </div>

                        <div class="form-control w-full">
                            <label class="label pb-1.5">
                                <span class="label-text font-bold text-base-content/70">Description (Optional)</span>
                            </label>
                            <textarea wire:model="description"
                                class="textarea textarea-bordered h-24  focus:ring-2 focus:ring-primary/20 resize-none"
                                placeholder="Describe this category..."></textarea>
                            @error('description') <span
                                class="text-error text-xs font-medium mt-1.5 flex items-center gap-1"><span
                            class="icon-[tabler--alert-circle] size-3.5"></span>{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center gap-3 pt-2">
                            <button type="button" wire:click="$set('showModal', false)"
                                class="flex-1 btn btn-ghost normal-case">Cancel</button>
                            <button type="submit" class="flex-1 btn btn-primary  normal-case shadow-lg shadow-primary/25">
                                {{ $isEditing ? 'Update Changes' : 'Create Category' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Delete Confirmation Modal -->
    <div x-data="{ open: false, id: null, name: '' }"
        x-on:open-delete-modal.window="open = true; id = $event.detail.id; name = $event.detail.name" x-show="open"
        style="display: none;"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity">
        <div class="card bg-base-100 w-full max-w-sm shadow-2xl scale-100 transform transition-transform">
            <div class="card-body text-center">
                <div class="flex justify-center mb-4 text-error">
                    <span class="icon-[tabler--alert-circle] size-16"></span>
                </div>
                <h3 class="text-xl font-bold text-base-content">Delete Category?</h3>
                <p class="py-4 text-base-content/70">
                    Are you sure you want to delete <span class="font-bold text-base-content" x-text="name"></span>?
                    <br><br>
                    <span
                        class="p-3 bg-warning/10 border border-warning/20 rounded-xl text-xs text-warning-content flex items-start gap-2 text-left">
                        <span class="icon-[tabler--info-circle] size-5 shrink-0 mt-0.5"></span>
                        <span>All products currently in this category will be moved to the
                            <strong>Uncategorized</strong> category.</span>
                    </span>
                </p>
                <div class="card-actions justify-center gap-4">
                    <button @click="open = false" class="btn btn-ghost">Cancel</button>
                    <button @click="open = false; $wire.deleteCategory(id)" class="btn btn-error text-white">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>