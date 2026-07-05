@extends('layouts.admin')

@section('title', 'Vendors')
@section('page_title', 'Vendors Management')
@section('page_subtitle', 'Manage all registered brands and vendors.')

@section('content')
<!-- Stats Row -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="glass p-6 rounded-2xl flex items-center justify-between group hover:-translate-y-1 transition-transform">
        <div>
            <p class="text-sm font-medium text-slate-500 mb-1">Total Vendors</p>
            <h3 class="text-3xl font-bold text-slate-800 dark:text-white">{{ collect($data)->count() }}</h3>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-500/10 flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform">
            <i class="ph-bold ph-storefront text-2xl"></i>
        </div>
    </div>
</div>

<!-- Main Card -->
<div class="glass rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700/50">
    <div class="p-6 border-b border-slate-200 dark:border-slate-700/50 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-slate-800 dark:text-white">All Vendors</h2>
        <div class="flex gap-3">
            <div class="relative">
                <i class="ph-bold ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" placeholder="Search vendors..." class="pl-10 pr-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-900/50 focus:outline-none focus:ring-2 focus:ring-brand-500/50 text-sm w-64">
            </div>
            <button class="bg-slate-800 hover:bg-slate-900 dark:bg-brand-500 dark:hover:bg-brand-600 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors flex items-center gap-2 shadow-lg">
                <i class="ph-bold ph-user-plus"></i> Add Vendor
            </button>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-800/50 text-slate-500 text-sm">
                    <th class="p-4 font-medium border-b border-slate-200 dark:border-slate-700/50">Vendor / Brand</th>
                    <th class="p-4 font-medium border-b border-slate-200 dark:border-slate-700/50">Contact Info</th>
                    <th class="p-4 font-medium border-b border-slate-200 dark:border-slate-700/50">Status</th>
                    <th class="p-4 font-medium border-b border-slate-200 dark:border-slate-700/50">Joined Date</th>
                    <th class="p-4 font-medium border-b border-slate-200 dark:border-slate-700/50 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                @forelse($data as $vendor)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors group">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($vendor['company_name'] ?? 'Vendor') }}&background=random" class="w-10 h-10 rounded-xl shadow-sm">
                            <div>
                                <p class="font-medium text-slate-800 dark:text-white">{{ $vendor['company_name'] ?? 'Unknown Company' }}</p>
                                <p class="text-xs text-slate-500">ID: #{{ $vendor['id'] ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4">
                        <div class="text-sm text-slate-600 dark:text-slate-300">
                            <div class="flex items-center gap-2 mb-1"><i class="ph-bold ph-envelope-simple text-slate-400"></i> {{ $vendor['email'] ?? 'N/A' }}</div>
                            <div class="flex items-center gap-2"><i class="ph-bold ph-phone text-slate-400"></i> {{ $vendor['phone'] ?? 'N/A' }}</div>
                        </div>
                    </td>
                    <td class="p-4">
                        @if(($vendor['status'] ?? '') === 'active')
                            <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-medium bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pending
                            </span>
                        @endif
                    </td>
                    <td class="p-4 text-sm text-slate-500">
                        {{ isset($vendor['created_at']) ? \Carbon\Carbon::parse($vendor['created_at'])->format('M d, Y') : 'N/A' }}
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="p-2 text-slate-400 hover:text-brand-500 hover:bg-brand-50 dark:hover:bg-brand-500/10 rounded-lg transition-colors" title="Edit Vendor">
                                <i class="ph-bold ph-pencil-simple text-lg"></i>
                            </button>
                            <button class="p-2 text-slate-400 hover:text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-500/10 rounded-lg transition-colors" title="Suspend Vendor">
                                <i class="ph-bold ph-prohibit text-lg"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-slate-500">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-4">
                                <i class="ph-bold ph-storefront text-3xl text-slate-400"></i>
                            </div>
                            <p>No vendors found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
