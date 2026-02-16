<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Models\Business;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class ListUsers extends Component
{
    use WithPagination;

    public string $search = '';
    public string $sortBy = 'created_at';
    public string $sortDirection = 'desc';

    // Action state
    public $selectedUser;
    public $suspensionReason;
    public $showSuspendModal = false;
    public $showUnsuspendModal = false;
    public $confirmPassword;
    
    // Invitation state
    public $showInviteModal = false;
    public $businessSearch = '';
    public $selectedBusinessId;
    public $selectedRole = 'member';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmInvite($userId)
    {
        $this->selectedUser = User::findOrFail($userId);
        $this->businessSearch = '';
        $this->selectedBusinessId = null;
        $this->selectedRole = 'member';
        $this->showInviteModal = true;
    }

    public function selectBusiness($businessId)
    {
        $this->selectedBusinessId = $businessId;
        $business = Business::find($businessId);
        $this->businessSearch = $business->name;
    }

    public function inviteUser()
    {
        $this->validate([
            'selectedBusinessId' => 'required|exists:businesses,id',
            'selectedRole' => 'required|in:admin,member',
        ]);

        $business = Business::findOrFail($this->selectedBusinessId);
        
        // Check if user is already in the business
        if ($business->users()->where('users.id', $this->selectedUser->id)->exists()) {
            $this->addError('selectedBusinessId', 'User is already a member of this business.');
            return;
        }

        // Check if pending invitation exists
        $existingInvite = \App\Models\BusinessInvitation::where('email', $this->selectedUser->email)
            ->where('business_id', $business->id)
            ->where('status', 'pending')
            ->first();

        if ($existingInvite) {
             notify()->warning()->title('Already Invited')->message('This user already has a pending invitation to this business.')->send();
             $this->reset(['selectedUser', 'selectedBusinessId', 'selectedRole', 'showInviteModal', 'businessSearch']);
             return;
        }

        $token = \Illuminate\Support\Str::random(32);

        \App\Models\BusinessInvitation::create([
            'email' => $this->selectedUser->email,
            'business_id' => $business->id,
            'role' => $this->selectedRole,
            'token' => $token,
            'status' => 'pending',
        ]);

        $this->selectedUser->notify(new \App\Notifications\BusinessInvitationNotification($business, $this->selectedRole, $token));

        $this->reset(['selectedUser', 'selectedBusinessId', 'selectedRole', 'showInviteModal', 'businessSearch']);
        notify()->success()->title('Invitation Sent')->message('User has been invited to join the business.')->send();
    }

    public function impersonate($userId)
    {
        $user = User::findOrFail($userId);
        
        if ($user->hasRole('super_admin')) {
             notify()->error()->title('Action Failed')->message('You cannot impersonate another super admin.')->send();
             return;
        }

        auth()->user()->impersonate($user);

        // Redirect to user's current business or first business
        $business = $user->currentBusiness ?? $user->businesses()->first();
        
        if ($business) {
            return redirect()->route('dashboard', ['tenant' => $business->slug]);
        }

        return redirect()->route('home');
    }

    public function confirmSuspend($userId)
    {
        $user = User::findOrFail($userId);
        if ($user->hasRole('super_admin')) {
            notify()->error()->title('Error')->message('You cannot suspend a super admin.')->send();
            return;
        }

        $this->selectedUser = $user;
        $this->suspensionReason = '';
        $this->confirmPassword = '';
        $this->showSuspendModal = true;
    }

    public function suspendUser()
    {
        $this->validate([
            'suspensionReason' => 'required|string|min:5',
            'confirmPassword' => 'required',
        ]);

        if (!Hash::check($this->confirmPassword, auth()->user()->getAuthPassword())) {
            $this->addError('confirmPassword', 'Incorrect password. Action denied.');
            return;
        }

        $this->selectedUser->update([
            'is_suspended' => true,
            'suspension_reason' => $this->suspensionReason,
        ]);

        $this->selectedUser->notify(new \App\Notifications\UserStatusUpdated(
            'Suspended', 
            $this->suspensionReason
        ));

        $this->reset(['selectedUser', 'suspensionReason', 'showSuspendModal', 'confirmPassword']);
        notify()->success()->title('Success')->message('User account suspended globally.')->send();
    }

    public function confirmUnsuspend($userId)
    {
        $this->selectedUser = User::findOrFail($userId);
        $this->confirmPassword = '';
        $this->showUnsuspendModal = true;
    }

    public function unsuspendUser()
    {
        $this->validate([
            'confirmPassword' => 'required',
        ]);

        if (!Hash::check($this->confirmPassword, auth()->user()->getAuthPassword())) {
            $this->addError('confirmPassword', 'Incorrect password. Action denied.');
            return;
        }

        $this->selectedUser->update([
            'is_suspended' => false,
            'suspension_reason' => null,
        ]);

        $this->selectedUser->notify(new \App\Notifications\UserStatusUpdated(
            'Active'
        ));

        $this->reset(['selectedUser', 'showUnsuspendModal', 'confirmPassword']);
        notify()->success()->title('Success')->message('User account reactivated.')->send();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $users = User::query()
            ->withCount('businesses')
            ->when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('email', 'like', '%' . $this->search . '%'))
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);
            
        $businesses = collect();
        if ($this->showInviteModal && $this->selectedUser) {
            $businesses = Business::query()
                ->when($this->businessSearch, fn($q) => $q->where('name', 'like', '%' . $this->businessSearch . '%'))
                ->whereDoesntHave('users', fn($q) => $q->where('users.id', $this->selectedUser->id))
                ->orderBy('name')
                ->limit(4)
                ->get();
        }

        return view('livewire.users.list-users', [
            'users' => $users,
            'businesses' => $businesses,
        ]);
    }
}
