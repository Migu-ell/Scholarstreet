<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== SMS Provider Debug Test ===\n\n";

// Check .env value
echo "1. SMS_PROVIDER from .env: " . env('SMS_PROVIDER') . "\n\n";

// Check which service is being used
$smsService = new App\Services\UnifiedSMSService();
echo "2. Active Provider: " . $smsService->getProvider() . "\n\n";

// Check Movider credentials
echo "3. Movider API Key: " . (env('MOVIDER_API_KEY') ? 'Set ✓' : 'Not set ✗') . "\n";
echo "4. Movider API Secret: " . (env('MOVIDER_API_SECRET') ? 'Set ✓' : 'Not set ✗') . "\n\n";

// Check Android SMS Gateway (might be interfering)
echo "5. Android SMS Gateway URL: " . (env('ANDROID_SMS_GATEWAY_URL') ? env('ANDROID_SMS_GATEWAY_URL') : 'Not set') . "\n\n";

echo "=== Test Complete ===\n";
echo "\nIf provider is 'movider' but SMS isn't working, check:\n";
echo "- Is Android SMS Gateway app running? (it might intercept)\n";
echo "- Is Movider balance sufficient? ($0.98 remaining)\n";
echo "- Check Laravel logs for actual error messages\n";
