<div>
    <button @click="$dispatch('open-slide-over', { tab: 'notifications' })"
        class="btn btn-circle bg-brand-500 hover:bg-brand-800 border-none text-white btn-sm">
        <div class="indicator">
            <span class="icon-[tabler--bell] size-5"></span>
            @if($this->notifications->count() > 0)
                <span class="badge badge-xs badge-error indicator-item">{{ $this->notifications->count() }}</span>
            @endif
        </div>
    </button>

    <!-- Slide Over Content (Teleported) -->
    <template x-teleport="#slide-over-notifications-content">
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold opacity-60 uppercase">Notifications</h3>
                @if($this->notifications->count() > 0)
                    <button wire:click="markAllAsRead" class="text-xs text-primary hover:underline">Mark all as
                        read</button>
                @endif
            </div>

            <div class="space-y-2">
                @forelse($this->notifications as $notification)
                    <div wire:click="markAsRead('{{ $notification->id }}')"
                        class="flex gap-4 p-3 rounded-xl hover:bg-base-200 transition-colors cursor-pointer border border-transparent hover:border-base-300">
                        <div
                            class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center shrink-0">
                            @if($notification->data['type'] === 'verification_submitted')
                                <span class="icon-[tabler--file-check] size-5"></span>
                            @elseif($notification->data['type'] === 'business_created')
                                <span class="icon-[tabler--building-store] size-5 text-brand-500"></span>
                            @elseif($notification->data['type'] === 'business_status_updated')
                                @if($notification->data['status'] === 'Verified')
                                    <span class="icon-[tabler--circle-check] size-5 text-success"></span>
                                @elseif($notification->data['status'] === 'Suspended')
                                    <span class="icon-[tabler--ban] size-5 text-error"></span>
                                @else
                                    <span class="icon-[tabler--info-circle] size-5"></span>
                                @endif
                            @elseif($notification->data['type'] === 'user_status_updated')
                                <span class="icon-[tabler--user-exclamation] size-5"></span>
                            @elseif($notification->data['type'] === 'business_invitation')
                                <span class="icon-[tabler--user-plus] size-5 text-primary"></span>
                            @else
                                <span class="icon-[tabler--bell] size-5"></span>
                            @endif
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <span class="font-bold text-sm">{{ $notification->data['title'] ?? 'Notification' }}</span>
                                <span
                                    class="text-xs text-base-content/50">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-base-content/70 mt-1">
                                {{ $notification->data['message'] ?? '' }}
                            </p>
                            @if(isset($notification->data['reason']) && $notification->data['reason'])
                                <p class="text-xs text-error mt-1 italic">
                                    "{{ $notification->data['reason'] }}"
                                </p>
                            @endif

                            @if($notification->data['type'] === 'business_invitation')
                                <div class="mt-2 flex gap-2">
                                    <button wire:click.stop="acceptInvitation('{{ $notification->id }}')"
                                        class="btn btn-xs btn-primary rounded-lg gap-1">
                                        <span class="icon-[tabler--check] size-3"></span>
                                        Accept
                                    </button>
                                    <button wire:click.stop="rejectInvitation('{{ $notification->id }}')"
                                        class="btn btn-xs btn-ghost hover:bg-error/10 hover:text-error rounded-lg gap-1">
                                        <span class="icon-[tabler--x] size-3"></span>
                                        Reject
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-10 text-center opacity-60">
                        <div class="w-16 h-16 bg-base-200 rounded-full flex items-center justify-center mb-4">
                            <span class="icon-[tabler--bell-off] size-8"></span>
                        </div>
                        <p class="font-medium">No new notifications</p>
                        <p class="text-sm">You're all caught up!</p>
                    </div>
                @endforelse
            </div>

            @if(auth()->user()->notifications()->count() > 0)
                <div class="pt-4 mt-2 border-t border-base-200 text-center">
                    <a href="{{ auth()->user()->currentBusiness ? route('notifications.index', ['tenant' => auth()->user()->currentBusiness->slug]) : route('notifications.global') }}"
                        class="btn btn-primary btn-sm gap-2">
                        View All Activity
                        <span class="icon-[tabler--chevron-right] size-4"></span>
                    </a>
                </div>
            @endif
        </div>
    </template>
</div>