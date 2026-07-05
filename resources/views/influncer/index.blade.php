@extends('layouts.app')

@section('title', 'Welcome to')
@section('meta_description', 'InfuLander is the leading platform connecting world-class brands with top-tier creators. Join us to monetise your influence easily and effectively.')
@section('meta_keywords', 'influencer platform, brand marketing, creators, monetise influence')

@section('content')
<!-- Hero Section -->
<section class="relative pt-32 pb-40 overflow-hidden">
    <!-- Abstract Backgrounds -->
    <div class="absolute inset-0 bg-slate-50 dark:bg-slate-900"></div>
    <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-brand-50 to-transparent dark:from-brand-500/5 dark:to-transparent"></div>
    <div class="absolute -top-40 -right-40 w-[40rem] h-[40rem] bg-brand-400/20 rounded-full blur-[100px] animate-pulse"></div>
    <div class="absolute bottom-0 -left-40 w-[30rem] h-[30rem] bg-purple-500/10 rounded-full blur-[80px]"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <!-- Text Content -->
        <div class="text-center lg:text-left z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white dark:bg-slate-800 shadow-sm border border-brand-100 dark:border-brand-500/20 mb-6">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs font-bold text-brand-600 dark:text-brand-400 uppercase tracking-wider">The #1 Platform for Creators</span>
            </div>
            
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-slate-900 dark:text-white leading-[1.1] tracking-tight mb-6">
                Monetize your <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-purple-600">Influence</span> easily.
            </h1>
            
            <p class="text-lg sm:text-xl text-slate-600 dark:text-slate-400 mb-10 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                Join thousands of creators collaborating with top brands. Get sponsorships, track your analytics, and receive fast payouts—all in one place.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                <button class="w-full sm:w-auto bg-slate-900 hover:bg-brand-500 dark:bg-white dark:hover:bg-brand-500 text-white dark:text-slate-900 dark:hover:text-white px-8 py-4 rounded-full font-bold text-lg shadow-xl shadow-slate-900/10 dark:shadow-white/10 hover:shadow-brand-500/30 transition-all transform hover:-translate-y-1 flex items-center justify-center gap-2">
                    Start Earning Today <i class="ph-bold ph-arrow-right"></i>
                </button>
                <button class="w-full sm:w-auto bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-900 dark:text-white px-8 py-4 rounded-full font-bold text-lg shadow-sm border border-slate-200 dark:border-slate-700 transition-all flex items-center justify-center gap-2">
                    <i class="ph-fill ph-play-circle text-2xl text-brand-500"></i> Watch Demo
                </button>
            </div>
            
            <!-- Trust Indicators -->
            <div class="mt-12 flex items-center justify-center lg:justify-start gap-6 opacity-70">
                <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest">Trusted By</p>
                <div class="flex gap-4">
                    <i class="ph-bold ph-apple-logo text-2xl text-slate-400"></i>
                    <i class="ph-bold ph-spotify-logo text-2xl text-slate-400"></i>
                    <i class="ph-bold ph-twitch-logo text-2xl text-slate-400"></i>
                </div>
            </div>
        </div>

        <!-- Floating UI Mockups (Hero Graphic) -->
        <div class="relative hidden lg:block h-[600px] w-full">
            <!-- Mockup Card 1 -->
            <div class="absolute top-10 right-0 w-80 glass bg-white/80 dark:bg-slate-800/80 rounded-3xl p-6 shadow-2xl border border-white dark:border-slate-700 transform rotate-3 hover:rotate-0 transition-transform duration-500 z-20">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-500 to-orange-400 p-0.5">
                        <img src="https://ui-avatars.com/api/?name=Sarah+J&background=fff" class="w-full h-full rounded-full border-2 border-white">
                    </div>
                    <div>
                        <p class="font-bold text-slate-900 dark:text-white">New Brand Deal!</p>
                        <p class="text-xs text-brand-500 font-semibold">Nike Campaign</p>
                    </div>
                </div>
                <div class="h-2 w-full bg-slate-100 dark:bg-slate-700 rounded-full mb-3"><div class="h-full bg-emerald-400 w-3/4 rounded-full"></div></div>
                <p class="text-xs text-slate-500 font-semibold">$5,000 / $5,000 Earned</p>
            </div>
            
            <!-- Mockup Card 2 -->
            <div class="absolute top-64 left-0 w-72 glass bg-white/90 dark:bg-slate-900/90 rounded-3xl p-6 shadow-2xl border border-white dark:border-slate-700 transform -rotate-3 hover:rotate-0 transition-transform duration-500 z-10">
                <div class="flex justify-between items-center mb-4">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center"><i class="ph-fill ph-chart-line-up text-xl"></i></div>
                    <span class="text-xs font-bold text-emerald-500 bg-emerald-50 px-2 py-1 rounded-lg">+12.5%</span>
                </div>
                <p class="text-sm font-semibold text-slate-500 mb-1">Total Reach</p>
                <h3 class="text-3xl font-black text-slate-900 dark:text-white">2.4M</h3>
            </div>
            
            <!-- Central Graphic (Phone Mockup) -->
            <div class="absolute top-20 left-1/2 -translate-x-1/2 w-64 h-[500px] bg-slate-900 rounded-[3rem] p-3 shadow-2xl border-4 border-slate-800 z-0">
                <div class="w-full h-full bg-white dark:bg-slate-900 rounded-[2.2rem] overflow-hidden relative">
                    <!-- Notch -->
                    <div class="absolute top-0 inset-x-0 h-6 flex justify-center">
                        <div class="w-32 h-6 bg-slate-900 rounded-b-3xl"></div>
                    </div>
                    
                    <!-- App Content -->
                    <div class="p-5 pt-12 h-full bg-slate-50 dark:bg-slate-900">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Dashboard</p>
                                <p class="font-bold text-slate-900 dark:text-white">Welcome back!</p>
                            </div>
                            <img src="https://ui-avatars.com/api/?name=You" class="w-8 h-8 rounded-full">
                        </div>
                        
                        <div class="bg-gradient-to-r from-brand-500 to-purple-500 rounded-2xl p-4 text-white shadow-lg mb-6">
                            <p class="text-xs text-white/80 font-medium mb-1">Available Balance</p>
                            <p class="text-2xl font-black mb-4">$12,450.00</p>
                            <button class="w-full bg-white/20 hover:bg-white/30 py-2 rounded-xl text-xs font-bold transition-colors">Withdraw Funds</button>
                        </div>
                        
                        <p class="text-xs font-bold text-slate-900 dark:text-white mb-3">Recent Campaigns</p>
                        <div class="space-y-3">
                            <div class="bg-white dark:bg-slate-800 p-3 rounded-xl shadow-sm flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center"><i class="ph-bold ph-spotify-logo text-brand-500"></i></div>
                                <div>
                                    <p class="text-xs font-bold text-slate-900 dark:text-white">Podcast Promo</p>
                                    <p class="text-[9px] text-slate-500">Active • 2 days left</p>
                                </div>
                            </div>
                            <div class="bg-white dark:bg-slate-800 p-3 rounded-xl shadow-sm flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center"><i class="ph-bold ph-apple-logo text-slate-900"></i></div>
                                <div>
                                    <p class="text-xs font-bold text-slate-900 dark:text-white">Tech Review</p>
                                    <p class="text-[9px] text-emerald-500">Completed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-24 bg-white dark:bg-slate-900 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl md:text-5xl font-black text-slate-900 dark:text-white mb-6">Everything you need to scale your influence</h2>
            <p class="text-slate-600 dark:text-slate-400 text-lg">Stop worrying about finding deals and chasing payments. Focus on creating great content while we handle the rest.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-slate-50 dark:bg-slate-800/50 rounded-[2rem] p-8 border border-slate-100 dark:border-slate-700/50 hover:bg-white hover:shadow-2xl hover:shadow-brand-500/10 transition-all duration-300 group">
                <div class="w-16 h-16 rounded-2xl bg-brand-100 text-brand-600 dark:bg-brand-500/20 dark:text-brand-400 flex items-center justify-center text-3xl mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                    <i class="ph-fill ph-handshake"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Premium Brand Deals</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Access a curated marketplace of top-tier brands looking for creators in your specific niche.</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="bg-slate-50 dark:bg-slate-800/50 rounded-[2rem] p-8 border border-slate-100 dark:border-slate-700/50 hover:bg-white hover:shadow-2xl hover:shadow-brand-500/10 transition-all duration-300 group">
                <div class="w-16 h-16 rounded-2xl bg-purple-100 text-purple-600 dark:bg-purple-500/20 dark:text-purple-400 flex items-center justify-center text-3xl mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                    <i class="ph-fill ph-chart-polar"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Deep Analytics</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Connect your social accounts to automatically track reach, engagement, and conversion metrics in real-time.</p>
            </div>
            
            <!-- Feature 3 -->
            <div class="bg-slate-50 dark:bg-slate-800/50 rounded-[2rem] p-8 border border-slate-100 dark:border-slate-700/50 hover:bg-white hover:shadow-2xl hover:shadow-brand-500/10 transition-all duration-300 group">
                <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400 flex items-center justify-center text-3xl mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                    <i class="ph-fill ph-wallet"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Guaranteed Payouts</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Our escrow system ensures the funds are secured before you start working. Get paid instantly upon completion.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-brand-500"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-brand-400/50 to-brand-600/50"></div>
    <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.15) 1px, transparent 0); background-size: 24px 24px;"></div>
    
    <div class="relative max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-4xl md:text-6xl font-black text-white mb-6">Ready to turn your passion into profit?</h2>
        <p class="text-xl text-white/80 mb-10 max-w-2xl mx-auto">Join the fastest-growing community of influencers and creators. It takes less than 2 minutes to get started.</p>
        
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <button class="w-full sm:w-auto bg-slate-900 hover:bg-black text-white px-8 py-4 rounded-full font-bold text-lg shadow-2xl transition-all transform hover:-translate-y-1">
                Create Free Account
            </button>
            <button class="w-full sm:w-auto bg-white/20 hover:bg-white/30 text-white border border-white/30 px-8 py-4 rounded-full font-bold text-lg backdrop-blur-md transition-all">
                View Pricing
            </button>
        </div>
    </div>
</section>
@endsection
