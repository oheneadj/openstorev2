<div class="max-w-6xl mx-auto space-y-6 px-4 sm:px-0">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Store Team</h1>
            <div class="text-sm opacity-60">Manage your business team members and their roles</div>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search team members..."
                class="input input-bordered input-sm w-full md:max-w-xs" />
        </div>
    </div>

    <!-- Team List -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="hover">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="avatar placeholder">
                                        <div class="bg-neutral text-neutral-content w-8 rounded-full">
                                            <span class="text-xs">{{ substr($user->name, 0, 1) }}</span>
                                        </div>
                                    </div>
                                    <div class="font-bold">{{ $user->name }}</div>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span
                                    class="badge {{ $user->pivot->role === 'owner' ? 'badge-primary' : 'badge-ghost' }} badge-sm uppercase font-bold tracking-wider">
                                    {{ $user->pivot->role ?? 'member' }}
                                </span>
                            </td>
                            <td class="text-sm opacity-60">{{ $user->pivot->created_at->format('M d, Y') }}</td>
                            <td class="text-right">
                                <div class="flex justify-end gap-2">
                                    <button wire:click="editRole({{ $user->id }})" class="btn btn-sm btn-ghost btn-square"
                                        title="Edit Role">
                                        <span class="icon-[tabler--pencil] size-4"></span>
                                    </button>
                                    @if($user->id !== auth()->id())
                                        <button wire:click="confirmRemove({{ $user->id }})"
                                            class="btn btn-sm btn-ghost btn-square text-error" title="Remove from Team">
                                            <span class="icon-[tabler--user-minus] size-4"></span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 opacity-50">No team members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-base-200">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Edit Role Modal -->
    <dialog class="modal {{ $showRoleModal ? 'modal-open' : '' }}">
        <div class="modal-box">
            <h3 class="font-bold text-lg">Edit Team Member Role</h3>
            <p class="py-4">Update the role for <strong>{{ $selectedUser?->name }}</strong> within your business.</p>

            <div class="form-control mb-4">
                <label class="label"><span class="label-text">Select Role</span></label>
                <select wire:model="newRole" class="select select-bordered w-full">
                    <option value="member">Member (Can manage sales/products)</option>
                    <option value="admin">Admin (Can manage settings and team)</option>
                </select>
                @error('newRole') <span class="text-error text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="modal-action">
                <button wire:click="$set('showRoleModal', false)" class="btn">Cancel</button>
                <button wire:click="updateRole" class="btn btn-primary">Update Role</button>
            </div>
        </div>
    </dialog>

    <!-- Remove Modal -->
    <dialog class="modal {{ $showRemoveModal ? 'modal-open' : '' }}">
        <div class="modal-box text-center">
            <div class="flex justify-center mb-4 text-error">
                <span class="icon-[tabler--alert-triangle] size-16"></span>
            </div>
            <h3 class="font-bold text-lg text-error">Remove from Team</h3>
            <p class="py-4">Are you sure you want to remove <strong>{{ $selectedUser?->name }}</strong> from your
                business? They will no longer have access to this store's data.</p>

            <div class="modal-action justify-center">
                <button wire:click="$set('showRemoveModal', false)" class="btn">Cancel</button>
                <button wire:click="removeUser" class="btn btn-error">Remove Member</button>
            </div>
        </div>
    </dialog>
</div>