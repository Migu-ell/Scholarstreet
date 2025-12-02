<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Testing iProg SMS Service ===\n\n";

$smsService = new App\Services\IProgSMSService();

// Check credits first
echo "Checking SMS credits...\n";
$credits = $smsService->checkCredits();
echo "Credits: " . ($credits['credits'] ?? 'unknown') . "\n\n";

// Send test SMS
echo "Sending test SMS...\n";
$result = $smsService->sendSMS('09171234567', 'Test message from ScholarStreet!');

echo "Provider: " . ($result['provider'] ?? 'iProg') . "\n";
echo "Success: " . ($result['success'] ? 'YES' : 'NO') . "\n";
echo "Message: " . ($result['message'] ?? 'no message') . "\n";
if (isset($result['message_id'])) {
    echo "Message ID: " . $result['message_id'] . "\n";
}

echo "\n=== Test Complete ===\n";
