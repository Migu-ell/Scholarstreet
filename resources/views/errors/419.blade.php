<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Expired - ScholarStreet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <!-- Logo/Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-yellow-600 rounded-full mb-4">
                    <span class="text-3xl">⏱️</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">Page Expired</h1>
                <p class="text-gray-600 mt-2">Your session has timed out</p>
            </div>

            <!-- Message Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
                <div class="mb-6 bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-md text-sm">
                    <p class="font-semibold mb-2">Session Expired</p>
                    <p>Your login session has expired for security reasons. This happens when:</p>
                    <ul class="list-disc list-inside mt-2 space-y-1">
                        <li>The page was open for too long before submitting</li>
                        <li>You've been inactive for more than 2 hours</li>
                        <li>You opened the login page in multiple tabs</li>
                    </ul>
                </div>

                <a 
                    href="{{ route('login') }}"
                    class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Return to Login Page
                </a>
            </div>

            <!-- Footer -->
            <div class="text-center mt-8 text-gray-600 text-sm">
                <p>ScholarStreet • Secure Admin Access</p>
                <p class="mt-1">© 2025 BSIT SM-3102. All rights reserved</p>
            </div>
        </div>
    </div>
</body>
</html>
