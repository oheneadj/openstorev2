<div class="max-w-7xl mx-auto space-y-6 px-4 sm:px-0">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.businesses.index') }}" class="btn btn-sm btn-ghost">
                <span class="icon-[tabler--arrow-left] size-5"></span> Back
            </a>
            <div>
                <h1 class="text-2xl font-bold">{{ $business->name }}</h1>
                <p class="text-sm opacity-60">Business Details & Verification</p>
            </div>
        </div>
        <div class="flex sm:justify-end">
            @if($business->is_suspended)
                <span class="badge badge-error gap-1 p-3">
                    <span class="icon-[tabler--ban] size-4"></span> Suspended
                </span>
            @elseif($business->is_approved)
                <span class="badge badge-success gap-1 p-3">
                    <span class="icon-[tabler--check] size-4"></span> Active
                </span>
            @else
                <span class="badge badge-warning gap-1 p-3">
                    <span class="icon-[tabler--clock] size-4"></span> Pending
                </span>
            @endif
        </div>
    </div>

    <!-- Feedback -->
    @if (session('status'))
        <div role="alert" class="alert alert-success">
            <span class="icon-[tabler--check] size-5"></span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body">
                    <h3 class="card-title text-base">Business Information</h3>
                    <div class="grid sm:grid-cols-2 gap-4 mt-2">
                        <div>
                            <div class="text-xs opacity-50 uppercase tracking-wide">Owner</div>
                            <div class="font-medium">{{ $business->owner->name ?? 'Unknown' }}</div>
                            <div class="text-sm opacity-70">{{ $business->owner->email ?? '' }}</div>
                        </div>
                        <div>
                            <div class="text-xs opacity-50 uppercase tracking-wide">Contact</div>
                            <div class="font-medium">{{ $business->phone_number }}</div>
                            <div class="text-sm opacity-70">{{ $business->location ?? 'No location' }}</div>
                        </div>
                        <div>
                            <div class="text-xs opacity-50 uppercase tracking-wide">Joined</div>
                            <div class="font-medium">{{ $business->created_at->format('M d, Y') }}</div>
                        </div>
                        <div>
                            <div class="text-xs opacity-50 uppercase tracking-wide">Slug</div>
                            <div class="font-mono text-xs bg-base-200 px-2 py-1 rounded inline-block break-all">
                                {{ $business->slug }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body">
                    <h3 class="card-title text-base flex justify-between">
                        Uploaded Documents
                        <span class="badge badge-ghost">{{ $business->documents->count() }}</span>
                    </h3>

                    <div class="overflow-x-auto mt-2">
                        <table class="table min-w-[600px]">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>File</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($business->documents as $doc)
                                    <tr wire:key="doc-{{ $doc->id }}">
                                        <td>
                                            <span
                                                class="badge badge-sm badge-ghost uppercase text-[10px]">{{ $doc->type }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ Storage::disk('public')->url($doc->path) }}" target="_blank"
                                                class="link link-primary flex items-center gap-2 font-medium">
                                                <span class="icon-[tabler--file] size-4"></span>
                                                View Document
                                            </a>
                                        </td>
                                        <td>
                                            @if($doc->status === 'approved')
                                                <span class="badge badge-xs badge-success">Approved</span>
                                            @elseif($doc->status === 'rejected')
                                                <span class="badge badge-xs badge-error"
                                                    title="{{ $doc->feedback }}">Rejected</span>
                                            @else
                                                <span class="badge badge-xs badge-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-xs opacity-60">{{ $doc->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="flex gap-2">
                                                @if($doc->status === 'pending')
                                                    <button wire:click="approveDocument({{ $doc->id }})"
                                                        class="btn btn-xs btn-success" title="Approve">
                                                        <span class="icon-[tabler--check] size-3"></span>
                                                        Approve
                                                    </button>
                                                    <button wire:click="confirmRejectDocument({{ $doc->id }})"
                                                        class="btn btn-xs btn-error" title="Reject">
                                                        <span class="icon-[tabler--x] size-3"></span>
                                                        Reject
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 opacity-50 text-sm">No documents uploaded.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="space-y-6">
            <div class="card bg-base-100 shadow-sm border border-base-200">
                <div class="card-body">
                    <h3 class="card-title text-base">Actions</h3>
                    <div class="flex flex-col gap-3 mt-2">
                        @if(!$business->is_approved || $business->is_suspended)
                            @if($business->is_suspended)
                                <button wire:click="confirmUnsuspend" class="btn btn-success w-full">
                                    <span class="icon-[tabler--check] size-5"></span>
                                    Unsuspend & Activate
                                </button>
                            @else
                                <button wire:click="confirmApprove" class="btn btn-success w-full">
                                    <span class="icon-[tabler--check] size-5"></span>
                                    Approve Business
                                </button>
                            @endif
                        @endif

                        @if(!$business->is_suspended)
                            <button wire:click="confirmSuspend" class="btn btn-error w-full">
                                <span class="icon-[tabler--ban] size-5"></span>
                                Suspend Business
                            </button>
                        @endif

                        <a href="mailto:{{ $business->owner->email }}" class="btn btn-ghost border-base-300 w-full">
                            <span class="icon-[tabler--mail] size-5"></span>
                            Contact Owner
                        </a>
                    </div>
                </div>
            </div>

            @if($business->is_suspended && $business->suspension_reason)
                <div role="alert" class="alert alert-error">
                    <span class="icon-[tabler--alert-circle] size-5"></span>
                    <div>
                        <h3 class="font-bold">Suspension Reason</h3>
                        <div class="text-xs">{{ $business->suspension_reason }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Approve Modal -->
    <div x-data="{ open: @entangle('showApproveModal') }" x-show="open"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6" x-cloak>
        <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-brand-950/60 backdrop-blur-sm" @click="open = false"></div>

        <div x-show="open" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative w-full max-w-lg overflow-hidden bg-white shadow-2xl rounded-3xl">
            <div class="px-6 py-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-brand-100 text-brand-600">
                        <span class="icon-[tabler--circle-check] size-7"></span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Approve Business</h3>
                        <p class="text-sm text-gray-500 mt-1">Activate this business and notify the owner.</p>
                    </div>
                </div>

                <form wire:submit.prevent="approveBusiness" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password Confirmation</label>
                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-brand-500">
                                <span class="icon-[tabler--lock] size-5"></span>
                            </span>
                            <input type="password" wire:model="passwordConfirmation"
                                class="block w-full pl-10 pr-4 py-3 bg-gray-50 border-gray-200 border rounded-2xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all outline-none"
                                placeholder="Enter your password to confirm">
                        </div>
                        @error('passwordConfirmation')
                            <p class="mt-2 text-xs font-medium text-error flex items-center gap-1">
                                <span class="icon-[tabler--alert-circle] size-3.5"></span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button" @click="open = false"
                            class="flex-1 px-4 py-3 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-2xl transition-all">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-3 text-sm font-bold text-white bg-brand-600 hover:bg-brand-700 shadow-lg shadow-brand-500/30 rounded-2xl transition-all flex items-center justify-center gap-2">
                            <span>Approve Now</span>
                            <span class="icon-[tabler--arrow-right] size-4"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Suspend Modal -->
    <div x-data="{ open: @entangle('showSuspendModal') }" x-show="open"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6" x-cloak>
        <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-brand-950/60 backdrop-blur-sm" @click="open = false"></div>

        <div x-show="open" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative w-full max-w-lg overflow-hidden bg-white shadow-2xl rounded-3xl">
            <div class="px-6 py-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-error/10 text-error">
                        <span class="icon-[tabler--alert-triangle] size-7"></span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Suspend Business</h3>
                        <p class="text-sm text-gray-500 mt-1">This will immediately disable access for all users.</p>
                    </div>
                </div>

                <form wire:submit.prevent="suspendBusiness" class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Suspension Reason</label>
                        <textarea wire:model="suspensionReason"
                            class="block w-full px-4 py-3 bg-gray-50 border-gray-200 border rounded-2xl focus:ring-2 focus:ring-error/20 focus:border-error transition-all outline-none resize-none h-24"
                            placeholder="Please provide a detailed reason for suspension..."></textarea>
                        @error('suspensionReason')
                            <p class="mt-2 text-xs font-medium text-error flex items-center gap-1">
                                <span class="icon-[tabler--alert-circle] size-3.5"></span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password Confirmation</label>
                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-error">
                                <span class="icon-[tabler--lock] size-5"></span>
                            </span>
                            <input type="password" wire:model="passwordConfirmation"
                                class="block w-full pl-10 pr-4 py-3 bg-gray-50 border-gray-200 border rounded-2xl focus:ring-2 focus:ring-error/20 focus:border-error transition-all outline-none"
                                placeholder="Enter your password to confirm">
                        </div>
                        @error('passwordConfirmation')
                            <p class="mt-2 text-xs font-medium text-error flex items-center gap-1">
                                <span class="icon-[tabler--alert-circle] size-3.5"></span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="button" @click="open = false"
                            class="flex-1 px-4 py-3 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-2xl transition-all">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-3 text-sm font-bold text-white bg-error hover:bg-red-700 shadow-lg shadow-error/30 rounded-2xl transition-all flex items-center justify-center gap-2">
                            <span>Confirm Suspension</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Document Modal -->
    <div x-data="{ open: @entangle('showRejectDocModal') }" x-show="open"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6" x-cloak>
        <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-brand-950/60 backdrop-blur-sm" @click="open = false"></div>

        <div x-show="open" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative w-full max-w-lg overflow-hidden bg-white shadow-2xl rounded-3xl">
            <div class="px-6 py-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-amber-100 text-amber-600">
                        <span class="icon-[tabler--file-off] size-7"></span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Reject Document</h3>
                        <p class="text-sm text-gray-500 mt-1">Provide feedback so the user can re-upload correctly.</p>
                    </div>
                </div>

                <form wire:submit.prevent="rejectDocument" class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Rejection Reason</label>
                        <textarea wire:model="documentRejectionReason"
                            class="block w-full px-4 py-3 bg-gray-50 border-gray-200 border rounded-2xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all outline-none resize-none h-24"
                            placeholder="e.g. Document image is blurry, expired or invalid..."></textarea>
                        @error('documentRejectionReason')
                            <p class="mt-2 text-xs font-medium text-error flex items-center gap-1">
                                <span class="icon-[tabler--alert-circle] size-3.5"></span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="button" @click="open = false"
                            class="flex-1 px-4 py-3 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-2xl transition-all">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-3 text-sm font-bold text-white bg-error hover:bg-red-700 shadow-lg shadow-error/30 rounded-2xl transition-all flex items-center justify-center gap-2">
                            <span>Reject Document</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Unsuspend Modal -->
    <div x-data="{ open: @entangle('showUnsuspendModal') }" x-show="open"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6" x-cloak>
        <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" @click="open = false"></div>

        <div x-show="open" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative w-full max-w-lg overflow-hidden bg-white shadow-2xl rounded-3xl">
            <div class="px-6 py-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-brand-100 text-brand-600">
                        <span class="icon-[tabler--rotate-clockwise] size-7"></span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Unsuspend Business</h3>
                        <p class="text-sm text-gray-500 mt-1">Reactivate the business and restore user access.</p>
                    </div>
                </div>

                <form wire:submit.prevent="unsuspendBusiness" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password Confirmation</label>
                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-brand-500">
                                <span class="icon-[tabler--lock] size-5"></span>
                            </span>
                            <input type="password" wire:model="passwordConfirmation"
                                class="block w-full pl-10 pr-4 py-3 bg-gray-50 border-gray-200 border rounded-2xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all outline-none"
                                placeholder="Enter your password to confirm">
                        </div>
                        @error('passwordConfirmation')
                            <p class="mt-2 text-xs font-medium text-error flex items-center gap-1">
                                <span class="icon-[tabler--alert-circle] size-3.5"></span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button" @click="open = false"
                            class="flex-1 px-4 py-3 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-2xl transition-all">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-3 text-sm font-bold text-white bg-brand-600 hover:bg-brand-700 shadow-lg shadow-brand-500/30 rounded-2xl transition-all flex items-center justify-center gap-2">
                            <span>Unsuspend Business</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>