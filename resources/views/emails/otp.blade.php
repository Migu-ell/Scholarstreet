<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification - ScholarStreet</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        .content {
            padding: 40px 30px;
        }
        .otp-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            margin: 30px 0;
        }
        .otp-label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 10px;
        }
        .otp-code {
            font-size: 48px;
            font-weight: bold;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
        }
        .otp-validity {
            font-size: 12px;
            opacity: 0.8;
            margin-top: 10px;
        }
        .message {
            color: #333;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .warning-icon {
            font-size: 20px;
            margin-right: 10px;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }
        .footer-brand {
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🔐 Security Verification</h1>
            <p>ScholarStreet System</p>
        </div>
        
        <!-- Content -->
        <div class="content">
            <p class="message">Hello <strong>{{ $name }}</strong>,</p>
            
            <p class="message">
                You have requested to {{ $purpose }} on your ScholarStreet admin account. 
                To complete this action, please use the verification code below:
            </p>
            
            <div class="otp-box">
                <div class="otp-label">Your Verification Code</div>
                <div class="otp-code">{{ $code }}</div>
                <div class="otp-validity">⏱️ Valid for 5 minutes</div>
            </div>
            
            <p class="message">
                Enter this code in the verification page to complete your {{ $purpose }}.
            </p>
            
            <div class="warning">
                <span class="warning-icon">⚠️</span>
                <strong>Security Notice:</strong> If you did not request this {{ $purpose }}, please ignore this email and ensure your account is secure. Never share this code with anyone.
            </div>
            
            <p class="message" style="font-size: 12px; color: #6c757d;">
                This code will expire in 5 minutes. If you need a new code, please initiate the {{ $purpose }} process again.
            </p>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-brand">ScholarStreet System</div>
            <p>This is an automated security verification email.</p>
            <p>Please do not reply to this email.</p>
            <p>© {{ date('Y') }} ScholarStreet. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
