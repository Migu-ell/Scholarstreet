<?php

/**
 * iProg SMS API Test Script
 * 
 * This script tests the iProg SMS service integration.
 * Run: php test_iprog_sms.php
 */

// Bootstrap Laravel
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\IProgSMSService;

echo "===========================================\n";
echo "   iProg SMS API Test - ScholarStreet\n";
echo "===========================================\n\n";

$smsService = new IProgSMSService();

// Test 1: Check Credits
echo "Test 1: Checking SMS Credits...\n";
echo "-------------------------------------------\n";
$credits = $smsService->checkCredits();
echo "Status: " . ($credits['success'] ? '✓ SUCCESS' : '✗ FAILED') . "\n";
echo "Credits: " . ($credits['credits'] ?? 'N/A') . "\n";
echo "Message: " . ($credits['message'] ?? 'N/A') . "\n\n";

// Test 2: Send Test SMS (CHANGE THIS NUMBER!)
$testPhoneNumber = '09480128369'; // ⚠️ CHANGE THIS TO YOUR PHONE NUMBER!

echo "Test 2: Sending Test SMS...\n";
echo "-------------------------------------------\n";
echo "Phone Number: $testPhoneNumber\n";
echo "Message: Test SMS from ScholarStreet!\n\n";

$confirm = readline("Do you want to send a test SMS? (yes/no): ");

if (strtolower(trim($confirm)) === 'yes') {
    $result = $smsService->sendSMS($testPhoneNumber, 'Test SMS from ScholarStreet! Timestamp: ' . date('Y-m-d H:i:s'));
    
    echo "\nResult:\n";
    echo "Status: " . ($result['success'] ? '✓ SUCCESS' : '✗ FAILED') . "\n";
    echo "Provider: " . ($result['provider'] ?? 'N/A') . "\n";
    echo "Message: " . ($result['message'] ?? 'N/A') . "\n";
    
    if (isset($result['message_id'])) {
        echo "Message ID: " . $result['message_id'] . "\n\n";
        
        // Test 3: Check SMS Status
        echo "Test 3: Checking SMS Status...\n";
        echo "-------------------------------------------\n";
        sleep(2); // Wait 2 seconds
        
        $messageIds = explode(',', $result['message_id']);
        $firstMessageId = trim($messageIds[0]);
        
        $status = $smsService->checkSMSStatus($firstMessageId);
        echo "Message ID: $firstMessageId\n";
        echo "Status: " . ($status['status'] ?? 'N/A') . "\n";
        echo "Details: " . json_encode($status['message'] ?? 'N/A') . "\n\n";
    }
} else {
    echo "Test SMS sending skipped.\n\n";
}

// Test 4: Send OTP
echo "Test 4: Testing OTP Functionality...\n";
echo "-------------------------------------------\n";
$otpConfirm = readline("Do you want to test OTP sending? (yes/no): ");

if (strtolower(trim($otpConfirm)) === 'yes') {
    $otpResult = $smsService->sendOTP($testPhoneNumber);
    
    echo "\nOTP Send Result:\n";
    echo "Status: " . ($otpResult['success'] ? '✓ SUCCESS' : '✗ FAILED') . "\n";
    echo "Provider: " . ($otpResult['provider'] ?? 'N/A') . "\n";
    echo "OTP Code: " . ($otpResult['otp_code'] ?? 'N/A') . "\n";
    echo "Expires At: " . ($otpResult['expires_at'] ?? 'N/A') . "\n";
    echo "Message: " . ($otpResult['message'] ?? 'N/A') . "\n\n";
    
    if ($otpResult['success'] && isset($otpResult['otp_code'])) {
        echo "Check your phone for the OTP SMS!\n\n";
        
        $verifyOtp = readline("Enter the OTP code to verify (or press Enter to skip): ");
        
        if (!empty($verifyOtp)) {
            $verifyResult = $smsService->verifyOTP($testPhoneNumber, trim($verifyOtp));
            
            echo "\nOTP Verification Result:\n";
            echo "Status: " . ($verifyResult['success'] ? '✓ VERIFIED' : '✗ INVALID') . "\n";
            echo "Message: " . ($verifyResult['message'] ?? 'N/A') . "\n\n";
        }
    }
} else {
    echo "OTP testing skipped.\n\n";
}

// Final Summary
echo "===========================================\n";
echo "   Test Summary\n";
echo "===========================================\n";
echo "iProg API Base URL: https://sms.iprogtech.com/api/v1\n";
echo "API Token: " . substr(env('IPROG_API_TOKEN'), 0, 20) . "...\n";
echo "Current Credits: " . ($credits['credits'] ?? 'Unknown') . "\n";
echo "\nAll tests completed!\n";
echo "===========================================\n";
