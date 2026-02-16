<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Essential System Seeds (Production & Local)
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class, 
        ]);
        
        // 2. Create Super Admin (Production & Local)
        $this->call(SuperAdminSeeder::class);

        // 3. Dummy Data (Local/Testing Only)
        if (!app()->isProduction()) {
            $this->call(DevelopmentSeeder::class);
        }
    }
}
