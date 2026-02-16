<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class BusinessManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_owner_can_update_settings()
    {
        // Setup
        /** @var User $owner */
        $owner = User::factory()->create();
        $business = Business::create([
            'name' => 'Test Business',
            'slug' => 'test-business',
            'owner_id' => $owner->id,
            'is_approved' => true,
        ]);
        $business->users()->attach($owner->id, ['role' => 'owner']);
        $owner->current_business_id = $business->id;
        $owner->save();

        $this->actingAs($owner);

        // Test Edit Component
        Livewire::test(\App\Livewire\Businesses\EditBusiness::class, ['business' => $business])
            ->set('name', 'Updated Name')
            ->call('updateBusiness')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('businesses', [
            'id' => $business->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_business_owner_can_invite_user()
    {
        /** @var User $owner */
        $owner = User::factory()->create();
        $business = Business::create([
            'name' => 'Test Business',
            'slug' => 'test-business',
            'owner_id' => $owner->id,
            'is_approved' => true,
        ]);
        $business->users()->attach($owner->id, ['role' => 'owner']);
        $owner->current_business_id = $business->id;
        $owner->save();

        $userToInvite = User::factory()->create(['email' => 'invitee@example.com']);

        $this->actingAs($owner);

        Livewire::test(\App\Livewire\Businesses\EditBusiness::class, ['business' => $business])
            ->set('inviteEmail', 'invitee@example.com')
            ->set('inviteRole', 'member')
            ->call('inviteUser')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('business_user', [
            'business_id' => $business->id,
            'user_id' => $userToInvite->id,
            'role' => 'member',
        ]);
    }

    public function test_super_admin_can_approve_business()
    {
        // Create Super Admin Role if not exists
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        /** @var User $admin */
        $admin = User::factory()->create();
        $admin->assignRole($role);
        // Admin needs a current business context or tenant check might fail if strict?
        // CheckTenant middleware: if (!$user->hasBusiness($business->id) && !$user->hasRole('super_admin'))
        // But admin route `admin/businesses` is inside `{tenant}` group?
        // Yes: Route::middleware(['role:super_admin'])->group(...) inside ->prefix('{tenant}')
        // This seems wrong? Admin routes should probably be global or accessible via any tenant 
        // OR the admin dashboard is separate.
        // For now, let's assume admin accesses via their own "default" business context or any.
        
        // Let's verify route structure:
        // Route::get('admin/businesses', ...) is inside prefix('{tenant}').
        // So validation requires a tenant.
        
        // Let's give admin a business context
        $adminBusiness = Business::create([
            'name' => 'Admin Business',
            'slug' => 'admin-business',
            'owner_id' => $admin->id,
            'is_approved' => true
        ]);
        $admin->current_business_id = $adminBusiness->id;
        $admin->save();
        $admin->businesses()->attach($adminBusiness->id, ['role' => 'owner']);

        $business = Business::create([
            'name' => 'Pending Business',
            'slug' => 'pending',
            'owner_id' => $admin->id, 
            'is_approved' => false,
        ]);

        $this->actingAs($admin);

        // Livewire test bypasses middleware usually, but let's see.
        Livewire::test(\App\Livewire\Admin\ListBusinesses::class)
            ->call('approve', $business->id);

        $this->assertDatabaseHas('businesses', [
            'id' => $business->id,
            'is_approved' => true,
        ]);
    }

    public function test_non_owner_cannot_access_settings()
    {
        /** @var User $owner */
        $owner = User::factory()->create();
        $business = Business::create([
            'name' => 'Test Business',
            'slug' => 'test-business',
            'owner_id' => $owner->id,
            'is_approved' => true
        ]);
        
        /** @var User $outsider */
        $outsider = User::factory()->create();

        $this->actingAs($outsider);

        $response = $this->get(route('businesses.edit', ['business' => $business, 'tenant' => $business->slug]));
        $response->assertStatus(403);
    }
}
