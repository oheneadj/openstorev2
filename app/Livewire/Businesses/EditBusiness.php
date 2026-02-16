<?php

namespace App\Livewire\Businesses;

use App\Models\Business;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class EditBusiness extends Component
{
    use \Livewire\WithFileUploads;

    public Business $business;

    // Business Details
    public $name;
    public $phone_number;
    public $address;
    public $description;

    // User Management
    public $inviteEmail;
    public $inviteRole = 'member';

    // UI State
    #[\Livewire\Attributes\Url(history: true)]
    public $activeTab = 'general';

    // Verification State
    public $registrationDoc;
    public $identityDoc;
    public $registrationStatus;
    public $identityStatus;
    public $registrationFeedback;
    public $identityFeedback;

    public function mount(Business $business)
    {
        $this->business = $business;
        // Verify ownership access
        abort_unless($business->owner_id === auth()->id() || auth()->user()->hasRole('super_admin'), 403);

        $this->name = $business->name;
        $this->phone_number = $business->phone_number;
        $this->address = $business->address;
        $this->description = $business->description;

        $this->refreshDocuments();
    }

    public function refreshDocuments()
    {
        $docs = $this->business->documents()->get();
        
        $reg = $docs->where('type', 'registration')->first();
        $this->registrationStatus = $reg ? $reg->status : 'missing'; // missing, pending, approved, rejected
        $this->registrationFeedback = $reg?->feedback;

        $id = $docs->where('type', 'identity')->first();
        $this->identityStatus = $id ? $id->status : 'missing';
        $this->identityFeedback = $id?->feedback;
    }

    public function updateBusiness()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|min:10|max:20|regex:/^([0-9\s\-\+\(\)]*)$/',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $phoneChanged = $this->phone_number !== $this->business->phone_number;

        $this->business->update([
            'name' => $this->name,
            'phone_number' => $this->phone_number,
            'address' => $this->address,
            'description' => $this->description,
            'phone_verified_at' => $phoneChanged ? null : $this->business->phone_verified_at,
        ]);

        if ($phoneChanged) {
            // Generate 6-digit OTP
            $otp = (string) rand(100000, 999999);
            
            $this->business->update([
                'verification_code' => $otp,
                'verification_code_expires_at' => now()->addMinutes(15),
                'verification_status' => Business::STATUS_UNVERIFIED,
            ]);

            // Send OTP via SmsService (GiantSMS -> mNotify)
            $smsService = app(\App\Services\SmsService::class);
            $smsService->sendOtp($this->phone_number, $otp);

            session()->flash('status', 'Phone number updated. Please verify your new number.');
            return redirect()->route('businesses.verify-phone', ['tenant' => $this->business->slug]);
        }
        
        session()->flash('status', 'Business details updated successfully.');
    }

    public function inviteUser()
    {
        $this->validate([
            'inviteEmail' => 'required|email',
            'inviteRole' => 'required|in:admin,member',
        ]);

        $user = User::where('email', $this->inviteEmail)->first();

        if ($user && $this->business->users()->where('user_id', $user->id)->exists()) {
             $this->addError('inviteEmail', 'User is already a member of this business.');
             return;
        }

        if (\App\Models\BusinessInvitation::where('email', $this->inviteEmail)
            ->where('business_id', $this->business->id)
            ->where('status', 'pending')
            ->exists()) {
             $this->addError('inviteEmail', 'User already has a pending invitation.');
             return;
        }

        $token = \Illuminate\Support\Str::random(32);

        \App\Models\BusinessInvitation::create([
            'email' => $this->inviteEmail,
            'business_id' => $this->business->id,
            'role' => $this->inviteRole,
            'token' => $token,
            'status' => 'pending',
        ]);

        $notification = new \App\Notifications\BusinessInvitationNotification($this->business, $this->inviteRole, $token);

        if ($user) {
            $user->notify($notification);
        } else {
            \Illuminate\Support\Facades\Notification::route('mail', $this->inviteEmail)->notify($notification);
        }
        
        $this->reset(['inviteEmail', 'inviteRole']);
        session()->flash('status', 'Invitation sent successfully.');
    }

    public function cancelInvitation($invitationId)
    {
        $invitation = \App\Models\BusinessInvitation::where('business_id', $this->business->id)->findOrFail($invitationId);
        $invitation->delete();
        session()->flash('status', 'Invitation cancelled.');
    }

    public function removeUser($userId)
    {
        // Don't remove self if owner/admin (unless logic handled)
        if ($userId == Auth::id()) {
             // For now prevent leaving from here, use a "Leave Business" action elsewhere or verify logic
             session()->flash('error', 'You cannot remove yourself.');
             return;
        }

        // Only owner can remove
        if ($this->business->owner_id !== Auth::id()) {
             // Or verify pivot role is owner/admin
        }

        $this->business->users()->detach($userId);
        $this->business->users()->detach($userId);
        session()->flash('status', 'User removed from business.');
    }

    public function updatedRegistrationDoc()
    {
        $this->validate([
            'registrationDoc' => 'image|max:10240', // 10MB Max
        ]);

        $path = $this->registrationDoc->store('business-documents', 'public');
        
        // Remove old if exists
        $this->business->documents()->where('type', 'registration')->delete();

        $this->business->documents()->create([
            'type' => 'registration',
            'path' => $path,
            'original_name' => $this->registrationDoc->getClientOriginalName(),
            'mime_type' => $this->registrationDoc->getMimeType(),
            'size' => $this->registrationDoc->getSize(),
            'status' => 'pending',
        ]);

        $this->refreshDocuments();
        $this->dispatch('doc-uploaded'); // For potential UI feedback
        session()->flash('status', 'Registration document uploaded successfully.');
    }

    public function updatedIdentityDoc()
    {
        $this->validate([
            'identityDoc' => 'image|max:10240', // 10MB Max
        ]);

        $path = $this->identityDoc->store('business-documents', 'public');

        // Remove old if exists
        $this->business->documents()->where('type', 'identity')->delete();

        $this->business->documents()->create([
            'type' => 'identity',
            'path' => $path,
            'original_name' => $this->identityDoc->getClientOriginalName(),
            'mime_type' => $this->identityDoc->getMimeType(),
            'size' => $this->identityDoc->getSize(),
            'status' => 'pending',
        ]);

        $this->refreshDocuments();
        $this->dispatch('doc-uploaded');
        session()->flash('status', 'Identity document uploaded successfully.');
    }

    public function deleteDocument($id)
    {
        $doc = $this->business->documents()->findOrFail($id);
        // \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->path);
        $doc->delete();
        
        $this->refreshDocuments();
        session()->flash('status', 'Document deleted.');
    }

    public function deleteBusiness()
    {
        if ($this->business->owner_id !== Auth::id()) {
            abort(403, 'Only the owner can delete the business.');
        }

        // Delete business
        $this->business->delete();

        // Redirect to home or another business
        return redirect()->route('home');
    }

    public function render()
    {
        return view('livewire.businesses.edit-business', [
            'users' => $this->business->users()->get(),
            'invitations' => \App\Models\BusinessInvitation::where('business_id', $this->business->id)->where('status', 'pending')->get(),
            'documents' => $this->business->documents()->latest()->get(),
        ]);
    }
    public function submitForVerification()
    {
        $this->refreshDocuments();

        if ($this->registrationStatus === 'missing' || $this->identityStatus === 'missing') {
             session()->flash('error', 'Please upload both documents before submitting.');
             return;
        }

        if ($this->registrationStatus === 'rejected' || $this->identityStatus === 'rejected') {
             session()->flash('error', 'Please resolve rejected documents before submitting.');
             return;
        }

        $this->business->update(['verification_status' => Business::STATUS_PENDING]);
        
        $admins = User::role('super_admin')->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\VerificationSubmitted($this->business, Auth::user()));

        session()->flash('status', 'Verification request submitted successfully.');
    }
}
