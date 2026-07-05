<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <meta name="description" content="@yield('meta_description', 'InfuLander is the #1 Platform for Creators and Brands to collaborate, launch campaigns, and monetize influence safely and effectively.')">
    <meta name="keywords" content="@yield('meta_keywords', 'influencer marketing, creator platform, brand sponsorships, monetise influence, influencer campaigns')">
    
    <!-- Title -->
    <title>@yield('title', 'Welcome') - InfuLander | The #1 Influencer Marketing Platform</title>
    
    <!-- Open Graph (Facebook / WhatsApp / LinkedIn) -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'InfuLander') - Influencer Marketing Platform">
    <meta property="og:description" content="@yield('meta_description', 'Join thousands of creators collaborating with top brands. Get sponsorships, track analytics, and receive fast payouts.')">
    <meta property="og:image" content="@yield('meta_image', asset('images/seo-banner.png'))">
    
    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('title', 'InfuLander') - Influencer Marketing Platform">
    <meta name="twitter:description" content="@yield('meta_description', 'Connect with top brands and creators. Fast payouts, escrow protection, and analytics.')">
    <meta name="twitter:image" content="@yield('meta_image', asset('images/seo-banner.png'))">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- JSON-LD / LLM SEO Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "InfuLander",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('images/logo.png') }}",
      "description": "The ultimate B2B influencer marketing platform connecting brands with top creators for sponsored campaigns.",
      "sameAs": [
        "https://www.facebook.com/infulander",
        "https://www.twitter.com/infulander",
        "https://www.instagram.com/infulander"
      ]
    }
    </script>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .dark .glass {
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 antialiased min-h-screen flex flex-col">

    <!-- Public Navbar -->
    <nav class="fixed w-full z-50 transition-all duration-300 glass border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-500 to-blue-600 flex items-center justify-center text-white shadow-lg">
                        <i class="ph-bold ph-rocket-launch text-xl"></i>
                    </div>
                    <span class="text-2xl font-black bg-clip-text text-transparent bg-gradient-to-r from-slate-900 to-slate-600 dark:from-white dark:to-slate-300 tracking-tight">
                        InfuLander
                    </span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="/" class="text-sm font-semibold text-slate-600 hover:text-brand-500 dark:text-slate-300 transition-colors">Home</a>
                    <a href="/v1/landing-pages" class="text-sm font-semibold text-slate-600 hover:text-brand-500 dark:text-slate-300 transition-colors">Campaigns</a>
                    <a href="/v1/blogs" class="text-sm font-semibold text-brand-500 transition-colors">Blogs</a>
                    <a href="#" class="text-sm font-semibold text-slate-600 hover:text-brand-500 dark:text-slate-300 transition-colors">Pricing</a>
                    <a href="#" class="text-sm font-semibold text-slate-600 hover:text-brand-500 dark:text-slate-300 transition-colors">Contact</a>
                </div>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center gap-4">
                    <button class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-brand-500 transition-colors">Sign In</button>
                    <button class="bg-slate-900 hover:bg-brand-500 dark:bg-white dark:hover:bg-brand-500 text-white dark:text-slate-900 dark:hover:text-white px-5 py-2.5 rounded-full text-sm font-bold shadow-lg hover:shadow-brand-500/30 transition-all transform hover:-translate-y-0.5">
                        Get Started
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-2 mb-4">
                        <i class="ph-bold ph-rocket-launch text-2xl text-brand-500"></i>
                        <span class="text-xl font-bold dark:text-white">InfuLander</span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm max-w-sm">Empowering influencers and brands to connect, collaborate, and grow together in the digital ecosystem.</p>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 dark:text-white mb-4">Company</h4>
                    <ul class="space-y-2 text-sm text-slate-500 dark:text-slate-400">
                        <li><a href="#" class="hover:text-brand-500 transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-brand-500 transition-colors">Careers</a></li>
                        <li><a href="/v1/blogs" class="hover:text-brand-500 transition-colors">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 dark:text-white mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm text-slate-500 dark:text-slate-400">
                        <li><a href="#" class="hover:text-brand-500 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-brand-500 transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-slate-100 dark:border-slate-800 text-center md:text-left text-sm text-slate-400 flex flex-col md:flex-row justify-between items-center gap-4">
                <p>&copy; {{ date('Y') }} InfuLander. All rights reserved.</p>
                <div class="flex gap-4 text-lg">
                    <a href="#" class="hover:text-brand-500 transition-colors"><i class="ph-fill ph-twitter-logo"></i></a>
                    <a href="#" class="hover:text-brand-500 transition-colors"><i class="ph-fill ph-instagram-logo"></i></a>
                    <a href="#" class="hover:text-brand-500 transition-colors"><i class="ph-fill ph-linkedin-logo"></i></a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
