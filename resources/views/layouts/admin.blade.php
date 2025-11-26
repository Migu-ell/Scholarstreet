<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ScholarStreet Admin')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
    <style>
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Inter', 'Helvetica Neue', sans-serif;
            background: linear-gradient(135deg, #F5F5F7 0%, #FFFFFF 100%);
            color: #1F2937;
            letter-spacing: 0.3px;
        }
        /* Modern Design System */
        :root {
            --color-primary: #C62828;
            --color-primary-hover: #A91F1F;
            --color-primary-light: #EF5350;
            --color-secondary: #6B7280;
            --color-success: #10B981;
            --color-warning: #F59E0B;
            --color-danger: #EF4444;
            --color-bg: #F5F5F7;
            --color-border: #E5E7EB;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.12);
            --radius: 12px;
        }

        /* Navigation Styles */
        .navbar-modern {
            background: linear-gradient(135deg, #C62828 0%, #A91F1F 100%);
            box-shadow: var(--shadow-md);
        }

        .nav-link {
            position: relative;
            padding: 0.5rem 1rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.85);
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.12);
        }

        .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 24px;
            height: 3px;
            background: white;
            border-radius: 2px;
        }

        /* Card Styles */
        .card-modern {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            border: 1px solid #F0F0F2;
            transition: all 0.3s ease;
            overflow: hidden;
            padding: 1.5rem;
        }

        .card-modern:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .card-modern.elevated {
            box-shadow: var(--shadow-md);
        }

        /* Button Styles */
        .btn-primary {
            background: var(--color-primary);
            color: white;
            padding: 0.625rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            background: var(--color-primary-hover);
            box-shadow: 0 2px 8px rgba(198, 40, 40, 0.3);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #E5E7EB;
            color: #374151;
            padding: 0.625rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-secondary:hover {
            background: #D1D5DB;
            transform: translateY(-1px);
        }

        .btn-success {
            background: var(--color-success);
            color: white;
            padding: 0.625rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-success:hover {
            background: #059669;
            transform: translateY(-1px);
        }

        .btn-danger {
            background: var(--color-danger);
            color: white;
            padding: 0.625rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-danger:hover {
            background: #DC2626;
            transform: translateY(-1px);
        }

        /* Typography */
        .heading-primary {
            font-size: 2rem;
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.02em;
        }

        .heading-secondary {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1F2937;
            letter-spacing: -0.01em;
        }

        .heading-tertiary {
            font-size: 1.125rem;
            font-weight: 600;
            color: #374151;
        }

        .text-muted {
            color: #6B7280;
            font-size: 0.9375rem;
        }

        /* Table Styles */
        .table-modern {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .table-modern thead {
            background: #F9FAFB;
            border-bottom: 2px solid #E5E7EB;
        }

        .table-modern th {
            padding: 0.875rem 1rem;
            text-align: left;
            font-weight: 600;
            color: #374151;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .table-modern tbody tr {
            border-bottom: 1px solid #E5E7EB;
            transition: background-color 0.15s ease;
        }

        .table-modern tbody tr:nth-child(odd) {
            background: #FAFBFC;
        }

        .table-modern tbody tr:hover {
            background: #F3F4F6;
        }

        .table-modern td {
            padding: 1rem;
            vertical-align: middle;
        }

        /* Breadcrumb */
        .breadcrumb-modern {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .breadcrumb-modern a {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .breadcrumb-modern a:hover {
            color: var(--color-primary-hover);
        }

        .breadcrumb-modern span {
            color: #D1D5DB;
            margin: 0 0.25rem;
        }

        .breadcrumb-modern .active {
            color: #6B7280;
        }

        /* Section Divider */
        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #E5E7EB, transparent);
            margin: 2rem 0;
        }

        /* Badge Styles */
        .badge-success {
            background: #ECFDF5;
            color: #065F46;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-warning {
            background: #FFFBEB;
            color: #B45309;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-danger {
            background: #FEE2E2;
            color: #991B1B;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-info {
            background: #EFF6FF;
            color: #0C4A6E;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Form Styles */
        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.625rem 0.875rem;
            font-size: 0.9375rem;
            border: 1px solid #D1D5DB;
            border-radius: 8px;
            background: white;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(198, 40, 40, 0.1);
        }

        .form-input:disabled {
            background: #F3F4F6;
            color: #9CA3AF;
            cursor: not-allowed;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <!-- Modern Navbar -->
    <nav class="navbar-modern text-white sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-0">
            <div class="flex justify-between items-center h-16">
                <!-- Logo Section -->
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/logo.png') }}" alt="ScholarStreet" class="h-10 w-10 rounded-lg shadow-md">
                    <div>
                        <div class="font-bold text-base tracking-tight">ScholarStreet</div>
                        <div class="text-xs opacity-80">Admin Panel</div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line mr-2"></i>Dashboard
                    </a>
                    <a href="{{ route('scholars.index') }}" class="nav-link {{ request()->routeIs('scholars.*') ? 'active' : '' }}">
                        <i class="fas fa-graduation-cap mr-2"></i>Scholars
                    </a>
                    <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                        <i class="fas fa-bell mr-2"></i>Notifications
                    </a>
                    <a href="{{ route('analytics.locations') }}" class="nav-link {{ request()->routeIs('analytics.locations') ? 'active' : '' }}">
                        <i class="fas fa-map-marker-alt mr-2"></i>Analytics
                    </a>
                    <a href="{{ route('account.settings') }}" class="nav-link {{ request()->routeIs('account.*') ? 'active' : '' }}">
                        <i class="fas fa-cog mr-2"></i>Settings
                    </a>
                </div>

                <!-- Logout Button -->
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="nav-link hover:text-red-100">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="flex-1 w-full">
        <div class="max-w-7xl mx-auto px-6 py-8">
            @yield('content')
        </div>
    </main>

    <!-- Modern Footer -->
    <footer class="border-t border-gray-200 bg-white mt-12">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="flex justify-between items-center">
                <p class="text-sm text-gray-600">
                    &copy; {{ date('Y') }} ScholarStreet. All rights reserved. | Batangas State University Scholarship Management System
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
