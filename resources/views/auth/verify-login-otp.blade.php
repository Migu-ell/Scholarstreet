@extends('layouts.otp')

@section('title', 'Verify Login OTP')

@section('content')
<div class="otp-card">
    <div class="otp-logo">
        <i class="fas fa-shield-alt"></i>
    </div>
    
    <h1 class="otp-title">Verify Your Identity</h1>
    <p class="otp-subtitle">
        Enter the 6-digit code sent to your phone or email to complete your login.
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login.verify-otp.submit') }}" id="otpForm">
        @csrf
        
        <div class="otp-inputs">
            @for($i = 0; $i < 6; $i++)
                <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" 
                       class="otp-input" id="otp_{{ $i }}" data-index="{{ $i }}" autocomplete="off">
            @endfor
        </div>
        
        <input type="hidden" name="otp_code" id="otp_code_hidden">

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-check"></i> Verify & Login
        </button>
        
        <div class="timer-text">
            Code expires in <span id="timer">5:00</span>
        </div>
    </form>
    
    <a href="{{ route('login') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Login
    </a>
</div>
@endsection

@section('scripts')
<script>
(function(){
    const inputs = Array.from(document.querySelectorAll('.otp-input'));
    const hiddenInput = document.getElementById('otp_code_hidden');
    
    // Focus first input
    inputs[0].focus();
    
    function updateHidden() {
        const code = inputs.map(i => i.value || '').join('');
        hiddenInput.value = code;
        return code;
    }
    
    inputs.forEach((input, idx) => {
        input.addEventListener('input', function(e) {
            // Only allow numbers
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // Update filled state
            if (this.value) {
                this.classList.add('filled');
            } else {
                this.classList.remove('filled');
            }
            
            // Move to next input
            if (this.value.length === 1 && idx < inputs.length - 1) {
                inputs[idx + 1].focus();
            }
            
            // Auto-submit when all filled
            const code = updateHidden();
            if (code.length === 6) {
                setTimeout(() => document.getElementById('otpForm').submit(), 300);
            }
        });
        
        input.addEventListener('keydown', function(e) {
            // Handle backspace
            if (e.key === 'Backspace' && !this.value && idx > 0) {
                inputs[idx - 1].focus();
                inputs[idx - 1].value = '';
                inputs[idx - 1].classList.remove('filled');
            }
        });
        
        // Handle paste
        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const paste = (e.clipboardData || window.clipboardData).getData('text');
            const digits = paste.replace(/[^0-9]/g, '').slice(0, 6);
            
            digits.split('').forEach((digit, i) => {
                if (inputs[i]) {
                    inputs[i].value = digit;
                    inputs[i].classList.add('filled');
                }
            });
            
            const code = updateHidden();
            if (code.length === 6) {
                setTimeout(() => document.getElementById('otpForm').submit(), 300);
            } else if (digits.length < 6) {
                inputs[digits.length].focus();
            }
        });
    });
    
    // Timer countdown (5 minutes)
    let timeLeft = 300;
    const timerEl = document.getElementById('timer');
    
    const countdown = setInterval(() => {
        timeLeft--;
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timerEl.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
        
        if (timeLeft <= 0) {
            clearInterval(countdown);
            timerEl.textContent = 'Expired';
            timerEl.style.color = '#dc2626';
        }
    }, 1000);
})();
</script>
@endsection
