<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ScholarStreet Admin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', Arial, sans-serif; }
        .nav-active { background: rgba(255,255,255,0.15); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <!-- Navbar -->
    <nav class="bg-[#1d56e6] text-white shadow">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-14 items-center">
                <div class="font-semibold text-lg">ScholarStreet Admin</div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-white/10 {{ request()->routeIs('dashboard') ? 'nav-active' : '' }}">Dashboard</a>
                    <a href="{{ route('scholars.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-white/10 {{ request()->routeIs('scholars.*') ? 'nav-active' : '' }}">Scholars</a>
                    <a href="{{ route('notifications.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-white/10 {{ request()->routeIs('notifications.*') ? 'nav-active' : '' }}">Notifications</a>
                    <a href="{{ route('analytics.locations') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-white/10 {{ request()->routeIs('analytics.locations') ? 'nav-active' : '' }}">Analytics</a>
                    <a href="{{ route('account.settings') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-white/10 {{ request()->routeIs('account.*') ? 'nav-active' : '' }}">Account Settings</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-md text-sm font-medium hover:bg-white/10">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="max-w-5xl mx-auto w-full mt-4 px-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Page Content -->
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>

    <footer class="text-center text-xs text-gray-500 py-6">
        &copy; {{ date('Y') }} ScholarStreet. All rights reserved.
    </footer>
</body>
</html>