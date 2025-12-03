<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Verification - ScholarStreet</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

        <!-- Header with Logo -->
        <div style="text-align: center; padding: 40px 20px 20px;">
            @php
                $logoPath = public_path('images/logo.png');
                $logoData = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
            @endphp
            @if($logoData)
                <img src="data:image/png;base64,{{ $logoData }}" alt="BatState-U Logo" style="width: 100px; height: 100px; margin: 0 auto 20px; border-radius: 50%; object-fit: contain; display: block;">
            @else
                <div style="width: 100px; height: 100px; margin: 0 auto 20px; background: #2563eb; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;"><span style="font-size: 50px;">🎓</span></div>
            @endif
            <h1 style="margin: 0 0 8px; font-size: 28px; color: #1f2937; font-weight: 600;">ScholarStreet</h1>
            <p style="margin: 0; color: #6b7280; font-size: 14px;">Scholarship Management System</p>
        </div>

        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 0;">

        <!-- Content -->
        <div style="padding: 40px 30px;">
            <h2 style="margin: 0 0 20px; font-size: 22px; color: #1f2937; font-weight: 600;">Security Verification Code</h2>

            <p style="margin: 0 0 20px; color: #374151; line-height: 1.6;">Dear {{ $name }},</p>

            <p style="margin: 0 0 30px; color: #374151; line-height: 1.6;">
                You have requested to {{ $purpose }}. Please use the following verification code to complete this action:
            </p>

            <!-- OTP Code Box -->
            <div style="text-align: center; background-color: #f9fafb; border: 2px dashed #d1d5db; border-radius: 8px; padding: 30px; margin: 30px 0;">
                <p style="margin: 0 0 10px; color: #6b7280; font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">Your Verification Code</p>
                <p style="margin: 0; font-size: 42px; font-weight: bold; color: #2563eb; letter-spacing: 8px; font-family: 'Courier New', monospace;">{{ $code }}</p>
                <p style="margin: 10px 0 0; color: #9ca3af; font-size: 12px;">Valid for 5 minutes</p>
            </div>

            <p style="margin: 0 0 20px; color: #374151; line-height: 1.6;">
                Please enter this code in the verification page to complete your request.
            </p>

            <p style="margin: 0; color: #374151; line-height: 1.6;">Thank you!</p>

            <!-- Warning Box -->
            <div style="background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 16px; margin: 30px 0 0; border-radius: 6px;">
                <p style="margin: 0; color: #92400e; font-size: 14px; line-height: 1.5;">
                    <strong>⚠️ Important Reminder:</strong> This code will expire in 5 minutes. Do not share this code with anyone. If you did not request this verification, please ignore this email.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div style="background-color: #f9fafb; padding: 30px; text-align: center; border-top: 1px solid #e5e7eb;">
            <p style="margin: 0 0 8px; font-weight: 600; color: #1f2937; font-size: 14px;">ScholarStreet System</p>
            <p style="margin: 0 0 15px; color: #6b7280; font-size: 13px;">This is an automated message from our scholarship management system.</p>
            <p style="margin: 0; color: #9ca3af; font-size: 12px;">Please do not reply to this email.</p>
            <p style="margin: 15px 0 0; color: #9ca3af; font-size: 11px;">Email delivered via SendGrid API • {{ date('F j, Y') }} at {{ date('g:i A') }}</p>
            <p style="margin: 8px 0 0; color: #9ca3af; font-size: 11px;">© {{ date('Y') }} ScholarStreet - Batangas State University. All rights reserved.</p>
        </div>

    </div>
</body>
</html>

