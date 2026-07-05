<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin Dashboard') - Influencer API</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Phosphor Icons for modern premium icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Tailwind Config for Custom Aesthetics -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            900: '#134e4a',
                        },
                        surface: '#0f172a',
                        'surface-light': '#1e293b'
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #F8FAFC;
        }

        /* Modern subtle glass effect */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
        }
        
        .dark body {
            background-color: #0F172A;
        }

        .dark .glass {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
        }

        /* Smooth transitions */
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }
        .dark ::-webkit-scrollbar-thumb { background: #334155; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
    </style>
</head>
<body class="text-slate-800 dark:text-slate-200 antialiased selection:bg-brand-500 selection:text-white transition-colors duration-300">
    
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="w-72 bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border-r border-slate-200 dark:border-slate-800 z-20 flex flex-col transition-transform duration-300 relative">
            <div class="p-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-500 to-blue-500 flex items-center justify-center text-white shadow-lg shadow-brand-500/30">
                        <i class="ph-bold ph-rocket-launch text-xl"></i>
                    </div>
                    <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-slate-800 to-slate-500 dark:from-white dark:to-slate-400">InfuLander</span>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto p-4 space-y-1 mt-2">
                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4 ml-3 mt-4">Dashboard</div>
                
                <a href="{{ url('/v1/admin/dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all group {{ request()->is('*admin/dashboard*') ? 'text-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'text-slate-600 hover:text-brand-500 hover:bg-brand-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i class="ph-bold ph-squares-four text-lg"></i>
                    Overview
                </a>

                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4 ml-3 mt-8">Management</div>
                
                <a href="{{ url('/v1/admin/categories') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all group {{ request()->is('*admin/categories*') ? 'text-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'text-slate-600 hover:text-brand-500 hover:bg-brand-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i class="ph-bold ph-tag text-lg group-hover:scale-110 transition-transform"></i>
                    Categories
                </a>
                
                <a href="{{ url('/v1/admin/vendors') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all group {{ request()->is('*admin/vendors*') ? 'text-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'text-slate-600 hover:text-brand-500 hover:bg-brand-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i class="ph-bold ph-storefront text-lg group-hover:scale-110 transition-transform"></i>
                    Vendors
                </a>
                
                <a href="{{ url('/v1/admin/users') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all group {{ request()->is('*admin/users*') ? 'text-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'text-slate-600 hover:text-brand-500 hover:bg-brand-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i class="ph-bold ph-users text-lg group-hover:scale-110 transition-transform"></i>
                    Influencers
                </a>

                <a href="{{ url('/v1/admin/blogs') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all group {{ request()->is('*admin/blogs*') ? 'text-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'text-slate-600 hover:text-brand-500 hover:bg-brand-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i class="ph-bold ph-article text-lg group-hover:scale-110 transition-transform"></i>
                    Blogs
                </a>

                <a href="{{ url('/v1/admin/products') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all group {{ request()->is('*admin/products*') ? 'text-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'text-slate-600 hover:text-brand-500 hover:bg-brand-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i class="ph-bold ph-package text-lg group-hover:scale-110 transition-transform"></i>
                    Products
                </a>
                
                <a href="{{ url('/v1/admin/campaigns') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all group {{ request()->is('*admin/campaigns*') ? 'text-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'text-slate-600 hover:text-brand-500 hover:bg-brand-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i class="ph-bold ph-megaphone text-lg group-hover:scale-110 transition-transform"></i>
                    Campaigns
                </a>

                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4 ml-3 mt-8">Settings & Config</div>
                
                <a href="{{ url('/v1/admin/subscription-plans') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all group {{ request()->is('*admin/subscription-plans*') ? 'text-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'text-slate-600 hover:text-brand-500 hover:bg-brand-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i class="ph-bold ph-crown text-lg group-hover:scale-110 transition-transform"></i>
                    Memberships
                </a>
                
                <a href="{{ url('/v1/admin/landing-pages') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all group {{ request()->is('*admin/landing-pages*') ? 'text-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'text-slate-600 hover:text-brand-500 hover:bg-brand-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i class="ph-bold ph-browser text-lg group-hover:scale-110 transition-transform"></i>
                    Landing Pages
                </a>
            </nav>
            
            <div class="p-4 mt-auto">
                <div class="p-4 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-900 border border-slate-200 dark:border-slate-700 relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-brand-500/20 rounded-full blur-2xl group-hover:bg-brand-500/40 transition-all"></div>
                    <div class="flex items-center gap-3 relative z-10">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff" class="w-10 h-10 rounded-full border-2 border-white dark:border-slate-700 shadow-md">
                        <div>
                            <p class="text-sm font-semibold dark:text-white">Admin User</p>
                            <p class="text-xs text-slate-500">Super Administrator</p>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col h-screen relative z-10">
            <!-- Topbar -->
            <header class="h-20 glass flex items-center justify-between px-8 border-b border-slate-200 dark:border-slate-700/50">
                <div>
                    <h1 class="text-2xl font-bold dark:text-white">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-sm text-slate-500">@yield('page_subtitle', 'Welcome back, Admin.')</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <button class="p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 transition-colors relative">
                        <i class="ph-bold ph-bell text-xl"></i>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full border border-white dark:border-slate-900"></span>
                    </button>
                    <button onclick="document.documentElement.classList.toggle('dark')" class="p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 transition-colors">
                        <i class="ph-bold ph-moon text-xl dark:hidden"></i>
                        <i class="ph-bold ph-sun text-xl hidden dark:block"></i>
                    </button>
                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-8">
                <div class="max-w-7xl mx-auto space-y-6">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
