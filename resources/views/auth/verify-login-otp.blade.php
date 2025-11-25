@extends('layouts.admin')

@section('title', 'Verify Login OTP')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb-modern mb-8">
    <a href="{{ route('login') }}">Login</a>
    <span class="active">Verify OTP</span>
</div>

<div class="max-w-lg mx-auto">
    <div class="card-modern p-6">
        <div class="text-center mb-4">
            <i class="fas fa-shield-alt text-red-600 text-3xl mb-2"></i>
            <h2 class="heading-primary">Enter Login OTP</h2>
            <p class="text-muted">Enter the 6-digit code sent to your phone or email.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error mb-4">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('login.verify-otp.submit') }}" class="space-y-6">
            @csrf

            <div class="text-center">
                <label for="otp_code" class="form-label">6-Digit OTP Code</label>
                <input type="text" name="otp_code" id="otp_code" maxlength="6" required pattern="[0-9]{6}" placeholder="000000" autofocus
                    class="form-input text-center text-2xl tracking-widest font-bold max-w-xs mx-auto">
            </div>
               <div class="flex gap-3">
                <button type="submit" class="btn-primary flex-1">
                    <i class="fas fa-check"></i> Verify & Login
                </button>
                <a href="{{ route('login') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    (function(){
        const otpInput = document.getElementById('otp_code');
        if(!otpInput) return;
        otpInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length === 6) {
                setTimeout(() => this.form.submit(), 200);
            }
        });
    })();
</script>

@endsection
