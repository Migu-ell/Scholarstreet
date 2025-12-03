<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subject }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        /* Clean Header with Logo - Similar to Semaphore */
        .header {
            background-color: white;
            padding: 40px 30px 20px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
        }
        
        .logo {
            width: 120px;
            height: 120px;
            margin: 0 auto 20px;
            border-radius: 50%;
            object-fit: contain;
        }
        
        .app-name {
            font-size: 1.8rem;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 8px 0;
            letter-spacing: -0.02em;
        }
        
        .tagline {
            font-size: 0.95rem;
            color: #6b7280;
            margin: 0;
            font-weight: 400;
        }
        
        /* Content Area */
        .content {
            padding: 40px 30px;
            text-align: center;
        }
        
        .subject-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 25px;
        }
        
        .message-content {
            font-size: 16px;
            line-height: 1.6;
            color: #4b5563;
            margin-bottom: 30px;
            text-align: left;
        }
        
        /* Action Button */
        .btn {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 14px 32px;
            text-decoration: none;
            border-radius: 8px;
            display: inline-block;
            margin: 25px 0;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }
        
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }
        
        /* Important Notice */
        .important {
            background: #fef3c7;
            border: 1px solid #fde68a;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
            text-align: left;
        }
        
        .important-icon {
            display: inline-block;
            margin-right: 8px;
            font-size: 1.1rem;
        }
        
        /* Footer */
        .footer {
            background-color: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        
        .footer p {
            margin: 8px 0;
            font-size: 13px;
            color: #6b7280;
            line-height: 1.5;
        }
        
        .footer-brand {
            font-weight: 600;
            color: #374151;
            margin-bottom: 15px;
        }
        
        .divider {
            height: 1px;
            background: #e9ecef;
            margin: 20px 0;
        }
        
        /* Responsive */
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .container {
                margin: 0;
                border-radius: 8px;
            }
            .header, .content, .footer {
                padding: 25px 20px;
            }
            .logo {
                width: 100px;
                height: 100px;
            }
            .app-name {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Clean Header with Logo -->
        <div class="header">
            @php
                $logoPath = public_path('images/logo.png');
                $logoData = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
            @endphp
            @if($logoData)
                <img src="data:image/png;base64,{{ $logoData }}" alt="BatState-U Logo" class="logo">
            @else
                <div class="logo" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white;">🎓</div>
            @endif
            <h1 class="app-name">ScholarStreet</h1>
            <p class="tagline">Scholarship Management System</p>
        </div>
        
        <!-- Content -->
        <div class="content">
            <h2 class="subject-title">{{ $subject }}</h2>
            
            <div class="message-content">
                {!! nl2br(e($message)) !!}
            </div>
            
            @if(isset($action_url) && isset($action_text))
                <div style="text-align: center; margin: 30px 0;">
                    <a href="{{ $action_url }}" class="btn">{{ $action_text }}</a>
                </div>
            @endif
            
            <div class="important">
                <span class="important-icon">⚠️</span>
                <strong>Important Reminder:</strong> Please bring a valid ID and any required documents when visiting our office. For questions, contact us during office hours.
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-brand">ScholarStreet System</div>
            <p>This is an automated message from our scholarship management system.</p>
            <p>Please do not reply to this email.</p>
            
            <div class="divider"></div>
            
            <p style="font-size: 12px; color: #9ca3af;">
                Email delivered via SendGrid API • {{ date('F j, Y \a\t g:i A') }}
            </p>
            <p>&copy; {{ date('Y') }} ScholarStreet - Batangas State University. All rights reserved.</p>
        </div>
    </div>
</body>
</html>