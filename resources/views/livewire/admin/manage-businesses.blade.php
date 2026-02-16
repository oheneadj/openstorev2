<div class="max-w-6xl mx-auto space-y-6 px-4 sm:px-0">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Manage Businesses</h1>
            <p class="text-sm opacity-60">Oversee all registered businesses and their status</p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
            <!-- Filters (Scrollable on mobile) -->
            <!-- Filter Dropdown -->
            @php
                $pendingCount = \App\Models\Business::where('verification_status', 'pending')->count();
                $filters = [
                    ['id' => 'all', 'label' => 'All Businesses'],
                    ['id' => 'unverified', 'label' => 'Unverified'],
                    ['id' => 'pending', 'label' => $pendingCount > 0 ? "Verification Pending ($pendingCount)" : "Verification Pending"],
                    ['id' => 'approved', 'label' => 'Active'],
                    ['id' => 'suspended', 'label' => 'Suspended'],
                ];
            @endphp
            <div class="relative flex-1 sm:flex-none">
                <select wire:model.live="filter" class="select select-bordered select-sm w-full sm:w-auto">
                    @foreach($filters as $f)
                        <option value="{{ $f['id'] }}">{{ $f['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="relative flex-1 sm:max-w-xs">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search businesses..."
                    class="input input-bordered w-full" />
            </div>
        </div>
    </div>

    <!-- Feedback -->
    @if (session('status'))
        <div role="alert" class="alert alert-success">
            <span class="icon-[tabler--check] size-5"></span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Business</th>
                            <th>Owner</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($businesses as $business)
                            <tr wire:key="business-{{ $business->id }}"
                                class="hover:bg-base-200/50 cursor-pointer {{ $business->verification_status === 'pending' ? 'bg-info/5' : '' }}"
                                onclick="window.location='{{ route('admin.businesses.show', ['business' => $business]) }}'">
                                <td>
                                    <div class="font-bold flex items-center gap-2">
                                        {{ $business->name }}
                                        @if($business->verification_status === 'pending')
                                            <span class="badge badge-xs badge-info animate-pulse"></span>
                                        @endif
                                    </div>
                                    <div class="text-xs opacity-50">{{ $business->phone_number }}</div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <div class="avatar placeholder">
                                            <div class="bg-neutral text-neutral-content w-6 rounded-full">
                                                <span
                                                    class="text-xs">{{ substr($business->owner->name ?? '?', 0, 1) }}</span>
                                            </div>
                                        </div>
                                        <span class="text-sm">{{ $business->owner->name ?? 'Unknown' }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($business->is_suspended)
                                        <span class="badge badge-error gap-1">
                                            <span class="icon-[tabler--ban] size-3"></span> Suspended
                                        </span>
                                    @elseif($business->is_approved)
                                        <span class="badge badge-success gap-1">
                                            <span class="icon-[tabler--check] size-3"></span> Active
                                        </span>
                                    @elseif($business->verification_status === 'pending')
                                        <span class="badge badge-info gap-1 text-white">
                                            <span class="icon-[tabler--clock-exclamation] size-3"></span> Verification Pending
                                        </span>
                                    @else
                                        <span class="badge badge-warning gap-1">
                                            <span class="icon-[tabler--shield-off] size-3"></span> Unverified
                                        </span>
                                    @endif
                                </td>
                                <td class="text-xs">{{ $business->created_at->format('M d, Y') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.businesses.show', ['business' => $business]) }}"
                                        class="btn btn-xs btn-ghost" title="View Details">
                                        <span class="icon-[tabler--chevron-right] size-4"></span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 opacity-50">No businesses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

    <div class="p-4 border-t border-base-200">
        {{ $businesses->links() }}
    </div>
</div>