<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerificationSubmitted extends Notification
{
    use Queueable;

    public $business;
    public $submitter;

    /**
     * Create a new notification instance.
     */
    public function __construct($business, $submitter)
    {
        $this->business = $business;
        $this->submitter = $submitter;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('admin.businesses.show', ['business' => $this->business]);

        return (new MailMessage)
            ->subject('New Verification Request: ' . $this->business->name)
            ->line("{$this->business->name} has submitted documents for verification.")
            ->line("Submitter: {$this->submitter->name} ({$this->submitter->email})")
            ->action('Review Documents', $url)
            ->line('Please review the documents and approve or reject the verification request.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'verification_submitted',
            'title' => 'New Business Verification',
            'message' => "{$this->business->name} has submitted a verification request.",
            'business_id' => $this->business->id,
            'submitter_name' => $this->submitter->name,
            'action_url' => route('admin.businesses.show', ['business' => $this->business]),
        ];
    }
}
