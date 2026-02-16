<?php

namespace Tests\Browser\Notifications;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class NotificationTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_details_drawer_notifications()
    {
        $user = User::factory()->create();
        
        // Seed a notification
        $user->notify(new \App\Notifications\UserStatusUpdated('Active', null));

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                    ->visit('/dashboard')
                    ->assertSee($user->name)
                    // Open Notification Drawer
                    ->click('button .icon-[tabler--bell]') 
                    ->waitForText('Notifications')
                    ->assertSee('Active')
                    ->assertSee('Status Updated')
                    // Mark as read
                    ->clickLink('Mark all as read')
                    ->waitForText('All notifications marked as read.');
            
            $this->assertEquals(0, $user->unreadNotifications()->count());
        });
    }
}
