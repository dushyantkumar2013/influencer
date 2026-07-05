@extends('layouts.app')

@section('title', 'Campaigns & Offers')

@section('content')
<!-- Hero Section -->
<section class="relative pt-32 pb-40 overflow-hidden bg-slate-900">
    <div class="absolute inset-0 bg-brand-500/10"></div>
    <div class="absolute -top-40 -left-40 w-[40rem] h-[40rem] bg-brand-500/20 rounded-full blur-[100px] animate-pulse"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-7xl font-black text-white mb-6 tracking-tight">
            Discover Top <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 to-blue-500">Campaigns</span>
        </h1>
        <p class="text-xl text-slate-400 max-w-2xl mx-auto mb-10">
            Explore active landing pages, marketing campaigns, and special offers created by our brand partners and top influencers.
        </p>
    </div>
</section>

<!-- Pages Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-10 pb-32">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($data as $page)
        <a href="{{ url('/p/' . $page['slug']) }}" class="glass rounded-[2rem] overflow-hidden border border-slate-200 dark:border-slate-700/50 group hover:-translate-y-2 hover:shadow-2xl hover:shadow-brand-500/20 transition-all duration-300 flex flex-col bg-white dark:bg-slate-800/80">
            
            <div class="h-60 relative overflow-hidden bg-slate-100 dark:bg-slate-900">
                @if(!empty($page['image']))
                    <img src="{{ asset('uploads/ladding-pages/' . $page['image']) }}" onerror="this.onerror=null; this.src='https://placehold.co/800x600/1e293b/ffffff?text=Campaign';" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600">
                        <i class="ph-bold ph-browser text-6xl text-white/40"></i>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent opacity-60 group-hover:opacity-80 transition-opacity"></div>
                
                <div class="absolute bottom-6 left-6 right-6">
                    <span class="inline-flex py-1 px-3 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/20 text-white backdrop-blur-md border border-white/30 mb-3">
                        Featured Campaign
                    </span>
                    <h3 class="text-2xl font-bold text-white line-clamp-2 leading-tight">
                        {{ $page['title'] }}
                    </h3>
                </div>
            </div>
            
            <div class="p-6 flex flex-col flex-1">
                <p class="text-slate-600 dark:text-slate-400 mb-6 line-clamp-3 leading-relaxed flex-1">
                    {{ $page['description'] ?? 'No description provided for this campaign.' }}
                </p>
                
                <div class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-slate-700/50">
                    <div class="flex items-center gap-2">
                        @if(!empty($page['tags']))
                            @foreach(array_slice(explode(',', $page['tags']), 0, 2) as $tag)
                                @if(trim($tag) != '')
                                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-slate-100 dark:bg-slate-800 dark:text-slate-400 px-2 py-1 rounded-md">
                                        #{{ trim($tag) }}
                                    </span>
                                @endif
                            @endforeach
                        @endif
                    </div>
                    <span class="text-sm font-bold text-brand-500 group-hover:translate-x-1 transition-transform flex items-center gap-1">
                        View Page <i class="ph-bold ph-arrow-right"></i>
                    </span>
                </div>
            </div>
        </a>
        @empty
        <div class="col-span-full py-24 text-center">
            <div class="w-24 h-24 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-6">
                <i class="ph-bold ph-browser text-5xl text-slate-300 dark:text-slate-600"></i>
            </div>
            <h3 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">No Active Campaigns</h3>
            <p class="text-slate-500 max-w-md mx-auto text-lg">Check back later for exciting new marketing pages and offers.</p>
        </div>
        @endforelse
    </div>
</section>
@endsection
