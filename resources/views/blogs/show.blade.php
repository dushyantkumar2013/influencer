@extends('layouts.app')

@section('title', $data['title'] ?? 'Blog')

@section('content')
<!-- Article Header -->
<header class="relative pt-32 pb-40 overflow-hidden bg-slate-900">
    @if(!empty($data['image']))
        <img src="{{ asset('uploads/blogs/' . $data['image']) }}" onerror="this.src='https://placehold.co/1920x800/0f172a/ffffff?text=Header';" class="absolute inset-0 w-full h-full object-cover opacity-40">
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent"></div>
    
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="flex justify-center gap-3 mb-6">
            @if(!empty($data['category']))
                <span class="px-4 py-1.5 bg-brand-500 text-white rounded-full text-xs font-bold uppercase tracking-widest shadow-lg">
                    {{ $data['category'] }}
                </span>
            @endif
        </div>
        
        <h1 class="text-4xl md:text-6xl font-black text-white mb-8 leading-tight">
            {{ $data['title'] }}
        </h1>
        
        <div class="flex items-center justify-center gap-6 text-white/80">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-white text-brand-600 flex items-center justify-center font-bold text-lg shadow-xl">
                    {{ strtoupper(substr($data['author'] ?? 'A', 0, 1)) }}
                </div>
                <div class="text-left">
                    <p class="font-bold text-white text-sm">{{ $data['author'] ?? 'Admin' }}</p>
                    <p class="text-xs text-white/60">Content Editor</p>
                </div>
            </div>
            <div class="h-8 w-px bg-white/20"></div>
            <div class="text-left">
                <p class="font-bold text-white text-sm">{{ isset($data['published_at']) ? \Carbon\Carbon::parse($data['published_at'])->format('M d, Y') : 'Recently Published' }}</p>
                <p class="text-xs text-white/60">5 min read</p>
            </div>
        </div>
    </div>
</header>

<!-- Article Content -->
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-10 pb-32">
    <div class="glass bg-white dark:bg-slate-900 rounded-[3rem] shadow-2xl p-8 md:p-16 border border-slate-200 dark:border-slate-800">
        
        @if(!empty($data['excerpt']))
            <p class="text-xl md:text-2xl text-slate-500 dark:text-slate-400 font-medium leading-relaxed mb-12 italic border-l-4 border-brand-500 pl-6">
                "{{ $data['excerpt'] }}"
            </p>
        @endif

        <div class="prose prose-lg md:prose-xl prose-slate dark:prose-invert max-w-none prose-headings:font-bold prose-headings:tracking-tight prose-a:text-brand-500 prose-img:rounded-3xl prose-img:shadow-xl">
            {!! $data['content'] ?? '<p>No content provided for this article.</p>' !!}
        </div>
        
        <!-- Tags & Share -->
        <div class="mt-16 pt-8 border-t border-slate-100 dark:border-slate-800 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex flex-wrap gap-2">
                @if(!empty($data['tags']))
                    @foreach(explode(',', $data['tags']) as $tag)
                        @if(trim($tag) != '')
                            <span class="px-4 py-2 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-full text-sm font-semibold hover:bg-brand-50 dark:hover:bg-brand-900/30 hover:text-brand-500 cursor-pointer transition-colors">
                                #{{ trim($tag) }}
                            </span>
                        @endif
                    @endforeach
                @endif
            </div>
            
            <div class="flex items-center gap-4">
                <span class="text-sm font-bold text-slate-500 uppercase tracking-widest">Share:</span>
                <div class="flex gap-2">
                    <button class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-[#1DA1F2] hover:text-white transition-colors">
                        <i class="ph-fill ph-twitter-logo text-lg"></i>
                    </button>
                    <button class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-[#4267B2] hover:text-white transition-colors">
                        <i class="ph-fill ph-facebook-logo text-lg"></i>
                    </button>
                    <button class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-[#0077b5] hover:text-white transition-colors">
                        <i class="ph-fill ph-linkedin-logo text-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</article>

<!-- Newsletter CTA -->
<section class="bg-brand-50 dark:bg-slate-800/50 border-t border-slate-200 dark:border-slate-800 py-24">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <i class="ph-fill ph-envelope-open text-5xl text-brand-500 mb-6"></i>
        <h2 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white mb-4">Never Miss an Update</h2>
        <p class="text-slate-600 dark:text-slate-400 text-lg mb-8 max-w-xl mx-auto">Get the latest influencer marketing insights, case studies, and news delivered straight to your inbox.</p>
        
        <form class="max-w-md mx-auto relative flex items-center">
            <input type="email" placeholder="Enter your email address" class="w-full pl-6 pr-32 py-4 rounded-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500 shadow-xl">
            <button type="button" class="absolute right-2 bg-slate-900 dark:bg-white text-white dark:text-slate-900 px-6 py-2.5 rounded-full font-bold hover:bg-brand-500 dark:hover:bg-brand-500 dark:hover:text-white transition-colors">
                Subscribe
            </button>
        </form>
    </div>
</section>
@endsection
