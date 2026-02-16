<?php

namespace App\Livewire\Businesses;

use Livewire\Component;

class CreateBusiness extends Component
{
    public $name;
    public $slug;
    public $phone_number;
    public $address;

    public function updatedName($value)
    {
        $this->slug = \Illuminate\Support\Str::slug($value);
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:businesses,slug',
            'phone_number' => 'required|string|min:10|max:20|regex:/^([0-9\s\-\+\(\)]*)$/',
            'address' => 'nullable|string',
        ]);

        // Generate 6-digit OTP
        $otp = (string) rand(100000, 999999);

        $business = \App\Models\Business::create([
            'name' => $this->name,
            'slug' => $this->slug,
            'phone_number' => $this->phone_number,
            'address' => $this->address,
            'owner_id' => \Illuminate\Support\Facades\Auth::id(),
            'is_approved' => false, // Require verification
            'verification_code' => $otp,
            'verification_code_expires_at' => now()->addMinutes(15),
            'verification_status' => \App\Models\Business::STATUS_UNVERIFIED,
        ]);

        // Attach Creator as Owner
        $business->users()->attach(\Illuminate\Support\Facades\Auth::id(), ['role' => 'owner']);

        // Switch context
        $user = \Illuminate\Support\Facades\Auth::user();
        $user->current_business_id = $business->id;
        $user->save();

        // Send Congratulation Email
        $user->notify(new \App\Notifications\BusinessCongratulation($business));

        if (\App\Models\Setting::get('phone_verification_required', true)) {
            // Send OTP via SmsService (GiantSMS -> mNotify)
            $smsService = app(\App\Services\SmsService::class);
            $smsService->sendOtp($this->phone_number, $otp);

            return redirect()->route('businesses.verify-phone', ['tenant' => $business->slug]);
        }

        // Auto-verify if setting is disabled
        $business->update([
            'verification_status' => \App\Models\Business::STATUS_VERIFIED,
            'is_approved' => true,
            'verification_code' => null,
        ]);

        return redirect()->route('dashboard', ['tenant' => $business->slug]);
    }

    public function render()
    {
        return view('livewire.businesses.create-business');
    }
}
