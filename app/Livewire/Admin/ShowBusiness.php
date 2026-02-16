<?php

namespace App\Livewire\Admin;

use App\Models\Business;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class ShowBusiness extends Component
{
    public Business $business;

    // Document Action State
    public $selectedDocumentId;
    public $documentRejectionReason;
    public $showRejectDocModal = false;

    // Action State
    public $passwordConfirmation;
    public $suspensionReason;
    public $showApproveModal = false;
    public $showSuspendModal = false;
    public $showUnsuspendModal = false;

    public function mount(Business $business)
    {
        $this->business = $business;
        $this->refreshBusiness();
    }

    public function refreshBusiness()
    {
        $this->business->load(['owner', 'documents', 'users']);
    }

    public function approveDocument($documentId)
    {
        $doc = $this->business->documents()->findOrFail($documentId);
        $doc->update([
            'status' => 'approved',
            'approved_at' => now(),
            'feedback' => null,
        ]);
        
        $this->refreshBusiness();
        session()->flash('status', 'Document approved.');
    }

    public function confirmRejectDocument($documentId)
    {
        $this->selectedDocumentId = $documentId;
        $this->documentRejectionReason = '';
        $this->showRejectDocModal = true;
    }

    public function rejectDocument()
    {
        $this->validate([
            'documentRejectionReason' => 'required|string|min:5',
        ]);

        $doc = $this->business->documents()->findOrFail($this->selectedDocumentId);
        $doc->update([
            'status' => 'rejected',
            'feedback' => $this->documentRejectionReason,
            'approved_at' => null,
        ]);

        // Update business status to rejected as well
        $this->business->update([
            'verification_status' => Business::STATUS_REJECTED,
            'is_approved' => false,
        ]);

        $reason = $this->documentRejectionReason;
        $this->reset(['selectedDocumentId', 'documentRejectionReason', 'showRejectDocModal']);
        $this->refreshBusiness();

        $this->business->owner->notify(new \App\Notifications\BusinessStatusUpdated(
            $this->business, 
            'Attention Needed', 
            "Document rejected: {$reason}"
        ));

        session()->flash('status', 'Document rejected.');
    }

    public function confirmApprove()
    {
        // Check if all required docs are approved
        $docs = $this->business->documents;
        $reg = $docs->where('type', 'registration')->first();
        $id = $docs->where('type', 'identity')->first();

        if (!$reg || $reg->status !== 'approved' || !$id || $id->status !== 'approved') {
            session()->flash('error', 'Cannot approve business. Both Registration and Identity documents must be approved.');
            return;
        }

        $this->passwordConfirmation = '';
        $this->showApproveModal = true;
    }

    public function approveBusiness()
    {
        $this->validate([
            'passwordConfirmation' => 'required|current_password',
        ]);

        $this->business->update([
            'is_approved' => true,
            'verified_at' => now(),
            'is_suspended' => false,
            'suspension_reason' => null,
            'verification_status' => Business::STATUS_VERIFIED,
        ]);

        $this->reset(['passwordConfirmation', 'showApproveModal']);
        
        $this->business->owner->notify(new \App\Notifications\BusinessStatusUpdated(
            $this->business, 
            'Verified'
        ));

        session()->flash('status', 'Business approved successfully.');
    }

    public function confirmSuspend()
    {
        $this->passwordConfirmation = '';
        $this->suspensionReason = '';
        $this->showSuspendModal = true;
    }

    public function suspendBusiness()
    {
        $this->validate([
            'passwordConfirmation' => 'required|current_password',
            'suspensionReason' => 'required|string|min:5',
        ]);

        $this->business->update([
            'is_suspended' => true,
            'suspension_reason' => $this->suspensionReason,
            'verification_status' => Business::STATUS_SUSPENDED,
        ]);

        $this->reset(['passwordConfirmation', 'suspensionReason', 'showSuspendModal']);
        
        $this->business->owner->notify(new \App\Notifications\BusinessStatusUpdated(
            $this->business, 
            'Suspended', 
            $this->suspensionReason
        ));

        session()->flash('status', 'Business suspended successfully.');
    }

    public function confirmUnsuspend()
    {
        $this->passwordConfirmation = '';
        $this->showUnsuspendModal = true;
    }

    public function unsuspendBusiness()
    {
        $this->validate([
            'passwordConfirmation' => 'required|current_password',
        ]);

        $this->business->update([
            'is_suspended' => false,
            'suspension_reason' => null,
            'is_approved' => true,
            'verification_status' => Business::STATUS_VERIFIED,
        ]);

        $this->reset(['passwordConfirmation', 'showUnsuspendModal']);
        
        $this->business->owner->notify(new \App\Notifications\BusinessStatusUpdated(
            $this->business, 
            'Re-activated'
        ));

        session()->flash('status', 'Business unsuspended successfully.');
    }

    public function render()
    {
        return view('livewire.admin.show-business');
    }
}
