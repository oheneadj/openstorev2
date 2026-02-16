<?php

namespace App\Listeners;

use Illuminate\Events\Dispatcher;
use Lab404\Impersonate\Events\TakeImpersonation;
use Lab404\Impersonate\Events\LeaveImpersonation;

class LogImpersonation
{
    public function subscribe(Dispatcher $events): array
    {
        return [
            TakeImpersonation::class => 'handleImpersonationStarted',
            LeaveImpersonation::class => 'handleImpersonationStopped',
        ];
    }

    public function handleImpersonationStarted(TakeImpersonation $event): void
    {
        /** @var \Illuminate\Database\Eloquent\Model $impersonator */
        $impersonator = $event->impersonator;
        /** @var \Illuminate\Database\Eloquent\Model $impersonated */
        $impersonated = $event->impersonated;

        activity('impersonation')
            ->causedBy($impersonator)
            ->performedOn($impersonated)
            ->log('Admin started impersonating user');
    }

    public function handleImpersonationStopped(LeaveImpersonation $event): void
    {
        /** @var \Illuminate\Database\Eloquent\Model $impersonator */
        $impersonator = $event->impersonator;
        /** @var \Illuminate\Database\Eloquent\Model $impersonated */
        $impersonated = $event->impersonated;

        activity('impersonation')
            ->causedBy($impersonator)
            ->performedOn($impersonated)
            ->log('Admin stopped impersonation');
    }
}
