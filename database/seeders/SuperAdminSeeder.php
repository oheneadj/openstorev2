<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure the super_admin role exists
        $role = Role::firstOrCreate(['name' => 'super_admin']);

        // Create the super admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        // Assign the role
        $admin->assignRole($role);

        // Create a default business for the super admin if they don't have one
        $business = \App\Models\Business::firstOrCreate(
            ['slug' => 'super-admin-' . $admin->id],
            [
                'name' => 'System Administration',
                'owner_id' => $admin->id,
                'verification_status' => 'verified',
                'is_approved' => true,
            ]
        );

        // Ensure user is attached to the business
        if (!$admin->hasBusiness($business->id)) {
            $business->users()->attach($admin->id, ['role' => 'owner']);
        }

        // Set as current business
        $admin->current_business_id = $business->id;
        $admin->tenant_id = $business->slug;
        $admin->save();

        $this->command->info('Super Admin created: admin@admin.com / password');
        $this->command->info('Default Business: ' . $business->slug);
    }
}
