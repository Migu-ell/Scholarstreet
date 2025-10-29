@extends('layouts.admin')

@section('title', 'Verify OTP')

@section('content')
<div class="flex items-center justify-center py-12">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-lg shadow-lg">
        <div>
            <h2 class="text-center text-3xl font-extrabold text-gray-900">
                🔐 Verify Your Identity
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Enter the OTP code sent to your device
            </p>
            @if(isset($purpose))
                <div class="mt-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        {{ ucwords(str_replace('_', ' ', $purpose)) }}
                    </span>
                </div>
            @endif
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4">
                <p class="text-sm text-green-700">{{ session('success') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-400 p-4">
                @foreach($errors->all() as $error)
                    <p class="text-sm text-red-700">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
            <p class="text-sm text-blue-700">
                <strong>⏱️ Important:</strong> Your OTP code is valid for 5 minutes.
                @if(isset($purpose) && str_contains($purpose, 'email'))
                    Check your email inbox (and spam folder).
                @else
                    Check your phone for the SMS message.
                @endif
            </p>
        </div>

        <form method="POST" action="{{ route('account.verify-otp.submit') }}" class="mt-8 space-y-6">
            @csrf

            <div>
                <label for="otp_code" class="block text-sm font-medium text-gray-700">
                    6-Digit OTP Code
                </label>
                <input
                    type="text"
                    id="otp_code"
                    name="otp_code"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    placeholder="000000"
                    required
                    autofocus
                    autocomplete="off"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-center text-2xl tracking-widest font-bold focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                ✓ Verify & Continue
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('account.settings') }}" class="text-sm text-blue-600 hover:text-blue-500">
                ← Cancel and return to settings
            </a>
        </div>
    </div>
</div>

<script>
    // Prevent browser back button caching
    window.onload = function() {
        if (performance.navigation.type === 2) {
            window.location.href = "{{ route('account.settings') }}";
        }
    };

    // Auto-submit when 6 digits entered
    const otpInput = document.getElementById('otp_code');
    otpInput.addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length === 6) {
            setTimeout(() => this.form.submit(), 300);
        }
    });
</script>
@endsection

