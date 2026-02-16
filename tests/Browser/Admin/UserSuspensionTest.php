<?php

namespace Tests\Browser\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class UserSuspensionTest extends DuskTestCase
{
    // use DatabaseMigrations;

    public function test_admin_can_suspend_and_unsuspend_user()
    {
        $admin = User::factory()->create([
            'password' => bcrypt('password'), // Plaintext 'password' worked in successful login? No, wait.
            // Plaintext in test 'password' => 'password' worked? No, it failed redirection.
            // But if I assume standard auth works... I'll use bcrypt.
            'tenant_id' => 'admin-tenant',
        ]);
        $admin->assignRole('super_admin');
        
        $targetUser = User::factory()->create([
            'name' => 'Bad User',
            'email' => 'bad' . uniqid() . '@example.com',
            'tenant_id' => 'admin-tenant',
        ]);

        $this->browse(function (Browser $browser) use ($admin, $targetUser) {
            $browser->visit('/login')
                    ->type('input[name="email"]', $admin->email)
                    ->type('input[name="password"]', 'password')
                    ->press('button[type="submit"]')
                    ->waitForText('Dashboard') // Ensure login worked
                    ->visit('/admin-tenant/admin/users')
                    ->waitForText('Management')
                    ->assertSee($targetUser->name)
                    ->press('Suspend') 
                    ->waitForText('Suspend User')
                    ->type('suspensionReason', 'Violation of terms')
                    ->type('passwordConfirmation', 'password') 
                    ->press('Suspend User')
                    ->waitForText('User suspended successfully.')
                    ->assertSee('Suspended');

            // Verify database state
            $this->assertTrue($targetUser->fresh()->is_suspended);
            $this->assertEquals('Violation of terms', $targetUser->fresh()->suspension_reason);

            // Unsuspend flow
            $browser->press('Unsuspend')
                    ->waitForText('Unsuspend User')
                    ->type('passwordConfirmation', 'password')
                    ->press('Unsuspend User')
                    ->waitForText('User unsuspended successfully.')
                    ->assertSee('Active');

            $this->assertFalse($targetUser->fresh()->is_suspended);
        });
    }

    public function test_suspended_user_cannot_login()
    {
        $user = User::factory()->create([
            'is_suspended' => true,
            'suspension_reason' => 'Banned',
            'password' => bcrypt('password'),
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->visit('/login')
                    ->type('input[name="email"]', $user->email)
                    ->type('input[name="password"]', 'password')
                    ->press('button[type="submit"]')
                    ->assertPathIs('/login')
                    ->assertGuest();
        });
    }
}
