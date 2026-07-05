<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Influencer Panel</title>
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
        body {
            background-color: #f8fafc;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
    </style>
</head>
<body class="antialiased flex h-screen overflow-hidden">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-100 flex flex-col transition-all duration-300">
        <div class="h-16 flex items-center px-6 border-b border-gray-50">
            <div class="w-8 h-8 bg-gradient-to-tr from-primary to-purple-500 rounded-lg flex items-center justify-center text-white mr-3 shadow-md">
                <i class="fa-solid fa-bolt text-sm"></i>
            </div>
            <span class="font-bold text-xl tracking-tight text-gray-800">Influencer</span>
        </div>
        
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <a href="#" class="flex items-center gap-3 px-4 py-3 bg-indigo-50 text-primary rounded-xl font-medium transition-colors">
                <i class="fa-solid fa-border-all w-5"></i> Dashboard
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-700 rounded-xl font-medium transition-colors">
                <i class="fa-solid fa-user w-5"></i> My Profile
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-700 rounded-xl font-medium transition-colors">
                <i class="fa-solid fa-chart-pie w-5"></i> Analytics
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-700 rounded-xl font-medium transition-colors">
                <i class="fa-solid fa-crown w-5"></i> Subscription
            </a>
        </nav>
        
        <div class="p-4 border-t border-gray-50">
            <button id="logout-btn" class="flex w-full items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-xl font-medium transition-colors">
                <i class="fa-solid fa-right-from-bracket w-5"></i> Logout
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Top Navbar -->
        <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-8 z-10">
            <div class="flex items-center gap-4 text-gray-500">
                <i class="fa-solid fa-bars cursor-pointer hover:text-gray-800"></i>
                <h2 class="font-semibold text-gray-800 text-lg">Overview</h2>
            </div>
            <div class="flex items-center gap-5">
                <div class="relative cursor-pointer text-gray-400 hover:text-gray-600">
                    <i class="fa-regular fa-bell text-xl"></i>
                    <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                </div>
                <div class="flex items-center gap-3 pl-5 border-l border-gray-200 cursor-pointer">
                    <div class="w-9 h-9 rounded-full bg-indigo-100 text-primary flex items-center justify-center font-bold" id="user-initial">
                        -
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-700" id="user-name">Loading...</p>
                        <p class="text-xs text-gray-500" id="user-role">Influencer</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="flex-1 overflow-y-auto p-8 relative">
            
            <div id="loading-state" class="absolute inset-0 flex items-center justify-center bg-gray-50/80 z-50">
                <i class="fa-solid fa-circle-notch fa-spin text-4xl text-primary"></i>
            </div>

            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-primary to-purple-600 rounded-2xl p-8 text-white shadow-lg mb-8 relative overflow-hidden">
                <div class="relative z-10">
                    <h1 class="text-3xl font-bold mb-2">Welcome back, <span id="welcome-name">...</span>! 👋</h1>
                    <p class="text-indigo-100 text-lg max-w-xl">Your dashboard is ready. Keep creating amazing content and growing your audience!</p>
                </div>
                <i class="fa-solid fa-rocket absolute right-8 -bottom-4 text-9xl text-white opacity-10"></i>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Stat Card 1 -->
                <div class="glass-card rounded-2xl p-6 transition-transform hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">Total Followers</p>
                            <h3 class="text-2xl font-bold text-gray-800" id="stat-followers">--</h3>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                    <p class="text-xs text-green-500 font-medium flex items-center gap-1">
                        <i class="fa-solid fa-arrow-trend-up"></i> +12% this month
                    </p>
                </div>

                <!-- Stat Card 2 -->
                <div class="glass-card rounded-2xl p-6 transition-transform hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">Engagement Rate</p>
                            <h3 class="text-2xl font-bold text-gray-800" id="stat-engagement">--%</h3>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-heart"></i>
                        </div>
                    </div>
                    <p class="text-xs text-green-500 font-medium flex items-center gap-1">
                        <i class="fa-solid fa-arrow-trend-up"></i> +4.5% this month
                    </p>
                </div>

                <!-- Stat Card 3 -->
                <div class="glass-card rounded-2xl p-6 transition-transform hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">Active Plan</p>
                            <h3 class="text-2xl font-bold text-gray-800" id="stat-plan">Free</h3>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-medal"></i>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 font-medium cursor-pointer hover:text-primary">
                        Upgrade plan &rarr;
                    </p>
                </div>
            </div>

            <!-- Profile Overview -->
            <div class="glass-card rounded-2xl p-6">
                <h3 class="font-bold text-lg text-gray-800 mb-6 border-b border-gray-100 pb-4">Profile Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Email</p>
                        <p class="font-medium text-gray-800" id="profile-email">--</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Phone</p>
                        <p class="font-medium text-gray-800" id="profile-phone">--</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Joined</p>
                        <p class="font-medium text-gray-800" id="profile-joined">--</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Platform Status</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Active
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script src="{{ asset('assets/js/api.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            // Protect Route
            if (!isAuthenticated()) {
                window.location.href = '/login';
                return;
            }

            const loadingState = document.getElementById('loading-state');
            
            try {
                // Fetch Profile Data
                const profileRes = await apiCall('/user/profile');
                
                if (profileRes.success) {
                    const user = profileRes.data.data;
                    
                    // Update UI elements
                    document.getElementById('user-name').textContent = user.name;
                    document.getElementById('welcome-name').textContent = user.name.split(' ')[0]; // First name
                    document.getElementById('user-initial').textContent = user.name.charAt(0).toUpperCase();
                    
                    document.getElementById('profile-email').textContent = user.email;
                    document.getElementById('profile-phone').textContent = user.phone || 'Not provided';
                    
                    if (user.created_at) {
                        const date = new Date(user.created_at);
                        document.getElementById('profile-joined').textContent = date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
                    }

                    // Dummy stats for now (Ideally from API)
                    document.getElementById('stat-followers').textContent = user.followers_count || '12.4K';
                    document.getElementById('stat-engagement').textContent = user.engagement_rate || '5.2%';
                    
                    // Hide loading
                    loadingState.classList.add('hidden');
                }
                
                // Fetch Subscription Status
                const subRes = await apiCall('/subscription/status');
                if (subRes.success && subRes.data) {
                    document.getElementById('stat-plan').textContent = subRes.data.plan_name || 'Free';
                }
            } catch (err) {
                console.error("Dashboard Load Error:", err);
            }

            // Logout Logic
            document.getElementById('logout-btn').addEventListener('click', async () => {
                await apiCall('/auth/logout', { method: 'POST' });
                removeToken();
                window.location.href = '/login';
            });
        });
    </script>
</body>
</html>
