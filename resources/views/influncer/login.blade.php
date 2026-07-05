<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Influencer Login</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#6366f1',
                        secondary: '#4f46e5',
                    }
                }
            }
        }
    </script>
    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        body {
            background: linear-gradient(135deg, #f6f8fd 0%, #f1f5f9 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 antialiased">
    
    <div class="glass-panel rounded-3xl shadow-xl w-full max-w-md overflow-hidden flex flex-col relative z-10 transition-all duration-300 hover:shadow-2xl">
        <!-- Header -->
        <div class="px-8 pt-10 pb-6 text-center">
            <div class="w-16 h-16 bg-gradient-to-tr from-primary to-purple-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg text-white">
                <i class="fa-solid fa-bolt text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Welcome Back!</h1>
            <p class="text-gray-500 mt-2 text-sm">Sign in to your Influencer Dashboard</p>
        </div>

        <!-- Error Message -->
        <div id="error-message" class="hidden mx-8 px-4 py-3 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm mb-4">
            Invalid credentials. Please try again.
        </div>

        <!-- Form -->
        <div class="px-8 pb-10">
            <form id="login-form" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-regular fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" id="email" required
                            class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl bg-white/50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors sm:text-sm"
                            placeholder="you@example.com">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" id="password" required
                            class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl bg-white/50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors sm:text-sm"
                            placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" type="checkbox" class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                        <label for="remember-me" class="ml-2 block text-sm text-gray-600">Remember me</label>
                    </div>
                    <div class="text-sm">
                        <a href="#" class="font-medium text-primary hover:text-secondary transition-colors">Forgot password?</a>
                    </div>
                </div>

                <button type="submit" id="submit-btn"
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary to-secondary hover:from-secondary hover:to-primary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all duration-300 mt-6 relative overflow-hidden group">
                    <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                    <span class="relative flex items-center gap-2">
                        <span>Sign In</span>
                        <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </button>
            </form>
            
            <p class="mt-8 text-center text-sm text-gray-500">
                Don't have an account? <a href="#" class="font-medium text-primary hover:text-secondary">Sign up</a>
            </p>
        </div>
    </div>

    <!-- Decorative background elements -->
    <div class="fixed top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary/20 rounded-full blur-3xl -z-10"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-purple-500/20 rounded-full blur-3xl -z-10"></div>

    <script src="{{ asset('assets/js/api.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Check if already authenticated
            if (isAuthenticated()) {
                window.location.href = '/dashboard';
            }

            const loginForm = document.getElementById('login-form');
            const submitBtn = document.getElementById('submit-btn');
            const errorMsg = document.getElementById('error-message');

            loginForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                
                // Loading state
                const originalBtnContent = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-white"></i> <span class="ml-2">Signing in...</span>';
                submitBtn.disabled = true;
                errorMsg.classList.add('hidden');

                const response = await apiCall('/auth/login', {
                    method: 'POST',
                    body: JSON.stringify({ email, password })
                });

                submitBtn.innerHTML = originalBtnContent;
                submitBtn.disabled = false;

                if (response.success && response.data.access_token) {
                    saveToken(response.data.access_token);
                    // Redirect to dashboard
                    window.location.href = '/dashboard';
                } else {
                    errorMsg.textContent = response.error || 'Invalid email or password.';
                    errorMsg.classList.remove('hidden');
                }
            });
        });
    </script>
</body>
</html>
