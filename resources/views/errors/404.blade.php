<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | ScholarStreet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <!-- Logo/Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-red-600 rounded-full mb-4">
                    <span class="text-5xl">🔍</span>
                </div>
                <h1 class="text-6xl font-bold text-gray-900 mb-2">404</h1>
                <p class="text-2xl font-semibold text-gray-700">Page Not Found</p>
                <p class="text-gray-600 mt-2">Oops! The page you're looking for doesn't exist.</p>
            </div>

            <!-- Message Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md text-sm">
                    <p class="font-semibold mb-2">What happened?</p>
                    <p>The page you requested could not be found. This might happen if:</p>
                    <ul class="list-disc list-inside mt-2 space-y-1">
                        <li>The URL was typed incorrectly</li>
                        <li>The page has been moved or deleted</li>
                        <li>You followed an outdated link</li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <a 
                        href="{{ route('dashboard') }}"
                        class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        Go to Dashboard
                    </a>
                    <a 
                        href="{{ route('login') }}"
                        class="w-full block text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2"
                    >
                        Back to Login
                    </a>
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
