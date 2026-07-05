@extends('layouts.admin')

@section('title', 'Brand Campaigns')
@section('page_title', 'Campaigns')
@section('page_subtitle', 'Manage your influencer marketing campaigns and job postings.')

@section('content')
<!-- Top Actions -->
<div class="flex justify-between items-center mb-8">
    <div class="relative">
        <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
        <input type="text" placeholder="Search campaigns..." class="pl-12 pr-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-900/50 focus:outline-none focus:ring-2 focus:ring-brand-500/50 text-sm w-72 shadow-sm backdrop-blur-md">
    </div>
    <button class="bg-brand-500 hover:bg-brand-600 text-white px-5 py-3 rounded-2xl text-sm font-semibold transition-all shadow-lg hover:shadow-brand-500/30 hover:-translate-y-0.5 flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Create Campaign
    </button>
</div>

<!-- Campaigns Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($data as $campaign)
    <div class="glass rounded-2xl p-6 border border-slate-200 dark:border-slate-700/50 group hover:-translate-y-1 hover:shadow-2xl hover:shadow-brand-500/15 transition-all duration-300 flex flex-col bg-white dark:bg-slate-800/80 relative overflow-hidden">
        
        <!-- Status Indicator -->
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-brand-500/20 to-transparent rounded-bl-full -z-10 transition-transform group-hover:scale-150"></div>
        
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 rounded-xl bg-slate-50 dark:bg-slate-700 border border-slate-100 dark:border-slate-600 flex items-center justify-center shadow-sm">
                @if($campaign->platform === 'Instagram')
                    <i class="ph-bold ph-instagram-logo text-2xl text-pink-500"></i>
                @elseif($campaign->platform === 'YouTube')
                    <i class="ph-bold ph-youtube-logo text-2xl text-red-500"></i>
                @else
                    <i class="ph-bold ph-megaphone text-2xl text-brand-500"></i>
                @endif
            </div>
            
            @if($campaign->status === 'active')
                <span class="inline-flex py-1 px-2.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400">Active</span>
            @elseif($campaign->status === 'draft')
                <span class="inline-flex py-1 px-2.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300">Draft</span>
            @elseif($campaign->status === 'completed')
                <span class="inline-flex py-1 px-2.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400">Completed</span>
            @else
                <span class="inline-flex py-1 px-2.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400">{{ $campaign->status }}</span>
            @endif
        </div>
        
        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-2 leading-tight">{{ $campaign->title }}</h3>
        
        <p class="text-sm text-slate-500 dark:text-slate-400 mb-6 line-clamp-2">
            {{ $campaign->description }}
        </p>
        
        <!-- Details -->
        <div class="flex flex-col gap-2 mb-6 mt-auto">
            <div class="flex justify-between items-center text-sm">
                <span class="text-slate-500 flex items-center gap-1"><i class="ph ph-currency-circle-dollar"></i> Budget</span>
                <span class="font-bold text-slate-800 dark:text-white">
                    {{ $campaign->budget_amount ? '₹' . number_format($campaign->budget_amount) : 'Negotiable' }}
                </span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-slate-500 flex items-center gap-1"><i class="ph ph-handshake"></i> Type</span>
                <span class="font-semibold text-brand-500 capitalize">{{ $campaign->budget_type }}</span>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="grid grid-cols-2 gap-2 pt-4 border-t border-slate-100 dark:border-slate-700/50">
            <button class="py-2 rounded-lg text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 dark:text-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 transition-colors flex items-center justify-center gap-1.5">
                <i class="ph-bold ph-users"></i> Proposals
            </button>
            <button class="py-2 rounded-lg text-xs font-semibold text-white bg-slate-800 hover:bg-brand-500 dark:bg-brand-500 dark:hover:bg-brand-600 transition-colors shadow-sm flex items-center justify-center gap-1.5">
                <i class="ph-bold ph-pencil-simple"></i> Edit
            </button>
        </div>
    </div>
    @empty
    <div class="col-span-full py-20 text-center">
        <div class="w-24 h-24 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-6">
            <i class="ph-bold ph-megaphone text-5xl text-slate-300 dark:text-slate-600"></i>
        </div>
        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">No Campaigns Yet</h3>
        <p class="text-slate-500 max-w-sm mx-auto mb-6">Post your first campaign to start receiving proposals from top influencers.</p>
        <button class="bg-brand-500 hover:bg-brand-600 text-white px-6 py-3 rounded-2xl font-semibold transition-all shadow-lg hover:shadow-brand-500/30 hover:-translate-y-1">
            Create Campaign
        </button>
    </div>
    @endforelse
</div>
@endsection
