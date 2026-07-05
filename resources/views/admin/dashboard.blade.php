@extends('layouts.admin')

@section('title', 'Overview')
@section('page_title', 'Admin Dashboard')
@section('page_subtitle', 'Here is what\'s happening with your platform today.')

@section('content')
<!-- Metric Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <div class="glass p-6 rounded-2xl flex items-center justify-between group hover:-translate-y-1 transition-transform relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-brand-500/10 rounded-full blur-xl group-hover:bg-brand-500/20 transition-all"></div>
        <div class="relative z-10">
            <p class="text-sm font-medium text-slate-500 mb-1">Active Influencers</p>
            <h3 class="text-3xl font-bold text-slate-800 dark:text-white">1,248</h3>
            <p class="text-xs text-emerald-500 mt-2 flex items-center gap-1"><i class="ph-bold ph-trend-up"></i> +12% this week</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-500 group-hover:scale-110 transition-transform relative z-10">
            <i class="ph-bold ph-users text-2xl"></i>
        </div>
    </div>

    <div class="glass p-6 rounded-2xl flex items-center justify-between group hover:-translate-y-1 transition-transform relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/10 rounded-full blur-xl group-hover:bg-blue-500/20 transition-all"></div>
        <div class="relative z-10">
            <p class="text-sm font-medium text-slate-500 mb-1">Registered Brands</p>
            <h3 class="text-3xl font-bold text-slate-800 dark:text-white">384</h3>
            <p class="text-xs text-emerald-500 mt-2 flex items-center gap-1"><i class="ph-bold ph-trend-up"></i> +5% this week</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-500/10 flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform relative z-10">
            <i class="ph-bold ph-storefront text-2xl"></i>
        </div>
    </div>
    
    <div class="glass p-6 rounded-2xl flex items-center justify-between group hover:-translate-y-1 transition-transform relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-500/10 rounded-full blur-xl group-hover:bg-amber-500/20 transition-all"></div>
        <div class="relative z-10">
            <p class="text-sm font-medium text-slate-500 mb-1">Total Revenue</p>
            <h3 class="text-3xl font-bold text-slate-800 dark:text-white">$45.2k</h3>
            <p class="text-xs text-emerald-500 mt-2 flex items-center gap-1"><i class="ph-bold ph-trend-up"></i> +18% this month</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-500/10 flex items-center justify-center text-amber-500 group-hover:scale-110 transition-transform relative z-10">
            <i class="ph-bold ph-currency-dollar text-2xl"></i>
        </div>
    </div>

    <div class="glass p-6 rounded-2xl flex items-center justify-between group hover:-translate-y-1 transition-transform relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-500/10 rounded-full blur-xl group-hover:bg-purple-500/20 transition-all"></div>
        <div class="relative z-10">
            <p class="text-sm font-medium text-slate-500 mb-1">Active Subscriptions</p>
            <h3 class="text-3xl font-bold text-slate-800 dark:text-white">892</h3>
            <p class="text-xs text-slate-400 mt-2">Currently renewing</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-500/10 flex items-center justify-center text-purple-500 group-hover:scale-110 transition-transform relative z-10">
            <i class="ph-bold ph-crown text-2xl"></i>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="glass rounded-2xl p-6 border border-slate-200 dark:border-slate-700/50">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Quick Links</h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="/v1/admin/categories" class="p-4 rounded-xl border border-slate-200 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500"><i class="ph-bold ph-tag"></i></div>
                <span class="font-medium dark:text-slate-200">Categories</span>
            </a>
            <a href="/v1/admin/vendors" class="p-4 rounded-xl border border-slate-200 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500"><i class="ph-bold ph-storefront"></i></div>
                <span class="font-medium dark:text-slate-200">Vendors</span>
            </a>
            <a href="/v1/admin/subscription-plans" class="p-4 rounded-xl border border-slate-200 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500"><i class="ph-bold ph-crown"></i></div>
                <span class="font-medium dark:text-slate-200">Plans</span>
            </a>
            <a href="/v1/admin/blogs" class="p-4 rounded-xl border border-slate-200 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500"><i class="ph-bold ph-article"></i></div>
                <span class="font-medium dark:text-slate-200">Blogs</span>
            </a>
        </div>
    </div>
</div>
@endsection
