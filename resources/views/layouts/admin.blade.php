<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ScholarStreet Admin')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')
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

                <!-- Navigation Links (Desktop) -->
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
                    
                    <!-- Reports Dropdown -->
                    <div class="nav-dropdown">
                        <button class="nav-link {{ request()->routeIs('analytics.*') || request()->routeIs('activity.*') ? 'active' : '' }}">
                            <i class="fas fa-chart-bar mr-2"></i>Reports
                            <i class="fas fa-chevron-down ml-1 text-xs opacity-70"></i>
                        </button>
                        <div class="nav-dropdown-menu">
                            <a href="{{ route('analytics.claims') }}" class="nav-dropdown-item {{ request()->routeIs('analytics.claims*') ? 'active' : '' }}">
                                <i class="fas fa-hand-holding-usd"></i>
                                <span>Claims Tracking</span>
                            </a>
                            <a href="{{ route('analytics.locations') }}" class="nav-dropdown-item {{ request()->routeIs('analytics.locations*') ? 'active' : '' }}">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Location Analytics</span>
                            </a>
                            <div class="nav-dropdown-divider"></div>
                            <a href="{{ route('activity.index') }}" class="nav-dropdown-item {{ request()->routeIs('activity.*') ? 'active' : '' }}">
                                <i class="fas fa-history"></i>
                                <span>Activity Logs</span>
                            </a>
                        </div>
                    </div>
                    
                    <a href="{{ route('account.settings') }}" class="nav-link {{ request()->routeIs('account.*') ? 'active' : '' }}">
                        <i class="fas fa-cog mr-2"></i>Settings
                    </a>
                </div>

                <!-- Right Side: Logout + Mobile Menu Button -->
                <div class="flex items-center gap-2">
                    <!-- Logout Button (Always Visible) -->
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="nav-link hover:text-red-100">
                            <i class="fas fa-sign-out-alt mr-2"></i><span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                    
                    <!-- Mobile Menu Button -->
                    <button type="button" class="md:hidden p-2 rounded-lg hover:bg-white/10 transition-colors" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars text-xl" id="mobile-menu-icon"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden transition-opacity duration-300 opacity-0" onclick="toggleMobileMenu()"></div>
    <div id="mobile-menu" class="fixed top-0 right-0 h-full w-72 bg-gradient-to-b from-indigo-700 to-indigo-900 z-50 transform translate-x-full transition-transform duration-300 ease-in-out md:hidden shadow-2xl">
        <!-- Mobile Menu Header -->
        <div class="flex items-center justify-between p-4 border-b border-white/10">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="ScholarStreet" class="h-8 w-8 rounded-lg">
                <span class="font-bold text-white">Menu</span>
            </div>
            <button type="button" class="p-2 rounded-lg hover:bg-white/10 text-white transition-colors" onclick="toggleMobileMenu()">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- Mobile Menu Links -->
        <div class="py-4 px-3 space-y-1 overflow-y-auto" style="max-height: calc(100vh - 80px);">
            <a href="{{ route('dashboard') }}" class="mobile-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line w-6"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('scholars.index') }}" class="mobile-nav-link {{ request()->routeIs('scholars.*') ? 'active' : '' }}">
                <i class="fas fa-graduation-cap w-6"></i>
                <span>Scholars</span>
            </a>
            <a href="{{ route('notifications.index') }}" class="mobile-nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="fas fa-bell w-6"></i>
                <span>Notifications</span>
            </a>
            
            <!-- Reports Section -->
            <div class="pt-3 pb-2">
                <div class="text-xs font-semibold text-indigo-200 uppercase tracking-wider px-4 mb-2">Reports</div>
                <a href="{{ route('analytics.claims') }}" class="mobile-nav-link {{ request()->routeIs('analytics.claims*') ? 'active' : '' }}">
                    <i class="fas fa-hand-holding-usd w-6"></i>
                    <span>Claims Tracking</span>
                </a>
                <a href="{{ route('analytics.locations') }}" class="mobile-nav-link {{ request()->routeIs('analytics.locations*') ? 'active' : '' }}">
                    <i class="fas fa-map-marker-alt w-6"></i>
                    <span>Location Analytics</span>
                </a>
                <a href="{{ route('activity.index') }}" class="mobile-nav-link {{ request()->routeIs('activity.*') ? 'active' : '' }}">
                    <i class="fas fa-history w-6"></i>
                    <span>Activity Logs</span>
                </a>
            </div>
            
            <div class="border-t border-white/10 pt-3 mt-3">
                <a href="{{ route('account.settings') }}" class="mobile-nav-link {{ request()->routeIs('account.*') ? 'active' : '' }}">
                    <i class="fas fa-cog w-6"></i>
                    <span>Settings</span>
                </a>
            </div>
        </div>
    </div>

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

    <!-- Mobile Menu JavaScript -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const overlay = document.getElementById('mobile-menu-overlay');
            const icon = document.getElementById('mobile-menu-icon');
            const body = document.body;
            
            const isOpen = !menu.classList.contains('translate-x-full');
            
            if (isOpen) {
                // Close menu
                menu.classList.add('translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => {
                    overlay.classList.add('hidden');
                }, 300);
                body.classList.remove('mobile-menu-open');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            } else {
                // Open menu
                overlay.classList.remove('hidden');
                setTimeout(() => {
                    overlay.classList.remove('opacity-0');
                }, 10);
                menu.classList.remove('translate-x-full');
                body.classList.add('mobile-menu-open');
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            }
        }

        // Close mobile menu on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const menu = document.getElementById('mobile-menu');
                if (menu && !menu.classList.contains('translate-x-full')) {
                    toggleMobileMenu();
                }
            }
        });

        // ==========================================
        // SweetAlert2 Global Helper Functions
        // ==========================================
        
        // Success alert
        function showSuccess(message, title = 'Success!') {
            return Swal.fire({
                icon: 'success',
                title: title,
                text: message,
                confirmButtonColor: '#4f46e5'
            });
        }

        // Error alert
        function showError(message, title = 'Error!') {
            return Swal.fire({
                icon: 'error',
                title: title,
                text: message,
                confirmButtonColor: '#dc2626'
            });
        }

        // Warning alert
        function showWarning(message, title = 'Warning!') {
            return Swal.fire({
                icon: 'warning',
                title: title,
                text: message,
                confirmButtonColor: '#f59e0b'
            });
        }

        // Info alert
        function showInfo(message, title = 'Info') {
            return Swal.fire({
                icon: 'info',
                title: title,
                text: message,
                confirmButtonColor: '#4f46e5'
            });
        }

        // Confirm dialog (returns promise)
        function showConfirm(message, title = 'Are you sure?', confirmText = 'Yes', cancelText = 'Cancel', icon = 'warning') {
            return Swal.fire({
                icon: icon,
                title: title,
                text: message,
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: confirmText,
                cancelButtonText: cancelText
            });
        }

        // Delete confirm dialog
        function confirmDelete(message = 'This action cannot be undone!', title = 'Delete?') {
            return Swal.fire({
                icon: 'warning',
                title: title,
                text: message,
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-trash mr-2"></i>Yes, delete it!',
                cancelButtonText: 'Cancel'
            });
        }

        // Toast notification (auto-close)
        function showToast(message, icon = 'success', position = 'top-end') {
            const Toast = Swal.mixin({
                toast: true,
                position: position,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
            return Toast.fire({ icon: icon, title: message });
        }
    </script>

    <!-- Laravel Flash Messages with SweetAlert (disabled for login success) -->
    @if(session('success') && !str_contains(session('success'), 'Welcome'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showSuccess("{{ session('success') }}");
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showError("{{ session('error') }}");
        });
    </script>
    @endif

    @if(session('warning'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showWarning("{{ session('warning') }}");
        });
    </script>
    @endif

    @if(session('info'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showInfo("{{ session('info') }}");
        });
    </script>
    @endif

    @if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showError("{{ $errors->first() }}");
        });
    </script>
    @endif

    @yield('scripts')
</body>
</html>
