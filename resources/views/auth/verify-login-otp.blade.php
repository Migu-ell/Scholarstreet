@extends('layouts.app')

@section('title', 'Verify Login OTP')

@section('content')
<div class="flex items-center justify-center py-12">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-lg shadow-lg">
        <div>
            <h2 class="text-center text-3xl font-extrabold text-gray-900">Enter Login OTP</h2>
            <p class="mt-2 text-center text-sm text-gray-600">Enter the 6-digit code we sent to your phone or email.</p>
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

        <form method="POST" action="{{ route('login.verify-otp.submit') }}" class="mt-8 space-y-6">
            @csrf

            <div>
                <label for="otp_code" class="block text-sm font-medium text-gray-700">6-Digit OTP Code</label>
                <input type="text" name="otp_code" id="otp_code" maxlength="6" required pattern="[0-9]{6}" placeholder="000000" autofocus
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-center text-2xl tracking-widest font-bold focus:outline-none focus:ring-[#009933] focus:border-[#009933]">
            </div>

            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#009933] hover:bg-[#007722]">
                Verify & Login
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="text-sm text-[#d10000] hover:text-red-700">← Back to login</a>
        </div>
    </div>
</div>

<script>
    const otpInput = document.getElementById('otp_code');
    otpInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length === 6) {
            setTimeout(() => this.form.submit(), 200);
        }
    });
</script>
@endsection
