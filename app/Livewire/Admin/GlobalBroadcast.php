<?php

namespace App\Livewire\Admin;

use App\Models\Broadcast;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class GlobalBroadcast extends Component
{
    use WithPagination;

    public $title;
    public $content;
    public $type = 'info';
    public $expires_at;
    public $showCreateModal = false;
    public $showDeleteModal = false;
    public $isEditing = false;
    public $editingId = null;
    public $confirmingDeletionId = null;

    protected $rules = [
        'title' => 'required|string|min:5|max:255',
        'content' => 'required|string|min:10',
        'type' => 'required|in:info,warning,error,success',
        'expires_at' => 'nullable|date|after:now',
    ];

    public function create()
    {
        $this->validate();

        Broadcast::create([
            'title' => $this->title,
            'content' => $this->content,
            'type' => $this->type,
            'expires_at' => $this->expires_at,
            'created_by' => Auth::user()->name,
        ]);

        $this->reset(['title', 'content', 'type', 'expires_at', 'showCreateModal']);
        notify()->success()->title('Broadcast Sent')->message('Your announcement is now live on all merchant dashboards.')->send();
    }

    public function edit($id)
    {
        $this->resetValidation();
        $broadcast = Broadcast::findOrFail($id);
        $this->editingId = $broadcast->id;
        $this->title = $broadcast->title;
        $this->content = $broadcast->content;
        $this->type = $broadcast->type;
        $this->expires_at = $broadcast->expires_at ? $broadcast->expires_at->format('Y-m-d\TH:i') : null;
        $this->isEditing = true;
        $this->showCreateModal = true;
    }

    public function update()
    {
        $this->validate();

        $broadcast = Broadcast::findOrFail($this->editingId);
        $broadcast->update([
            'title' => $this->title,
            'content' => $this->content,
            'type' => $this->type,
            'expires_at' => $this->expires_at,
        ]);

        $this->reset(['title', 'content', 'type', 'expires_at', 'showCreateModal', 'isEditing', 'editingId']);
        notify()->success()->title('Broadcast Updated')->message('Announcement details have been updated.')->send();
    }

    public function confirmDelete($id)
    {
        $this->confirmingDeletionId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteBroadcast()
    {
        Broadcast::findOrFail($this->confirmingDeletionId)->delete();
        $this->showDeleteModal = false;
        $this->confirmingDeletionId = null;
        notify()->success()->title('Broadcast Deleted')->message('Announcement has been removed.')->send();
    }

    public function cancelEdit()
    {
        $this->reset(['title', 'content', 'type', 'expires_at', 'showCreateModal', 'isEditing', 'editingId']);
    }

    public function toggleActive($id)
    {
        $broadcast = Broadcast::findOrFail($id);
        $broadcast->update(['is_active' => !$broadcast->is_active]);
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.global-broadcast', [
            'broadcasts' => Broadcast::latest()->paginate(10),
        ]);
    }
}
