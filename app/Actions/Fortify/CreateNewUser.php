<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        if (!\App\Models\Setting::get('registration_enabled', true)) {
            abort(403, 'User registration is currently disabled by the administrator.');
        }

        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
        ])->validate();

        notify()->success()->title('Welcome')->message('Account successfully created! Welcome to OpenStores.')->send();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
        ]);

        $user->notify(new \App\Notifications\WelcomeEmail());

        // Check for pending business invitations
        $invitations = \App\Models\BusinessInvitation::where('email', $user->email)
            ->where('status', 'pending')
            ->get();

        foreach ($invitations as $invitation) {
            $user->notify(new \App\Notifications\BusinessInvitationNotification(
                $invitation->business,
                $invitation->role,
                $invitation->token
            ));
        }

        return $user;
    }
}
