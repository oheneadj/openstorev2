<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Sale;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AdminChartSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding historical data for Admin charts...');

        // 1. Create half a dozen businesses if we don't have enough
        if (Business::count() < 5) {
            for ($i = 0; $i < 6; $i++) {
                $owner = User::factory()->create();
                $name = fake()->company();
                Business::create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'owner_id' => $owner->id,
                    'verification_status' => Business::STATUS_VERIFIED,
                    'is_approved' => true,
                    'created_at' => now()->subMonths(rand(0, 10)),
                ]);
            }
        }

        $businesses = Business::all();
        $users = User::all();

        // 2. Generate Sales for the last 12 months for various businesses
        for ($i = 11; $i >= 0; $i--) {
            $monthDate = now()->subMonths($i);
            $this->command->info("Seeding month: " . $monthDate->format('M Y'));

            // Create some users in this month
            User::factory(rand(2, 5))->create([
                'created_at' => $monthDate->copy()->addDays(rand(1, 25)),
            ]);

            // Create some businesses in this month (occasionally)
            if (rand(0, 1)) {
                $compName = fake()->company();
                Business::create([
                    'name' => $compName,
                    'slug' => Str::slug($compName),
                    'owner_id' => User::factory()->create()->id,
                    'verification_status' => Business::STATUS_VERIFIED,
                    'is_approved' => true,
                    'created_at' => $monthDate->copy()->addDays(rand(1, 25)),
                ]);
            }

            // Generate sales for each business
            foreach ($businesses as $business) {
                $salesCount = rand(5, 15);
                for ($s = 0; $s < $salesCount; $s++) {
                    $saleDate = $monthDate->copy()->addDays(rand(1, 25))->addHours(rand(0, 23));
                    
                    // Create a customer if none exist for this business
                    $customer = Customer::where('user_id', $business->owner_id)->first() 
                                ?? Customer::factory()->create(['user_id' => $business->owner_id]);

                    Sale::create([
                        'business_id' => $business->id,
                        'customer_id' => $customer->id,
                        'user_id' => $business->owner_id,
                        'sale_date' => $saleDate,
                        'total_amount' => rand(50, 500) + (rand(0, 99) / 100),
                        'total_cost' => rand(20, 200),
                        'payment_status' => \App\Enums\PaymentStatus::PAID,
                        'created_at' => $saleDate,
                        'updated_at' => $saleDate,
                    ]);
                }
            }
        }

        $this->command->info('Admin Chart Seeding Complete.');
    }
}
