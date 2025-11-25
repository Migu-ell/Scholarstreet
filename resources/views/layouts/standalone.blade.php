<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ScholarStreet')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root{
            --color-primary: #C62828;
            --color-primary-hover: #A91F1F;
            --color-success: #2e7d32;
            --color-warning: #f9a825;
            --color-danger: #d32f2f;
            --color-border: #e5e5e5;
            --panel-bg: #fafafa;
            --shadow-soft: 0 2px 8px rgba(0,0,0,0.05);
            --radius-lg: 14px;
        }

        html,body{height:100%;}
        body{
            font-family: 'Inter', -apple-system, system-ui, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            background: #fafafa;
            margin:0;
            color: #111827;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }

        /* Standalone container centers content and removes global nav */
        .standalone-wrapper{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:48px 16px;
        }

        .standalone-inner{
            width:100%;
            max-width:1100px;
            margin:0 auto;
        }

        .card{
            background:white;
            border-radius:var(--radius-lg);
            box-shadow:var(--shadow-soft);
            border:1px solid var(--color-border);
        }

        .card-padding-lg{padding:28px;}
        .card-padding-md{padding:20px;}

        .section-title{font-size:20px;font-weight:600;margin-bottom:8px;color:#111827}
        .muted{color:#6B7280}

        .form-input{
            width:100%;
            padding:10px 12px;
            border-radius:10px;
            border:1px solid var(--color-border);
            outline:none;
            transition:box-shadow .15s ease, border-color .15s ease;
        }
        .form-input:focus{
            box-shadow:0 0 0 4px rgba(198,40,40,0.06);
            border-color:var(--color-primary);
        }

        .btn-right{display:flex;justify-content:flex-end}
        .btn{padding:10px 14px;border-radius:10px;font-weight:600;border:none;cursor:pointer}
        .btn-primary{background:var(--color-primary);color:white}
        .btn-primary:hover{background:var(--color-primary-hover)}
        .btn-success{background:var(--color-success);color:white}
        .btn-warning{background:var(--color-warning);color:#111827}
        .btn-danger{background:var(--color-danger);color:white}

        .readonly-panel{background:var(--panel-bg);border:1px solid var(--color-border);padding:16px;border-radius:10px}

        /* OTP specific */
        .otp-input{width:54px;height:54px;border-radius:10px;border:1px solid var(--color-border);font-size:20px;text-align:center}
        .otp-input:focus{outline:none;box-shadow:0 0 0 4px rgba(198,40,40,0.06);border-color:var(--color-primary)}

        .small-muted{font-size:13px;color:#6B7280}

        .success-state{display:flex;flex-direction:column;align-items:center;gap:12px;padding:18px}

        @media (max-width:640px){
            .standalone-inner{max-width:92%}
        }
    </style>
</head>
<body>
    <div class="standalone-wrapper">
        <div class="standalone-inner">
            @yield('content')
        </div>
    </div>
</body>
</html>
