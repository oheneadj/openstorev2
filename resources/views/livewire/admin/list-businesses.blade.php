<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Business Management</h1>
            <div class="text-sm opacity-60">Review and manage store accounts</div>
        </div>
    </div>

    @if (session('status'))
        <div role="alert" class="alert alert-success">
            <span class="icon-[tabler--check] size-5"></span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body py-4">
            <div class="flex flex-wrap items-center justify-between gap-4">

                <!-- Filters -->
                <div class="join">
                    <button wire:click="$set('filter', 'all')"
                        class="btn btn-sm join-item {{ $filter === 'all' ? 'btn-active btn-primary' : '' }}">All</button>
                    <button wire:click="$set('filter', 'pending')"
                        class="btn btn-sm join-item {{ $filter === 'pending' ? 'btn-active btn-warning' : '' }}">Pending</button>
                    <button wire:click="$set('filter', 'approved')"
                        class="btn btn-sm join-item {{ $filter === 'approved' ? 'btn-active btn-success' : '' }}">Approved</button>
                </div>

                <!-- Search -->
                <input wire:model.live.debounce.300ms="search" type="search" placeholder="Search businesses..."
                    class="input input-bordered input-sm w-full max-w-xs" />
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Business</th>
                        <th>Owner</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($businesses as $business)
                        <tr>
                            <td>
                                <div>
                                    <div class="font-bold">{{ $business->name }}</div>
                                    <div class="text-xs opacity-50">{{ $business->slug }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="avatar placeholder">
                                        <div class="bg-neutral text-neutral-content w-6 rounded-full">
                                            <span class="text-xs">{{ substr($business->owner->name ?? '?', 0, 1) }}</span>
                                        </div>
                                    </div>
                                    <div class="text-sm">{{ $business->owner->name ?? 'Unknown' }}</div>
                                </div>
                            </td>
                            <td>
                                @if($business->is_approved)
                                    <div class="badge badge-success gap-1">
                                        <span class="icon-[tabler--check] size-3"></span>
                                        Approved
                                    </div>
                                @else
                                    <div class="badge badge-warning gap-1">
                                        <span class="icon-[tabler--clock] size-3"></span>
                                        Pending
                                    </div>
                                @endif
                            </td>
                            <td class="text-sm opacity-60">
                                {{ $business->created_at->format('M d, Y') }}
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    @if(!$business->is_approved)
                                        <button wire:click="approve({{ $business->id }})"
                                            class="btn btn-xs btn-success text-white">
                                            Approve
                                        </button>
                                        <button wire:click="reject({{ $business->id }})" class="btn btn-xs btn-error text-white"
                                            onclick="return confirm('Reject and delete this business?')">
                                            Reject
                                        </button>
                                    @else
                                        <a href="{{ route('businesses.edit', ['business' => $business, 'tenant' => $business->slug]) }}"
                                            class="btn btn-xs btn-ghost">Edit</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-10 opacity-50">No businesses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($businesses->hasPages())
        <div class="pb-6">
            {{ $businesses->links() }}
        </div>
    @endif
</div>