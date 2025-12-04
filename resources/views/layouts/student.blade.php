<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Dashboard') - ScholarStreet</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Inter', 'Helvetica Neue', sans-serif;
            background: #F5F5F7;
        }
        
        .navbar {
            background: linear-gradient(135deg, #C62828 0%, #A91F1F 100%);
            box-shadow: 0 2px 8px rgba(198, 40, 40, 0.15);
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            font-size: 1.25rem;
        }
        
        .navbar-brand img {
            width: 40px;
            height: 40px;
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        .container-main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        
        .page-header {
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            font-size: 0.95rem;
            color: #6B7280;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            text-align: center;
            border-top: 4px solid #C62828;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #1F2937;
            margin-top: 0.5rem;
        }
        
        .stat-label {
            font-size: 0.85rem;
            color: #6B7280;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #C62828 0%, #A91F1F 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(198, 40, 40, 0.3);
        }
        
        .btn-secondary {
            background: white;
            color: #C62828;
            border: 2px solid #C62828;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-secondary:hover {
            background: #FEF2F2;
        }
        
        .scholarship-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem;
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            margin-bottom: 1rem;
            transition: all 0.2s ease;
        }
        
        .scholarship-item:hover {
            border-color: #C62828;
            box-shadow: 0 4px 12px rgba(198, 40, 40, 0.1);
        }
        
        .scholarship-info {
            flex: 1;
        }
        
        .scholarship-name {
            font-weight: 600;
            color: #1F2937;
            font-size: 0.95rem;
        }
        
        .scholarship-desc {
            font-size: 0.85rem;
            color: #6B7280;
            margin-top: 0.25rem;
        }
        
        .badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .badge-pending {
            background: #FEF3C7;
            color: #92400E;
        }
        
        .badge-claimed {
            background: #DCFCE7;
            color: #166534;
        }
        
        .badge-not-claimed {
            background: #FEE2E2;
            color: #991B1B;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            margin-left: 1rem;
        }
        
        .btn-icon {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            font-size: 0.9rem;
        }
        
        .btn-icon-check {
            background: #DCFCE7;
            color: #166534;
            border: 2px solid #86EFAC;
        }
        
        .btn-icon-check:hover {
            background: #86EFAC;
        }
        
        .btn-icon-x {
            background: #FEE2E2;
            color: #991B1B;
            border: 2px solid #FECACA;
        }
        
        .btn-icon-x:hover {
            background: #FECACA;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-wrap: wrap;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .scholarship-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .action-buttons {
                margin-top: 1rem;
                margin-left: 0;
            }
        }
        
        .grid {
            display: grid;
            gap: 1.5rem;
        }
        
        .grid-2 {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        
        .grid-4 {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('student.dashboard.index') }}" class="navbar-brand">
                <i class="fas fa-book-reader"></i>
                <span>ScholarStreet</span>
            </a>
            
            <div class="flex items-center gap-2">
                <a href="{{ route('student.dashboard.index') }}" class="nav-link {{ request()->routeIs('student.dashboard.index') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span class="hidden md:inline">Dashboard</span>
                </a>
                <a href="{{ route('student.dashboard.analytics') }}" class="nav-link {{ request()->routeIs('student.dashboard.analytics') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    <span class="hidden md:inline">Analytics</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="hidden md:inline">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-main">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
