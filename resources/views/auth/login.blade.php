<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ScholarStreet</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }

        .login-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .login-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .login-header p {
            opacity: 0.9;
            font-size: 1rem;
        }

        .login-form {
            padding: 40px 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #374151;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #4f46e5;
        }

        .error {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 5px;
        }

        .success {
            color: #10b981;
            font-size: 0.875rem;
            margin-bottom: 20px;
            padding: 10px;
            background: #f0fdf4;
            border: 1px solid #10b981;
            border-radius: 6px;
            text-align: center;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }

        .demo-info {
            margin-top: 30px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
        }

        .demo-info h3 {
            color: #1e40af;
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .demo-info p {
            color: #64748b;
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .demo-credentials {
            background: white;
            padding: 15px;
            border-radius: 6px;
            margin-top: 10px;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
        }

        .demo-credentials strong {
            color: #1e40af;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Header -->
        <div class="login-header">
            <h1>🎓 ScholarStreet</h1>
            <p>Admin Dashboard Login</p>
        </div>

        <!-- Login Form -->
        <div class="login-form">
            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                
                <div class="form-group">
                    <label for="username">👤 Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus>
                    @error('username')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">🔒 Password</label>
                    <input type="password" id="password" name="password" required>
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                @error('login')
                    <div class="error" style="margin-bottom: 20px; text-align: center;">
                        {{ $message }}
                    </div>
                @enderror

                <button type="submit" class="btn">
                    🚀 Login to Dashboard
                </button>
            </form>

            <!-- Demo Credentials -->
            <div class="demo-info">
                <h3>🔑 Demo Credentials</h3>
                <p>Use these credentials to access the admin dashboard:</p>
                <div class="demo-credentials">
                    <strong>Username:</strong> admin<br>
                    <strong>Password:</strong> scholarship2025
                </div>
                <p style="margin-top: 10px; font-size: 0.8rem;">
                    <em>Note: In production, implement proper user management with encrypted passwords.</em>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            ScholarStreet • Secure Admin Access
        </div>
    </div>
</body>
</html>