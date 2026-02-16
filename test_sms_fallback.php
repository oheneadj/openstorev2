<?php

use App\Services\SmsService;
use Illuminate\Support\Facades\Log;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$phone = '0206657172';
$smsService = app(SmsService::class);

echo "Testing SMS Providers with number: $phone\n";
echo "--------------------------------------------------\n";

// Test 1: Normal Send (Should use GiantSMS)
echo "Test 1: Attempting Normal Send (Primary: GiantSMS)...\n";
$success = $smsService->sendMessage($phone, 'Test message via GiantSMS (Primary)');
if ($success) {
    echo "✅ Test 1 Passed: Message sent successfully.\n";
} else {
    echo "❌ Test 1 Failed: Message failed to send.\n";
}

echo "\n--------------------------------------------------\n";

// Test 2: Simulate GiantSMS Failure (Should use mNotify)
echo "Test 2: Simulating GiantSMS Failure (Fallback: mNotify)...\n";

// We can temporarily override the config to break GiantSMS
config(['services.giantsms.base_url' => 'https://invalid-url.giantsms.com']);

$successFallback = $smsService->sendMessage($phone, 'Test message via mNotify (Fallback)');
if ($successFallback) {
    echo "✅ Test 2 Passed: Message sent successfully via Fallback.\n";
} else {
    echo "❌ Test 2 Failed: Message failed to send via Fallback.\n";
}

echo "\nCheck storage/logs/laravel.log for detailed execution logs.\n";
