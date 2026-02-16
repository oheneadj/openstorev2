<?php

namespace App\Notifications;

use App\Models\Business;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Channels\GiantSmsChannel;

class BusinessInvitationNotification extends Notification
{
    use Queueable;

    public $business;
    public $role;
    public $token;

    /**
     * Create a new notification instance.
     */
    public function __construct(Business $business, $role, $token)
    {
        $this->business = $business;
        $this->role = $role;
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        if ($notifiable instanceof \Illuminate\Notifications\AnonymousNotifiable) {
            return ['mail'];
        }
        return ['database', 'mail', GiantSmsChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Invitation to join ' . $this->business->name)
            ->greeting('Hello!')
            ->line("You have been invited to join {$this->business->name} as a " . ucfirst($this->role) . ".")
            ->action('View Invitation', url('/dashboard'))
            ->line('Please log in to your account to accept or reject this invitation.');
    }

    /**
     * Get the SMS representation of the notification.
     */
    public function toSms(object $notifiable): string
    {
        return "OpenStores: You have been invited to join {$this->business->name}. Log in to accept.";
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'business_invitation',
            'title' => 'Business Invitation',
            'message' => "You have been invited to join {$this->business->name} as a " . ucfirst($this->role) . ".",
            'business_id' => $this->business->id,
            'business_name' => $this->business->name,
            'role' => $this->role,
            'token' => $this->token,
            'action_url' => url('/dashboard'), 
        ];
    }
}
