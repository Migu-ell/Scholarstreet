<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ScholarStreet</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Inter', 'Helvetica Neue', sans-serif;
            background: linear-gradient(135deg, #C62828 0%, #A91F1F 100%);
            min-height: 100vh;
        }
        .login-container {
            display: flex;
            min-height: 100vh;
        }
        .login-brand {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 3rem;
            background: linear-gradient(135deg, rgba(198, 40, 40, 0.95) 0%, rgba(169, 31, 31, 0.95) 100%);
        }
        .login-form {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F5F5F7;
            padding: 2rem;
        }
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: #FAFBFC;
        }
        .form-input:focus {
            outline: none;
            border-color: #C62828;
            background: white;
            box-shadow: 0 0 0 3px rgba(198, 40, 40, 0.1);
        }
        .btn-login {
            width: 100%;
            padding: 0.875rem;
            background: linear-gradient(135deg, #C62828 0%, #A91F1F 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(198, 40, 40, 0.3);
        }
        .btn-login:active {
            transform: translateY(0);
        }
        .divider {
            margin: 1.5rem 0;
            text-align: center;
            font-size: 0.9rem;
            color: #9CA3AF;
        }
        .divider::before,
        .divider::after {
            content: '';
            display: inline-block;
            width: 45%;
            height: 1px;
            background: #E5E7EB;
            vertical-align: middle;
        }
        .divider::before {
            margin-right: 1rem;
        }
        .divider::after {
            margin-left: 1rem;
        }
        .btn-otp {
            width: 100%;
            padding: 0.75rem;
            background: white;
            border: 2px solid #C62828;
            color: #C62828;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .btn-otp:hover {
            background: #FEF2F2;
        }
        .btn-google {
            width: 100%;
            padding: 0.75rem;
            background: white;
            border: 2px solid #4285F4;
            color: #4285F4;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
            margin-bottom: 0.75rem;
        }
        .btn-google:hover {
            background: #EBF5FF;
        }
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.9rem;
        }
        .alert-success {
            background: #ECFDF5;
            border: 1px solid #86EFAC;
            color: #166534;
        }
        .alert-error {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
        }
        .brand-icon {
            width: 64px;
            height: 64px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 2rem;
        }
        .brand-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }
        .brand-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
        }
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            .login-brand {
                padding: 2rem;
                min-height: 200px;
            }
            .login-form {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Brand Section -->
        <div class="login-brand">
            <div class="text-center">
                <div class="brand-icon">
                    <i class="fas fa-book-reader"></i>
                </div>
                <h1 class="brand-title">ScholarStreet</h1>
                <p class="brand-subtitle">BSU Scholarship Management</p>
                <p class="mt-6 opacity-80">Secure admin access to manage scholarships and scholar information</p>
            </div>
        </div>

        <!-- Form Section -->
        <div class="login-form">
            <div class="form-card">
                <h2 style="font-size: 1.5rem; font-weight: 700; color: #111827; margin-bottom: 0.5rem;">Welcome Back</h2>
                <p style="color: #6B7280; margin-bottom: 1.5rem; font-size: 0.9rem;">Sign in to your account to continue</p>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Error Message -->
                @if($errors->any())
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>
                            @foreach($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                        </span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
                    @csrf
                    
                    <div class="form-group">
                        <label for="username" class="form-label">
                            <i class="fas fa-user mr-2 text-red-600"></i>Email or Username
                        </label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            value="{{ old('username') }}"
                            required 
                            autofocus
                            class="form-input"
                            placeholder="Enter your email or username"
                        >
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock mr-2 text-red-600"></i>Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            class="form-input" 
                            placeholder="Enter your password"
                        >
                    </div>

                    <button 
                        type="submit"
                        class="btn-login"
                        id="loginBtn"
                    >
                        <i class="fas fa-sign-in-alt"></i>
                        Sign In
                    </button>
                </form>

                <div class="divider">or</div>

                <!-- Google Sign In for Students -->
                <a href="{{ route('auth.google') }}" class="btn-google">
                    <i class="fab fa-google"></i>
                    Sign in with Google
                </a> 

                <!-- Login with OTP -->
                <button id="openOtp" class="btn-otp">
                    <i class="fas fa-shield-alt"></i>
                    Forgot Password?
                </button>

                <div style="margin-top: 1.5rem; text-align: center; font-size: 0.85rem; color: #9CA3AF;">
                    <p>© {{ date('Y') }} ScholarStreet. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Refresh CSRF token periodically (every 60 minutes)
        setInterval(() => {
            fetch('{{ route("login") }}', {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store'
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newToken = doc.querySelector('input[name="_token"]')?.value;
                if (newToken) {
                    document.querySelectorAll('input[name="_token"]').forEach(input => {
                        input.value = newToken;
                    });
                }
            })
            .catch(err => console.log('CSRF refresh scheduled'));
        }, 60 * 60 * 1000);

        // Form submission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('loginBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>Signing in...';
            
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-sign-in-alt"></i>Sign In';
            }, 3000);
        });

        // OTP modal (Forgot Password)
        document.getElementById('openOtp').addEventListener('click', () => {
            const modal = document.createElement('div');
            modal.id = 'otpModal';
            modal.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:50;';
            modal.innerHTML = `
                <div style="background:white;border-radius:12px;padding:2rem;width:100%;max-width:400px;box-shadow:0 20px 25px rgba(0,0,0,0.15);">
                    <h3 style="font-size:1.25rem;font-weight:700;margin-bottom:0.5rem;">Forgot Password?</h3>
                    <p style="color:#6B7280;margin-bottom:1.5rem;font-size:0.9rem;">Enter your email or phone to receive a one-time login code</p>
                    <form method="POST" action="{{ route('login.request-otp') }}">
                        @csrf
                        <div style="margin-bottom:1rem;">
                            <label style="display:block;font-size:0.9rem;font-weight:600;color:#374151;margin-bottom:0.5rem;">Email or Phone Number</label>
                            <input type="text" name="identifier" required placeholder="Enter your email or phone" style="width:100%;padding:0.75rem 1rem;border:1px solid #E5E7EB;border-radius:8px;font-size:0.95rem;">
                        </div>
                        <div style="display:flex;gap:0.75rem;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('otpModal').remove()" style="padding:0.625rem 1rem;background:#E5E7EB;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Cancel</button>
                            <button type="submit" style="padding:0.625rem 1rem;background:#C62828;color:white;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Send OTP</button>
                        </div>
                    </form>
                </div>
            `;
            document.body.appendChild(modal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) modal.remove();
            });
        });
    </script>
</body>
</html>
