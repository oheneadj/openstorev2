<?php

namespace App\Livewire\Notifications;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app')]
class NotificationsIndex extends Component
{
    use WithPagination;

    public function markAsRead($notificationId)
    {
        $notification = Auth::user()->notifications()->findOrFail($notificationId);
        $notification->markAsRead();
        
        if (isset($notification->data['action_url']) && $notification->data['action_url'] !== '#') {
            return redirect($notification->data['action_url']);
        }
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        session()->flash('status', 'All notifications marked as read.');
    }

    public function deleteNotification($notificationId)
    {
        $notification = Auth::user()->notifications()->findOrFail($notificationId);
        $notification->delete();
        session()->flash('status', 'Notification deleted.');
    }

    public function acceptInvitation($notificationId)
    {
        $notification = Auth::user()->notifications()->findOrFail($notificationId);
        
        if ($notification->data['type'] !== 'business_invitation') {
            return;
        }

        $businessId = $notification->data['business_id'];
        $role = $notification->data['role'];
        $token = $notification->data['token'];

        $invitation = \App\Models\BusinessInvitation::where('token', $token)
            ->where('business_id', $businessId)
            ->where('email', Auth::user()->email)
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
                Auth::user()->id => ['role' => $role]
            ]);
        }

        $invitation->update(['status' => 'accepted']);
        $notification->markAsRead();
        $notification->delete(); // Optional: remove invitation notification after action

        session()->flash('status', "You have joined {$business->name}.");
        return redirect()->route('dashboard', ['tenant' => $business->slug]);
    }

    public function rejectInvitation($notificationId)
    {
        $notification = Auth::user()->notifications()->findOrFail($notificationId);
        
        if ($notification->data['type'] === 'business_invitation') {
            $token = $notification->data['token'];
            \App\Models\BusinessInvitation::where('token', $token)->update(['status' => 'rejected']);
        }

        $notification->delete();
        session()->flash('status', 'Invitation rejected.');
    }

    public function render()
    {
        $notifications = Auth::user()->notifications()->paginate(15);

        return view('livewire.notifications.notifications-index', [
            'notifications' => $notifications
        ]);
    }
}
