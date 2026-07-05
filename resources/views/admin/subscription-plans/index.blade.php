@extends('layouts.admin')

@section('title', 'Subscription Plans')
@section('page_title', 'Membership Plans')
@section('page_subtitle', 'Manage subscription tiers, pricing, and features.')

@section('content')
<!-- Top Actions -->
<div class="flex justify-between items-center mb-10">
    <div class="relative">
        <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
        <input type="text" placeholder="Search plans..." class="pl-12 pr-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-900/50 focus:outline-none focus:ring-2 focus:ring-brand-500/50 text-sm w-72 shadow-sm backdrop-blur-md">
    </div>
    <button class="bg-brand-500 hover:bg-brand-600 text-white px-5 py-3 rounded-2xl text-sm font-semibold transition-all shadow-lg hover:shadow-brand-500/30 hover:-translate-y-0.5 flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Create New Plan
    </button>
</div>

<!-- Pricing Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 max-w-7xl mx-auto">
    @forelse($data as $plan)
    <div class="glass rounded-3xl overflow-hidden border {{ !empty($plan['is_popular']) ? 'border-brand-500 shadow-2xl shadow-brand-500/20 scale-105 z-10' : 'border-slate-200 dark:border-slate-700/50 hover:-translate-y-2 hover:shadow-xl hover:shadow-brand-500/10' }} transition-all duration-300 relative bg-white dark:bg-slate-800/80 flex flex-col">
        
        @if(!empty($plan['is_popular']))
            <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-brand-400 to-blue-600"></div>
            <div class="absolute top-4 right-4 bg-brand-100 text-brand-600 dark:bg-brand-500/20 dark:text-brand-400 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                Most Popular
            </div>
        @endif

        <div class="p-8 pb-6 border-b border-slate-100 dark:border-slate-700/50">
            <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">{{ $plan['name'] ?? 'Untitled Plan' }}</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-6 uppercase tracking-widest font-semibold">{{ $plan['months'] ?? 1 }} Months Access</p>
            
            <div class="flex items-baseline gap-1">
                <span class="text-2xl font-bold text-slate-400">{{ $plan['currency'] ?? 'INR' }}</span>
                <span class="text-5xl font-black text-slate-900 dark:text-white">{{ number_format($plan['price'] ?? 0) }}</span>
            </div>
            <p class="text-xs text-slate-400 mt-2">Billed once every {{ $plan['months'] ?? 1 }} months</p>
        </div>
        
        <div class="p-8 pt-6 flex-1 flex flex-col">
            <ul class="space-y-4 mb-8">
                @php
                    $features = is_array($plan['features'] ?? []) ? $plan['features'] : (json_decode($plan['features'] ?? '[]', true) ?? ['Basic Support', 'Standard Access']);
                @endphp
                
                @foreach($features as $feature)
                <li class="flex items-start gap-3 text-sm text-slate-600 dark:text-slate-300 font-medium">
                    <i class="ph-bold ph-check-circle text-emerald-500 text-lg shrink-0 mt-0.5"></i>
                    <span>{{ $feature }}</span>
                </li>
                @endforeach
            </ul>
            
            <div class="mt-auto grid grid-cols-2 gap-3">
                <div class="flex items-center justify-center p-2 rounded-xl {{ ($plan['is_active'] ?? true) ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-slate-50 text-slate-500 dark:bg-slate-800 dark:text-slate-400' }} text-xs font-bold uppercase tracking-wider">
                    {{ ($plan['is_active'] ?? true) ? 'Active' : 'Disabled' }}
                </div>
                <button class="flex items-center justify-center gap-2 py-2 rounded-xl text-sm font-semibold text-white bg-slate-800 hover:bg-brand-500 dark:bg-slate-700 dark:hover:bg-brand-500 transition-colors shadow-md">
                    <i class="ph-bold ph-pencil-simple"></i> Edit
                </button>
            </div>
        </div>
        
    </div>
    @empty
    <div class="col-span-full py-20 text-center">
        <div class="w-24 h-24 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-6">
            <i class="ph-bold ph-crown text-5xl text-slate-300 dark:text-slate-600"></i>
        </div>
        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">No Plans Created</h3>
        <p class="text-slate-500 max-w-sm mx-auto mb-6">Create your first subscription tier to start monetizing your platform.</p>
        <button class="bg-brand-500 hover:bg-brand-600 text-white px-6 py-3 rounded-2xl font-semibold transition-all shadow-lg hover:shadow-brand-500/30 hover:-translate-y-1">
            Create Subscription Plan
        </button>
    </div>
    @endforelse
</div>
@endsection
