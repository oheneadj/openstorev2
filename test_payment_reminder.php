<?php

use App\Models\User;
use App\Models\Business;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Notifications\PaymentReminder;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing Payment Reminder Notification...\n";
echo "--------------------------------------------------\n";

// 1. Create Dummy Data
$user = User::first() ?? User::create([
    'name' => 'Test User',
    'email' => 'testuser@example.com',
    'password' => bcrypt('password'),
]);

$business = Business::create([
    'owner_id' => $user->id,
    'name' => 'Test Business',
    'slug' => 'test-business-' . uniqid(),
    'phone_number' => '0206657172',
    'is_approved' => true,
]);
$customer = Customer::create([
    'business_id' => $business->id,
    'name' => 'Test Customer',
    'phone' => '0206657172', // Using the test number provided
    'email' => 'testcustomer@example.com',
]);

$sale = Sale::create([
    'business_id' => $business->id,
    'customer_id' => $customer->id,
    'sale_date' => now(),
    'total_amount' => 100.00,
    'total_cost' => 80.00,
    'amount_paid' => 20.00,
    'payment_status' => 'partial',
    'payment_method' => 'cash',
]);

echo "Created Sale #{$sale->id} for Customer {$customer->name} ({$customer->phone})\n";

// 2. Trigger Notification
echo "Sending Notification...\n";

try {
    $customer->notify(new PaymentReminder($sale));
    echo "✅ Notification dispatched.\n";
} catch (\Exception $e) {
    echo "❌ Notification failed: " . $e->getMessage() . "\n";
}

echo "\n--------------------------------------------------\n";
echo "Check storage/logs/laravel.log for SMS logs and mail logs (if mail driver is log).\n";

// Clean up (optional, but good practice if not using refresh database)
// $sale->delete();
// $customer->delete();
// $business->delete();
// $user->delete();
