@extends('layouts.otp')

@section('title', 'OTP Verification')

@section('content')
<div class="otp-card">
    @if(session('verification_success'))
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        <h1 class="otp-title">Verification Successful</h1>
        <p class="otp-subtitle">Redirecting you back shortly…</p>
        <script>
            setTimeout(function(){ window.location.href = "{{ route('account.settings') }}"; }, 1500);
        </script>
    @else
        <div class="otp-logo">
            <i class="fas fa-lock"></i>
        </div>
        
        <h1 class="otp-title">Security Verification</h1>
        <p class="otp-subtitle">
            Enter the 6-digit code sent to your 
            @if($purpose === 'email_change')
                email
            @elseif($purpose === 'phone_change')
                new phone number
            @else
                phone
            @endif
            to verify this action.
        </p>

        @if(session('success'))
            <div class="alert alert-success" style="margin-bottom: 20px;">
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

        <form method="POST" action="{{ route('account.verify-otp.submit') }}" id="otpForm">
            @csrf
            
            <div class="otp-inputs">
                @for($i = 0; $i < 6; $i++)
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" 
                           class="otp-input" id="otp_{{ $i }}" data-index="{{ $i }}" autocomplete="off">
                @endfor
            </div>
            
            <input type="hidden" name="otp_code" id="otp_code_hidden">

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check"></i> Verify
            </button>
            
            <div class="timer-text">
                Code expires in <span id="expiryTimer">5:00</span>
            </div>
            
            <div class="timer-text" id="resendText" style="margin-top: 8px; font-size: 0.85rem;">
                Resend code in <span id="resendTimer">60</span>s
            </div>
        </form>
        
        <a href="{{ route('account.settings') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Cancel and return to settings
        </a>
    @endif
</div>
@endsection

@section('scripts')
@if(!session('verification_success'))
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
            this.value = this.value.replace(/[^0-9]/g, '');
            
            if (this.value) {
                this.classList.add('filled');
            } else {
                this.classList.remove('filled');
            }
            
            if (this.value.length === 1 && idx < inputs.length - 1) {
                inputs[idx + 1].focus();
            }
            
            const code = updateHidden();
            if (code.length === 6) {
                setTimeout(() => document.getElementById('otpForm').submit(), 300);
            }
        });
        
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && !this.value && idx > 0) {
                inputs[idx - 1].focus();
                inputs[idx - 1].value = '';
                inputs[idx - 1].classList.remove('filled');
            }
        });
        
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
    
    // 5-minute expiry countdown
    let expirySeconds = 300; // 5 minutes
    const expiryTimerEl = document.getElementById('expiryTimer');
    
    if (expiryTimerEl) {
        const expiryInterval = setInterval(() => {
            expirySeconds--;
            if (expirySeconds <= 0) {
                clearInterval(expiryInterval);
                expiryTimerEl.textContent = 'Expired';
                expiryTimerEl.style.color = '#dc2626';
            } else {
                const mins = Math.floor(expirySeconds / 60);
                const secs = expirySeconds % 60;
                expiryTimerEl.textContent = mins + ':' + secs.toString().padStart(2, '0');
            }
        }, 1000);
    }
    
    // Resend countdown - 60 seconds
    let resendSeconds = 60;
    const resendTimerEl = document.getElementById('resendTimer');
    const resendText = document.getElementById('resendText');
    
    if (resendTimerEl && resendText) {
        const resendInterval = setInterval(() => {
            resendSeconds--;
            if (resendSeconds <= 0) {
                clearInterval(resendInterval);
                resendText.innerHTML = '<a href="#" id="resendLink" style="color:#dc2626;font-weight:600">Resend Code</a>';
                const resendLink = document.getElementById('resendLink');
                if (resendLink) {
                    resendLink.addEventListener('click', function(e) {
                        e.preventDefault();
                        resendOtp(this);
                    });
                }
            } else {
                resendTimerEl.textContent = resendSeconds;
            }
        }, 1000);
    }
    
    function resendOtp(link) {
        link.textContent = 'Sending...';
        fetch("{{ route('account.resend-otp') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        }).then(r => r.json()).then(data => {
            if (data.success) {
                link.textContent = 'Sent — check your device';
                showToast('OTP code sent!', 'success');
                setTimeout(() => location.reload(), 1200);
            } else {
                link.textContent = 'Resend Code';
                showError(data.message || 'Failed to resend OTP code', 'Resend Failed');
            }
        }).catch(() => {
            link.textContent = 'Resend Code';
            showError('Network error. Please try again.', 'Connection Error');
        });
    }
})();
</script>
@endif
@endsection