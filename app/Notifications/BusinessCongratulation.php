<?php

namespace App\Notifications;

use App\Models\Business;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BusinessCongratulation extends Notification implements ShouldQueue
{
    use Queueable;

    protected Business $business;

    /**
     * Create a new notification instance.
     */
    public function __construct(Business $business)
    {
        $this->business = $business;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Congratulations! ' . $this->business->name . ' is now on OpenStores')
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('Congratulations on successfully creating your store, **' . $this->business->name . '**!')
                    ->line('You are now one step closer to reaching more customers and growing your business.')
                    ->line('To get started, please complete your business verification to enjoy full access to our services.')
                    ->action('Go to Dashboard', route('dashboard', ['tenant' => $this->business->slug]))
                    ->line('Thank you for choosing OpenStores!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'business_created',
            'title' => 'Business Created',
            'business_id' => $this->business->id,
            'business_name' => $this->business->name,
            'message' => 'Your business "' . $this->business->name . '" has been successfully created.',
            'action_url' => route('dashboard', ['tenant' => $this->business->slug]),
        ];
    }
}
