<?php

namespace App\Channels;

use App\Services\SmsService;
use Illuminate\Notifications\Notification;

class GiantSmsChannel
{
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        if (!method_exists($notification, 'toSms')) {
            return;
        }

        $message = $notification->toSms($notifiable);
        
        // Try to get phone number from notification first, then notifiable
        $phone = null;
        if (method_exists($notification, 'getPhoneNumber')) {
            $phone = $notification->getPhoneNumber($notifiable);
        }

        if (!$phone) {
            $phone = $notifiable->phone_number ?? $notifiable->phone;
        }

        if (!$phone) {
            return;
        }

        $this->smsService->sendMessage($phone, $message);
    }
}
