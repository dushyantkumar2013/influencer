<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBlogApiController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->get();
        $data = ['success' => true, 'data' => $blogs];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('admin.blogs.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'excerpt'          => 'nullable|string',
            'content'          => 'nullable|string',
            'category'         => 'nullable|string|max:100',
            'tags'             => 'nullable|string',
            'author'           => 'nullable|string|max:100',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string|max:255',
            'alt_tag'          => 'nullable|string|max:255',
            'status'           => 'required|in:published,draft',
            'robots'           => 'required|in:index,noindex',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (Blog::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $image = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/blogs'), $name);
            $image = $name;
        }

        $blog = Blog::create([
            'title'            => $request->title,
            'slug'             => $slug,
            'excerpt'          => $request->excerpt,
            'content'          => $request->content,
            'tags'             => $request->tags,
            'author'           => $request->author ?? 'Admin',
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords'    => $request->meta_keywords,
            'alt_tag'          => $request->alt_tag,
            'status'           => $request->status,
            'robots'           => $request->robots,
            'image'            => $image,
            'published_at'     => $request->status === 'published' ? now() : null,
        ]);

        $data = ['success' => true, 'message' => 'Blog created.', 'data' => $blog];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 201);
        }

        return view('fallback', $data);
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title'            => 'required|string|max:255',
            'excerpt'          => 'nullable|string',
            'content'          => 'nullable|string',
            'category'         => 'nullable|string|max:100',
            'tags'             => 'nullable|string',
            'author'           => 'nullable|string|max:100',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string|max:255',
            'alt_tag'          => 'nullable|string|max:255',
            'status'           => 'required|in:published,draft',
            'robots'           => 'required|in:index,noindex',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $image = $blog->image;
        if ($request->hasFile('image')) {
            if ($image && file_exists(public_path('uploads/blogs/' . $image))) {
                unlink(public_path('uploads/blogs/' . $image));
            }
            $file = $request->file('image');
            $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/blogs'), $name);
            $image = $name;
        }

        $blog->update([
            'title'            => $request->title,
            'slug'             => Str::slug($request->title),
            'excerpt'          => $request->excerpt,
            'content'          => $request->content,
            'tags'             => $request->tags,
            'author'           => $request->author ?? 'Admin',
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords'    => $request->meta_keywords,
            'alt_tag'          => $request->alt_tag,
            'status'           => $request->status,
            'robots'           => $request->robots,
            'image'            => $image,
            'published_at'     => $request->status === 'published' && !$blog->published_at ? now() : $blog->published_at,
        ]);

        $data = ['success' => true, 'message' => 'Blog updated.', 'data' => $blog];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog->image && file_exists(public_path('uploads/blogs/' . $blog->image))) {
            unlink(public_path('uploads/blogs/' . $blog->image));
        }
        $blog->delete();
        $data = ['success' => true, 'message' => 'Blog deleted.'];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }
}
