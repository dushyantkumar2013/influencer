@extends('layouts.app')

@section('title', $data['title'] ?? 'Campaign Page')

@section('content')
<!-- Dynamic Landing Page Content -->
<div class="bg-white dark:bg-slate-900 min-h-screen">
    
    <!-- Hero Banner -->
    <div class="relative w-full h-[50vh] md:h-[70vh] flex items-center justify-center overflow-hidden">
        @if(!empty($data['image']))
            <img src="{{ asset('uploads/ladding-pages/' . $data['image']) }}" class="absolute inset-0 w-full h-full object-cover">
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 to-purple-900"></div>
        @endif
        
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        
        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
            <div class="inline-flex py-1 px-4 rounded-full text-xs font-bold uppercase tracking-widest bg-brand-500 text-white shadow-lg mb-6">
                Special Campaign
            </div>
            <h1 class="text-4xl md:text-7xl font-black text-white leading-tight mb-6 drop-shadow-xl">
                {{ $data['title'] }}
            </h1>
            @if(!empty($data['tags']))
                <div class="flex flex-wrap justify-center gap-2 mt-8">
                    @foreach(explode(',', $data['tags']) as $tag)
                        @if(trim($tag) != '')
                            <span class="px-4 py-1.5 bg-white/20 backdrop-blur-md border border-white/30 text-white rounded-full text-sm font-semibold shadow-sm">
                                {{ trim($tag) }}
                            </span>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Description & Content Area -->
    <div class="max-w-4xl mx-auto px-4 py-24">
        <div class="bg-slate-50 dark:bg-slate-800/50 rounded-[3rem] p-8 md:p-16 text-center border border-slate-100 dark:border-slate-700/50 shadow-2xl relative overflow-hidden">
            <!-- Decorative blur -->
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-brand-500/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10">
                <i class="ph-fill ph-quotes text-5xl text-brand-500/30 dark:text-brand-500/20 mb-6"></i>
                <p class="text-xl md:text-2xl text-slate-700 dark:text-slate-300 font-medium leading-relaxed max-w-2xl mx-auto">
                    {{ $data['description'] ?? 'No description provided for this campaign.' }}
                </p>
                
                <div class="mt-12 flex justify-center">
                    <button class="bg-brand-500 hover:bg-brand-600 text-white px-10 py-4 rounded-full font-bold text-lg shadow-xl hover:shadow-brand-500/40 hover:-translate-y-1 transition-all flex items-center gap-2">
                        Take Action Now <i class="ph-bold ph-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Meta/SEO Footer Note -->
    <div class="bg-slate-100 dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 py-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium max-w-2xl mx-auto">
                {{ $data['meta_description'] ?? 'This is a promotional landing page hosted on InfuLander.' }}
                <br><br>
                Keywords: {{ $data['meta_keywords'] ?? 'campaign, marketing, influencer' }}
            </p>
        </div>
    </div>

</div>
@endsection
