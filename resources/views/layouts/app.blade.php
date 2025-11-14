<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Scholar Street') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-[#d10000] shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-white text-xl font-bold">
                        🎓 Scholar Street
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-white hover:text-red-200 px-3 py-2 rounded-md">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>
                    <a href="{{ route('scholars.index') }}" class="text-white hover:text-red-200 px-3 py-2 rounded-md">
                        <i class="fas fa-users mr-1"></i> Scholars
                    </a>
                    <a href="{{ route('notifications.create') }}" class="text-white hover:text-red-200 px-3 py-2 rounded-md">
                        <i class="fas fa-bell mr-1"></i> Notifications
                    </a>
                    <a href="{{ route('analytics.locations') }}" class="text-white hover:text-red-200 px-3 py-2 rounded-md">
                        <i class="fas fa-map mr-1"></i> Analytics
                    </a>
                    <a href="{{ route('sms.settings') }}" class="text-white hover:text-red-200 px-3 py-2 rounded-md">
                        <i class="fas fa-cog mr-1"></i> SMS Setup
                    </a>
                    <a href="{{ route('scholars.create') }}" class="bg-[#009933] text-white px-4 py-2 rounded-md hover:bg-[#007722]">
                        <i class="fas fa-plus mr-1"></i> Add Scholar
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline-block ml-3">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative m-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative m-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Scholar Street. Built for efficient scholarship management.</p>
        </div>
    </footer>
</body>
</html>