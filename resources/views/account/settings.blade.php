@extends('layouts.admin')

@section('title', 'Account Settings')

@section('content')
    <div class="bg-[#d10000] text-white rounded-lg p-6 mb-8 shadow-sm">
        <h1 class="text-2xl font-semibold flex items-center gap-2">⚙️ Account Settings</h1>
        <p class="text-red-100 text-sm">Manage credential security, phone number, and identity.</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Your Account</h2>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6 text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li id="error-message">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Current Information -->
        <div class="mb-10">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Current Account Information</h3>
            <div class="bg-gray-50 p-5 rounded-lg border border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div>
                        <div class="text-gray-500 uppercase tracking-wide text-xs font-medium mb-1">Username</div>
                        <div class="font-medium text-gray-900">{{ $admin->name }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500 uppercase tracking-wide text-xs font-medium mb-1">Email</div>
                        <div class="font-medium text-gray-900">{{ $admin->email }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500 uppercase tracking-wide text-xs font-medium mb-1">Phone Number</div>
                        <div class="font-medium text-gray-900">{{ $admin->phone_number ?? 'Not set' }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500 uppercase tracking-wide text-xs font-medium mb-1">Account Created</div>
                        <div class="font-medium text-gray-900">{{ $admin->created_at->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Email Update -->
        <div class="mb-12">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Update Email</h3>
            <p class="text-sm text-gray-600 mb-4">Change your account email address. An OTP code will be sent to your current email for verification.</p>
            <form action="{{ route('account.email-update') }}" method="POST" class="max-w-md space-y-4">
                @csrf
                <div>
                    <label for="new_email" class="block text-sm font-medium text-gray-700">New Email Address</label>
                    <input type="email" id="new_email" name="new_email" value="{{ old('new_email') }}" placeholder="newemail@example.com" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#009933] focus:border-[#009933]" required>
                </div>
                <div>
                    <label for="new_email_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Email Address</label>
                    <input type="email" id="new_email_confirmation" name="new_email_confirmation" placeholder="newemail@example.com" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#009933] focus:border-[#009933]" required>
                    <p class="text-xs text-gray-500 mt-1">💡 Tip: Copy-paste your email to avoid typos!</p>
                </div>
                <div>
                    <label for="current_password_email" class="block text-sm font-medium text-gray-700">Current Password</label>
                    <input type="password" id="current_password_email" name="current_password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#009933] focus:border-[#009933]" required>
                </div>
                <button type="submit" class="inline-flex items-center gap-1 bg-[#009933] hover:bg-[#007722] text-white px-4 py-2 rounded-md text-sm font-medium">Request Email Change</button>
            </form>
        </div>

        <!-- Phone Number Update -->
        <div class="mb-12">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Phone Number</h3>
            <p class="text-sm text-gray-600 mb-4">Your phone number is required to receive OTP codes for security verification when changing your username or password.</p>
            <form action="{{ route('account.phone-update') }}" method="POST" class="max-w-md space-y-4">
                @csrf
                <div>
                    <label for="phone_number" class="block text-sm font-medium text-gray-700">Phone Number</label>
                    <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number', $admin->phone_number) }}" placeholder="09XXXXXXXXX" pattern="^09[0-9]{9}$" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#009933] focus:border-[#009933]" required>
                    <p class="text-xs text-gray-500 mt-1">Format: 09XXXXXXXXX (Philippine mobile number)</p>
                </div>
                <div>
                    <label for="current_password_phone" class="block text-sm font-medium text-gray-700">Current Password</label>
                    <input type="password" id="current_password_phone" name="current_password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#009933] focus:border-[#009933]" required>
                </div>
                <button type="submit" class="inline-flex items-center gap-1 bg-[#009933] hover:bg-[#007722] text-white px-4 py-2 rounded-md text-sm font-medium">Update Phone Number</button>
            </form>
        </div>

        <!-- Username Change -->
        <div class="mb-12">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Change Username</h3>
            <p class="text-sm text-gray-600 mb-4">Changing your username requires SMS verification for security.</p>
            <form action="{{ route('account.username-change') }}" method="POST" class="max-w-md space-y-4">
                @csrf
                <div>
                    <label for="new_username" class="block text-sm font-medium text-gray-700">New Username</label>
                    <input type="text" id="new_username" name="new_username" value="{{ old('new_username') }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#009933] focus:border-[#009933]" required>
                </div>
                <div>
                    <label for="current_password_username" class="block text-sm font-medium text-gray-700">Current Password</label>
                    <input type="password" id="current_password_username" name="current_password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#009933] focus:border-[#009933]" required>
                </div>
                <button type="submit" class="inline-flex items-center gap-1 bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-md text-sm font-medium">Request Username Change</button>
            </form>
        </div>

        <!-- Password Change -->
        <div class="mb-12">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Change Password</h3>
            <p class="text-sm text-gray-600 mb-4">Changing your password requires SMS verification for security.</p>
            <form action="{{ route('account.password-change') }}" method="POST" class="max-w-md space-y-4">
                @csrf
                <div>
                    <label for="current_password_change" class="block text-sm font-medium text-gray-700">Current Password</label>
                    <input type="password" id="current_password_change" name="current_password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#009933] focus:border-[#009933]" required>
                </div>
                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#009933] focus:border-[#009933]" required>
                    <p class="text-xs text-gray-500 mt-1">Minimum 8 characters</p>
                </div>
                <div>
                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#009933] focus:border-[#009933]" required>
                </div>
                <button type="submit" class="inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium">Request Password Change</button>
            </form>
        </div>

        <div class="bg-red-50 border border-red-200 rounded-lg p-5">
            <div class="flex items-start gap-3">
                <svg class="h-5 w-5 text-[#d10000] mt-0.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                <div class="flex-1">
                    <p class="text-sm text-red-800 leading-relaxed mb-2"><strong>Security Notice:</strong></p>
                    <ul class="text-sm text-red-800 leading-relaxed list-disc list-inside space-y-1">
                        <li><strong>Email changes:</strong> OTP code sent to your current email</li>
                        <li><strong>Username & Password changes:</strong> OTP code sent via SMS</li>
                        <li><strong>Phone number changes:</strong> Requires current password</li>
                    </ul>
                    <p class="text-xs text-red-700 mt-2">Make sure you have access to your email and phone to receive OTP codes.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Real-time countdown for rate limit error messages
        document.addEventListener('DOMContentLoaded', function() {
            const errorMessage = document.getElementById('error-message');
            if (errorMessage) {
                const text = errorMessage.textContent;
                // Check if it's a rate limit error with seconds
                const match = text.match(/wait (\d+) seconds/i);
                if (match) {
                    let secondsLeft = parseInt(match[1]);
                    
                    const countdown = setInterval(function() {
                        secondsLeft--;
                        
                        if (secondsLeft > 0) {
                            errorMessage.textContent = text.replace(/\d+ seconds/, secondsLeft + ' seconds');
                        } else {
                            errorMessage.textContent = 'You can now request another OTP. Please refresh the page.';
                            errorMessage.parentElement.parentElement.className = 'bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-6 text-sm';
                            clearInterval(countdown);
                        }
                    }, 1000);
                }
            }
        });
    </script>
@endsection