@extends('layouts.admin')

@section('title', 'Users')
@section('page_title', 'Influencers & Users')
@section('page_subtitle', 'Manage all registered influencers on the platform.')

@section('content')
<!-- Stats Row -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="glass p-6 rounded-2xl flex items-center justify-between group hover:-translate-y-1 transition-transform">
        <div>
            <p class="text-sm font-medium text-slate-500 mb-1">Total Users</p>
            <h3 class="text-3xl font-bold text-slate-800 dark:text-white">{{ collect($data)->count() }}</h3>
        </div>
        <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-500/10 flex items-center justify-center text-purple-500 group-hover:scale-110 transition-transform">
            <i class="ph-bold ph-users text-2xl"></i>
        </div>
    </div>
</div>

<!-- Main Card -->
<div class="glass rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700/50">
    <div class="p-6 border-b border-slate-200 dark:border-slate-700/50 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-slate-800 dark:text-white">All Users</h2>
        <div class="flex gap-3">
            <div class="relative">
                <i class="ph-bold ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" placeholder="Search users..." class="pl-10 pr-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-900/50 focus:outline-none focus:ring-2 focus:ring-brand-500/50 text-sm w-64">
            </div>
            <button class="bg-slate-800 hover:bg-slate-900 dark:bg-brand-500 dark:hover:bg-brand-600 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors flex items-center gap-2 shadow-lg">
                <i class="ph-bold ph-user-plus"></i> Add User
            </button>
        </div>
    </div>
    
    <!-- Creative 6-Column Grid Layout -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-5">
        @forelse($data as $user)
        <div class="glass rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700/50 group hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-500/10 transition-all duration-300 relative bg-white dark:bg-slate-800/80 flex flex-col">
            
            <!-- Compact Cover -->
            <div class="h-16 bg-gradient-to-r from-brand-400 to-blue-500 relative overflow-hidden shrink-0">
                <div class="absolute inset-0 bg-white/20" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.3) 1px, transparent 0); background-size: 8px 8px;"></div>
                
                <!-- Mini Status Indicator -->
                <div class="absolute top-3 right-3">
                    @if(($user['status'] ?? '') === 'active')
                        <span class="w-3 h-3 rounded-full bg-emerald-500 block shadow-sm border-2 border-white"></span>
                    @else
                        <span class="w-3 h-3 rounded-full bg-slate-400 block shadow-sm border-2 border-white"></span>
                    @endif
                </div>
            </div>
            
            <!-- Compact Profile Info -->
            <div class="px-4 pb-4 relative flex-1 flex flex-col items-center text-center">
                <!-- Medium Avatar -->
                <div class="w-16 h-16 rounded-2xl p-1 bg-white dark:bg-slate-900 shadow-md absolute -top-8 left-1/2 -translate-x-1/2 border border-slate-100 dark:border-slate-800 z-10">
                    @if(!empty($user['profile_photo']))
                        <img src="{{ asset('uploads/profile_photo/' . $user['profile_photo']) }}" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user['name'] ?? 'User') }}&background=F3F4F6&color=374151';" class="w-full h-full rounded-xl object-cover">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user['name'] ?? 'User') }}&background=F3F4F6&color=374151" class="w-full h-full rounded-xl">
                    @endif
                </div>
                
                <div class="pt-10 mb-3 w-full">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-white truncate w-full" title="{{ $user['name'] ?? 'Unknown' }}">{{ $user['name'] ?? 'Unknown' }}</h3>
                    <p class="text-[10px] text-slate-500 truncate w-full mt-0.5" title="{{ $user['email'] ?? 'N/A' }}">{{ $user['email'] ?? 'N/A' }}</p>
                </div>
                
                <!-- Stats -->
                <div class="bg-slate-50 dark:bg-slate-900/50 w-full p-2 rounded-xl border border-slate-100 dark:border-slate-700/50 mb-3 flex items-center justify-between">
                    @php
                        $totalReach = ($user['insta_followers'] ?? 0) + ($user['youtube_subscribers'] ?? 0) + ($user['x_followers'] ?? 0) + ($user['facebook_followers'] ?? 0);
                        $reachStr = $totalReach >= 1000000 ? round($totalReach/1000000, 1).'M' : ($totalReach >= 1000 ? round($totalReach/1000, 1).'K' : $totalReach);
                    @endphp
                    <div class="text-left">
                        <p class="text-[9px] uppercase tracking-wider text-slate-400 font-semibold">Reach</p>
                        <p class="text-[11px] font-bold text-slate-700 dark:text-slate-200">{{ $reachStr }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[9px] uppercase tracking-wider text-slate-400 font-semibold">Type</p>
                        <p class="text-[10px] font-semibold text-brand-500 truncate max-w-[60px]">{{ $user['category'] ?? 'User' }}</p>
                    </div>
                </div>
                
                <!-- View Button -->
                <button onclick='openUserProfileModal(@json($user))' class="mt-auto w-full bg-slate-800 hover:bg-brand-500 dark:bg-white dark:hover:bg-brand-500 text-white dark:text-slate-900 dark:hover:text-white py-2 rounded-xl text-xs font-semibold transition-all shadow-lg hover:shadow-brand-500/25">
                    View Profile
                </button>
            </div>
            
        </div>
        @empty
        <div class="col-span-full py-16 text-center">
            <div class="w-24 h-24 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-6">
                <i class="ph-bold ph-users text-5xl text-slate-300 dark:text-slate-600"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">No Influencers Found</h3>
            <p class="text-slate-500 max-w-sm mx-auto">There are no influencers matching your criteria. Try adjusting your search or add a new user.</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Premium User Profile Modal (Hidden by Default) -->
<div id="userProfileModal" class="fixed inset-0 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeUserProfileModal()"></div>
    
    <!-- Modal Content -->
    <div class="relative w-full max-w-2xl bg-white dark:bg-slate-900 rounded-3xl shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden transform scale-95 transition-transform duration-300" id="modalContainer">
        
        <!-- Header Banner -->
        <div class="h-32 bg-gradient-to-r from-brand-500 via-blue-500 to-purple-600 relative">
            <button onclick="closeUserProfileModal()" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-black/20 text-white hover:bg-black/40 backdrop-blur-md transition-colors">
                <i class="ph-bold ph-x"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="px-8 pb-8 relative">
            <!-- Modal Avatar -->
            <div class="w-28 h-28 rounded-3xl p-1.5 bg-white dark:bg-slate-900 shadow-xl absolute -top-14 left-8 border border-slate-100 dark:border-slate-800">
                <img id="modalAvatar" src="" class="w-full h-full rounded-2xl object-cover bg-slate-100">
            </div>

            <!-- Header Info -->
            <div class="pt-16 flex justify-between items-start">
                <div>
                    <h2 id="modalName" class="text-2xl font-bold text-slate-800 dark:text-white"></h2>
                    <p id="modalEmail" class="text-slate-500 flex items-center gap-1.5 mt-1"><i class="ph ph-envelope-simple"></i> <span></span></p>
                    <p id="modalPhone" class="text-slate-500 flex items-center gap-1.5 mt-1"><i class="ph ph-phone"></i> <span></span></p>
                </div>
                <div class="text-right">
                    <span id="modalStatus" class="inline-flex items-center gap-1.5 py-1.5 px-3.5 rounded-full text-xs font-bold shadow-sm border">
                    </span>
                    <p id="modalJoined" class="text-xs text-slate-400 mt-2 uppercase tracking-wider font-semibold"></p>
                </div>
            </div>

            <!-- Bio -->
            <div class="mt-6">
                <h4 class="text-xs uppercase tracking-widest text-slate-400 font-bold mb-2">About Influencer</h4>
                <p id="modalBio" class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed bg-slate-50 dark:bg-slate-800/50 p-4 rounded-xl border border-slate-100 dark:border-slate-700/50">
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 gap-4 mt-6">
                <!-- Platform Stats -->
                <div class="bg-slate-50 dark:bg-slate-800/50 p-4 rounded-xl border border-slate-100 dark:border-slate-700/50">
                    <h4 class="text-xs uppercase tracking-widest text-slate-400 font-bold mb-3 border-b border-slate-200 dark:border-slate-700 pb-2">Social Reach</h4>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300"><i class="ph-fill ph-instagram-logo text-pink-500 text-lg"></i> Instagram</span>
                            <span id="modalInsta" class="font-bold text-slate-800 dark:text-white">0</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300"><i class="ph-fill ph-youtube-logo text-red-500 text-lg"></i> YouTube</span>
                            <span id="modalYoutube" class="font-bold text-slate-800 dark:text-white">0</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300"><i class="ph-fill ph-x-logo text-slate-800 dark:text-slate-300 text-lg"></i> X (Twitter)</span>
                            <span id="modalX" class="font-bold text-slate-800 dark:text-white">0</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300"><i class="ph-fill ph-facebook-logo text-blue-600 text-lg"></i> Facebook</span>
                            <span id="modalFacebook" class="font-bold text-slate-800 dark:text-white">0</span>
                        </div>
                    </div>
                </div>

                <!-- Subscription & Platform Stats -->
                <div class="bg-slate-50 dark:bg-slate-800/50 p-4 rounded-xl border border-slate-100 dark:border-slate-700/50">
                    <h4 class="text-xs uppercase tracking-widest text-slate-400 font-bold mb-3 border-b border-slate-200 dark:border-slate-700 pb-2">Account Details</h4>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Category</p>
                            <p id="modalCategory" class="font-bold text-brand-500 text-sm"></p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Subscription Plan</p>
                            <p class="font-bold text-slate-800 dark:text-white text-sm flex items-center gap-1.5">
                                <i class="ph-fill ph-crown text-purple-500"></i> <span id="modalPlan"></span>
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Payment Status</p>
                            <p id="modalPayment" class="font-bold text-slate-800 dark:text-white text-sm uppercase"></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function openUserProfileModal(user) {
        const modal = document.getElementById('userProfileModal');
        const container = document.getElementById('modalContainer');
        
        // Populate Data
        document.getElementById('modalName').innerText = user.name || 'Unknown';
        document.getElementById('modalEmail').querySelector('span').innerText = user.email || 'N/A';
        document.getElementById('modalPhone').querySelector('span').innerText = user.phone || 'No Phone Provided';
        
        // Bio
        document.getElementById('modalBio').innerText = user.bio || 'This influencer has not written a bio yet.';
        
        // Image
        const img = document.getElementById('modalAvatar');
        if(user.profile_photo) {
            img.src = `{{ asset('uploads/profile_photo') }}/${user.profile_photo}`;
        } else {
            img.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name || 'User')}&background=F3F4F6&color=374151&size=150`;
        }
        img.onerror = function() {
            this.onerror = null;
            this.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name || 'User')}&background=F3F4F6&color=374151&size=150`;
        };

        // Status
        const statusEl = document.getElementById('modalStatus');
        if(user.status === 'active') {
            statusEl.className = 'inline-flex items-center gap-1.5 py-1.5 px-3.5 rounded-full text-xs font-bold shadow-sm border bg-emerald-50 text-emerald-600 border-emerald-200 dark:bg-emerald-500/10 dark:border-emerald-500/20';
            statusEl.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Active';
        } else {
            statusEl.className = 'inline-flex items-center gap-1.5 py-1.5 px-3.5 rounded-full text-xs font-bold shadow-sm border bg-slate-50 text-slate-500 border-slate-200 dark:bg-slate-800 dark:border-slate-700';
            statusEl.innerHTML = '<span class="w-2 h-2 rounded-full bg-slate-400"></span> Inactive';
        }

        // Joined Date
        if(user.created_at) {
            const date = new Date(user.created_at);
            document.getElementById('modalJoined').innerText = 'Joined ' + date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
        } else {
            document.getElementById('modalJoined').innerText = '';
        }

        // Stats
        document.getElementById('modalInsta').innerText = Number(user.insta_followers || 0).toLocaleString();
        document.getElementById('modalYoutube').innerText = Number(user.youtube_subscribers || 0).toLocaleString();
        document.getElementById('modalX').innerText = Number(user.x_followers || 0).toLocaleString();
        document.getElementById('modalFacebook').innerText = Number(user.facebook_followers || 0).toLocaleString();

        // Account
        document.getElementById('modalCategory').innerText = user.category || 'Uncategorized';
        document.getElementById('modalPlan').innerText = (user.subscription_plan || 'Free').toUpperCase();
        document.getElementById('modalPayment').innerText = user.payment_status || 'Unpaid';

        // Show Modal
        modal.classList.remove('hidden');
        // Trigger animations
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            container.classList.remove('scale-95');
        }, 10);
    }

    function closeUserProfileModal() {
        const modal = document.getElementById('userProfileModal');
        const container = document.getElementById('modalContainer');
        
        modal.classList.add('opacity-0');
        container.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300); // Wait for transition
    }
</script>
@endsection
