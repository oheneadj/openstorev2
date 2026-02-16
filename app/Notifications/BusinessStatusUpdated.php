<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BusinessStatusUpdated extends Notification
{
    use Queueable;

    public $business;
    public $status;
    public $reason;

    /**
     * Create a new notification instance.
     */
    public function __construct($business, $status, $reason = null)
    {
        $this->business = $business;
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
        return ['database', 'mail', \App\Channels\GiantSmsChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Business Status Updated: ' . $this->business->name)
            ->greeting('Hello ' . $notifiable->name)
            ->line("Your business '{$this->business->name}' has been marked as {$this->status}.")
            ->when($this->reason, function ($mail) {
                return $mail->line("Reason: {$this->reason}");
            })
            ->action('View Business', route('businesses.edit', ['tenant' => $this->business->slug, 'business' => $this->business]))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the phone number for SMS delivery.
     */
    public function getPhoneNumber(object $notifiable): ?string
    {
        return $this->business->phone_number;
    }

    /**
     * Get the SMS representation of the notification.
     */
    public function toSms(object $notifiable): string
    {
        $message = "Store Update: Your business '{$this->business->name}' status is now: {$this->status}.";
        if ($this->reason) {
            $message .= " Reason: {$this->reason}";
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
            'type' => 'business_status_updated',
            'title' => 'Business Status Update',
            'message' => "Your business '{$this->business->name}' has been marked as {$this->status}.",
            'business_id' => $this->business->id,
            'status' => $this->status,
            'reason' => $this->reason,
            'action_url' => route('businesses.edit', ['tenant' => $this->business->slug, 'business' => $this->business]),
        ];
    }
}
