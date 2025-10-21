<?php

// Test Movider SMS Service
// Run: php test_movider_sms.php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\MoviderSMSService;

echo "=== Testing Movider SMS Service ===\n\n";

$movider = new MoviderSMSService();

// Testing with number
$testNumber = 'put your test num here';
$testMessage = 'Hello from ScholarStreet! This is a test message via Movider. Your OTP system is working! 🎓';

echo "Sending SMS to: {$testNumber}\n";
echo "Message: {$testMessage}\n\n";

$result = $movider->sendSMS($testNumber, $testMessage);

echo "Result:\n";
print_r($result);

if ($result['success']) {
    echo "\n✅ SUCCESS! SMS sent via Movider!\n";
    echo "Check your phone: {$testNumber}\n";
} else {
    echo "\n❌ FAILED! Error: {$result['message']}\n";
    if (isset($result['error'])) {
        echo "Details: {$result['error']}\n";
    }
}

echo "\n=== Test Complete ===\n";
