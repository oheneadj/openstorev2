<div>
    <div class="max-w-6xl mx-auto space-y-6 px-4 sm:px-0">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">System Users</h1>
                <div class="text-sm opacity-60">Global overview of all registered users</div>
            </div>
            <div
                class="flex bg-base-100 border border-base-200 rounded p-2 flex-col sm:flex-row items-stretch sm:items-center gap-4">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search users..."
                    class="input input-bordered w-full md:max-w-xs" />
            </div>
        </div>

        <!-- User List -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="cursor-pointer" wire:click="sortBy('name')">
                                <div class="flex items-center gap-1">
                                    User
                                    @if($sortBy === 'name')
                                        <span
                                            class="icon-[tabler--chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }}] size-4"></span>
                                    @endif
                                </div>
                            </th>
                            <th>Email</th>
                            <th>Businesses</th>
                            <th>Status</th>
                            <th class="cursor-pointer" wire:click="sortBy('created_at')">
                                <div class="flex items-center gap-1">
                                    Joined
                                    @if($sortBy === 'created_at')
                                        <span
                                            class="icon-[tabler--chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }}] size-4"></span>
                                    @endif
                                </div>
                            </th>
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
                                    <div class="badge badge-outline badge-sm">{{ $user->businesses_count }}</div>
                                </td>
                                <td>
                                    @if($user->is_suspended)
                                        <span class="badge badge-error badge-sm gap-1">
                                            <span class="icon-[tabler--ban] size-3"></span>
                                            Suspended
                                        </span>
                                    @else
                                        <span class="badge badge-success badge-sm gap-1">
                                            <span class="icon-[tabler--check] size-3"></span>
                                            Active
                                        </span>
                                    @endif
                                </td>
                                <td class="text-sm opacity-60">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.users.show', ['user' => $user]) }}"
                                            class="btn btn-sm btn-primary btn-square text-white" title="View Details">
                                            <span class="icon-[tabler--eye] size-4"></span>
                                        </a>
                                        <button wire:click="confirmInvite({{ $user->id }})"
                                            class="btn btn-sm btn-secondary btn-square text-white"
                                            title="Invite to Business">
                                            <span class="icon-[tabler--user-plus] size-4"></span>
                                        </button>
                                        @if(!$user->hasRole('super_admin'))
                                            <button wire:click="impersonate({{ $user->id }})"
                                                class="btn btn-sm btn-warning btn-square text-white" title="Impersonate">
                                                <span class="icon-[tabler--shield] size-4"></span>
                                            </button>
                                            @if($user->is_suspended)
                                                <button wire:click="confirmUnsuspend({{ $user->id }})"
                                                    class="btn btn-sm btn-success btn-square text-white" title="Unsuspend">

                                                    <span class="icon-[tabler--lock-open] size-4"></span>
                                                </button>
                                            @else
                                                <button wire:click="confirmSuspend({{ $user->id }})"
                                                    class="btn btn-sm btn-error btn-square text-white" title="Suspend Globally">
                                                    <span class="icon-[tabler--ban] size-4"></span>
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 opacity-50">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-base-200">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div id="user-modals">
        <!-- Suspend Modal -->
        @if($showSuspendModal)
            <div
                class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-brand-950/60 backdrop-blur-sm transition-opacity">
                <div
                    class="modal-box w-full max-w-lg bg-base-100 shadow-xl rounded p-0 overflow-hidden transform transition-all">
                    <!-- Modal Header -->
                    <div class="bg-base-200 p-4 border-b border-base-100 flex justify-between items-center">
                        <h3 class="font-bold text-lg text-error flex items-center gap-2">
                            <span class="icon-[tabler--ban] size-5"></span>
                            Global Suspension
                        </h3>
                        <button wire:click="$set('showSuspendModal', false)"
                            class="btn btn-sm btn-circle btn-ghost">✕</button>
                    </div>

                    <div class="p-6 space-y-4">
                        <p class="font-normal text-base-content/80">You are about to suspend
                            <strong>{{ $selectedUser?->name }}</strong> across the entire platform. They will be notified
                            and
                            blocked from all businesses.
                        </p>

                        <div class="space-y-4">
                            <div class="form-control">
                                <label class="label"><span
                                        class="label-text font-bold text-base-content">{{ __('Reason for Suspension') }}</span></label>
                                <textarea wire:model="suspensionReason"
                                    class="textarea textarea-bordered h-24 focus:textarea-primary"
                                    placeholder="Provide a reason for the user..."></textarea>
                                @error('suspensionReason') <span class="text-error text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-control">
                                <label class="label"><span
                                        class="label-text font-bold text-base-content">{{ __('Confirm Administrator Password') }}</span></label>
                                <input type="password" wire:model="confirmPassword"
                                    class="input input-bordered w-full focus:input-primary"
                                    placeholder="Enter your password to confirm" />
                                @error('confirmPassword') <span class="text-error text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="bg-base-200/50 p-4 border-t border-base-200 flex justify-end gap-2">
                        <button wire:click="$set('showSuspendModal', false)" class="btn btn-ghost">Cancel</button>
                        <button wire:click="suspendUser" class="btn btn-error shadow-lg shadow-error/20 px-6">
                            Suspend User
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Unsuspend Modal -->
        @if($showUnsuspendModal)
            <div
                class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-brand-950/60 backdrop-blur-sm transition-opacity">
                <div
                    class="modal-box w-full max-w-lg bg-base-100 shadow-xl rounded p-0 overflow-hidden transform transition-all">
                    <!-- Modal Header -->
                    <div class="bg-base-200 p-4 border-b border-base-100 flex justify-between items-center">
                        <h3 class="font-bold text-lg text-success flex items-center gap-2">
                            <span class="icon-[tabler--lock-open] size-5"></span>
                            Account Reactivation
                        </h3>
                        <button wire:click="$set('showUnsuspendModal', false)"
                            class="btn btn-sm btn-circle btn-ghost">✕</button>
                    </div>

                    <div class="p-6 space-y-4">
                        <p class="font-normal text-base-content/80">Restore platform access for
                            <strong>{{ $selectedUser?->name }}</strong>?
                        </p>

                        @if($selectedUser?->suspension_reason)
                            <div class="alert alert-warning text-xs rounded-lg p-3 bg-warning/10 border-warning/20">
                                <span class="icon-[tabler--info-circle] size-4"></span>
                                <span><span class="font-bold">Last Suspension Reason:</span>
                                    {{ $selectedUser->suspension_reason }}</span>
                            </div>
                        @endif

                        <div class="form-control">
                            <label class="label"><span
                                    class="label-text font-bold text-base-content">{{ __('Confirm Administrator Password') }}</span></label>
                            <input type="password" wire:model="confirmPassword"
                                class="input input-bordered w-full focus:input-primary"
                                placeholder="Enter your password to confirm" />
                            @error('confirmPassword') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="bg-base-200/50 p-4 border-t border-base-200 flex justify-end gap-2">
                        <button wire:click="$set('showUnsuspendModal', false)" class="btn btn-ghost">Cancel</button>
                        <button wire:click="unsuspendUser"
                            class="btn btn-success text-white shadow-lg shadow-success/20 px-6">
                            Reactivate Account
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Invite Modal -->
        @if($showInviteModal)
            <div
                class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-brand-950/60 backdrop-blur-sm transition-opacity">
                <div
                    class="modal-box w-full max-w-lg bg-base-100 shadow-xl rounded p-0 overflow-hidden transform transition-all">
                    <!-- Modal Header -->
                    <div class="bg-base-200 p-4 border-b border-base-100 flex justify-between items-center">
                        <h3 class="font-bold text-lg flex items-center gap-2 text-base-content">
                            <span class="icon-[tabler--user-plus] size-5 text-primary"></span>
                            Invite User to Business
                        </h3>
                        <button wire:click="$set('showInviteModal', false)"
                            class="btn btn-sm btn-circle btn-ghost">✕</button>
                    </div>

                    <div class="p-6 space-y-4">
                        <p class="font-normal text-base-content/80">Assign <strong>{{ $selectedUser?->name }}</strong> to a
                            specific business.</p>

                        <div class="form-control relative">
                            <label class="label"><span class="label-text font-bold text-base-content">Select
                                    Business</span></label>
                            <div class="relative">
                                <label
                                    class="input input-bordered flex items-center gap-2 focus-within:outline-none focus-within:border-primary">
                                    <span class="icon-[tabler--search] opacity-50"></span>
                                    <input type="text" wire:model.live.debounce.300ms="businessSearch"
                                        placeholder="Search and select a business..."
                                        class="grow border-none focus:ring-0 p-0 text-sm" />
                                </label>

                                @if($businessSearch && $businesses->isNotEmpty() && $selectedBusinessId == null)
                                    <div
                                        class="absolute z-[110] mt-1 w-full bg-base-100 rounded-lg shadow-xl border border-base-200 overflow-hidden">
                                        @foreach($businesses as $business)
                                            <button wire:click="selectBusiness({{ $business->id }})"
                                                class="w-full text-left px-4 py-2 hover:bg-base-200 flex items-center justify-between text-sm transition-colors border-b last:border-0 border-base-200">
                                                <span class="font-medium text-base-content">{{ $business->name }}</span>
                                                <span
                                                    class="text-[10px] uppercase text-base-content/50">{{ $business->slug }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                @elseif($businessSearch && $businesses->isEmpty() && $selectedBusinessId == null)
                                    <div
                                        class="absolute z-[110] mt-1 w-full bg-base-100 rounded-lg shadow-xl border border-base-200 p-3 text-center text-xs text-base-content/50 italic">
                                        No businesses found.
                                    </div>
                                @endif
                            </div>
                            @error('selectedBusinessId') <span class="text-error text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-control">
                            <label class="label"><span class="label-text font-bold text-base-content">Role in
                                    Business</span></label>
                            <div class="flex gap-6 p-1">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" wire:model="selectedRole" value="member"
                                        class="radio radio-primary" />
                                    <span class="font-medium group-hover:text-primary transition-colors">Member</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" wire:model="selectedRole" value="admin"
                                        class="radio radio-primary" />
                                    <span class="font-medium group-hover:text-primary transition-colors">Admin</span>
                                </label>
                            </div>
                            @error('selectedRole') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="bg-base-200/50 p-4 border-t border-base-200 flex justify-end gap-2">
                        <button wire:click="$set('showInviteModal', false)" class="btn btn-ghost">Cancel</button>
                        <button wire:click="inviteUser" class="btn btn-primary shadow-lg shadow-primary/20 px-6">
                            Add to Business
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>

</div>