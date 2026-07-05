@extends('layouts.app')

@section('title', 'Our Blog')

@section('content')
<!-- Hero Section -->
<section class="relative pt-20 pb-32 overflow-hidden">
    <div class="absolute inset-0 bg-brand-500/5 dark:bg-brand-500/10"></div>
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-brand-500/20 rounded-full blur-3xl"></div>
    <div class="absolute top-20 -left-20 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-bold uppercase tracking-wider bg-white dark:bg-slate-800 text-brand-500 shadow-sm mb-6 border border-brand-100 dark:border-brand-500/20">
            <i class="ph-fill ph-sparkle"></i> Insights & Updates
        </span>
        <h1 class="text-5xl md:text-7xl font-black text-slate-900 dark:text-white mb-6 tracking-tight">
            The InfuLander <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-blue-600">Journal</span>
        </h1>
        <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto mb-10">
            Discover the latest trends in influencer marketing, tips for growing your audience, and product updates from our team.
        </p>
        
        <!-- Search & Filter -->
        <div class="max-w-xl mx-auto flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" placeholder="Search articles..." class="w-full pl-12 pr-4 py-4 rounded-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/50 shadow-lg">
            </div>
            <button class="bg-slate-900 hover:bg-brand-500 dark:bg-white dark:hover:bg-brand-500 text-white dark:text-slate-900 px-8 py-4 rounded-full font-bold shadow-lg transition-colors whitespace-nowrap">
                Search
            </button>
        </div>
    </div>
</section>

<!-- Blog Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-10 pb-32">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($data as $blog)
        <a href="{{ url('/v1/blogs/' . $blog['slug']) }}" class="glass rounded-[2rem] overflow-hidden border border-slate-200 dark:border-slate-700/50 group hover:-translate-y-2 hover:shadow-2xl hover:shadow-brand-500/20 transition-all duration-300 flex flex-col bg-white dark:bg-slate-800/80">
            
            <div class="h-60 relative overflow-hidden bg-slate-100 dark:bg-slate-900">
                @if(!empty($blog['image']))
                    <img src="{{ asset('uploads/blogs/' . $blog['image']) }}" onerror="this.onerror=null; this.src='https://placehold.co/600x400/1e293b/ffffff?text=Article';" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-brand-400 to-blue-600">
                        <i class="ph-bold ph-article text-6xl text-white/40"></i>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                <div class="absolute bottom-4 left-4 flex gap-2">
                    @if(!empty($blog['category']))
                    <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-bold text-white border border-white/30">
                        {{ $blog['category'] }}
                    </span>
                    @endif
                </div>
            </div>
            
            <div class="p-8 flex flex-col flex-1">
                <div class="flex items-center gap-3 text-xs font-semibold text-brand-500 mb-4">
                    <span class="flex items-center gap-1.5"><i class="ph-bold ph-calendar-blank"></i> {{ isset($blog['published_at']) ? \Carbon\Carbon::parse($blog['published_at'])->format('M d, Y') : 'Recent' }}</span>
                    <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                    <span class="flex items-center gap-1.5"><i class="ph-bold ph-clock"></i> 5 min read</span>
                </div>
                
                <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-3 line-clamp-2 leading-tight group-hover:text-brand-500 transition-colors">
                    {{ $blog['title'] }}
                </h3>
                
                <p class="text-slate-600 dark:text-slate-400 mb-6 line-clamp-3 leading-relaxed flex-1">
                    {{ $blog['excerpt'] ?? strip_tags($blog['content']) }}
                </p>
                
                <div class="flex items-center justify-between pt-6 border-t border-slate-100 dark:border-slate-700/50 mt-auto">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-500 to-blue-600 flex items-center justify-center text-white font-bold shadow-md">
                            {{ strtoupper(substr($blog['author'] ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $blog['author'] ?? 'Admin' }}</p>
                            <p class="text-xs text-slate-500">Editor</p>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-400 group-hover:bg-brand-500 group-hover:text-white transition-colors">
                        <i class="ph-bold ph-arrow-right"></i>
                    </div>
                </div>
            </div>
        </a>
        @empty
        <div class="col-span-full py-24 text-center">
            <div class="w-24 h-24 rounded-full bg-brand-50 dark:bg-slate-800 flex items-center justify-center mx-auto mb-6">
                <i class="ph-bold ph-article text-5xl text-brand-500"></i>
            </div>
            <h3 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">No Articles Yet</h3>
            <p class="text-slate-500 max-w-md mx-auto text-lg">We are currently working on some amazing content for you. Check back soon!</p>
        </div>
        @endforelse
    </div>
    
    <!-- Pagination could go here -->
    @if(count($data) > 0)
    <div class="mt-16 flex justify-center">
        <button class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-brand-500 text-slate-700 dark:text-slate-300 font-bold px-8 py-3 rounded-full transition-all shadow-sm hover:shadow-md">
            Load More Articles
        </button>
    </div>
    @endif
</section>
@endsection
