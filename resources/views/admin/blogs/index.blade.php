@extends('layouts.admin')

@section('title', 'Blogs')
@section('page_title', 'Blog Posts')
@section('page_subtitle', 'Manage all your articles and content.')

@section('content')
<!-- Top Actions -->
<div class="flex justify-between items-center mb-8">
    <div class="relative">
        <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
        <input type="text" placeholder="Search blogs..." class="pl-12 pr-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-900/50 focus:outline-none focus:ring-2 focus:ring-brand-500/50 text-sm w-72 shadow-sm backdrop-blur-md">
    </div>
    <button class="bg-brand-500 hover:bg-brand-600 text-white px-5 py-3 rounded-2xl text-sm font-semibold transition-all shadow-lg hover:shadow-brand-500/30 hover:-translate-y-0.5 flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Create New Post
    </button>
</div>

<!-- Blog Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse($data as $blog)
    <div class="glass rounded-3xl overflow-hidden border border-slate-200 dark:border-slate-700/50 group hover:-translate-y-2 hover:shadow-2xl hover:shadow-brand-500/15 transition-all duration-300 flex flex-col bg-white dark:bg-slate-800/80">
        
        <!-- Blog Cover -->
        <div class="h-48 relative overflow-hidden bg-slate-100 dark:bg-slate-900">
            @if(!empty($blog['image']))
                <img src="{{ asset('uploads/blogs/' . $blog['image']) }}" onerror="this.onerror=null; this.src='https://placehold.co/600x400/1e293b/ffffff?text=Blog+Cover';" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-brand-400 to-blue-600">
                    <i class="ph-bold ph-article text-5xl text-white/50"></i>
                </div>
            @endif
            
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>
            
            <!-- Badges -->
            <div class="absolute top-4 right-4 flex gap-2">
                @if(($blog['status'] ?? '') === 'published')
                    <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500 text-white shadow-lg backdrop-blur-md">
                        Published
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500 text-white shadow-lg backdrop-blur-md">
                        Draft
                    </span>
                @endif
            </div>
            
            <!-- Author Info overlay -->
            <div class="absolute bottom-4 left-4 right-4 flex justify-between items-end">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-brand-500 font-bold shadow-md">
                        {{ strtoupper(substr($blog['author'] ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-white">{{ $blog['author'] ?? 'Admin' }}</p>
                        <p class="text-[10px] text-white/70">{{ isset($blog['created_at']) ? \Carbon\Carbon::parse($blog['created_at'])->format('d M, Y') : '' }}</p>
                    </div>
                </div>
                <div class="text-[10px] text-white/80 bg-white/20 px-2 py-1 rounded-lg backdrop-blur-md flex items-center gap-1">
                    <i class="ph-bold ph-eye"></i> {{ number_format($blog['views'] ?? 0) }}
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="p-6 flex-1 flex flex-col">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-2 line-clamp-2 leading-tight group-hover:text-brand-500 transition-colors">
                {{ $blog['title'] ?? 'Untitled Blog' }}
            </h3>
            
            <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-3 mb-4 flex-1">
                {{ $blog['excerpt'] ?? strip_tags($blog['content'] ?? 'No excerpt available.') }}
            </p>
            
            <div class="flex items-center gap-2 mb-5 flex-wrap">
                @if(!empty($blog['tags']))
                    @foreach(explode(',', $blog['tags']) as $tag)
                        @if(trim($tag) != '')
                            <span class="text-[10px] uppercase font-bold text-brand-600 bg-brand-50 dark:bg-brand-500/10 dark:text-brand-400 px-2 py-1 rounded-md border border-brand-100 dark:border-brand-500/20">
                                #{{ trim($tag) }}
                            </span>
                        @endif
                        @if($loop->index >= 2) @break @endif
                    @endforeach
                @endif
            </div>
            
            <!-- Actions -->
            <div class="grid grid-cols-2 gap-3 mt-auto pt-4 border-t border-slate-100 dark:border-slate-700/50">
                <button class="flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 transition-colors">
                    <i class="ph-bold ph-pencil-simple"></i> Edit
                </button>
                <button onclick='openBlogModal(@json($blog))' class="flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-semibold text-white bg-slate-800 hover:bg-slate-900 dark:bg-brand-500 dark:hover:bg-brand-600 transition-all shadow-md">
                    Read More
                </button>
            </div>
        </div>
        
    </div>
    @empty
    <div class="col-span-full py-20 text-center">
        <div class="w-24 h-24 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-6">
            <i class="ph-bold ph-article text-5xl text-slate-300 dark:text-slate-600"></i>
        </div>
        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">No Blog Posts</h3>
        <p class="text-slate-500 max-w-sm mx-auto mb-6">Start writing your first article to share news and updates with your users.</p>
        <button class="bg-brand-500 hover:bg-brand-600 text-white px-6 py-3 rounded-2xl font-semibold transition-all shadow-lg hover:shadow-brand-500/30 hover:-translate-y-1">
            Create First Post
        </button>
    </div>
    @endforelse
</div>

<!-- Blog Reader Modal -->
<div id="blogModal" class="fixed inset-0 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-md" onclick="closeBlogModal()"></div>
    
    <div class="relative w-full max-w-4xl max-h-[90vh] bg-white dark:bg-slate-900 rounded-[2rem] shadow-2xl overflow-hidden flex flex-col transform scale-95 transition-transform duration-300" id="blogModalContainer">
        
        <!-- Header Image & Close -->
        <div class="h-64 relative shrink-0">
            <img id="modalBlogImg" src="" onerror="this.src='https://placehold.co/1200x400/1e293b/ffffff?text=Blog+Cover';" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-transparent to-slate-900/90 dark:to-slate-900"></div>
            
            <button onclick="closeBlogModal()" class="absolute top-6 right-6 w-10 h-10 flex items-center justify-center rounded-full bg-black/30 text-white hover:bg-black/50 backdrop-blur-xl transition-all shadow-lg">
                <i class="ph-bold ph-x text-lg"></i>
            </button>
            
            <div class="absolute bottom-6 left-8 right-8">
                <span id="modalBlogStatus" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3"></span>
                <h2 id="modalBlogTitle" class="text-3xl font-black text-white leading-tight mb-2"></h2>
                <div class="flex items-center gap-4 text-white/80 text-sm">
                    <span class="flex items-center gap-1.5"><i class="ph-fill ph-user-circle"></i> <span id="modalBlogAuthor"></span></span>
                    <span class="flex items-center gap-1.5"><i class="ph-fill ph-calendar-blank"></i> <span id="modalBlogDate"></span></span>
                </div>
            </div>
        </div>
        
        <!-- Article Content -->
        <div class="p-8 overflow-y-auto custom-scrollbar flex-1 bg-white dark:bg-slate-900">
            
            <div class="prose prose-slate dark:prose-invert max-w-none prose-headings:font-bold prose-a:text-brand-500 prose-img:rounded-xl">
                <!-- Excerpt as intro -->
                <p id="modalBlogExcerpt" class="text-lg text-slate-500 dark:text-slate-400 font-medium italic border-l-4 border-brand-500 pl-4 mb-8"></p>
                
                <!-- Main HTML Content -->
                <div id="modalBlogContent" class="text-slate-700 dark:text-slate-300 leading-relaxed space-y-4">
                </div>
            </div>
            
            <!-- Meta / SEO Info -->
            <div class="mt-12 pt-8 border-t border-slate-100 dark:border-slate-800">
                <h4 class="text-xs uppercase tracking-widest text-slate-400 font-bold mb-4">SEO & Meta Information</h4>
                <div class="bg-slate-50 dark:bg-slate-800/50 rounded-2xl p-5 border border-slate-100 dark:border-slate-700/50">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Meta Title</p>
                            <p id="modalBlogMetaTitle" class="text-sm font-semibold text-slate-700 dark:text-slate-300"></p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Keywords</p>
                            <p id="modalBlogKeywords" class="text-sm font-semibold text-slate-700 dark:text-slate-300"></p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-xs text-slate-500 mb-1">Meta Description</p>
                            <p id="modalBlogMetaDesc" class="text-sm text-slate-600 dark:text-slate-400"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Scrollbar for Modal */
    .custom-scrollbar::-webkit-scrollbar { width: 8px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #CBD5E1; }
</style>

<script>
    function openBlogModal(blog) {
        const modal = document.getElementById('blogModal');
        const container = document.getElementById('blogModalContainer');
        
        // Fill Data
        document.getElementById('modalBlogTitle').innerText = blog.title || 'Untitled';
        document.getElementById('modalBlogAuthor').innerText = blog.author || 'Admin';
        document.getElementById('modalBlogExcerpt').innerText = blog.excerpt || '';
        
        // Set Content (Allowing HTML for rich text)
        document.getElementById('modalBlogContent').innerHTML = blog.content || '<p>No content written yet.</p>';
        
        // SEO Data
        document.getElementById('modalBlogMetaTitle').innerText = blog.meta_title || 'N/A';
        document.getElementById('modalBlogKeywords').innerText = blog.meta_keywords || 'N/A';
        document.getElementById('modalBlogMetaDesc').innerText = blog.meta_description || 'N/A';

        // Image
        const img = document.getElementById('modalBlogImg');
        if(blog.image) {
            img.src = `{{ asset('uploads/blogs') }}/${blog.image}`;
        } else {
            img.src = 'https://placehold.co/1200x400/1e293b/ffffff?text=No+Cover+Image';
        }
        
        // Date
        if(blog.created_at) {
            const date = new Date(blog.created_at);
            document.getElementById('modalBlogDate').innerText = date.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });
        } else {
            document.getElementById('modalBlogDate').innerText = '';
        }

        // Status Badge
        const statusEl = document.getElementById('modalBlogStatus');
        if(blog.status === 'published') {
            statusEl.className = 'inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider mb-3 bg-emerald-500 text-white shadow-lg';
            statusEl.innerText = 'Published';
        } else {
            statusEl.className = 'inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider mb-3 bg-amber-500 text-white shadow-lg';
            statusEl.innerText = 'Draft';
        }

        // Animate In
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            container.classList.remove('scale-95');
        }, 10);
    }

    function closeBlogModal() {
        const modal = document.getElementById('blogModal');
        const container = document.getElementById('blogModalContainer');
        
        modal.classList.add('opacity-0');
        container.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            // Clear content when closed to prevent large DOM memory
            document.getElementById('modalBlogContent').innerHTML = ''; 
        }, 300);
    }
</script>
@endsection
