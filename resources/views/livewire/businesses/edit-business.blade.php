<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Business Settings</h1>
            <div class="text-sm opacity-60">Manage your business profile and team</div>
        </div>
        <a href="{{ route('dashboard', ['tenant' => $business->slug]) }}" class="btn btn-ghost">Go to Dashboard</a>
    </div>

    <!-- Feedback -->
    @if (session('status'))
        <div role="alert" class="alert alert-success">
            <span class="icon-[tabler--check] size-5"></span>
            <span>{{ session('status') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div role="alert" class="alert alert-error">
            <span class="icon-[tabler--alert-circle] size-5"></span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sidebar Navigation (Tabs) -->
        <div class="card bg-base-100 shadow-sm col-span-1 h-fit">
            <div class="card-body p-2">
                <ul class="menu w-full p-0 gap-1">
                    <li>
                        <a href="#general" wire:click="$set('activeTab', 'general')"
                            class="font-medium {{ $activeTab === 'general' ? 'bg-primary text-white font-bold' : '' }}">
                            General Settings
                            @if($activeTab === 'general') <span class="icon-[tabler--chevron-right] ml-auto"></span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="#team" wire:click="$set('activeTab', 'team')"
                            class="font-medium {{ $activeTab === 'team' ? 'bg-primary text-white font-bold' : '' }}">
                            Team Members
                            @if($activeTab === 'team') <span class="icon-[tabler--chevron-right] ml-auto"></span> @endif
                        </a>
                    </li>
                    <li>
                        <a href="#verification" wire:click="$set('activeTab', 'verification')"
                            class="font-medium {{ $activeTab === 'verification' ? 'bg-primary text-white font-bold' : '' }}">
                            Verification
                            @if($business->verification_status === 'verified')
                                <span class="badge badge-success ml-2">
                                    <span class="icon-[tabler--check] size-3"></span>
                                    Verified</span>
                            @elseif($business->verification_status === 'pending')
                                <span class="badge badge-info ml-2">
                                    <span class="icon-[tabler--alert-circle] size-3"></span>
                                    Pending</span>
                            @else
                                <span class="badge badge-warning ml-2">
                                    <span class="icon-[tabler--alert-circle] size-3"></span>
                                    Unverified</span>
                            @endif
                            @if($activeTab === 'verification') <span
                            class="icon-[tabler--chevron-right] ml-auto"></span> @endif
                        </a>
                    </li>
                    <li>
                        <a href="#delete-account" wire:click="$set('activeTab', 'danger')"
                            class="font-medium text-error {{ $activeTab === 'danger' ? 'bg-error text-white font-bold' : '' }}">
                            Danger Zone
                            @if($activeTab === 'danger') <span class="icon-[tabler--chevron-right] ml-auto"></span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-span-1 lg:col-span-2 space-y-6">

            <!-- General Settings -->
            @if($activeTab === 'general')
                <div id="general" class="card bg-base-100 shadow-sm border border-base-200">
                    <div class="card-header p-6 pb-0 border-none bg-transparent">
                        <h3 class="card-title text-lg font-bold">General Information</h3>
                    </div>
                    <form wire:submit="updateBusiness" class="card-body">
                        <!-- Name -->
                        <div class="form-control">
                            <label class="label">
                                <span class="label-text font-bold">Business Name</span>
                            </label>
                            <input wire:model="name" type="text" class="input input-bordered" />
                            @error('name') <span class="text-error text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Phone -->
                        <div class="form-control">
                            <label class="label">
                                <span class="label-text font-bold flex items-center gap-2">
                                    Phone Number
                                    @if($business->phone_verified_at)
                                        <span class="badge badge-success badge-xs gap-1 py-2">
                                            <span class="icon-[tabler--check] size-3"></span>
                                            Verified
                                        </span>
                                    @else
                                        <span class="badge badge-warning badge-xs py-2">Unverified</span>
                                    @endif
                                </span>
                                @if(!$business->phone_verified_at)
                                    <a href="{{ route('businesses.verify-phone', ['tenant' => $business->slug]) }}"
                                        class="label-text-alt link link-primary font-bold">Verify Now</a>
                                @endif
                            </label>
                            <input wire:model="phone_number" type="tel" class="input input-bordered" />
                            @error('phone_number') <span class="text-error text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Address -->
                        <div class="form-control">
                            <label class="label">
                                <span class="label-text font-bold">Address</span>
                            </label>
                            <textarea wire:model="address" class="textarea textarea-bordered h-24"></textarea>
                            @error('address') <span class="text-error text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Description -->
                        <div class="form-control">
                            <label class="label">
                                <span class="label-text font-bold">Description</span>
                            </label>
                            <textarea wire:model="description" class="textarea textarea-bordered h-24"></textarea>
                            @error('description') <span class="text-error text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="card-actions justify-end mt-4">
                            <button type="submit" class="btn btn-primary" x-data
                                x-bind:disabled="$store.filepondUploads.isUploading">
                                <span class="loading loading-spinner loading-xs mr-2"
                                    x-show="$store.filepondUploads.isUploading"></span>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- Team Members -->
            @if($activeTab === 'team')
                <div id="team" class="card bg-base-100 shadow-sm border border-base-200">
                    <div class="card-header p-6 pb-0 border-none bg-transparent flex justify-between items-center mb-4">
                        <h3 class="card-title text-lg font-bold">Team Members</h3>
                        <div class="badge badge-soft badge-primary">{{ $users->count() }} Members</div>
                    </div>
                    <div class="card-body">
                        <!-- Invite User -->
                        <form wire:submit="inviteUser"
                            class="flex flex-col md:flex-row gap-2 items-end mb-6 p-6  bg-base-200/100 rounded-xl">
                            <div class="form-control w-full">
                                <label class="label py-1"><span class="label-text font-bold">Invite by
                                        Email</span></label>
                                <input wire:model="inviteEmail" type="email" placeholder="user@example.com"
                                    class="input input-bordered w-full" />
                                @error('inviteEmail') <span class="text-error text-xs block">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-control w-32 shrink-0">
                                <label class="label py-1"><span class="label-text text-xs font-bold">Role</span></label>
                                <select wire:model="inviteRole" class="select select-bordered w-full">
                                    <option value="member">Member</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <button type="submit" class="btn md:btn-md btn-primary w-full md:w-auto" x-data
                                x-bind:disabled="$store.filepondUploads.isUploading">
                                <span class="icon-[tabler--plus] size-4 mr-1"
                                    x-show="!$store.filepondUploads.isUploading"></span>
                                <span class="loading loading-spinner loading-xs mr-1"
                                    x-show="$store.filepondUploads.isUploading"></span>
                                Add
                            </button>
                        </form>

                        <!-- Pending Invitations -->
                        @if($invitations->count() > 0)
                            <div class="mb-8">
                                <h4 class="font-bold text-sm mb-4 flex items-center gap-2">
                                    <span class="icon-[tabler--mail] size-4"></span>
                                    Pending Invitations
                                </h4>
                                <div class="overflow-x-auto bg-base-100 border border-base-200 rounded-xl">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Email</th>
                                                <th>Role</th>
                                                <th>Sent</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($invitations as $invitation)
                                                <tr>
                                                    <td class="font-medium">{{ $invitation->email }}</td>
                                                    <td>
                                                        <span class="badge badge-sm badge-ghost">
                                                            {{ ucfirst($invitation->role) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-xs opacity-60">{{ $invitation->created_at->diffForHumans() }}
                                                    </td>
                                                    <td class="text-right">
                                                        <button wire:click="cancelInvitation('{{ $invitation->id }}')"
                                                            class="btn btn-ghost btn-xs text-error"
                                                            onclick="return confirm('Cancel this invitation?')">
                                                            Cancel
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        <!-- Users List -->
                        <div class="overflow-x-auto">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Role</th>
                                        <th>Joined</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>
                                                <div class="flex items-center gap-3">
                                                    <div class="avatar placeholder">
                                                        <div class="bg-neutral text-neutral-content w-8 rounded-full">
                                                            <span class="text-xs">{{ substr($user->name, 0, 1) }}</span>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="font-bold text-sm">{{ $user->name }}</div>
                                                        <div class="text-xs opacity-50">{{ $user->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge badge-sm {{ $user->pivot->role === 'owner' ? 'badge-primary' : 'badge-ghost' }}">
                                                    {{ ucfirst($user->pivot->role) }}
                                                </span>
                                            </td>
                                            <td class="text-xs opacity-60">{{ $user->pivot->created_at->format('M d, Y') }}</td>
                                            <td>
                                                @if($user->id !== auth()->id() && $business->owner_id === auth()->id())
                                                    <button wire:click="removeUser({{ $user->id }})"
                                                        class="btn btn-error btn-xs text-white"
                                                        onclick="return confirm('Are you sure you want to remove this user?')">
                                                        Remove
                                                    </button>
                                                @endif


                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Verification -->
            @if($activeTab === 'verification')
                <div id="verification" class="card bg-base-100 shadow-sm border border-base-200">
                    <div class="card-header p-6 pb-0 border-none bg-transparent">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="card-title text-lg font-bold">Business Verification</h3>
                                <p class="text-sm opacity-60 mt-1">Upload required documents to get your business verified.
                                </p>
                            </div>
                            @if($business->is_approved)
                                <span class="badge badge-success gap-2 p-3">
                                    <span class="icon-[tabler--discount-check-filled] size-5"></span>
                                    Verified
                                </span>
                            @elseif($business->is_suspended)
                                <span class="badge badge-error gap-2 p-3">
                                    <span class="icon-[tabler--ban] size-5"></span>
                                    Suspended
                                </span>
                            @else
                                <span class="badge badge-warning gap-2 p-3">
                                    <span class="icon-[tabler--clock] size-5"></span>
                                    Unverified
                                </span>
                            @endif
                        </div>
                    </div>

                    @if($business->is_suspended && $business->suspension_reason)
                        <div class="px-6 mt-4">
                            <div role="alert" class="alert alert-error">
                                <span class="icon-[tabler--info-circle] size-5"></span>
                                <div>
                                    <h3 class="font-bold">Account Suspended</h3>
                                    <div class="text-xs">{{ $business->suspension_reason }}</div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="card-body space-y-8">

                        <!-- Registration Certificate Section -->
                        <div class="space-y-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold">1. Business Registration Certificate</h4>
                                    <p class="text-xs opacity-60">Official document proving business registration.</p>
                                </div>
                                <div
                                    class="badge {{ match ($registrationStatus) { 'approved' => 'badge-success', 'rejected' => 'badge-error', 'pending' => 'badge-warning', default => 'badge-ghost'} }}">
                                    {{ ucfirst($registrationStatus) }}
                                </div>
                            </div>

                            @if($registrationStatus === 'rejected')
                                <div class="alert alert-error text-xs">
                                    <span class="font-bold">Rejection Reason:</span> {{ $registrationFeedback }}
                                </div>
                            @endif

                            @if($registrationStatus !== 'approved' && $registrationStatus !== 'pending')
                                <div class="form-control" x-data="fileUpload('registrationDoc')" wire:ignore>
                                    <input type="file" x-ref="input" />
                                </div>
                                @error('registrationDoc') <span class="text-error text-xs">{{ $message }}</span> @enderror
                            @elseif($registrationStatus === 'pending')
                                <div class="alert alert-info text-xs">
                                    <span class="icon-[tabler--clock] size-4"></span>
                                    <span>Under Review</span>
                                </div>
                            @else
                                <div class="alert alert-success text-xs">
                                    <span class="icon-[tabler--check] size-4"></span>
                                    <span>Document Approved</span>
                                </div>
                            @endif
                        </div>

                        <div class="divider"></div>

                        <!-- Identity Proof Section -->
                        <div class="space-y-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold">2. Identity Proof (ID/Passport)</h4>
                                    <p class="text-xs opacity-60">Valid government-issued identification of the owner.</p>
                                </div>
                                <div
                                    class="badge {{ match ($identityStatus) { 'approved' => 'badge-success', 'rejected' => 'badge-error', 'pending' => 'badge-warning', default => 'badge-ghost'} }}">
                                    {{ ucfirst($identityStatus) }}
                                </div>
                            </div>

                            @if($identityStatus === 'rejected')
                                <div class="alert alert-error text-xs">
                                    <span class="font-bold">Rejection Reason:</span> {{ $identityFeedback }}
                                </div>
                            @endif

                            @if($identityStatus !== 'approved' && $identityStatus !== 'pending')
                                <div class="form-control" x-data="fileUpload('identityDoc')" wire:ignore>
                                    <input type="file" x-ref="input" />
                                </div>
                                @error('identityDoc') <span class="text-error text-xs">{{ $message }}</span> @enderror
                            @elseif($identityStatus === 'pending')
                                <div class="alert alert-info text-xs">
                                    <span class="icon-[tabler--clock] size-4"></span>
                                    <span>Under Review</span>
                                </div>
                            @else
                                <div class="alert alert-success text-xs">
                                    <span class="icon-[tabler--check] size-4"></span>
                                    <span>Document Approved</span>
                                </div>
                            @endif
                        </div>

                        <!-- Submit for Verification Action -->
                        <div class="card-actions justify-end border-t border-base-200 pt-4 mt-6">
                            @if($business->verification_status === 'verified')
                                <div class="badge badge-success gap-2 py-4 px-4 h-auto">
                                    <span class="icon-[tabler--circle-check] size-5"></span>
                                    <div class="flex flex-col">
                                        <span class="font-bold">Verified Business</span>
                                        <span class="text-[10px] opacity-80 uppercase tracking-wider">All documents
                                            approved</span>
                                    </div>
                                </div>
                            @elseif($registrationStatus === 'rejected' || $identityStatus === 'rejected')
                                <button wire:click="submitForVerification" wire:loading.attr="disabled"
                                    class="btn btn-success gap-2">
                                    <span wire:loading.remove wire:target="submitForVerification"
                                        class="icon-[tabler--check] size-4"></span>
                                    <span wire:loading wire:target="submitForVerification"
                                        class="loading loading-spinner loading-xs"></span>
                                    Submit for Verification
                                </button>
                            @elseif($business->verification_status === 'pending')
                                <div class="alert alert-info alert-soft btn-sm gap-2">
                                    <span class="icon-[tabler--clock] size-4"></span>
                                    Verification Under Review
                                </div>
                            @else
                                @php
                                    $canSubmit = $registrationStatus !== 'missing' &&
                                        $registrationStatus !== 'rejected' &&
                                        $identityStatus !== 'missing' &&
                                        $identityStatus !== 'rejected';
                                @endphp
                                <button wire:click="submitForVerification" wire:loading.attr="disabled"
                                    class="btn btn-success gap-2" @disabled(!$canSubmit) x-data
                                    x-bind:disabled="$store.filepondUploads.isUploading">
                                    <span wire:loading.remove wire:target="submitForVerification"
                                        x-show="!$store.filepondUploads.isUploading" class="icon-[tabler--check] size-4"></span>
                                    <span wire:loading wire:target="submitForVerification"
                                        x-show="!$store.filepondUploads.isUploading"
                                        class="loading loading-spinner loading-xs"></span>
                                    <span class="loading loading-spinner loading-xs"
                                        x-show="$store.filepondUploads.isUploading"></span>
                                    Submit for Verification
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Danger Zone -->
            @if($activeTab === 'danger')
                <div id="delete-account" class="card bg-base-100 shadow-sm border border-error/50">
                    <div class="card-header p-6 border-b border-error/10">
                        <div class="flex items-center gap-2 text-error">
                            <span class="icon-[tabler--alert-triangle] size-5"></span>
                            <h3 class="card-title text-lg font-bold">Danger Zone</h3>
                        </div>
                        <p class="text-xs text-base-content/60 mt-1">Irreversible and destructive actions</p>
                    </div>

                    <div class="card-body p-6">
                        <div
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl border border-error/20 bg-error/5">
                            <div class="space-y-1">
                                <h4 class="font-bold text-base-content">Delete Business</h4>
                                <p class="text-sm text-base-content/60 max-w-md">
                                    Once you delete a business, there is no going back. All related data will be permanently
                                    removed. Please be certain.
                                </p>
                            </div>
                            <button class="btn btn-error btn-sm shrink-0"
                                onclick="return confirm('Are you absolutely sure? This action cannot be undone.') || event.stopImmediatePropagation()"
                                wire:click="deleteBusiness">
                                Delete Business
                            </button>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
</div>

@push('styles')
    <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet">
    <style>
        .filepond--root {
            font-family: inherit;
        }

        .filepond--panel-root {
            background-color: transparent;
            border: 1px solid oklch(var(--b2));
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
    <script src="https://unpkg.com/filepond/dist/filepond.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('fileUpload', (modelName) => ({
                pond: null,
                init() {
                    this.pond = FilePond.create(this.$refs.input, {
                        allowMultiple: false,
                        credits: false,
                        server: {
                            process: (fieldName, file, metadata, load, error, progress, abort, transfer, options) => {
                                this.$store.filepondUploads.increment();
                                @this.upload(modelName, file, (result) => {
                                    this.$store.filepondUploads.decrement();
                                    load(result);
                                }, (err) => {
                                    this.$store.filepondUploads.decrement();
                                    error(err);
                                }, progress)
                            },
                            revert: (filename, load) => {
                                @this.removeUpload(modelName, filename, load)
                            },
                        },
                    });
                }
            }))
        })
    </script>
@endpush