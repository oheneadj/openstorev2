<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ManageUsers extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = 'all';

    public $selectedUser;
    public $newRole;
    public $showRoleModal = false;
    public $showRemoveModal = false;

    public function updating($name)
    {
        if (in_array($name, ['search', 'roleFilter'])) {
            $this->resetPage();
        }
    }

    public function editRole(User $user)
    {
        $this->selectedUser = $user;
        $this->newRole = $user->pivot->role ?? 'member';
        $this->showRoleModal = true;
    }

    public function updateRole()
    {
        $this->validate([
            'newRole' => 'required|in:admin,member',
        ]);

        $business = auth()->user()->currentBusiness;
        $business->users()->updateExistingPivot($this->selectedUser->id, [
            'role' => $this->newRole
        ]);

        $this->reset(['selectedUser', 'newRole', 'showRoleModal']);
        notify()->success()->title('Success')->message('User role updated successfully.')->send();
    }

    public function confirmRemove(User $user)
    {
        if ($user->id === auth()->id()) {
            notify()->error()->title('Error')->message('You cannot remove yourself from the business.')->send();
            return;
        }

        $this->selectedUser = $user;
        $this->showRemoveModal = true;
    }

    public function removeUser()
    {
        $business = auth()->user()->currentBusiness;
        
        // Prevent removing the owner if needed, but let's stick to pivot detaching
        $business->users()->detach($this->selectedUser->id);

        $this->reset(['selectedUser', 'showRemoveModal']);
        notify()->success()->title('Success')->message('User removed from business.')->send();
    }

    public function render()
    {
        $business = auth()->user()->currentBusiness;
        $query = $business->users();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        return view('livewire.admin.manage-users', [
            'users' => $query->latest()->paginate(10),
        ]);
    }
}
