<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SmsService
{
    protected GiantSmsService $giantSms;
    protected MnotifyService $mnotify;

    public function __construct(GiantSmsService $giantSms, MnotifyService $mnotify)
    {
        $this->giantSms = $giantSms;
        $this->mnotify = $mnotify;
    }

    /**
     * Send an SMS message with fallback to mNotify
     *
     * @param string $mobile
     * @param string $message
     * @return bool
     */
    public function sendMessage(string $mobile, string $message): bool
    {
        // Try GiantSMS first
        try {
            $response = $this->giantSms->sendMessage($mobile, $message);
            
            if ($response['success']) {
                return true;
            }

            Log::warning("GiantSMS failed to send message. Falling back to mNotify.", ['mobile' => $mobile, 'error' => $response]);
        } catch (\Exception $e) {
            Log::error("GiantSMS Exception: " . $e->getMessage());
        }

        // Fallback to mNotify
        return $this->mnotify->send($mobile, $message);
    }

    /**
     * Send OTP with fallback to mNotify
     *
     * @param string $mobile
     * @param string $otp
     * @return bool
     */
    public function sendOtp(string $mobile, string $otp): bool
    {
        // Try GiantSMS first
        try {
            $response = $this->giantSms->sendOtp($mobile, $otp);
            
            if ($response['success']) {
                return true;
            }

            Log::warning("GiantSMS failed to send OTP. Falling back to mNotify.", ['mobile' => $mobile, 'error' => $response]);
        } catch (\Exception $e) {
            Log::error("GiantSMS OTP Exception: " . $e->getMessage());
        }

        // Fallback to mNotify
        $message = "Your verification code is: {$otp}";
        return $this->mnotify->send($mobile, $message);
    }
}
