<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GiantSmsService
{
    protected string $baseUrl;
    protected string $authHeader;
    protected string $senderId;

    public function __construct()
    {
        $this->baseUrl = config('services.giantsms.base_url');
        $this->authHeader = config('services.giantsms.auth_header');
        $this->senderId = config('services.giantsms.sender_id');
    }

    /**
     * Send general SMS via GiantSMS
     *
     * @param string $mobile
     * @param string $message
     * @return array
     */
    public function sendMessage(string $mobile, string $message): array
    {
        try {
            $payload = [
                'from' => $this->senderId,
                'to' => $mobile,
                'msg' => $message,
            ];

            Log::info("GiantSMS Request to {$this->baseUrl}/send", $payload);

            $response = Http::withHeaders([
                'Authorization' => $this->authHeader,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/send', $payload);

            Log::info("GiantSMS Response from {$this->baseUrl}/send", [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                // Check if the API returned a specialized status in the body
                if (isset($data['status']) && $data['status'] === false) {
                   Log::warning("GiantSMS API returned false status to {$mobile}", [
                        'body' => $response->body(),
                    ]);
                } else {
                    return [
                        'success' => true,
                        'message' => 'Message sent successfully',
                        'data' => $data,
                    ];
                }
            }

            Log::error("GiantSMS failing to send message to {$mobile}", [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send message via SMS',
                'error' => $response->body(),
            ];
        } catch (\Exception $e) {
            Log::error("GiantSMS Exception when sending message to {$mobile}: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while sending SMS',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send OTP via GiantSMS
     *
     * @param string $mobile
     * @param string $otp
     * @return array
     */
    public function sendOtp(string $mobile, string $otp): array
    {
        try {
            $payload = [
                'sender' => $this->senderId,
                'mobile' => $mobile,
                'otp' => "Your verification code is: {$otp}",
            ];

            Log::info("GiantSMS OTP Request to {$this->baseUrl}/otp/send", $payload);

            $response = Http::withHeaders([
                'Authorization' => $this->authHeader,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/otp/send', $payload);

            Log::info("GiantSMS OTP Response from {$this->baseUrl}/otp/send", [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                // Check if the API returned a specialized status in the body
                // e.g. {"status":false,"message":"..."}
                if (isset($data['status']) && $data['status'] === false) {
                   Log::warning("GiantSMS API returned false status to {$mobile}", [
                        'body' => $response->body(),
                    ]);
                   // Fall through to error return
                } else {
                    return [
                        'success' => true,
                        'message' => 'OTP sent successfully',
                        'data' => $data,
                    ];
                }
            }

            Log::error("GiantSMS failing to send OTP to {$mobile}", [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send OTP via SMS',
                'error' => $response->body(),
            ];
        } catch (\Exception $e) {
            Log::error("GiantSMS Exception when sending OTP to {$mobile}: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while sending OTP',
                'error' => $e->getMessage(),
            ];
        }
    }
}
