<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Category;
use App\Enums\PaymentStatus;

class DevelopmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure roles exist
        $this->call(RoleSeeder::class);

        // 1. Create a Fixed Test Tenant (for easy login)
        $this->createTenantData('Test Tenant', 'test@example.com', 'password');

        // 2. Create 10 Random Tenants
        User::factory(10)->create()->each(function ($user) {
            $user->assignRole('user');
            // Ensure tenant_id is set
            if (!$user->tenant_id) {
                 $user->tenant_id = \Illuminate\Support\Str::slug($user->name) . '-' . $user->id;
                 $user->save();
            }
            $this->seedTenantResources($user);
        });
        
        $this->command->info("Seeding complete. Created Test Tenant + 10 Random Tenants.");
    }

    private function createTenantData(string $name, string $email, string $password): void
    {
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
        
        // Ensure tenant_id is set
        if (!$user->tenant_id) {
             $user->tenant_id = \Illuminate\Support\Str::slug($user->name) . '-' . $user->id;
             $user->save();
        }
        
        $user->assignRole('user');
        $this->seedTenantResources($user);
    }

    private function seedTenantResources(User $user): void
    {
        $this->command->info("Seeding data for Tenant: {$user->name} ({$user->tenant_id})");

        // Helper to get user_id array
        $forUser = ['user_id' => $user->id];

        // 2. Create Categories
        $categories = Category::factory(5)->create($forUser);

        // 3. Create Products
        $products = Product::factory(20)->create(array_merge($forUser, [
            'category_id' => $categories->random()->id
        ]));

        // 4. Create Customers
        $customers = Customer::factory(10)->create($forUser);

        // 5. Create Expenses
        Expense::factory(15)->create($forUser);

        // 6. Create Sales & Linked Data
        foreach ($customers as $customer) {
            // Each customer has 0-3 sales
            $sales = Sale::factory(rand(0, 3))->create(array_merge($forUser, [
                'customer_id' => $customer->id,
            ]));

            foreach ($sales as $sale) {
                // Each sale has 1-5 items
                $saleItems = SaleItem::factory(rand(1, 5))->create(array_merge($forUser, [
                    'sale_id' => $sale->id,
                    'product_id' => $products->random()->id,
                ]));

                // Recalculate Sale Total
                $totalAmount = $saleItems->sum(fn($item) => $item->quantity * $item->unit_selling_price);
                $totalCost = $saleItems->sum(fn($item) => $item->quantity * $item->unit_cost_price);

                $sale->update([
                    'total_amount' => $totalAmount,
                    'total_cost' => $totalCost
                ]);

                // Reduce Stock & Create Movement
                foreach ($saleItems as $item) {
                    $item->product->decrement('quantity_in_stock', $item->quantity);
                    
                    \App\Models\StockMovement::factory()->create(array_merge($forUser, [
                        'product_id' => $item->product_id,
                        'type' => 'sale',
                        'quantity' => -$item->quantity, // Negative for sale
                        'reference' => 'SALE-' . $sale->id,
                    ]));
                }

                // Create Payments if not CREDIT (Unpaid)
                if ($sale->payment_status !== PaymentStatus::CREDIT) {
                    Payment::factory()->create(array_merge($forUser, [
                        'sale_id' => $sale->id,
                        'customer_id' => $customer->id,
                        'amount' => $sale->payment_status === PaymentStatus::PAID ? $totalAmount : $totalAmount / 2,
                        'payment_date' => $sale->sale_date,
                    ]));
                }
            }
        }

        // 7. Create some Stock Movements (Restocks)
        foreach ($products as $product) {
            if (rand(0, 1)) {
                \App\Models\StockMovement::factory()->create(array_merge($forUser, [
                    'product_id' => $product->id,
                    'type' => 'purchase',
                    'quantity' => rand(10, 50),
                    'reference' => 'PO-' . rand(1000, 9999),
                ]));
            }
        }
    }
}
