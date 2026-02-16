<?php

namespace App\Livewire\Businesses;

use App\Models\Business;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class VerifyPhone extends Component
{
    public Business $business;
    public $otp;

    public function mount()
    {
        $this->business = Auth::user()->currentBusiness;

        if (!$this->business) {
            return redirect()->route('businesses.create');
        }

        if ($this->business->phone_verified_at) {
            return redirect()->route('dashboard', ['tenant' => $this->business->slug]);
        }
    }

    public function verify()
    {
        $this->validate([
            'otp' => 'required|string|size:6',
        ]);

        if ($this->otp === $this->business->verification_code) {
            // Check expiry
            if ($this->business->verification_code_expires_at && $this->business->verification_code_expires_at->isPast()) {
                $this->addError('otp', 'The verification code has expired. Please request a new one.');
                return;
            }

            $this->business->update([
                'phone_verified_at' => now(),
                'verification_code' => null,
                'verification_code_expires_at' => null,
            ]);

            session()->flash('status', 'Phone number verified successfully!');

            return redirect()->route('dashboard', ['tenant' => $this->business->slug]);
        }

        $this->addError('otp', 'The verification code is incorrect.');
    }

    public function resend()
    {
        // Simple cooldown check to prevent abuse
        if (session()->has('last_otp_sent_at')) {
            $lastSent = session('last_otp_sent_at');
            // Ensure we have a Carbon instance
            if (! $lastSent instanceof \Carbon\Carbon) {
                try {
                    $lastSent = \Carbon\Carbon::parse($lastSent);
                } catch (\Exception $e) {
                    // If parsing fails, ignore the cooldown
                    $lastSent = null;
                }
            }

            if ($lastSent) {
                $secondsSinceLast = now()->diffInSeconds($lastSent);
                if ($secondsSinceLast < 60) {
                    $secondsRemaining = (int) ceil(60 - $secondsSinceLast);
                    $minutes = floor($secondsRemaining / 60);
                    $seconds = $secondsRemaining % 60;
                    $timeString = $minutes > 0 ? sprintf('%d minutes and %d seconds', $minutes, $seconds) : "{$seconds} seconds";
                    
                    $this->addError('otp', "Please wait {$timeString} before requesting a new code.");
                    return;
                }
            }
        }

        if (!$this->business->phone_number) {
            $this->addError('otp', 'No phone number found. Please update your business profile.');
            return;
        }

        // Generate new OTP
        $otp = (string) rand(100000, 999999);

        $this->business->update([
            'verification_code' => $otp,
            'verification_code_expires_at' => now()->addMinutes(15),
        ]);

        // Send via SmsService (GiantSMS -> mNotify)
        $smsService = app(\App\Services\SmsService::class);
        $smsService->sendOtp($this->business->phone_number, $otp);

        session(['last_otp_sent_at' => now()]);
        $this->dispatch('otp-sent', cooldown: 60);

        session()->flash('status', 'A new verification code has been sent to your phone.');
    }

    public function render()
    {
        return view('livewire.businesses.verify-phone');
    }
}
