<?php

namespace App\Notifications;

use App\Models\Sale;
use App\Channels\GiantSmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PaymentReminder extends Notification implements ShouldQueue
{
    use Queueable;

    protected Sale $sale;

    /**
     * Create a new notification instance.
     */
    public function __construct(Sale $sale)
    {
        $this->sale = $sale;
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
    public function toMail(object $notifiable): \Illuminate\Notifications\Messages\MailMessage
    {
        $outstandingAmount = number_format($this->sale->total_amount - $this->sale->amount_paid, 2);
        $url = route('sales.show', ['tenant' => $this->sale->business->slug, 'sale' => $this->sale->ulid]);

        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Payment Reminder: Invoice #' . $this->sale->id)
            ->greeting("Hello {$notifiable->name},")
            ->line("This is a gentle reminder regarding your outstanding payment of GHS {$outstandingAmount} for Invoice #{$this->sale->id}.")
            ->action('View Invoice', $url)
            ->line('Thank you for your business!');
    }

    /**
     * Get the SMS representation of the notification.
     */
    public function toSms(object $notifiable): string
    {
        $outstandingAmount = number_format($this->sale->total_amount - $this->sale->amount_paid, 2);
        
        return "Hello {$notifiable->name}, this is a gentle reminder regarding your outstanding payment of GHS {$outstandingAmount} for Invoice #{$this->sale->id}. Thank you.";
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $outstandingAmount = $this->sale->total_amount - $this->sale->amount_paid;

        return [
            'type' => 'payment_reminder',
            'title' => 'Payment Reminder Sent',
            'sale_id' => $this->sale->id,
            'customer_name' => $notifiable->name,
            'outstanding_amount' => $outstandingAmount,
            'message' => "Payment reminder sent to {$notifiable->name} for Invoice #{$this->sale->id} (GHS " . number_format($outstandingAmount, 2) . ").",
            'action_url' => route('sales.show', ['tenant' => $this->sale->business->slug, 'sale' => $this->sale->ulid]),
        ];
    }
}
