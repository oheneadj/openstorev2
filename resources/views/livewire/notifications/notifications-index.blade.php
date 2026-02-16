<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-extrabold text-base-content tracking-tight">Notifications</h2>
                <p class="text-base-content/60 mt-1">Stay updated with your latest business activities.</p>
            </div>
            @if(auth()->user()->unreadNotifications->count() > 0)
                <button wire:click="markAllAsRead"
                    class="btn btn-primary btn-sm gap-2 rounded-xl shadow-lg shadow-primary/20">
                    <span class="icon-[tabler--check-all] size-4"></span>
                    Mark all as read
                </button>
            @endif
        </div>

        <div class="bg-base-100 shadow rounded overflow-hidden">
            <div class="divide-y divide-base-200/60">
                @forelse($notifications as $notification)
                    <div
                        class="p-6 transition-all duration-300 hover:bg-base-200/30 group {{ $notification->read_at ? 'opacity-80' : 'bg-primary/[0.02]' }}">
                        <div class="flex gap-5">
                            {{-- Icon Section --}}
                            <div class="shrink-0">
                                <div
                                    class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 
                                                                                {{ $notification->read_at ? 'bg-base-200 text-base-content/40' : 'bg-primary/10 text-primary shadow-sm shadow-primary/10' }}">
                                    @if($notification->data['type'] === 'verification_submitted')
                                        <span class="icon-[tabler--file-info] size-6"></span>
                                    @elseif($notification->data['type'] === 'business_created')
                                        <span class="icon-[tabler--building-store] size-6"></span>
                                    @elseif($notification->data['type'] === 'business_status_updated')
                                        @if(($notification->data['status'] ?? '') === 'Verified')
                                            <span class="icon-[tabler--circle-check] size-6 text-success"></span>
                                        @elseif(($notification->data['status'] ?? '') === 'Suspended')
                                            <span class="icon-[tabler--ban] size-6 text-error"></span>
                                        @else
                                            <span class="icon-[tabler--info-circle] size-6"></span>
                                        @endif
                                    @elseif($notification->data['type'] === 'user_status_updated' || $notification->data['type'] === 'Invited')
                                        <span class="icon-[tabler--user-exclamation] size-6"></span>
                                    @else
                                        <span class="icon-[tabler--bell] size-6"></span>
                                    @endif
                                </div>
                            </div>

                            {{-- Content Section --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-1">
                                    <h3 class="font-bold text-base text-base-content flex items-center gap-2">
                                        {{ $notification->data['title'] ?? 'System Notification' }}
                                        @unless($notification->read_at)
                                            <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                                        @endunless
                                    </h3>
                                    <span class="text-xs font-medium text-base-content/40 bg-base-200 px-2 py-1 rounded-lg">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <p class="text-sm text-base-content/70 leading-relaxed">
                                    {{ $notification->data['message'] ?? '' }}
                                </p>

                                @if(isset($notification->data['reason']) && $notification->data['reason'])
                                    <div
                                        class="mt-3 p-3 rounded-xl bg-error/5 border border-error/10 text-error text-xs italic flex gap-2">
                                        <span class="icon-[tabler--info-circle] size-4 shrink-0"></span>
                                        <span>"{{ $notification->data['reason'] }}"</span>
                                    </div>
                                @endif

                                <div class="mt-4 flex flex-wrap items-center gap-3">
                                    @unless($notification->read_at)
                                        <button wire:click="markAsRead('{{ $notification->id }}')"
                                            class="btn btn-xs btn-primary rounded-lg gap-2">
                                            <span class="icon-[tabler--check] size-3"></span>
                                            Mark as read
                                        </button>
                                    @endunless

                                    @if($notification->data['type'] === 'business_invitation')
                                        <div class="flex gap-2">
                                            <button wire:click="acceptInvitation('{{ $notification->id }}')"
                                                class="btn btn-xs btn-primary rounded-lg gap-2">
                                                <span class="icon-[tabler--check] size-3"></span>
                                                Accept
                                            </button>
                                            <button wire:click="rejectInvitation('{{ $notification->id }}')"
                                                class="btn btn-xs btn-ghost hover:bg-error/10 hover:text-error rounded-lg gap-2">
                                                <span class="icon-[tabler--x] size-3"></span>
                                                Reject
                                            </button>
                                        </div>
                                    @elseif(isset($notification->data['action_url']) && $notification->data['action_url'] !== '#')
                                        <a href="{{ $notification->data['action_url'] }}"
                                            class="btn btn-xs hover:bg-base-200 rounded-lg gap-2 text-base-content/60 hover:text-primary">
                                            <span class="icon-[tabler--external-link] size-3"></span>
                                            View Details
                                        </a>
                                    @endif

                                    <button wire:click="deleteNotification('{{ $notification->id }}')"
                                        wire:confirm="Are you sure you want to delete this notification?"
                                        class="btn btn-xs btn-ghost hover:bg-error/10 hover:text-error rounded-lg opacity-0 group-hover:opacity-100 transition-opacity gap-2">
                                        <span class="icon-[tabler--trash] size-3"></span>
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-20 flex flex-col items-center justify-center text-center px-6">
                        <div class="w-20 h-20 bg-base-200 rounded-full flex items-center justify-center mb-6">
                            <span class="icon-[tabler--bell-off] size-10 text-base-content/20"></span>
                        </div>
                        <h3 class="text-xl font-bold text-base-content mb-2">No notifications yet</h3>
                        <p class="text-base-content/50 max-w-xs">
                            When important activities happen across your businesses, you'll find them here.
                        </p>
                    </div>
                @endforelse
            </div>

            @if($notifications->hasPages())
                <div class="px-6 py-6 border-t border-base-200/60 bg-base-200/10">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>