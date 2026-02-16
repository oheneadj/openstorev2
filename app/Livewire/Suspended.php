<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.auth')]
class Suspended extends Component
{
    public function mount()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user || !$user->is_suspended) {
            return redirect()->route('home');
        }
    }

    public function render()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        return view('livewire.suspended', [
            'reason' => $user->suspension_reason ?: 'No reason provided.'
        ]);
    }
}
