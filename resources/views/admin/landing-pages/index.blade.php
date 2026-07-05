@extends('layouts.admin')

@section('title', 'Landing Pages')
@section('page_title', 'Marketing Pages')
@section('page_subtitle', 'Design and manage custom landing pages for campaigns.')

@section('content')
<!-- Top Actions -->
<div class="flex justify-between items-center mb-8">
    <div class="relative">
        <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
        <input type="text" placeholder="Search pages..." class="pl-12 pr-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-900/50 focus:outline-none focus:ring-2 focus:ring-brand-500/50 text-sm w-72 shadow-sm backdrop-blur-md">
    </div>
    <button class="bg-brand-500 hover:bg-brand-600 text-white px-5 py-3 rounded-2xl text-sm font-semibold transition-all shadow-lg hover:shadow-brand-500/30 hover:-translate-y-0.5 flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Build New Page
    </button>
</div>

<!-- Pages Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($data as $page)
    <div class="glass rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700/50 group hover:-translate-y-1 hover:shadow-2xl hover:shadow-brand-500/15 transition-all duration-300 flex flex-col bg-white dark:bg-slate-800/80">
        
        <!-- Browser Mockup Header -->
        <div class="h-6 bg-slate-100 dark:bg-slate-900/80 border-b border-slate-200 dark:border-slate-800 flex items-center px-3 gap-1.5 shrink-0">
            <div class="w-2.5 h-2.5 rounded-full bg-red-400"></div>
            <div class="w-2.5 h-2.5 rounded-full bg-amber-400"></div>
            <div class="w-2.5 h-2.5 rounded-full bg-emerald-400"></div>
        </div>
        
        <!-- Page Preview Image -->
        <div class="h-40 relative bg-slate-50 dark:bg-slate-900 overflow-hidden border-b border-slate-100 dark:border-slate-800">
            @if(!empty($page['image']))
                <img src="{{ asset('uploads/ladding-pages/' . $page['image']) }}" onerror="this.src='https://placehold.co/800x600/1e293b/ffffff?text=Landing+Page';" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600">
                    <i class="ph-bold ph-browser text-6xl text-white/40"></i>
                </div>
            @endif
            
            <div class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/20 transition-colors flex items-center justify-center opacity-0 group-hover:opacity-100">
                <a href="{{ url('/p/' . ($page['slug'] ?? '')) }}" target="_blank" class="w-10 h-10 rounded-full bg-white text-slate-900 flex items-center justify-center shadow-xl hover:scale-110 transition-transform">
                    <i class="ph-bold ph-arrow-up-right text-lg"></i>
                </a>
            </div>
            
            <!-- Status -->
            <div class="absolute top-3 right-3">
                @if(($page['status'] ?? '') === 'Active')
                    <span class="inline-flex py-1 px-2.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-emerald-500/90 text-white shadow-sm backdrop-blur-md">Active</span>
                @else
                    <span class="inline-flex py-1 px-2.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-800/90 text-white shadow-sm backdrop-blur-md">Inactive</span>
                @endif
            </div>
        </div>
        
        <!-- Info -->
        <div class="p-5 flex flex-col flex-1">
            <h3 class="text-base font-bold text-slate-800 dark:text-white mb-1 truncate">{{ $page['title'] ?? 'Untitled Page' }}</h3>
            <p class="text-xs text-brand-500 font-medium truncate flex items-center gap-1 mb-4">
                <i class="ph ph-link"></i> /{{ $page['slug'] ?? 'no-slug' }}
            </p>
            
            <!-- SEO Badges -->
            <div class="flex items-center gap-2 mb-4 mt-auto">
                <span class="text-[10px] uppercase font-bold px-2 py-1 rounded border {{ ($page['robots'] ?? 'index') === 'index' ? 'border-emerald-200 text-emerald-600 bg-emerald-50 dark:border-emerald-500/30 dark:bg-emerald-500/10' : 'border-red-200 text-red-600 bg-red-50 dark:border-red-500/30 dark:bg-red-500/10' }}">
                    {{ $page['robots'] ?? 'index' }}
                </span>
                
                @if(!empty($page['tags']))
                    @php $tags = explode(',', $page['tags']); @endphp
                    <span class="text-[10px] text-slate-500 font-medium px-2 py-1 bg-slate-100 dark:bg-slate-800 rounded">
                        {{ count($tags) }} Tags
                    </span>
                @endif
            </div>
            
            <!-- Actions -->
            <div class="grid grid-cols-2 gap-2 pt-4 border-t border-slate-100 dark:border-slate-700/50">
                <button class="py-2 rounded-lg text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 dark:text-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 transition-colors flex items-center justify-center gap-1.5">
                    <i class="ph-bold ph-chart-bar"></i> Stats
                </button>
                <button class="py-2 rounded-lg text-xs font-semibold text-white bg-slate-800 hover:bg-brand-500 dark:bg-brand-500 dark:hover:bg-brand-600 transition-colors shadow-sm flex items-center justify-center gap-1.5">
                    <i class="ph-bold ph-pencil-simple"></i> Edit
                </button>
            </div>
        </div>
        
    </div>
    @empty
    <div class="col-span-full py-20 text-center">
        <div class="w-24 h-24 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-6">
            <i class="ph-bold ph-browser text-5xl text-slate-300 dark:text-slate-600"></i>
        </div>
        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">No Landing Pages</h3>
        <p class="text-slate-500 max-w-sm mx-auto mb-6">Build beautiful, high-converting marketing pages for your campaigns.</p>
        <button class="bg-brand-500 hover:bg-brand-600 text-white px-6 py-3 rounded-2xl font-semibold transition-all shadow-lg hover:shadow-brand-500/30 hover:-translate-y-1">
            Start Building
        </button>
    </div>
    @endforelse
</div>
@endsection
