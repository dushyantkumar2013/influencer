@extends('layouts.admin')

@section('title', 'Products')
@section('page_title', 'Store Products')
@section('page_subtitle', 'Manage inventory, pricing, and product details.')

@section('content')
<!-- Top Actions -->
<div class="flex justify-between items-center mb-8">
    <div class="relative">
        <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
        <input type="text" placeholder="Search products..." class="pl-12 pr-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-900/50 focus:outline-none focus:ring-2 focus:ring-brand-500/50 text-sm w-72 shadow-sm backdrop-blur-md">
    </div>
    <div class="flex items-center gap-3">
        <button class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 px-5 py-3 rounded-2xl text-sm font-semibold transition-all shadow-sm flex items-center gap-2">
            <i class="ph-bold ph-funnel"></i> Filter
        </button>
        <button class="bg-brand-500 hover:bg-brand-600 text-white px-5 py-3 rounded-2xl text-sm font-semibold transition-all shadow-lg hover:shadow-brand-500/30 hover:-translate-y-0.5 flex items-center gap-2">
            <i class="ph-bold ph-plus"></i> Add Product
        </button>
    </div>
</div>

<!-- Products Grid (Storefront Style) -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
    @forelse($data as $product)
    <div class="glass rounded-3xl overflow-hidden border border-slate-200 dark:border-slate-700/50 group hover:-translate-y-2 hover:shadow-2xl hover:shadow-brand-500/20 transition-all duration-300 relative bg-white dark:bg-slate-800/80 flex flex-col">
        
        <!-- Product Image -->
        <div class="h-48 relative overflow-hidden bg-slate-100 dark:bg-slate-900 flex items-center justify-center p-4">
            @if(!empty($product['image']))
                <img src="{{ asset('uploads/products/' . $product['image']) }}" onerror="this.src='https://placehold.co/400x400/f8fafc/94a3b8?text=No+Image';" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500 drop-shadow-xl">
            @else
                <div class="w-24 h-24 rounded-full bg-slate-200 dark:bg-slate-800 flex items-center justify-center">
                    <i class="ph-bold ph-package text-4xl text-slate-400"></i>
                </div>
            @endif
            
            <!-- Stock Badge -->
            <div class="absolute top-3 right-3">
                @if(($product['stock'] ?? 0) > 10)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30 shadow-sm">
                        In Stock ({{ $product['stock'] }})
                    </span>
                @elseif(($product['stock'] ?? 0) > 0)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400 border border-amber-200 dark:border-amber-500/30 shadow-sm animate-pulse">
                        Low Stock ({{ $product['stock'] }})
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-red-100 text-red-600 dark:bg-red-500/20 dark:text-red-400 border border-red-200 dark:border-red-500/30 shadow-sm">
                        Out of Stock
                    </span>
                @endif
            </div>
        </div>
        
        <!-- Product Info -->
        <div class="p-5 flex-1 flex flex-col">
            <div class="mb-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $product['category'] ?? 'General' }}</span>
            </div>
            <h3 class="text-base font-bold text-slate-800 dark:text-white line-clamp-2 leading-tight mb-2 group-hover:text-brand-500 transition-colors">
                {{ $product['name'] ?? 'Untitled Product' }}
            </h3>
            
            <div class="mt-auto pt-4 flex items-end justify-between border-t border-slate-100 dark:border-slate-700/50">
                <div>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest font-semibold mb-0.5">Price</p>
                    <p class="text-lg font-black text-slate-800 dark:text-white">${{ number_format($product['price'] ?? 0, 2) }}</p>
                </div>
                
                <button class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-brand-500 dark:bg-slate-800 dark:hover:bg-brand-500 text-slate-600 hover:text-white dark:text-slate-300 transition-all flex items-center justify-center shadow-sm">
                    <i class="ph-bold ph-pencil-simple text-lg"></i>
                </button>
            </div>
        </div>
        
    </div>
    @empty
    <div class="col-span-full py-20 text-center">
        <div class="w-24 h-24 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-6">
            <i class="ph-bold ph-package text-5xl text-slate-300 dark:text-slate-600"></i>
        </div>
        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">No Products in Store</h3>
        <p class="text-slate-500 max-w-sm mx-auto mb-6">Your inventory is currently empty. Start adding products to manage them here.</p>
        <button class="bg-brand-500 hover:bg-brand-600 text-white px-6 py-3 rounded-2xl font-semibold transition-all shadow-lg hover:shadow-brand-500/30 hover:-translate-y-1">
            Add Your First Product
        </button>
    </div>
    @endforelse
</div>
@endsection
