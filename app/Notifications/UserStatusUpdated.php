<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Str;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Channels\GiantSmsChannel;

class UserStatusUpdated extends Notification
{
    use Queueable;

    public $status;
    public $reason;

    /**
     * Create a new notification instance.
     */
    public function __construct($status, $reason = null)
    {
        $this->status = $status;
        $this->reason = $reason;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail', GiantSmsChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Account Status Update - OpenStores')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line("Your user account has been {$this->status}.");

        if ($this->reason) {
            $message->line("Reason: {$this->reason}");
        }

        if ($this->status === 'Suspended') {
            $message->line('If you believe this is a mistake, please contact our support team.');
        } else {
            $message->line('You can now log in and manage your businesses as usual.')
                ->action('Log In', url('/login'));
        }

        return $message->line('Thank you for using OpenStores!');
    }

    /**
     * Get the SMS representation of the notification.
     */
    public function toSms(object $notifiable): string
    {
        $message = "OpenStores: Your account has been {$this->status}.";
        if ($this->reason && $this->status === 'Suspended') {
            $message .= " Reason: " . Str::limit($this->reason, 50);
        }
        return $message;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'user_status_updated',
            'title' => 'Account Status Update',
            'message' => "Your user account has been {$this->status}.",
            'status' => $this->status,
            'reason' => $this->reason,
            'action_url' => '#', 
        ];
    }
}
