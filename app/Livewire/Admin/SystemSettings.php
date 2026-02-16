<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Component;

class SystemSettings extends Component
{
    public $registration_enabled;
    public $phone_verification_required;
    public $maintenance_mode;
    public $global_tax_rate;

    protected $rules = [
        'registration_enabled' => 'boolean',
        'phone_verification_required' => 'boolean',
        'maintenance_mode' => 'boolean',
        'global_tax_rate' => 'numeric|min:0|max:100',
    ];

    public function mount()
    {
        $this->registration_enabled = (bool) Setting::get('registration_enabled', true);
        $this->phone_verification_required = (bool) Setting::get('phone_verification_required', true);
        $this->maintenance_mode = (bool) Setting::get('maintenance_mode', false);
        $this->global_tax_rate = (float) Setting::get('global_tax_rate', 0.0);
    }

    public function save()
    {
        $this->validate();

        Setting::set('registration_enabled', $this->registration_enabled, 'boolean', 'general');
        Setting::set('phone_verification_required', $this->phone_verification_required, 'boolean', 'security');
        Setting::set('maintenance_mode', $this->maintenance_mode, 'boolean', 'system');
        Setting::set('global_tax_rate', $this->global_tax_rate, 'numeric', 'finance');

        notify()->success()->title('Settings Saved')->message('Global platform configurations have been updated.')->send();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.system-settings');
    }
}
