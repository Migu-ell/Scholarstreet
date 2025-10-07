@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">SMS Settings</h1>
        <p class="text-gray-600">Configure your Semaphore SMS integration</p>
    </div>

    <!-- Semaphore Setup Instructions -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4 text-blue-800">🚀 How to Setup Semaphore SMS</h2>
        
        <div class="space-y-4">
            <div>
                <h3 class="font-semibold text-blue-700 mb-2">Step 1: Create Semaphore Account</h3>
                <p class="text-sm text-blue-600">
                    1. Go to <a href="https://semaphore.co" target="_blank" class="underline">semaphore.co</a><br>
                    2. Sign up for a free account<br>
                    3. Verify your phone number
                </p>
            </div>
            
            <div>
                <h3 class="font-semibold text-blue-700 mb-2">Step 2: Get API Key</h3>
                <p class="text-sm text-blue-600">
                    1. Login to your Semaphore dashboard<br>
                    2. Go to "API" section<br>
                    3. Copy your API Key
                </p>
            </div>
            
            <div>
                <h3 class="font-semibold text-blue-700 mb-2">Step 3: Update .env File</h3>
                <div class="bg-gray-900 text-green-400 p-3 rounded text-sm mt-2">
                    <code>
                        SEMAPHORE_API_KEY=your_actual_api_key_here<br>
                        SEMAPHORE_SENDER_NAME=ScholarSt
                    </code>
                </div>
            </div>
            
            <div>
                <h3 class="font-semibold text-blue-700 mb-2">Step 4: Test SMS</h3>
                <p class="text-sm text-blue-600">
                    Use the "Check SMS Balance" button to verify your setup is working.
                </p>
            </div>
        </div>
    </div>

    <!-- Current Configuration -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">📋 Current Configuration</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">API Key Status</label>
                <div class="flex items-center">
                    @if(config('services.sms.semaphore.api_key') && config('services.sms.semaphore.api_key') !== 'your_semaphore_api_key_here')
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">✅ Configured</span>
                    @else
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">❌ Not Configured</span>
                    @endif
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sender Name</label>
                <div class="bg-gray-100 px-3 py-2 rounded border">
                    {{ config('services.sms.semaphore.sender_name') ?: 'Not set' }}
                </div>
            </div>
        </div>
        
        <div class="mt-6 flex gap-4">
            <button onclick="checkSMSBalance()" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                💳 Check SMS Balance
            </button>
            <button onclick="sendTestSMS()" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition duration-200">
                📱 Send Test SMS
            </button>
        </div>
    </div>

    <!-- SMS Pricing Info -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">💰 Semaphore Pricing (Philippines)</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Local SMS</h3>
                <p class="text-2xl font-bold text-blue-600">₱2.50</p>
                <p class="text-sm text-gray-600">per SMS within Philippines</p>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Minimum Load</h3>
                <p class="text-2xl font-bold text-green-600">₱100</p>
                <p class="text-sm text-gray-600">40 SMS messages</p>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Character Limit</h3>
                <p class="text-2xl font-bold text-purple-600">160</p>
                <p class="text-sm text-gray-600">characters per SMS</p>
            </div>
        </div>
        
        <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <p class="text-sm text-yellow-800">
                <strong>💡 Tip:</strong> Longer messages are automatically split into multiple SMS and charged accordingly. 
                Keep messages under 160 characters to minimize costs.
            </p>
        </div>
    </div>
</div>

<script>
function checkSMSBalance() {
    fetch('{{ route("notifications.sms-balance") }}')
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('❌ Error: ' + data.error + '\n\nPlease check your Semaphore API key in the .env file.');
            } else {
                alert('✅ SMS Balance Check Successful!\n\n' +
                      'Balance: ₱' + (data.credit_balance || 'N/A') + '\n' +
                      'Account: ' + (data.account_name || 'N/A') + '\n' +
                      'Status: ' + (data.status || 'N/A'));
            }
        })
        .catch(error => {
            alert('❌ Connection Error\n\nCould not connect to Semaphore API. Please check your internet connection and API key.');
        });
}

function sendTestSMS() {
    const phone = prompt('Enter your phone number for test SMS (format: 09xxxxxxxxx):');
    if (!phone) return;
    
    // Simple test - in a real app, you'd make an API call to your controller
    alert('🚧 Test SMS Feature\n\nIn production, this would send a test SMS to: ' + phone + '\n\nMessage: "Test SMS from Scholar Street system. Setup successful!"');
}
</script>
@endsection