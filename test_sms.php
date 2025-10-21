<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Testing Android SMS Gateway ===\n\n";

$smsService = new App\Services\UnifiedSMSService();
$result = $smsService->testSMS('put your test num here');

echo "Provider: " . ($result['provider'] ?? 'unknown') . "\n";
echo "Success: " . ($result['success'] ? 'YES' : 'NO') . "\n";
echo "Message: " . ($result['message'] ?? 'no message') . "\n";
if (isset($result['message_id'])) {
    echo "Message ID: " . $result['message_id'] . "\n";
}

echo "\n=== Test Complete ===\n";
