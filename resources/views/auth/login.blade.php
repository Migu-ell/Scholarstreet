<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ScholarStreet</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center px-4 py-12" style="background: #f5f5f5;">
        <div class="w-full max-w-md">
            <!-- Logo/Header -->
                <div class="text-center mb-8">
                    <div class="mb-4">
                        <img src="{{ asset('images/loginheader.png') }}" alt="ScholarStreet Header" class="w-full mx-auto">
                    </div>
                    <h1 class="text-5xl font-bold text-gray-900 tracking-wider"></h1>
                    <p class="text-gray-600 mt-4 text-lg">Please Login</p>
                </div>

            <!-- Login Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
                <!-- Success Message -->
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Error Message -->
                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md text-sm">
                        @foreach($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                    @csrf
                    
                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                            Username
                        </label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            value="{{ old('username') }}"
                            required 
                            autofocus
                            class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#009933] focus:border-transparent"
                            placeholder="Enter your username"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#009933] focus:border-transparent" 
                            placeholder="Enter your password"
                        >
                    </div>

                    <!-- Login Button -->
                    <button 
                        type="submit"
                        class="w-full bg-[#009933] hover:bg-[#007722] text-white font-semibold py-3 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-[#009933] focus:ring-offset-2"
                    >
                        Login to Dashboard
                    </button>
                </form>

                <div class="mt-4 text-center">
                    <button id="openOtp" class="text-sm text-[#d10000] hover:text-red-700 underline">Forgot password / Login with OTP</button>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-6 text-sm text-gray-600">
                <p>ScholarStreet • Secure Admin Access</p>
                <p class="mt-1">© {{ date('Y') }} ScholarStreet. All rights reserved.</p>
            </div>
        </div>
    </div>
    <script>
        //Silently refresh CSRF token periodically
        // Refresh CSRF token every 60 minutes before 120-minute session expiry
        setInterval(() => {
            fetch('{{ route("login") }}', {
                method: 'GET',
                credentials: 'same-origin'
            })
            .then(response => response.text())
            .then(html => {
                // Extract new CSRF token from the fresh login page
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newToken = doc.querySelector('input[name="_token"]').value;
                
                // Update the current page's CSRF token
                document.querySelector('input[name="_token"]').value = newToken;
            })
            .catch(err => {
                // If fetch fails, just log it (don't disturb user)
                console.log('CSRF token refresh scheduled for next interval');
            });
        }, 60 * 60 * 1000); // Every 60 minutes

        // Handle form submission gracefully
        document.querySelector('form').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Logging in...';
            
            // Re-enable after 3 seconds in case of error
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Login to Dashboard';
            }, 3000);
        });

        // OTP login modal logic
        const openOtp = document.getElementById('openOtp');
        const otpRoute = "{{ route('login.request-otp') }}";
        const csrfToken = "{{ csrf_token() }}";
        openOtp?.addEventListener('click', () => {
            const modalHtml = ''
                + '                <div id="otpModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">\n'
                + '    <div class="bg-white rounded-lg p-6 w-full max-w-md">\n'
                + '        <h3 class="text-xl font-semibold mb-2">Login with OTP</h3>\n'
                + '        <p class="text-sm text-gray-600 mb-4">Enter your username, email, or phone number to receive a one-time code.</p>\n'
                + '        <form method="POST" action="' + otpRoute + '" id="otpRequestForm">\n'
                + '            <input type="hidden" name="_token" value="' + csrfToken + '">\n'
                + '            <input type="text" name="identifier" required placeholder="username / email / phone" class="w-full border border-gray-300 rounded px-3 py-2 mb-3">\n'
                + '            <div class="flex gap-2 justify-end">\n'
                + '                <button type="button" id="cancelOtp" class="px-4 py-2 rounded bg-gray-200">Cancel</button>\n'
                + '                <button type="submit" class="px-4 py-2 rounded bg-[#009933] text-white">Send OTP</button>\n'
                + '            </div>\n'
                + '        </form>\n'
                + '    </div>\n'
                + '</div>';

            document.body.insertAdjacentHTML('beforeend', modalHtml);

            document.getElementById('cancelOtp').addEventListener('click', () => {
                document.getElementById('otpModal')?.remove();
            });
        });
    </script>
</body>
</html>
