<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MnotifyService
{
    /**
     * Send an SMS message.
     *
     * @param string $to
     * @param string $message
     * @return bool
     */
    public function send(string $to, string $message): bool
    {
        $apiKey = config('services.mnotify.key');
        $senderId = config('services.mnotify.sender_id');

        if (!$apiKey) {
            Log::warning("Mnotify API key not configured.");
            return false;
        }

        try {
            Log::info("Attempting to send SMS via mNotify to {$to}");

            $response = Http::post('https://api.mnotify.com/api/sms/quick?key=' . $apiKey, [
                'recipient' => [$to],
                'sender' => $senderId,
                'message' => $message,
                'is_schedule' => false,
                'schedule_date' => ''
            ]);

            Log::info("mNotify Response: " . $response->body());
            
            return $response->successful();
        } catch (\Exception $e) {
            Log::error("mNotify SMS Error: " . $e->getMessage());
            return false;
        }
    }
}
