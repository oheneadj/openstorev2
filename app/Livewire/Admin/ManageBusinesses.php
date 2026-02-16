<?php

namespace App\Livewire\Admin;

use App\Models\Business;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class ManageBusinesses extends Component
{
    use WithPagination;

    public $search = '';
    public $filter = 'all'; // all, pending, approved, suspended

    // Action State
    public $selectedBusinessId;
    public $passwordConfirmation;
    public $suspensionReason;
    public $showApproveModal = false;
    public $showSuspendModal = false;

    public function updating($name)
    {
        if (in_array($name, ['search', 'filter'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = Business::query()
            ->with(['owner']); // Documents no longer needed in list

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhereHas('owner', function ($q) {
                      $q->where('email', 'like', '%' . $this->search . '%');
                  });
            });
        }

        switch ($this->filter) {
            case 'pending':
                $query->where('is_suspended', false)
                      ->where('is_approved', false)
                      ->where('verification_status', Business::STATUS_PENDING);
                break;
            case 'unverified':
                $query->where('is_suspended', false)
                      ->where('is_approved', false)
                      ->where('verification_status', '!=', Business::STATUS_PENDING);
                break;
            case 'approved':
                $query->where('is_suspended', false)
                      ->where('is_approved', true);
                break;
            case 'suspended':
                $query->where('is_suspended', true);
                break;
        }

        return view('livewire.admin.manage-businesses', [
            'businesses' => $query->orderByRaw("CASE WHEN verification_status = 'pending' THEN 0 ELSE 1 END")
                                ->latest()
                                ->paginate(10),
        ]);
    }
}
