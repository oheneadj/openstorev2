<?php

namespace Tests\Browser\Business;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class VerificationTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_business_verification_flow()
    {
        $owner = User::factory()->create();
        $business = Business::factory()->create([
            'owner_id' => $owner->id,
            'name' => 'My Startup',
        ]);
        $owner->update(['current_business_id' => $business->id]);

        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $this->browse(function (Browser $browser) use ($owner, $admin, $business) {
            // 1. Owner Uploads Docs
            $browser->loginAs($owner)
                    ->visit('/businesses/' . $business->id . '/edit')
                    ->clickLink('Verification')
                    ->waitForText('1. Business Registration Certificate')
                    ->attach('registrationDoc', __DIR__.'/test_files/document.jpg') // Requires test file
                    ->waitForText('Registration document uploaded successfully.')
                    ->attach('identityDoc', __DIR__.'/test_files/document.jpg')
                    ->waitForText('Identity document uploaded successfully.')
                    ->press('Submit for Verification')
                    ->waitForText('Verification request submitted successfully.');
            
            // 2. Admin Rejects Document
            $browser->loginAs($admin)
                    ->visit('/admin/businesses/' . $business->id)
                    ->assertSee('My Startup')
                    ->click('button[title="Reject"]') // Click reject on first doc
                    ->waitForText('Reject Document')
                    ->type('documentRejectionReason', 'Too blurry')
                    ->press('Reject Document')
                    ->waitForText('Document rejected.');

            // 3. Owner Sees Rejection
            $browser->loginAs($owner)
                    ->visit('/businesses/' . $business->id . '/edit')
                    ->clickLink('Verification')
                    ->assertSee('Rejection Reason:')
                    ->assertSee('Too blurry');

            // 4. Owner Re-uploads
            $browser->attach('registrationDoc', __DIR__.'/test_files/document.jpg')
                    ->waitForText('Registration document uploaded successfully.');

            // 5. Admin Approves All
            $browser->loginAs($admin)
                    ->visit('/admin/businesses/' . $business->id)
                    ->click('button[title="Approve"]') // Approve first
                    ->waitForText('Document approved.')
                    ->click('button[title="Approve"]') // Approve second
                    ->waitForText('Document approved.')
                    ->press('Approve Business')
                    ->waitForText('Approve Business')
                    ->type('passwordConfirmation', 'password')
                    ->press('Confirm')
                    ->waitForText('Business approved successfully.');

            $this->assertTrue($business->fresh()->is_approved);
        });
    }
}
