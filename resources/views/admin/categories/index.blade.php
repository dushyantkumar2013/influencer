@extends('layouts.admin')

@section('title', 'Categories')
@section('page_title', 'Categories Management')
@section('page_subtitle', 'View, add, and manage influencer categories.')

@section('content')
<!-- Stats Row -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="glass p-6 rounded-2xl flex items-center justify-between group hover:-translate-y-1 transition-transform">
        <div>
            <p class="text-sm font-medium text-slate-500 mb-1">Total Categories</p>
            <h3 class="text-3xl font-bold text-slate-800 dark:text-white">{{ collect($data)->count() }}</h3>
        </div>
        <div class="w-12 h-12 rounded-xl bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-500 group-hover:scale-110 transition-transform">
            <i class="ph-bold ph-tag text-2xl"></i>
        </div>
    </div>
</div>

<!-- Main Card -->
<div class="glass rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700/50">
    <div class="p-6 border-b border-slate-200 dark:border-slate-700/50 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-slate-800 dark:text-white">All Categories</h2>
        <button class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors flex items-center gap-2 shadow-lg shadow-brand-500/30">
            <i class="ph-bold ph-plus"></i> Add Category
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-800/50 text-slate-500 text-sm">
                    <th class="p-4 font-medium border-b border-slate-200 dark:border-slate-700/50">ID</th>
                    <th class="p-4 font-medium border-b border-slate-200 dark:border-slate-700/50">Category Name</th>
                    <th class="p-4 font-medium border-b border-slate-200 dark:border-slate-700/50">Status</th>
                    <th class="p-4 font-medium border-b border-slate-200 dark:border-slate-700/50">Created At</th>
                    <th class="p-4 font-medium border-b border-slate-200 dark:border-slate-700/50 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                @forelse($data as $category)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors group">
                    <td class="p-4 text-sm text-slate-500">#{{ $category['id'] ?? $loop->iteration }}</td>
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white shadow-md">
                                <i class="ph-bold ph-tag"></i>
                            </div>
                            <span class="font-medium text-slate-800 dark:text-white">{{ $category['name'] ?? 'Unknown' }}</span>
                        </div>
                    </td>
                    <td class="p-4">
                        <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                        </span>
                    </td>
                    <td class="p-4 text-sm text-slate-500">
                        {{ isset($category['created_at']) ? \Carbon\Carbon::parse($category['created_at'])->format('M d, Y') : 'N/A' }}
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="p-2 text-slate-400 hover:text-brand-500 hover:bg-brand-50 dark:hover:bg-brand-500/10 rounded-lg transition-colors">
                                <i class="ph-bold ph-pencil-simple text-lg"></i>
                            </button>
                            <button class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors">
                                <i class="ph-bold ph-trash text-lg"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-slate-500">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-4">
                                <i class="ph-bold ph-folder-open text-3xl text-slate-400"></i>
                            </div>
                            <p>No categories found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
