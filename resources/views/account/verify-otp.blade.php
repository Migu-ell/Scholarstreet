@extends('layouts.standalone')

@section('title', 'OTP Verification')

@section('content')
    <style>
        /* OTP page specific overrides */
        .otp-card{max-width:420px;margin:0 auto}
        .otp-card .card{padding:28px;border-radius:12px}
        .otp-input{width:55px;height:55px;border-radius:10px;border:1px solid #e0e0e0;font-size:20px;text-align:center}
        .otp-input:focus{outline:none;box-shadow:0 0 0 6px rgba(198,40,40,0.06);border-color:#C62828}
        .otp-success{animation:fadeInScale .35s ease both}
        @keyframes fadeInScale{from{opacity:0;transform:scale(.96)}to{opacity:1;transform:scale(1)}}
        .otp-verify-btn{border-radius:10px;padding:10px 16px}
    </style>

    <div class="otp-card">
        <div class="card text-center">
            @if(session('success'))
                <div class="success-state otp-success">
                    <div style="width:72px;height:72px;border-radius:36px;background:#ECFDF5;display:flex;align-items:center;justify-content:center">
                        <i class="fas fa-check" style="color:var(--color-success);font-size:28px"></i>
                    </div>
                    <div class="heading-secondary">Verification Successful</div>
                    <div class="small-muted">Redirecting you back shortly…</div>
                </div>
                <script>
                    setTimeout(function(){ window.location.href = "{{ route('account.settings') }}"; }, 1500);
                </script>
            @else
                <div>
                    <h2 class="heading-secondary">OTP Verification</h2>
                    <p class="small-muted">Enter the 6-digit code sent to your email/phone.</p>
                </div>

                @if($errors->any())
                    <div class="card card-padding-md" style="margin-top:12px;border-left:4px solid var(--color-danger);">
                        <div style="color:var(--color-danger)">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('account.verify-otp.submit') }}" id="otpForm" class="mt-6" onsubmit="prepareOtp(event)">
                    @csrf
                    <div class="flex justify-center gap-3 mb-4">
                        @for($i=0;$i<6;$i++)
                            <input inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-input" id="otp_{{ $i }}" data-index="{{ $i }}">
                        @endfor
                    </div>

                    <input type="hidden" name="otp_code" id="otp_code_hidden">

                    <div class="small-muted mb-3" id="timerText">Resend code in <span id="timer">30</span>s</div>

                    <div class="btn-right mb-2">
                        <button class="btn btn-primary otp-verify-btn" type="submit">Verify</button>
                    </div>

                    <div class="small-muted">This code expires in 5 minutes.</div>
                </form>

                <div class="mt-4">
                    <a href="{{ route('account.settings') }}" class="small-muted">← Cancel and return to settings</a>
                </div>

                <script>
                    // OTP inputs behavior
                    (function(){
                        const inputs = Array.from(document.querySelectorAll('.otp-input'));
                        inputs.forEach((input, idx) => {
                            input.addEventListener('input', function(e){
                                this.value = this.value.replace(/[^0-9]/g, '');
                                if(this.value.length === 1 && idx < inputs.length - 1){
                                    inputs[idx+1].focus();
                                }
                                updateHidden();
                            });
                            input.addEventListener('keydown', function(e){
                                if(e.key === 'Backspace' && !this.value && idx > 0){
                                    inputs[idx-1].focus();
                                }
                            });
                        });

                        function updateHidden(){
                            const code = inputs.map(i => i.value || '').join('');
                            document.getElementById('otp_code_hidden').value = code;
                        }

                        window.prepareOtp = function(e){
                            updateHidden();
                            const code = document.getElementById('otp_code_hidden').value;
                            if(code.length !== 6){
                                e.preventDefault();
                                inputs.find(i=>!i.value).focus();
                                return false;
                            }
                        };

                        // Autofocus first input
                        inputs[0].focus();
                    })();

                    // Countdown timer for resend
                    (function(){
                        let seconds = 30;
                        const timerEl = document.getElementById('timer');
                        const timerText = document.getElementById('timerText');
                        const interval = setInterval(()=>{
                            seconds--;
                            if(seconds <= 0){
                                clearInterval(interval);
                                timerText.innerHTML = '<a href="#" id="resendLink" style="color:var(--color-primary);font-weight:600">Resend Code</a>';
                                const link = document.getElementById('resendLink');
                                link.addEventListener('click', function(ev){
                                    ev.preventDefault();
                                    resendOtp(link);
                                });
                            } else {
                                timerEl.textContent = seconds;
                            }
                        },1000);

                        function resendOtp(link){
                            link.textContent = 'Sending...';
                            fetch("{{ route('account.resend-otp') }}", {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({})
                            }).then(r=>r.json()).then(data=>{
                                if(data.success){
                                    link.textContent = 'Sent — check your device';
                                    setTimeout(()=>{ location.reload(); }, 1200);
                                } else {
                                    link.textContent = 'Resend Code';
                                }
                            }).catch(()=>{ link.textContent = 'Resend Code'; });
                        }
                    })();
                </script>
            @endif
        </div>
    </div>

@endsection

