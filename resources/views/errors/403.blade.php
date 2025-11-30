<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Denied | ScholarStreet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <!-- Logo/Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-red-600 rounded-full mb-4">
                    <span class="text-5xl">🚫</span>
                </div>
                <h1 class="text-6xl font-bold text-gray-900 mb-2">403</h1>
                <p class="text-2xl font-semibold text-gray-700">Access Denied</p>
                <p class="text-gray-600 mt-2">You don't have permission to view this page.</p>
            </div>

            <!-- Message Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
                <div class="mb-6 bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-md text-sm">
                    <p class="font-semibold mb-2">Why am I seeing this?</p>
                    <p>This page is restricted. This might happen if:</p>
                    <ul class="list-disc list-inside mt-2 space-y-1">
                        <li>You're trying to access an admin-only page as a student</li>
                        <li>You're trying to access a student-only page as an admin</li>
                        <li>Your session has expired - try logging in again</li>
                    </ul>
                </div>

                <div class="space-y-3">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a 
                                href="{{ route('dashboard') }}"
                                class="w-full block text-center bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            >
                                Go to Admin Dashboard
                            </a>
                        @elseif(auth()->user()->isStudent())
                            <a 
                                href="{{ route('student.dashboard.index') }}"
                                class="w-full block text-center bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                            >
                                Go to Student Dashboard
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button 
                                type="submit"
                                class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2"
                            >
                                Logout & Switch Account
                            </button>
                        </form>
                    @else
                        <a 
                            href="{{ route('login') }}"
                            class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Login to Continue
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-8 text-gray-600 text-sm">
                <p>ScholarStreet • BSU Scholarship Management</p>
                <p class="mt-1">© 2025 BSIT SM-3102. All rights reserved</p>
            </div>
        </div>
    </div>
</body>
</html>
