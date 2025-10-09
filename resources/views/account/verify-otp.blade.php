@extends('layouts.admin')

@section('title', 'Verify OTP')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-8 border border-gray-200">
        <div class="mb-6 text-center">
            <div>
                <h2 class="text-2xl font-semibold text-gray-900 mb-2">🔐 Verify Security Code</h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    @if($purpose === 'username_change')
                        Enter the 6-digit code sent to your phone via SMS to complete username change.
                    @elseif($purpose === 'password_change')
                        Enter the 6-digit code sent to your phone via SMS to complete password change.
                    @elseif($purpose === 'email_change')
                        Enter the 6-digit code sent to your current email to complete email change.
                    @else
                        Enter the 6-digit verification code.
                    @endif
                </p>
            </div>
        </div>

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
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('account.verify-otp.submit') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="otp_code" class="block text-sm font-medium text-gray-700 mb-1">OTP Code</label>
                <input id="otp_code" name="otp_code" type="text" maxlength="6" pattern="[0-9]{6}" placeholder="000000" class="tracking-widest text-center text-2xl font-semibold w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" required autofocus>
                <p class="mt-2 text-xs text-gray-500 text-center">Enter the 6-digit code exactly as received</p>
            </div>
            <div class="flex flex-col space-y-3">
                <button type="submit" class="inline-flex justify-center items-center gap-2 w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" /></svg>
                    Verify & Complete
                </button>
                <a href="{{ route('account.settings') }}" class="inline-flex justify-center items-center gap-2 w-full border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 px-4 py-2">Cancel</a>
            </div>
        </form>

        <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-lg p-5 text-sm">
            <div class="flex items-start gap-3">
                <svg class="h-5 w-5 text-yellow-500 mt-0.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                <p class="text-yellow-800 leading-relaxed"><strong>Important:</strong><br>• The security code is valid for 5 minutes only<br>• Check your SMS messages for the 6-digit code<br>• If you don't receive the code, ensure your phone has signal<br>• Each verification attempt costs ₱2.50</p>
            </div>
        </div>
    </div>
</div>

<script>
    // Only allow numbers in OTP input (no auto-submit for security)
    const input = document.getElementById('otp_code');
    input.addEventListener('input', function() {
        // Remove non-numeric characters and limit to 6 digits
        this.value = this.value.replace(/[^0-9]/g, '').slice(0,6);
    });
</script>
@endsection