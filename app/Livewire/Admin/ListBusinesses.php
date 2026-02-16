<?php

namespace App\Livewire\Admin;

use App\Models\Business;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ListBusinesses extends Component
{
    use WithPagination;

    public $filter = 'all'; // all, pending, approved
    public $search = '';

    public function updated($property)
    {
        if ($property === 'search' || $property === 'filter') {
            $this->resetPage();
        }
    }

    public function approve($id)
    {
        $business = Business::findOrFail($id);
        $business->update(['is_approved' => true]);
        session()->flash('status', "Business '{$business->name}' approved.");
    }

    public function reject($id)
    {
        $business = Business::findOrFail($id);
        // Maybe hard delete or soft delete? For now, we'll delete.
        // In real app, might want to just mark as rejected or email user.
        $business->delete();
        session()->flash('status', "Business '{$business->name}' rejected/deleted.");
    }

    public function render()
    {
        $query = Business::query()
            ->with('owner');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%'); // businesses don't have email directly, maybe search owner?
                  // ->orWhereHas('owner', fn($q) => $q->where('email', 'like', '%' . $this->search . '%'));
        }

        if ($this->filter === 'pending') {
            $query->where('is_approved', false);
        } elseif ($this->filter === 'approved') {
            $query->where('is_approved', true);
        }

        return view('livewire.admin.list-businesses', [
            'businesses' => $query->latest()->paginate(10),
        ]);
    }
}
