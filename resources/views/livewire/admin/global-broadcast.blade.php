<div class="space-y-6 max-w-6xl mx-auto px-4 sm:px-0" x-data="{ openModal: @entangle('showCreateModal') }">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Global Broadcasts</h1>
            <p class="text-sm opacity-60 mt-1">Send platform-wide announcements to all active business owners.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="openModal = true" class="btn btn-primary shadow-lg shadow-brand-500/20 px-6 font-black">
                <span class="icon-[tabler--plus] size-5"></span>
                New Broadcast
            </button>
        </div>
    </div>

    {{-- Broadcast List --}}
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th class="font-bold">Status</th>
                            <th class="font-bold">Details</th>
                            <th class="font-bold">Type</th>
                            <th class="font-bold">Expires</th>
                            <th class="text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-base-200">
                        @forelse($broadcasts as $broadcast)
                            <tr wire:key="broadcast-{{ $broadcast->id }}" class="hover:bg-base-50 transition-colors">
                                <td>
                                    <button wire:click="toggleActive({{ $broadcast->id }})" class="flex items-center gap-2">
                                        @if($broadcast->is_active && (!$broadcast->expires_at || $broadcast->expires_at->isFuture()))
                                            <span class="badge badge-success badge-sm badge-soft font-bold">LIVE</span>
                                        @else
                                            <span class="badge badge-base-300 badge-sm badge-soft font-bold">INACTIVE</span>
                                        @endif
                                    </button>
                                </td>
                                <td>
                                    <div class="flex flex-col max-w-md">
                                        <span class="font-bold text-base-content">{{ $broadcast->title }}</span>
                                        <span class="text-xs text-base-content/60 truncate">{{ $broadcast->content }}</span>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $typeStyles = [
                                            'info' => 'bg-blue-100 text-blue-700',
                                            'warning' => 'bg-amber-100 text-amber-700',
                                            'error' => 'bg-red-100 text-red-700',
                                            'success' => 'bg-emerald-100 text-emerald-700'
                                        ];
                                    @endphp
                                    <span class="px-2 py-1 rounded text-[10px] font-black uppercase tracking-tighter {{ $typeStyles[$broadcast->type] ?? $typeStyles['info'] }}">
                                        {{ $broadcast->type }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-xs font-medium text-base-content/70">
                                        {{ $broadcast->expires_at ? $broadcast->expires_at->format('M d, Y') : 'Never' }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button wire:click="edit({{ $broadcast->id }})" class="btn btn-sm btn-square btn-primary text-white hover:bg-ghost" title="Edit">
                                            <span class="icon-[tabler--pencil] size-4"></span>
                                        </button>
                                        <button wire:click="confirmDelete({{ $broadcast->id }})" class="btn btn-sm btn-square btn-error text-white hover:bg-error" title="Delete">
                                            <span class="icon-[tabler--trash] size-4"></span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="w-16 h-16 rounded-full bg-base-200 flex items-center justify-center text-base-content/20">
                                            <span class="icon-[tabler--megaphone-off] size-10"></span>
                                        </div>
                                        <p class="text-base-content/50 font-medium">No broadcasts found. Create your first one!</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($broadcasts->hasPages())
                <div class="p-4 border-t border-base-200">
                    {{ $broadcasts->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Create/Edit Modal --}}
    <div x-show="openModal"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6" x-cloak>
        <div x-show="openModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-brand-950/60 backdrop-blur-sm" @click="openModal = false; $wire.cancelEdit()"></div>

        <div x-show="openModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative w-full max-w-lg overflow-hidden bg-base-100 shadow-xl rounded-2xl transform transition-all">
            <div class="px-6 py-8">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight mb-6">{{ $isEditing ? 'Edit Broadcast' : 'Create New Broadcast' }}</h2>
                
                <form wire:submit="{{ $isEditing ? 'update' : 'create' }}" class="space-y-4">
                    {{-- Title --}}
                    <div class="form-control w-full">
                        <label class="label">
                            <span class="label-text font-bold text-gray-700">Announcement Title</span>
                        </label>
                        <input type="text" wire:model="title" class="input input-bordered w-full rounded-xl focus:border-primary bg-gray-50" placeholder="e.g., Scheduled Maintenance" />
                        @error('title') <span class="text-xs text-error mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Type --}}
                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-bold text-gray-700">Alert Level</span>
                            </label>
                            <select wire:model="type" class="select select-bordered w-full rounded-xl focus:border-primary bg-gray-50">
                                <option value="info">Info (Blue)</option>
                                <option value="warning">Warning (Yellow)</option>
                                <option value="error">Critical (Red)</option>
                                <option value="success">Success (Green)</option>
                            </select>
                            @error('type') <span class="text-xs text-error mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- Expiry --}}
                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-bold text-gray-700">Expiration (Optional)</span>
                            </label>
                            <input type="datetime-local" wire:model="expires_at" class="input input-bordered w-full rounded-xl focus:border-primary bg-gray-50" />
                            @error('expires_at') <span class="text-xs text-error mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="form-control w-full">
                        <label class="label">
                            <span class="label-text font-bold text-gray-700">Message Content</span>
                        </label>
                        <textarea wire:model="content" class="textarea textarea-bordered w-full h-32 rounded-xl focus:border-primary bg-gray-50" placeholder="Enter your message to all business owners..."></textarea>
                        @error('content') <span class="text-xs text-error mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-3 mt-8">
                        <button type="button" @click="openModal = false; $wire.cancelEdit()" class="btn btn-ghost">Cancel</button>
                        <button type="submit" class="btn btn-primary px-8 font-black shadow-lg shadow-brand-500/20">
                            <span wire:loading.remove wire:target="{{ $isEditing ? 'update' : 'create' }}">{{ $isEditing ? 'Update Broadcast' : 'Post Broadcast' }}</span>
                            <span wire:loading wire:target="{{ $isEditing ? 'update' : 'create' }}" class="loading loading-spinner loading-xs"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div x-data="{ openDelete: @entangle('showDeleteModal') }" x-show="openDelete"
        class="fixed inset-0 z-[110] flex items-center justify-center p-4 sm:p-6" x-cloak>
        <div x-show="openDelete" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-brand-950/60 backdrop-blur-sm" @click="openDelete = false"></div>

        <div x-show="openDelete" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative w-full max-w-sm overflow-hidden bg-base-100 shadow-2xl rounded-2xl transform transition-all">
            <div class="p-6 text-center">
                <div class="w-16 h-16 rounded-full bg-error/10 text-error flex items-center justify-center mx-auto mb-4">
                    <span class="icon-[tabler--alert-triangle] size-8"></span>
                </div>
                <h3 class="text-lg font-black text-gray-900 mb-2">Delete Broadcast?</h3>
                <p class="text-sm text-base-content/60 mb-6">Are you sure you want to delete this broadcast? This action cannot be undone.</p>
                <div class="flex gap-3 justify-center">
                    <button @click="openDelete = false" class="btn btn-ghost">Cancel</button>
                    <button wire:click="deleteBroadcast" class="btn btn-error text-white shadow-lg shadow-error/20">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>
