<?php

namespace App\Livewire;

use Livewire\Component;

class NotificationsDropdown extends Component
{
    public function getNotificationsProperty()
    {
        return auth()->user()->unreadNotifications;
    }

    public function markAsRead($notificationId)
    {
        $notification = auth()->user()->notifications()->findOrFail($notificationId);
        $notification->markAsRead();
        
        if (isset($notification->data['action_url']) && $notification->data['action_url'] !== '#') {
            return redirect($notification->data['action_url']);
        }
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        session()->flash('status', 'All notifications marked as read.');
    }

    public function acceptInvitation($notificationId)
    {
        $notification = auth()->user()->notifications()->findOrFail($notificationId);
        
        if ($notification->data['type'] !== 'business_invitation') {
            return;
        }

        $businessId = $notification->data['business_id'];
        $role = $notification->data['role'];
        $token = $notification->data['token'];

        $invitation = \App\Models\BusinessInvitation::where('token', $token)
            ->where('business_id', $businessId)
            ->where('email', auth()->user()->email)
            ->where('status', 'pending')
            ->first();

        if (!$invitation) {
            $notification->delete();
            session()->flash('error', 'This invitation is no longer valid.');
            return;
        }

        $business = \App\Models\Business::find($businessId);
        if ($business) {
            $business->users()->syncWithoutDetaching([
                auth()->user()->id => ['role' => $role]
            ]);
        }

        $invitation->update(['status' => 'accepted']);
        $notification->markAsRead();
        $notification->delete();

        session()->flash('status', "You have joined {$business->name}.");
        return redirect()->route('dashboard', ['tenant' => $business->slug]);
    }

    public function rejectInvitation($notificationId)
    {
        $notification = auth()->user()->notifications()->findOrFail($notificationId);
        
        if ($notification->data['type'] === 'business_invitation') {
            $token = $notification->data['token'];
            \App\Models\BusinessInvitation::where('token', $token)->update(['status' => 'rejected']);
        }

        $notification->delete();
        session()->flash('status', 'Invitation rejected.');
    }

    public function render()
    {
        return view('livewire.notifications-dropdown');
    }
}
