<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeEmail extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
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
                    ->subject('Welcome to OpenStores!')
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('Welcome to OpenStores! We are excited to have you on board.')
                    ->line('To get started, you will need to create your first business store.')
                    ->action('Create My Store', url('/businesses/create'))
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
            'type' => 'welcome',
            'title' => 'Welcome to OpenStores!',
            'message' => 'We are excited to have you on board. Start by creating your first store.',
            'action_url' => url('/businesses/create'),
        ];
    }
}
